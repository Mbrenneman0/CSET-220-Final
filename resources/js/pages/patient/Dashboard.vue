<script setup>
import { router } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';

import DashboardController from '@/actions/App/Http/Controllers/DashboardController';
import DataTable from '@/components/DataTable.vue';
import AppLayout from '@/layouts/AppLayout.vue';

import '../../../css/pages/patient-dashboard.css';

defineOptions({
    layout: AppLayout,
});

const props = defineProps({
    patient: {
        type: Object,
        required: true,
    },
    selectedDate: {
        type: String,
        required: true,
    },
    dailyActivity: {
        type: Object,
        default: null,
    },
    prescribedMedications: {
        type: Object,
        default: () => ({}),
    },
    appointments: {
        type: Array,
        default: () => [],
    },
});

const date = ref(props.selectedDate);

watch(() => props.selectedDate, (selectedDate) => {
    date.value = selectedDate;
});

const columns = [
    { key: 'activity', label: 'Activity' },
    { key: 'status', label: 'Status' },
    { key: 'details', label: 'Details' },
];

const tasks = [
    { key: 'morning_med', label: 'Morning medication' },
    { key: 'afternoon_med', label: 'Afternoon medication' },
    { key: 'night_med', label: 'Night medication' },
    { key: 'morning_meal', label: 'Morning meal' },
    { key: 'afternoon_meal', label: 'Afternoon meal' },
    { key: 'night_meal', label: 'Night meal' },
];

const rows = computed(() => {
    const activityRows = tasks.map((task) => ({
        id: task.key,
        activity: task.label,
        status: props.dailyActivity
            ? (props.dailyActivity[task.key] ? 'Completed' : 'Not completed')
            : 'Not recorded',
        details: props.prescribedMedications[task.key] ?? '',
    }));

    if (props.appointments.length === 0) {
        activityRows.push({
            id: 'doctor-appointment',
            activity: 'Doctor appointment',
            status: 'No appointment scheduled',
            details: '',
        });

        return activityRows;
    }

    return [
        ...activityRows,
        ...props.appointments.map((appointment) => ({
            id: `appointment-${appointment.id}`,
            activity: 'Doctor appointment',
            status: appointment.completed ? 'Completed' : 'Not completed',
            details: [appointment.doctor, appointment.time].filter(Boolean).join(' - '),
        })),
    ];
});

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
    <main class="patient-dashboard">
        <header class="patient-dashboard-header">
            <div class="patient-dashboard-identity">
                <h1>{{ patient.name }}</h1>
                <p>Patient ID: {{ patient.patient_id }}</p>
            </div>
            <label class="patient-dashboard-date" for="patient-date">
                <span>Select date</span>
                <input
                    id="patient-date"
                    v-model="date"
                    type="date"
                    @change="selectDate"
                />
            </label>
        </header>

        <section class="patient-dashboard-activities">
            <h2>Daily Activities and Doctor Appointments</h2>
            <DataTable :columns="columns" :rows="rows" />
        </section>
    </main>
</template>
