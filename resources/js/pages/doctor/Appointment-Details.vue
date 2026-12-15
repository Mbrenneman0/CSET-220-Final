<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';

import PatientPrescriptions from './Patient-Prescriptions.vue';
import NewPrescription from './New-Prescription.vue';

import '../../../css/layouts/dashboard.css';

const props = defineProps({
    appointment: {
        type: Object,
        required: true,
    },
    prescriptions: {
        type: Array,
        default: () => [],
    },
    medications: {
        type: Array,
        default: () => [],
    },
    currentMeds: {
        type: Object,
        default: () => ({}),
    },
    canPrescribe: {
        type: Boolean,
        default: false,
    },
    saveUrl: String,
    canComplete: Boolean,
    completeUrl: String,
});

const saving = ref(false);
const showPrescriptionForm = ref(false);
const completing = ref(false);

function createPrescription(prescription) {
    if (saving.value || !props.canPrescribe || !props.saveUrl) {
        return;
    }

    saving.value = true;

    router.post(props.saveUrl, prescription, {
        preserveScroll: true,

        onSuccess: () => {
            showPrescriptionForm.value = false;
        },

        onFinish: () => {
            saving.value = false;
        },
    });
}

function completeAppointment() {
    if (
        saving.value ||
        completing.value ||
        !props.canComplete ||
        !props.completeUrl
    ) {
        return;
    }

    completing.value = true;

    router.patch(props.completeUrl, {}, {
        preserveScroll: true,

        onFinish: () => {
            completing.value = false;
        },
    });
}
</script>

<template>
    <div>
        <h1>Appointment Details</h1>

        <h2>Patient Information</h2>

        <p>Name: {{ appointment.patient_name }}</p>
        <p>Appointment: {{ appointment.time_date }}</p>

        <p>
            Appointment comments:
            {{ appointment.comments || 'No comments recorded.' }}
        </p>

        <h2>Prescription History</h2>

        <PatientPrescriptions
            :prescriptions="prescriptions"
        />
        <p
            v-for="(message, field) in $page.props.errors"
            :key="field"
        >
            {{ message }}
        </p>
        <div v-if="canPrescribe">
            <button
                @click="showPrescriptionForm = !showPrescriptionForm"
            >
                {{ showPrescriptionForm
                    ? 'Cancel'
                    : 'New Prescription' }}
            </button>

            <NewPrescription
                v-if="showPrescriptionForm"
                :key="appointment.id"
                :medications="medications"
                :current-meds="currentMeds"
                :saving="saving || completing"
                @create-prescription="createPrescription"
            />
        </div>
        <button
            v-if="canComplete"
            :disabled="completing || saving"
            @click="completeAppointment"
        >
            Complete Appointment
        </button>
    </div>
</template>
