<script setup>
import { computed, ref } from 'vue';

import iDataTable from '@/components/IDataTable.vue';
import NavBar from '@/components/NavBar.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import DailyActivities from '@/pages/caregiver/Daily-Activities.vue';

import '../../../css/layouts/dashboard.css';

defineOptions({
    layout: AppLayout,
});

const props = defineProps({
    patients: {
        type: Array,
        default: () => [],
    },
});

const activeGroup = ref('1');
const search = ref('');
const selectedPatientId = ref(null);

const selectedPatient = computed(() =>
    props.patients.find((patient) => patient.patient_id === selectedPatientId.value) ?? null,
);

const columns = [
    { key: 'name', label: 'Patient Name' },
    { key: 'dob', label: 'Date of Birth' },
    { key: 'phone', label: 'Phone Number' },
    { key: 'admission_date', label: 'Admission Date' },
];

const filteredRows = computed(() => {
    const groupPatients = props.patients.filter(
        (patient) => String(patient.group_id) === activeGroup.value,
    );
    const term = search.value.trim().toLowerCase();

    if (!term) {
        return groupPatients;
    }

    return groupPatients.filter((row) =>
        Object.values(row).some((value) =>
            String(value ?? '').toLowerCase().includes(term),
        ),
    );
});

function selectGroup(group) {
    activeGroup.value = group;
    search.value = '';
    selectedPatientId.value = null;
}

function openPatient(patient) {
    selectedPatientId.value = patient.patient_id;
}

function closePatient() {
    selectedPatientId.value = null;
}
</script>

<template>
    <div class="supervisor-dashboard">
        <NavBar
            :active-button="activeGroup"
            @change="selectGroup"
        />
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
                :rows="filteredRows"
                @select-row="openPatient"
            />
        </div>
        <DailyActivities
            v-if="selectedPatient"
            :patient="selectedPatient"
            :activities="selectedPatient.daily_activities"
            :read-only="true"
            @close="closePatient"
        />
    </div>
</template>
