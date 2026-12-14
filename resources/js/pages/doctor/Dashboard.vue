<script setup>
import { computed, ref } from 'vue';
import { router } from '@inertiajs/vue3';

import IDataTable from '@/components/IDataTable.vue';
import AppLayout from '@/layouts/AppLayout.vue';

import '../../../css/layouts/dashboard.css';

defineOptions({
    layout: AppLayout,
});

const props = defineProps({
    appointments: {
        type: Array,
        default: () => [],
        today: {
            type: String,
            required: true,
        },
    },
});

const search = ref('');

const filteredAppointments = computed(() => {
    const term = search.value.trim().toLowerCase();

    const selectedDate = ref(props.today);

    const historicalAppointments = computed(() =>
        props.appointments.filter(appointment =>
            appointment.completed ||
            appointment.appointment_date < props.today
        ).reverse()
    );

    if (!term) {
        return historicalAppointments.value;
    }

    return historicalAppointments.value.filter((appointment) =>
        Object.values(appointment).some((value) =>
            String(value ?? '').toLowerCase().includes(term),
        ),
    );
});

const upcomingAppointments = computed(() =>
    props.appointments.filter(appointment =>
        !appointment.completed &&
        appointment.appointment_date >= props.today &&
        appointment.appointment_date >= (
            selectedDate.value || props.today
        )
    )
);

function openAppointment(appointment) {
    router.get(
        `/doctor/appointments/${
            encodeURIComponent(appointment.id)
        }`
    );
}

const historicalColumns = [
    { key: 'patient_name', label: 'Patient' },
    { key: 'time_date', label: 'Date and Time' },
    { key: 'comments', label: 'Comments' },
    { key: 'morning_med', label: 'Morning Medication' },
    { key: 'afternoon_med', label: 'Afternoon Medication' },
    { key: 'night_med', label: 'Night Medication' },
    { key: 'completed', label: 'Completed' },
];

const upcomingColumns = [
    { key: 'patient_name', label: 'Patient' },
    { key: 'time_date', label: 'Date and Time' },
];
</script>

<template>
    <div>
        <h2>Historical Appointments</h2>

        <div class="table-wrapper">
            <input
                v-model="search"
                type="search"
                placeholder="Search appointments"
            />

            <IDataTable
                :columns="historicalColumns"
                :rows="filteredAppointments"
                @select-row="openAppointment"
            />
        </div>

        <h2>Upcoming Appointments</h2>

        <label for="appointment-date">
            Show appointments from:
        </label>

        <input
            id="appointment-date"
            type="date"
            v-model="selectedDate"
            :min="today"
        />

        <p>
            Upcoming appointments:
            {{ upcomingAppointments.length }}
        </p>

        <div class="table-wrapper">
            <IDataTable
                :columns="upcomingColumns"
                :rows="upcomingAppointments"
                @select-row="openAppointment"
            />
        </div>
    </div>
</template>