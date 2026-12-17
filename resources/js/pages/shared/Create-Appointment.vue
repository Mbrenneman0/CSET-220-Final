<script setup>
import { computed, ref, watch } from 'vue';
import { Link, router, useForm } from '@inertiajs/vue3';
import '../../../css/layouts/dashboard.css';

const props = defineProps({
    patients: { type: Array, default: () => [] },
    rosters: { type: Array, default: () => [] },
    today: { type: String, required: true },
    timezone: { type: String, required: true },
    storeUrl: { type: String, required: true },
    cancelUrl: { type: String, required: true },
});

const form = useForm({
    patient_id: '',
    date: props.today,
    time: '',
    confirmed: false,
});

const reviewing = ref(false);
const refreshing = ref(false);

const selectedPatient = computed(() =>
    props.patients.find(patient => String(patient.id) === String(form.patient_id))
);

const selectedRoster = computed(() =>
    props.rosters.find(roster => roster.date === form.date)
);

const minimumDate = computed(() => {
    const admissionDate = selectedPatient.value?.admission_date;
    return admissionDate && admissionDate > props.today ? admissionDate : props.today;
});

watch(() => [form.patient_id, form.date, form.time], () => {
    reviewing.value = false;
    form.confirmed = false;
    form.clearErrors();
});

function reviewAppointment() {
    if (form.processing || refreshing.value || !selectedPatient.value
        || !selectedRoster.value?.doctor_name || !form.time) return;

    reviewing.value = true;
}

function editAppointment() {
    if (form.processing) return;
    reviewing.value = false;
    form.confirmed = false;
}

function confirmAppointment() {
    if (!reviewing.value || form.processing || refreshing.value
        || !selectedPatient.value || !selectedRoster.value?.doctor_name) return;

    form.confirmed = true;
    form.post(props.storeUrl, {
        preserveScroll: true,
        onError: () => { reviewing.value = false; },
        onFinish: () => { form.confirmed = false; },
    });
}

function refreshRosters() {
    if (form.processing || refreshing.value) return;
    reviewing.value = false;
    form.confirmed = false;
    refreshing.value = true;
    router.reload({
        only: ['rosters'],
        onFinish: () => { refreshing.value = false; },
    });
}
</script>

<template>
    <section class="appointment-panel">
        <h1>Create Appointment</h1>
        <p>Appointment dates and times use {{ timezone }}.</p>

        <ul v-if="Object.keys(form.errors).length" class="errors" role="alert">
            <li v-for="(message, field) in form.errors" :key="field">{{ message }}</li>
        </ul>

        <form v-if="!reviewing" @submit.prevent="reviewAppointment">
            <fieldset :disabled="form.processing || refreshing" class="appointment-fields">
                <legend>Appointment information</legend>

                <label for="appointment-patient">Patient</label>
                <select id="appointment-patient" v-model="form.patient_id" required>
                    <option value="" disabled>Select a patient</option>
                    <option v-for="patient in patients" :key="patient.id" :value="patient.id">
                        {{ patient.id }} — {{ patient.name }}
                    </option>
                </select>
                <p v-if="!patients.length">No approved patients are available.</p>
                <p v-if="selectedPatient">Admission date: {{ selectedPatient.admission_date }}</p>

                <label for="appointment-date">Date</label>
                <input id="appointment-date" v-model="form.date" type="date" :min="minimumDate" required />

                <label for="appointment-time">Time</label>
                <input id="appointment-time" v-model="form.time" type="time" step="60" required />

                <label for="appointment-doctor">Doctor assigned from the roster</label>
                <input id="appointment-doctor" :value="selectedRoster?.doctor_name || 'No doctor available'" readonly />

                <p v-if="!selectedRoster" role="status">There is no roster for this date. Create its roster first.</p>
                <p v-else-if="!selectedRoster.doctor_name" role="status">No approved doctor is assigned to this roster.</p>

                <button type="button" @click="refreshRosters">Refresh roster information</button>
                <button type="submit" :disabled="!patients.length || !selectedRoster?.doctor_name">
                    Review Appointment
                </button>
            </fieldset>
        </form>

        <section v-else aria-labelledby="appointment-confirmation-title">
            <h2 id="appointment-confirmation-title">Confirm Appointment</h2>
            <dl class="appointment-summary">
                <dt>Patient</dt>
                <dd>{{ selectedPatient?.id }} — {{ selectedPatient?.name }}</dd>
                <dt>Date</dt><dd>{{ form.date }}</dd>
                <dt>Time</dt><dd>{{ form.time }} ({{ timezone }})</dd>
                <dt>Doctor</dt><dd>{{ selectedRoster?.doctor_name }}</dd>
            </dl>
            <div class="appointment-actions">
                <button type="button" :disabled="form.processing" @click="editAppointment">Edit</button>
                <button type="button" :disabled="form.processing" @click="confirmAppointment">
                    {{ form.processing ? 'Creating...' : 'Confirm Appointment' }}
                </button>
            </div>
        </section>

        <Link v-if="!form.processing" :href="cancelUrl">Cancel</Link>
    </section>
</template>

<style scoped>
.appointment-panel { max-width: 40rem; padding: 1.5rem; }
.appointment-fields { display: grid; gap: 0.65rem; margin: 1rem 0; border: 0; padding: 0; }
.appointment-fields input, .appointment-fields select { min-height: 2.5rem; padding: 0.5rem; font: inherit; }
.appointment-summary { display: grid; grid-template-columns: auto 1fr; gap: 0.5rem 1rem; margin: 1rem 0; }
.appointment-summary dd { margin: 0; }
.appointment-actions { display: flex; gap: 0.75rem; margin: 1rem 0; }
button { padding: 0.6rem 0.9rem; font: inherit; cursor: pointer; }
button:disabled { cursor: default; opacity: 0.6; }
.errors { color: #a32323; }
</style>