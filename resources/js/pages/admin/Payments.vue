<script setup>
import { computed, ref } from 'vue';

import NewPayment from '@/pages/admin/New-Payment.vue';
import DataTable from '@/components/DataTable.vue';

import '../../../css/layouts/dashboard.css';

const props = defineProps({
    payments: {
        type: Array,
        default: () => [],
    },
    patients: {
        type: Array,
        default: () => [],
    },
    defaultPaymentDate: {
        type: String,
        required: true,
    },
});

const search = ref('');
const createPaymentOpen = ref(false);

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
            <div id="roster-opts">
                <button
                    id="create"
                    type="button"
                    aria-label="Create payment"
                    title="Create payment"
                    @click="createPaymentOpen = true"
                >
                    +
                </button>
                <input
                    id="search"
                    v-model="search"
                    type="search"
                    name="search"
                    placeholder="Search payments"
                />
            </div>
            <DataTable :columns="columns" :rows="filteredPayments" />
        </div>
        <NewPayment
            v-if="createPaymentOpen"
            :patients="props.patients"
            :default-date="props.defaultPaymentDate"
            @close="createPaymentOpen = false"
        />
    </div>
</template>
