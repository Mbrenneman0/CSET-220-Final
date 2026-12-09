<script setup>
import { computed, ref } from 'vue';

import iDataTable from '@/components/IDataTable.vue';
import DailyActivities from './Daily-Activities.vue';

import '../../../css/layouts/dashboard.css';

const props = defineProps({
    patients: {
        type: Array,
        default: () => [],
    },
});

const columns = [
    { key: 'name', label: 'Patient Name' },
    { key: 'dob', label: 'Date of Birth' },
    { key: 'phone', label: 'Phone Number' },
    { key: 'admission_date', label: 'Admission Date' },
];

const search = ref('');
const selectedPatientId = ref(null);
const selectedPatient = computed(() =>
    props.patients.find((patient) => patient.patient_id === selectedPatientId.value) ?? null,
);

const filteredPatients = computed(() => {
    const term = search.value.trim().toLowerCase();

    if (!term) {
        return props.patients;
    }

    return props.patients.filter((patient) =>
        Object.values(patient).some((value) =>
            String(value ?? '').toLowerCase().includes(term),
        ),
    );
});

function openPatient(patient) {
    selectedPatientId.value = patient.patient_id;
}

function closePatient() {
    selectedPatientId.value = null;
}
</script>

<template>
    <div class="table-wrapper">
        <input
            id="search"
            v-model="search"
            type="search"
            name="search"
            placeholder="Search patients"
        />
        <iDataTable
            :columns="columns"
            :rows="filteredPatients"
            @select-row="openPatient"
        />
    </div>
    <DailyActivities
        v-if="selectedPatient"
        :patient="selectedPatient"
        :activities="selectedPatient.daily_activities"
        @close="closePatient"
    />
</template>
