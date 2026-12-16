<script setup>
import { computed, ref } from 'vue';
import { router, useForm, usePage } from '@inertiajs/vue3';

import DataTable from '@/components/DataTable.vue';
import { approve, reject } from '@/routes/admin/accounts';

import '../../../css/layouts/dashboard.css';
import '../../../css/pages/patient-info.css';

import {
    approve as adminApprove,
    reject as adminReject,
} from '@/routes/admin/accounts';
import {
    approve as supervisorApprove,
    reject as supervisorReject,
} from '@/routes/supervisor/accounts';

const role = usePage().props.auth.user.role.role_name;

const approveRoute = role === 'admin' ? adminApprove : supervisorApprove;
const rejectRoute = role === 'admin' ? adminReject : supervisorReject;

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


const rejectApplicant = (applicant) => {
    router.post(rejectRoute.url(applicant.id), {}, {
        preserveScroll: true,
    });
};

const selectedApplicant = ref(null);
const approvalForm = useForm({ salary: '' });

const employeeRoles = ['doctor', 'supervisor', 'caregiver'];

const requiresSalary = computed(() =>
    employeeRoles.includes(selectedApplicant.value?.role ?? ''),
);

function openApproval(applicant) {
    selectedApplicant.value = applicant;
    approvalForm.reset();
    approvalForm.clearErrors();
}

function closeApproval() {
    if (approvalForm.processing) {
        return;
    }

    selectedApplicant.value = null;
    approvalForm.reset();
    approvalForm.clearErrors();
}

function confirmApproval() {
    if (!selectedApplicant.value) {
        return;
    }

    approvalForm
        .transform((data) => requiresSalary.value ? data : {})
        .post(approveRoute.url(selectedApplicant.value.id), {
            preserveScroll: true,
            onSuccess: () => {
                selectedApplicant.value = null;
                approvalForm.reset();
            },
        });
}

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
                        @click="openApproval(row)"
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

    <div
        v-if="selectedApplicant"
        class="patient-info-overlay"
        @click.self="closeApproval"
    >
        <section
            class="patient-info-panel"
            role="dialog"
            aria-modal="true"
            aria-labelledby="approval-dialog-title"
        >
            <button
                type="button"
                class="close-button"
                aria-label="Close approval dialog"
                :disabled="approvalForm.processing"
                @click="closeApproval"
            >
                &times;
            </button>

            <h2 id="approval-dialog-title">Confirm account approval</h2>

            <div class="patient-info-details">
                <p><strong>Name:</strong><span>{{ selectedApplicant.name }}</span></p>
                <p><strong>Role:</strong><span>{{ selectedApplicant.role }}</span></p>
            </div>

            <form class="salary-editor" @submit.prevent="confirmApproval">
                <div v-if="requiresSalary" class="grid gap-2">
                    <label for="approval-salary">Salary</label>
                    <input
                        id="approval-salary"
                        v-model="approvalForm.salary"
                        type="number"
                        min="0"
                        max="99999999.99"
                        step="0.01"
                        required
                    />
                    <p v-if="approvalForm.errors.salary" role="alert">
                        {{ approvalForm.errors.salary }}
                    </p>
                </div>

                <button
                    type="button"
                    :disabled="approvalForm.processing"
                    @click="closeApproval"
                >
                    Cancel
                </button>
                <button type="submit" :disabled="approvalForm.processing">
                    Confirm
                </button>
            </form>
        </section>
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
