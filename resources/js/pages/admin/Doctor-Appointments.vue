<script setup>
import { computed, ref } from 'vue';

import DataTable from '@/components/DataTable.vue';

import '../../../css/layouts/dashboard.css';

const props = defineProps({
    appointments: {
        type: Array,
        default: () => [],
    },
});

const search = ref('');

const columns = [
    { key: 'patient', label: 'Patient' },
    { key: 'doctor', label: 'Doctor' },
    { key: 'time_date', label: 'Date and Time' },
    { key: 'completed', label: 'Completed' },
];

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
</script>

<template>
    <div>
        <div class="table-wrapper">
            <input
                id="search"
                v-model="search"
                type="search"
                name="search"
                placeholder="Search appointments"
            />
            <DataTable :columns="columns" :rows="filteredAppointments" />
        </div>
    </div>
</template>
