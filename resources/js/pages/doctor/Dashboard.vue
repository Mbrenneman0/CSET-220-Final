<script setup>
import { computed } from 'vue';

import DataTable from '@/components/DataTable.vue';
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

const upcomingAppointments = computed(() =>
    props.appointments.filter((appointment) => !appointment.completed),
);

const columns = [
    { key: 'patient', label: 'Patient' },
    { key: 'time_date', label: 'Date and Time' },
    { key: 'completed', label: 'Completed' },
];
</script>

<template>
    <div>
        <p>Upcoming appointments: {{ upcomingAppointments.length }}</p>
        <div class="table-wrapper">
            <DataTable :columns="columns" :rows="upcomingAppointments" />
        </div>
    </div>
</template>
