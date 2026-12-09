<script setup>
import { computed, ref } from 'vue';

import DataTable from '@/components/DataTable.vue';

import '../../../css/layouts/dashboard.css';

const props = defineProps({
    reports: {
        type: Array,
        default: () => [],
    },
});

const search = ref('');

const columns = [
    { key: 'name', label: 'Report' },
    { key: 'date', label: 'Date' },
    { key: 'description', label: 'Details' },
];

const filteredReports = computed(() => {
    const term = search.value.trim().toLowerCase();

    if (!term) {
        return props.reports;
    }

    return props.reports.filter((report) =>
        Object.values(report).some((value) =>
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
                placeholder="Search reports"
            />
            <DataTable :columns="columns" :rows="filteredReports" />
        </div>
    </div>
</template>
