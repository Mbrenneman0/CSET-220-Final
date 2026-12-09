<script setup>
import { computed, ref } from 'vue';

import DataTable from '@/components/DataTable.vue';

import '../../../css/layouts/dashboard.css';

const props = defineProps({
    payments: {
        type: Array,
        default: () => [],
    },
});

const search = ref('');

const columns = [
    { key: 'payment_id', label: 'Payment ID' },
    { key: 'patient', label: 'Patient' },
    { key: 'payment_amount', label: 'Amount' },
    { key: 'date', label: 'Date' },
];

const filteredPayments = computed(() => {
    const term = search.value.trim().toLowerCase();

    if (!term) {
        return props.payments;
    }

    return props.payments.filter((payment) =>
        Object.values(payment).some((value) =>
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
                placeholder="Search payments"
            />
            <DataTable :columns="columns" :rows="filteredPayments" />
        </div>
    </div>
</template>
