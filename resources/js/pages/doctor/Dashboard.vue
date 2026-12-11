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
    },
});

const search = ref('');

const filteredAppointments = computed(() => {
    const term = search.value.trim().toLowerCase();

    if (!term) {
        return props.appointments;
    }

    return props.appointments.filter((appointment) =>
        Object.values(appointment).some((value) =>
            String(value ?? '').toLowerCase().includes(term),
        ),
    );
});

const upcomingAppointments = computed(() =>
    props.appointments.filter((appointment) => !appointment.completed),
);

function openAppointment(appointment) {
    router.get(
        `/doctor/appointments/${
            encodeURIComponent(appointment.id)
        }`
    );
}

const columns = [
    { key: 'patient_name', label: 'Patient' },
    { key: 'time_date', label: 'Date and Time' },
    { key: 'completed', label: 'Completed' },
];
</script>

<template>
    <div>
        <p>Upcoming appointments: {{ upcomingAppointments.length }}</p>
        <div class="table-wrapper">
            <IDataTable 
                :columns="columns"
                :rows="upcomingAppointments"
                @select-row="openAppointment" />
        </div>
    </div>

    <h2>All Appointments</h2>

    <div class="table-wrapper">
        <input
            id="search"
            v-model="search"
            type="search"
            name="search"
            placeholder="Search appointments"
        />

        <IDataTable
            :columns="columns"
            :rows="filteredAppointments"
        />
    </div>
</template>
