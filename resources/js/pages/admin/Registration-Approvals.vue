<script setup>
import { computed, ref } from 'vue';

import DataTable from '@/components/DataTable.vue';

import '../../../css/pages/admin_dash.css';

const props = defineProps({
    applicants: {
        type: Array,
        default: () => [],
    },
});

const search = ref('');

const columns = [
    { key: 'name', label: 'Applicant' },
    { key: 'role', label: 'Role' },
    { key: 'email', label: 'Email' },
    { key: 'phone', label: 'Phone Number' },
    { key: 'date', label: 'Application Date' },
    { key: 'status', label: 'Status' },
];

const filteredApplicants = computed(() => {
    const term = search.value.trim().toLowerCase();

    if (!term) {
        return props.applicants;
    }

    return props.applicants.filter((applicant) =>
        Object.values(applicant).some((value) =>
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
                placeholder="Search applicants"
            />
            <DataTable :columns="columns" :rows="filteredApplicants" />
        </div>
    </div>
</template>
