<script setup>
import { computed, ref } from 'vue';

import DataTable from '@/components/DataTable.vue';
import NavBar from '@/components/NavBar.vue';
import AppLayout from '@/layouts/AppLayout.vue';

import '../../../css/layouts/dashboard.css';

defineOptions({
    layout: AppLayout,
});

const props = defineProps({
    patients: {
        type: Array,
        default: () => [],
    },
    reportDate: {
        type: String,
        required: true,
    },
});

const activeGroup = ref('1');
const search = ref('');

const columns = [
    { key: 'name', label: 'Patient Name' },
    { key: 'morning_med', label: 'Morning medication' },
    { key: 'afternoon_med', label: 'Afternoon medication' },
    { key: 'night_med', label: 'Night medication' },
    { key: 'morning_meal', label: 'Morning meal' },
    { key: 'afternoon_meal', label: 'Afternoon meal' },
    { key: 'night_meal', label: 'Night meal' },
    { key: 'doctor_appointment', label: "Doctor's appointment" },
];

const filteredPatients = computed(() => {
    const groupPatients = props.patients.filter(
        (patient) => String(patient.group_id) === activeGroup.value,
    );
    const term = search.value.trim().toLowerCase();

    if (!term) {
        return groupPatients;
    }

    return groupPatients.filter((patient) =>
        Object.values(patient).some((value) =>
            String(value ?? '').toLowerCase().includes(term),
        ),
    );
});

function selectGroup(group) {
    activeGroup.value = group;
    search.value = '';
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
            <DataTable :columns="columns" :rows="filteredPatients" />
        </div>
    </div>
</template>
