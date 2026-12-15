<script setup>
import { router, usePage } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';

import { reports as adminReports } from '@/routes/admin';
import { reports as supervisorReports } from '@/routes/supervisor';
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

const page = usePage();
const activeGroup = ref('1');
const search = ref('');
const progressSortDirection = ref('desc');

const date = ref(props.reportDate);

watch(() => props.reportDate, (reportDate) => {
    date.value = reportDate;
});

const reportUrl = computed(() =>
    page.props.auth.user.role.role_name === 'admin'
        ? adminReports.url()
        : supervisorReports.url(),
);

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

const activityColumns = [
    'morning_med',
    'afternoon_med',
    'night_med',
    'morning_meal',
    'afternoon_meal',
    'night_meal',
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

function completedActivityCount(patient) {
    return activityColumns.filter((column) => patient[column] === 'Completed').length;
}

const sortedPatients = computed(() =>
    [...filteredPatients.value].sort((firstPatient, secondPatient) => {
        const progressDifference =
            completedActivityCount(firstPatient) - completedActivityCount(secondPatient);

        if (progressDifference === 0) {
            return firstPatient.name.localeCompare(secondPatient.name);
        }

        return progressSortDirection.value === 'asc'
            ? progressDifference
            : -progressDifference;
    }),
);

function selectGroup(group) {
    activeGroup.value = group;
    search.value = '';
}

function toggleProgressSort() {
    progressSortDirection.value =
        progressSortDirection.value === 'asc' ? 'desc' : 'asc';
}

function selectDate() {
    router.get(
        reportUrl.value,
        { date: date.value },
        {
            preserveScroll: true,
            preserveState: true,
            replace: true,
        },
    );
}
</script>

<template>
    <div class="supervisor-report">
        <NavBar
            :active-button="activeGroup"
            @change="selectGroup"
        />
        <div class="table-wrapper">
            <div id="roster-opts">
                <input
                    id="roster-date"
                    v-model="date"
                    type="date"
                    @change="selectDate"
                />
                <div class="report-controls">
                    <button
                        id="sort-progress"
                        type="button"
                        :aria-label="`Daily activity progress sorted ${progressSortDirection === 'asc' ? 'ascending' : 'descending'}. Activate to reverse.`"
                        :title="`Activity progress: ${progressSortDirection === 'asc' ? 'ascending' : 'descending'}`"
                        @click="toggleProgressSort"
                    >
                        Activity progress {{ progressSortDirection === 'asc' ? '↑' : '↓' }}
                    </button>
                    <input
                        id="search"
                        v-model="search"
                        type="search"
                        name="search"
                        placeholder="Search patients"
                    />
                </div>
            </div>
            <DataTable :columns="columns" :rows="sortedPatients" />
        </div>
    </div>
</template>

<style scoped>
.report-controls {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

#sort-progress {
    min-height: 2.5rem;
    padding: 0.4rem 0.65rem;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    color: #233b4d;
    background: #fff;
    font: inherit;
    white-space: nowrap;
    cursor: pointer;
}

#sort-progress:focus-visible {
    outline: 2px solid #78a997;
    outline-offset: 2px;
}
</style>
