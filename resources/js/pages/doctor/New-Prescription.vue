<script setup>
import { reactive } from 'vue';

import '../../../css/layouts/dashboard.css';

defineProps({
    patients: {
        type: Array,
        default: () => [],
    },
    medications: {
        type: Array,
        default: () => [],
    },
});

const emit = defineEmits(['create-prescription']);

const form = reactive({
    patient_id: '',
    date: '',
    morning_med: '',
    afternoon_med: '',
    night_med: '',
    comments: '',
});

const medicationTimes = [
    { key: 'morning_med', label: 'Morning medication' },
    { key: 'afternoon_med', label: 'Afternoon medication' },
    { key: 'night_med', label: 'Night medication' },
];

function submitPrescription() {
    emit('create-prescription', { ...form });
}
</script>

<template>
    <div>
        <form class="table-wrapper" @submit.prevent="submitPrescription">
            <label for="prescription-patient">Patient</label>
            <select id="prescription-patient" v-model="form.patient_id" required>
                <option value="" disabled>Select a patient</option>
                <option
                    v-for="patient in patients"
                    :key="patient.patient_id"
                    :value="patient.patient_id"
                >
                    {{ patient.name }}
                </option>
            </select>

            <label for="prescription-date">Date</label>
            <input id="prescription-date" v-model="form.date" type="date" required />

            <template v-for="time in medicationTimes" :key="time.key">
                <label :for="time.key">{{ time.label }}</label>
                <select :id="time.key" v-model="form[time.key]" required>
                    <option value="" disabled>Select a medication</option>
                    <option
                        v-for="medication in medications"
                        :key="medication.medication_id"
                        :value="medication.medication_id"
                    >
                        {{ medication.medication_name }}
                    </option>
                </select>
            </template>

            <label for="prescription-comments">Comments</label>
            <textarea
                id="prescription-comments"
                v-model="form.comments"
                name="comments"
                maxlength="2048"
                required
            />

            <button type="submit">Create Prescription</button>
        </form>
    </div>
</template>
