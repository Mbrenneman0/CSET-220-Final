<script setup>
import '../../css/components/patient_details.css';

defineProps({
    patient: {
        type: Object,
        required: true
    }
});

const emit = defineEmits(['close']);
</script>

<template>
    <div class="patient-overlay" @click.self="emit('close')">

        <div class="patient-panel">

            <button class="close-button" @click="emit('close')">
                &times;
            </button>

            <h2>{{ patient.name }}</h2>

            <div class="patient-details">
                <p><strong>Patient ID:</strong> {{ patient.patient_id }}</p>
                <p><strong>Email:</strong> {{ patient.email }}</p>
                <p><strong>Phone:</strong> {{ patient.phone }}</p>
                <p><strong>Date of Birth:</strong> {{ patient.dob }}</p>
                <p><strong>Family Code:</strong> {{ patient.family_code }}</p>
                <p><strong>Emergency Contact:</strong> {{ patient.emergency_contact }}</p>
                <p><strong>Emergency Phone:</strong> {{ patient.emergency_phone }}</p>
                <p><strong>Admission Date:</strong> {{ patient.admission_date }}</p>
            </div>

        </div>

    </div>
</template>
