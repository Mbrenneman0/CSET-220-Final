<script setup>
import { computed, ref } from 'vue';

import DataTable from '@/components/DataTable.vue';

import '../../../css/layouts/dashboard.css';

const props = defineProps({
    prescriptions: {
        type: Array,
        default: () => [],
    },
});

const search = ref('');

const columns = [
    { key: 'patient', label: 'Patient' },
    { key: 'date', label: 'Date' },
    { key: 'morning_med', label: 'Morning Medication' },
    { key: 'afternoon_med', label: 'Afternoon Medication' },
    { key: 'night_med', label: 'Night Medication' },
    { key: 'comments', label: 'Comments' },
];

const filteredPrescriptions = computed(() => {
    const term = search.value.trim().toLowerCase();

    if (!term) {
        return props.prescriptions;
    }

    return props.prescriptions.filter((prescription) =>
        Object.values(prescription).some((value) =>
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
                placeholder="Search prescriptions"
            />
            <DataTable :columns="columns" :rows="filteredPrescriptions" />
        </div>
    </div>
</template>
