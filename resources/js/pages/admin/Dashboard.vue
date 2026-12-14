<script setup>
import { router } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';
import { CircleCheckIcon } from '@lucide/vue';

import DashboardController from '@/actions/App/Http/Controllers/DashboardController';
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
    selectedDate: {
        type: String,
        required: true,
    },
});

const activeGroup = ref('1');
const search = ref('');
const selectedPatientId = ref(null);

const selectedPatient = computed(() =>
    props.patients.find((patient) => patient.patient_id === selectedPatientId.value) ?? null,
);

const date = ref(props.selectedDate);

watch(() => props.selectedDate, (selectedDate) => {
    date.value = selectedDate;
});

const columns = [
    { key: 'name', label: 'Patient Name' },
    { key: 'dob', label: 'Date of Birth' },
    { key: 'phone', label: 'Phone Number' },
    { key: 'admission_date', label: 'Admission Date' },
    { key: 'activity_progress', label: 'Daily Activity Progress' },
];

const activityKeys = [
    'morning_med',
    'afternoon_med',
    'night_med',
    'morning_meal',
    'afternoon_meal',
    'night_meal',
];

function completedActivityCount(patient) {
    const activity = patient.daily_activities?.[0];

    return activityKeys.filter((key) => activity?.[key] === true).length;
}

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

function selectDate() {
    router.get(
        DashboardController.index.url(),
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
    <div class="supervisor-dashboard">
        <NavBar
            :active-button="activeGroup"
            @change="selectGroup"
        />
        <div class="table-wrapper">
            <div id="roster-opts">
                <span>
                    <input
                        id="create"
                        type="button"
                        value="&#128203;"
                    />
                    <input
                        id="roster-date"
                        v-model="date"
                        type="date"
                        @change="selectDate"
                    />
                </span>
                <input
                    id="search"
                    v-model="search"
                    type="search"
                    name="search"
                    placeholder="Search patients"
                />
            </div>
            <iDataTable
                :columns="columns"
                :rows="filteredRows"
                @select-row="openPatient"
            >
                <template #cell-activity_progress="{ row }">
                    <div
                        class="activity-progress"
                        role="img"
                        :aria-label="`${completedActivityCount(row)} of 6 activities completed`"
                        :title="`${completedActivityCount(row)} of 6 activities completed`"
                    >
                        <CircleCheckIcon
                            v-for="iconIndex in 3"
                            :key="iconIndex"
                            class="activity-progress-icon"
                            :class="{ 'is-complete': iconIndex <= Math.floor(completedActivityCount(row) / 2) }"
                            aria-hidden="true"
                        />
                    </div>
                </template>
            </iDataTable>
        </div>
        <DailyActivities
            v-if="selectedPatient"
            :patient="selectedPatient"
            :activities="selectedPatient.daily_activities"
            :appointments="selectedPatient.appointments"
            :report-date="selectedDate"
            :read-only="true"
            @close="closePatient"
        />
    </div>
</template>

<style scoped>
.activity-progress {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
}

.activity-progress-icon {
    width: 1.15rem;
    height: 1.15rem;
    color: #a0aec0;
}

.activity-progress-icon.is-complete {
    color: #16835d;
}
</style>
