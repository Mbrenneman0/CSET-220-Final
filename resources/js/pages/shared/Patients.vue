<script setup>
import { computed, ref } from 'vue';
import IDataTable from '@/components/IDataTable.vue';
import PatientDetails from './Patient-Info.vue';
import '../../../css/layouts/dashboard.css';

const props = defineProps({ patients: { type: Array, default: () => [] } });
const search = ref('');
const selectedPatient = ref(null);

const columns = [
    { key: 'patient_id', label: 'Patient ID' },
    { key: 'name', label: 'Name' },
    { key: 'age', label: 'Age' },
    { key: 'emergency_contact', label: 'Emergency Contact Name' },
    { key: 'emergency_phone', label: 'Emergency Contact Phone' },
    { key: 'admission_date', label: 'Admission Date' },
    { key: 'email', label: 'Email' },
    { key: 'phone', label: 'Phone' },
];

const filteredPatients = computed(() => {
    const term = search.value.trim().toLowerCase();
    return !term ? props.patients : props.patients.filter(patient =>
        Object.values(patient).some(value => String(value ?? '').toLowerCase().includes(term))
    );
});
</script>

<template>
    <div class="table-wrapper">
        <input v-model="search" type="search" placeholder="Search any patient field" />
        <IDataTable :columns="columns" :rows="filteredPatients" @select-row="selectedPatient = $event" />
    </div>
    <PatientDetails v-if="selectedPatient" :patient="selectedPatient" @close="selectedPatient = null" />
</template>