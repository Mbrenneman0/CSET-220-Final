<script setup>
import { router, useForm } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';

import DashboardController from '@/actions/App/Http/Controllers/DashboardController';
import FamilyMemberController from '@/actions/App/Http/Controllers/FamilyMemberController';
import DataTable from '@/components/DataTable.vue';
import AppLayout from '@/layouts/AppLayout.vue';

import '../../../css/pages/patient-dashboard.css';

defineOptions({
    layout: AppLayout,
});

const props = defineProps({
    patient: {
        type: Object,
        default: null,
    },
    selectedDate: {
        type: String,
        required: true,
    },
    dailyActivity: {
        type: Object,
        default: null,
    },
    appointments: {
        type: Array,
        default: () => [],
    },
});

const form = useForm({
    patient_id: '',
    family_code: '',
    date: props.selectedDate,
});

function lookupPatient() {
    form.post(FamilyMemberController.LookupPatient.url(), {
        onSuccess: () => form.reset('family_code'),
    });
}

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
        details: '',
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
        <form class="patient-lookup-form" @submit.prevent="lookupPatient">
            <label>
                Patient ID
                <input v-model.number="form.patient_id" type="number" required />
            </label>
            <p v-if="form.errors.patient_id">{{ form.errors.patient_id }}</p>

            <label>
                Family code
                <input v-model="form.family_code" type="password" required />
            </label>
            <p v-if="form.errors.family_code">{{ form.errors.family_code }}</p>

            <label>
                Date
                <input v-model="form.date" type="date" required />
            </label>
            <p v-if="form.errors.date">{{ form.errors.date }}</p>

            <button type="submit" :disabled="form.processing">
                {{ form.processing ? 'Searching...' : 'Search' }}
            </button>
        </form>

        <template v-if="patient">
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
        </template>
    </main>
</template>


