<script setup>
import { computed, ref } from 'vue';

import NavBar from '@/components/NavBar.vue';
import DataTable from '@/components/DataTable.vue';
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
    applicants: {
        type: Array,
        default: () => [],
    },
    notes: {
        type: Array,
        default: () => [],
    },
});

const activeTab = ref('cases');
const search = ref('');

const columns = {
    cases: [
        { key: 'name', label: 'Patient Name' },
        { key: 'health', label: 'Daily Activities' },
        { key: 'phone', label: 'Phone Number' },
        { key: 'dob', label: 'DOB' },
        { key: 'is_approved', label: 'Approved Date' },
    ],
    applicants: [
        { key: 'role', label: 'Account Type' },
        { key: 'name', label: 'Applicant Name' },
        { key: 'phone', label: 'Phone Number' },
        { key: 'email', label: 'Email' },
        { key: 'date', label: 'Application Date' },
    ],
    notes: [
        { key: 'name', label: 'Patient Name' },
        { key: 'contact', label: 'Emergency Contact' },
        { key: 'relation', label: 'Contact Relation' },
        { key: 'date', label: 'Date Added' },
    ],
};

const currentColumns = computed(() => columns[activeTab.value]);

const currentRows = computed(() => {
    switch (activeTab.value) {
        case 'cases':
            return props.patients;
        case 'applicants':
            return props.applicants;
        case 'notes':
            return props.notes;
        default:
            return [];
    }
});

const filteredRows = computed(() => {
    const term = search.value.trim().toLowerCase();

    if (!term) {
        return currentRows.value;
    }

    return currentRows.value.filter((row) =>
        Object.values(row).some((value) =>
            String(value ?? '').toLowerCase().includes(term),
        ),
    );
});
</script>

<template>
    <div>
        <NavBar
            :active-button="activeTab"
            @change="activeTab = $event"
        />

        <div class="table-wrapper">
            <input
                id="search"
                v-model="search"
                type="search"
                name="search"
                placeholder="Search"
            />
            <DataTable :columns="currentColumns" :rows="filteredRows" />
        </div>
    </div>
</template>
