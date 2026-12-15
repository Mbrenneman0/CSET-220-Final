<script setup>
import { computed } from 'vue';
import { useForm } from '@inertiajs/vue3';

import { MakePayment } from '@/actions/App/Http/Controllers/AdminController';

import '../../../css/pages/patient-info.css';

const props = defineProps({
    patients: {
        type: Array,
        default: () => [],
    },
    defaultDate: {
        type: String,
        required: true,
    },
});

const emit = defineEmits(['close']);

const form = useForm({
    patient_id: '',
    payment_amount: '',
    date: props.defaultDate,
});

const selectedPatient = computed(() =>
    props.patients.find((patient) => String(patient.id) === String(form.patient_id)) ?? null,
);

const outstandingBalance = computed(() => {
    if (!selectedPatient.value) {
        return '';
    }

    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD',
    }).format(Number(selectedPatient.value.outstanding_balance));
});

function submitPayment() {
    form.post(MakePayment.url(), {
        preserveScroll: true,
        onSuccess: () => emit('close'),
    });
}
</script>

<template>
    <div class="patient-info-overlay" @click.self="emit('close')">
        <section
            class="patient-info-panel payment-create-panel"
            role="dialog"
            aria-modal="true"
            aria-labelledby="create-payment-title"
        >
            <button
                type="button"
                class="close-button"
                aria-label="Close create payment dialog"
                @click="emit('close')"
            >
                &times;
            </button>

            <h2 id="create-payment-title">Create New Payment</h2>

            <form class="payment-form" @submit.prevent="submitPayment">
                <div class="payment-field">
                    <label for="payment-patient">Patient</label>
                    <select
                        id="payment-patient"
                        v-model="form.patient_id"
                        required
                        :aria-invalid="Boolean(form.errors.patient_id)"
                    >
                        <option value="" disabled>Select a patient</option>
                        <option v-for="patient in props.patients" :key="patient.id" :value="patient.id">
                            {{ patient.name }}
                        </option>
                    </select>
                    <p v-if="form.errors.patient_id" class="payment-form-error" role="alert">
                        {{ form.errors.patient_id }}
                    </p>
                </div>

                <div class="payment-field">
                    <label for="patient-balance">Amount owed</label>
                    <input
                        id="patient-balance"
                        type="text"
                        :value="outstandingBalance"
                        placeholder="Select a patient to see the balance"
                        readonly
                    />
                </div>

                <div class="payment-field">
                    <label for="payment-amount">Amount</label>
                    <input
                        id="payment-amount"
                        v-model="form.payment_amount"
                        type="number"
                        min="0.01"
                        max="999999.99"
                        step="0.01"
                        required
                        :aria-invalid="Boolean(form.errors.payment_amount)"
                    />
                    <p v-if="form.errors.payment_amount" class="payment-form-error" role="alert">
                        {{ form.errors.payment_amount }}
                    </p>
                </div>

                <div class="payment-field">
                    <label for="payment-date">Date</label>
                    <input
                        id="payment-date"
                        v-model="form.date"
                        type="date"
                        required
                        :aria-invalid="Boolean(form.errors.date)"
                    />
                    <p v-if="form.errors.date" class="payment-form-error" role="alert">
                        {{ form.errors.date }}
                    </p>
                </div>

                <div class="payment-form-actions">
                    <button type="button" class="payment-cancel-button" @click="emit('close')">
                        Cancel
                    </button>
                    <button
                        type="submit"
                        class="payment-submit-button"
                        :disabled="form.processing || props.patients.length === 0"
                    >
                        {{ form.processing ? 'Saving...' : 'Create Payment' }}
                    </button>
                </div>
                <p v-if="props.patients.length === 0" class="payment-form-error" role="alert">
                    Add a patient before creating a payment.
                </p>
            </form>
        </section>
    </div>
</template>

<style scoped>
.payment-create-panel {
    width: min(100%, 38rem);
}

.payment-form {
    display: grid;
    gap: 1rem;
}

.payment-field {
    display: grid;
    align-content: start;
    gap: 0.4rem;
}

.payment-field label {
    color: #456173;
    font-weight: 600;
}

.payment-field input,
.payment-field select {
    min-width: 0;
    min-height: 2.75rem;
    padding: 0.55rem 0.7rem;
    border: 1px solid #cbd5e1;
    border-radius: 0.5rem;
    color: #233b4d;
    background: #fff;
    font: inherit;
}

.payment-field input:focus-visible,
.payment-field select:focus-visible {
    outline: 2px solid #78a997;
    outline-offset: 2px;
}

.payment-form-error {
    margin: 0;
    color: #b42318;
    font-size: 0.875rem;
}

.payment-form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 0.75rem;
    margin-top: 0.5rem;
}

.payment-form-actions button {
    min-height: 2.75rem;
    padding: 0.6rem 1rem;
    border: 1px solid transparent;
    border-radius: 0.5rem;
    font: inherit;
    font-weight: 600;
    cursor: pointer;
}

.payment-cancel-button {
    color: #34495a;
    background: #f0f5f3;
}

.payment-submit-button {
    color: #fff;
    background: #1d5e4d;
}

.payment-submit-button:disabled {
    cursor: wait;
    opacity: 0.7;
}

@media (max-width: 560px) {
    .payment-form-actions {
        flex-direction: column-reverse;
    }
}
</style>
