<script setup>
import { computed, ref } from 'vue';

import iDataTable from '@/components/IDataTable.vue';
import PatientDetails from '../shared/Patient-Details.vue';

import '../../../css/layouts/dashboard.css';

const props = defineProps({
    patients: {
        type: Array,
        default: () => [],
    },
});

const columns = [
    { key: 'name', label: 'Patient Name' },
    { key: 'email', label: 'Email' },
    { key: 'phone', label: 'Phone Number' },
    { key: 'dob', label: 'DOB' },
];

const search = ref('');
const selectedPatient = ref(null);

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
    selectedPatient.value = patient;
}

function closePatient() {
    selectedPatient.value = null;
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

    <PatientDetails
        v-if="selectedPatient"
        :patient="selectedPatient"
        @close="closePatient"
    />
</template>
