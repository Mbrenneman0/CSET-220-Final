<script setup>
    import { ref } from 'vue';

    import iDataTable from '@/components/IDataTable.vue';
    import PatientDetails from '../shared/Patient-Details.vue';

    import '../../../css/pages/admin_dash.css'

    const columns = [
        { key: 'name', label: 'Patient Name' },
        { key: 'email', label: 'Email' },
        { key: 'phone', label: 'Phone Number' },
        { key: 'dob', label: 'DOB' }
    ];

    const patients = [];

    const selectedPatient = ref(null);

    function openPatient(patient) {
        selectedPatient.value = patient;
    }

    function closePatient() {
        selectedPatient.value = null;
    }
</script>

<template>
    <div class="table-wrapper">
        <input type="search" name="search" id="search" placeholder="Search &#128269;"></input>

        <iDataTable 
            :columns="columns"
            :rows="patients"
            @selected-row="openPatient"
        />
    </div>

    <PatientDetails
        v-if="selectedPatient"
        :patient="selectedPatient"
        @close="closePatient"
    />
</template>
