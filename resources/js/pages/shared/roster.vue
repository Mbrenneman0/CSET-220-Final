<script setup>
import { computed, ref } from 'vue';

import DataTable from '@/components/DataTable.vue';

import '../../../css/layouts/dashboard.css';

const props = defineProps({
    rosters: {
        type: Array,
        default: () => [],
    },
});

const search = ref('');

const columns = [
    { key: 'date', label: 'Date' },
    { key: 'supervisor', label: 'Supervisor' },
    { key: 'doctor', label: 'Doctor' },
    { key: 'caregiver_1', label: 'Caregiver 1' },
    { key: 'caregiver_2', label: 'Caregiver 2' },
    { key: 'caregiver_3', label: 'Caregiver 3' },
    { key: 'caregiver_4', label: 'Caregiver 4' },
];

const filteredRosters = computed(() => {
    const term = search.value.trim().toLowerCase();

    if (!term) {
        return props.rosters;
    }

    return props.rosters.filter((roster) =>
        Object.values(roster).some((value) =>
            String(value ?? '').toLowerCase().includes(term),
        ),
    );
});
</script>

<template>
    <div>
        <div class="table-wrapper">
            <input
                id="search"
                v-model="search"
                type="search"
                name="search"
                placeholder="Search rosters"
            />
            <DataTable :columns="columns" :rows="filteredRosters" />
        </div>
    </div>
</template>
