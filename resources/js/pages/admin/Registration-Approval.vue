<script setup>
import { computed, ref } from 'vue';
import { router } from '@inertiajs/vue3';

import DataTable from '@/components/DataTable.vue';
import { approve, reject } from '@/routes/admin/accounts';

import '../../../css/layouts/dashboard.css';

const props = defineProps({
    applicants: {
        type: Array,
        default: () => [],
    },
});

const pendingSearch = ref('');
const approvedSearch = ref('');
const rejectedSearch = ref('');

const pendingColumns = [
    { key: 'name', label: 'Applicant' },
    { key: 'role', label: 'Role' },
    { key: 'email', label: 'Email' },
    { key: 'phone', label: 'Phone Number' },
    { key: 'date', label: 'Application Date' },
    { key: 'actions', label: 'Actions', sortable: false }
];

const columns = [
    { key: 'name', label: 'Applicant' },
    { key: 'role', label: 'Role' },
    { key: 'email', label: 'Email' },
    { key: 'phone', label: 'Phone Number' },
    { key: 'date', label: 'Application Date' },
];

const filterApplicants = (targetStatus, searchTerm) => {
    const term = searchTerm.trim().toLowerCase();

    return props.applicants.filter((applicant) => {
        // 1. Check is_approved status
        if (applicant.is_approved !== targetStatus) {
            return false;
        }

        // 2. If search box is empty, show all applicants in this status
        if (!term) {
            return true;
        }

        return Object.values(applicant).some((value) =>
            String(value ?? '').toLowerCase().includes(term),
        );
    });
};

const filteredApplicants = computed(() =>
    filterApplicants(null, pendingSearch.value),
);

const approvedApplicants = computed(() =>
    filterApplicants(true, approvedSearch.value),
);

const rejectedApplicants = computed(() =>
    filterApplicants(false, rejectedSearch.value),
);

const approveApplicant = (applicant) => {
    router.post(approve.url(applicant.id), {}, {
        preserveScroll: true,
    });
};

const rejectApplicant = (applicant) => {
    router.post(reject.url(applicant.id), {}, {
        preserveScroll: true,
    });
};


</script>

<template>
    <h1 class="page-title">Registration Approval</h1>
    <div>
        <h2 class="table-title">Pending Applicants</h2>
        <div class="table-wrapper">
            <input
                id="search"
                v-model="pendingSearch"
                type="search"
                name="search"
                placeholder="Search applicants"
            />
            <DataTable :columns="pendingColumns" :rows="filteredApplicants">
                <template #cell-actions="{ row }">
                    <button
                        type="button"
                        @click="approveApplicant(row)"
                    >
                        Approve
                    </button>

                    <button
                        type="button"
                        @click="rejectApplicant(row)"
                    >
                        Reject
                    </button>
                </template>
            </DataTable>
        </div>
    </div>

    <div>
        <h2 class="table-title">Approved Applicants</h2>
        <div class="table-wrapper">
            <input
                id="search"
                v-model="approvedSearch"
                type="search"
                name="search"
                placeholder="Search applicants"
            />
            <DataTable :columns="columns" :rows="approvedApplicants" />
        </div>
    </div>

    <div>
        <h2 class="table-title">Rejected Applicants</h2>
        <div class="table-wrapper">
            <input
                id="search"
                v-model="rejectedSearch"
                type="search"
                name="search"
                placeholder="Search applicants"
            />
            <DataTable :columns="columns" :rows="rejectedApplicants" />
        </div>
    </div>
</template>
