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
});

const saving = ref(false);

function createPrescription(prescription) {
    if (saving.value || !props.canPrescribe || !props.saveUrl) {
        return;
    }

    saving.value = true;

    router.post(props.saveUrl, prescription, {
        preserveScroll: true,
        onFinish: () => {
            saving.value = false;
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

        <h2>Prescription History</h2>

        <PatientPrescriptions
            :prescriptions="prescriptions"
        />

        <div v-if="canPrescribe">
            <h2>New Prescription</h2>

            <NewPrescription
                :key="appointment.time_date"
                :medications="medications"
                :current-meds="currentMeds"
                :saving="saving"
                @create-prescription="createPrescription"
            />

            <p
                v-for="(message, field) in $page.props.errors"
                :key="field"
            >
                {{ message }}
            </p>
        </div>
    </div>
</template>
