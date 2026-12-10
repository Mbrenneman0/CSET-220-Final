<script setup>
import { computed } from 'vue';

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

const upcomingAppointments = computed(() =>
    props.appointments.filter((appointment) => !appointment.completed),
);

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
            <IDataTable :columns="columns" :rows="upcomingAppointments" />
        </div>
    </div>
</template>
