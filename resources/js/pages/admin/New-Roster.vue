<script setup>
import { useForm } from '@inertiajs/vue3';

import '../../../css/pages/patient-info.css';
import SupervisorController from '@/actions/App/Http/Controllers/SupervisorController';

const props = defineProps({
    defaultDate: {
        type: String,
        default: '',
    },
    supervisors: {
        type: Array,
        default: () => [],
    },
    doctors: {
        type: Array,
        default: () => [],
    },
    caregivers: {
        type: Array,
        default: () => [],
    },
});

const emit = defineEmits(['close']);

const form = useForm({
    date: props.defaultDate,
    supervisor_id: '',
    doctor_id: '',
    caregiver_1: '',
    caregiver_2: '',
    caregiver_3: '',
    caregiver_4: '',
});

const caregiverSlots = [
    { key: 'caregiver_1', label: 'Caregiver 1' },
    { key: 'caregiver_2', label: 'Caregiver 2' },
    { key: 'caregiver_3', label: 'Caregiver 3' },
    { key: 'caregiver_4', label: 'Caregiver 4' },
];

function submitRoster() {
    form.post(SupervisorController.CreateRoster.url(), {
        preserveScroll: true,
        onSuccess: () => emit('close'),
    });
}
</script>

<template>
    <div class="patient-info-overlay" @click.self="emit('close')">
        <section
            class="patient-info-panel roster-create-panel"
            role="dialog"
            aria-modal="true"
            aria-labelledby="create-roster-title"
        >
            <button
                type="button"
                class="close-button"
                aria-label="Close create roster dialog"
                @click="emit('close')"
            >
                &times;
            </button>

            <h2 id="create-roster-title">Create New Roster</h2>

            <form class="roster-form" @submit.prevent="submitRoster">
                <div class="roster-form-grid">
                    <div class="roster-field">
                        <label for="roster-date">Date</label>
                        <input
                            id="roster-date"
                            v-model="form.date"
                            type="date"
                            required
                            :aria-invalid="Boolean(form.errors.date)"
                        />
                        <p v-if="form.errors.date" class="roster-form-error" role="alert">
                            {{ form.errors.date }}
                        </p>
                    </div>

                    <div class="roster-field">
                        <label for="roster-supervisor">Supervisor</label>
                        <select
                            id="roster-supervisor"
                            v-model="form.supervisor_id"
                            required
                            :aria-invalid="Boolean(form.errors.supervisor_id)"
                        >
                            <option value="" disabled>Select a supervisor</option>
                            <option v-for="person in props.supervisors" :key="person.id" :value="person.id">
                                {{ person.name }}
                            </option>
                        </select>
                        <p v-if="form.errors.supervisor_id" class="roster-form-error" role="alert">
                            {{ form.errors.supervisor_id }}
                        </p>
                    </div>

                    <div class="roster-field">
                        <label for="roster-doctor">Doctor</label>
                        <select
                            id="roster-doctor"
                            v-model="form.doctor_id"
                            required
                            :aria-invalid="Boolean(form.errors.doctor_id)"
                        >
                            <option value="" disabled>Select a doctor</option>
                            <option v-for="person in props.doctors" :key="person.id" :value="person.id">
                                {{ person.name }}
                            </option>
                        </select>
                        <p v-if="form.errors.doctor_id" class="roster-form-error" role="alert">
                            {{ form.errors.doctor_id }}
                        </p>
                    </div>

                    <div v-for="slot in caregiverSlots" :key="slot.key" class="roster-field">
                        <label :for="slot.key">{{ slot.label }}</label>
                        <select
                            :id="slot.key"
                            v-model="form[slot.key]"
                            required
                            :aria-invalid="Boolean(form.errors[slot.key])"
                        >
                            <option value="" disabled>Select a caregiver</option>
                            <option v-for="person in props.caregivers" :key="person.id" :value="person.id">
                                {{ person.name }}
                            </option>
                        </select>
                        <p v-if="form.errors[slot.key]" class="roster-form-error" role="alert">
                            {{ form.errors[slot.key] }}
                        </p>
                    </div>
                </div>

                <div class="roster-form-actions">
                    <button type="button" class="roster-cancel-button" @click="emit('close')">
                        Cancel
                    </button>
                    <button type="submit" class="roster-submit-button" :disabled="form.processing">
                        {{ form.processing ? 'Creating...' : 'Create Roster' }}
                    </button>
                </div>
            </form>
        </section>
    </div>
</template>

<style scoped>
.roster-create-panel {
    width: min(100%, 48rem);
}

.roster-form-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 1rem;
}

.roster-field {
    display: grid;
    align-content: start;
    gap: 0.4rem;
}

.roster-field label {
    color: #456173;
    font-weight: 600;
}

.roster-field input,
.roster-field select {
    min-width: 0;
    min-height: 2.75rem;
    padding: 0.55rem 0.7rem;
    border: 1px solid #cbd5e1;
    border-radius: 0.5rem;
    color: #233b4d;
    background: #fff;
    font: inherit;
}

.roster-field input:focus-visible,
.roster-field select:focus-visible {
    outline: 2px solid #78a997;
    outline-offset: 2px;
}

.roster-form-error {
    margin: 0;
    color: #b42318;
    font-size: 0.875rem;
}

.roster-form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 0.75rem;
    margin-top: 1.5rem;
}

.roster-form-actions button {
    min-height: 2.75rem;
    padding: 0.6rem 1rem;
    border: 1px solid transparent;
    border-radius: 0.5rem;
    font: inherit;
    font-weight: 600;
    cursor: pointer;
}

.roster-cancel-button {
    color: #34495a;
    background: #f0f5f3;
}

.roster-submit-button {
    color: #fff;
    background: #1d5e4d;
}

.roster-submit-button:disabled {
    cursor: wait;
    opacity: 0.7;
}

@media (max-width: 560px) {
    .roster-form-grid {
        grid-template-columns: 1fr;
    }

    .roster-form-actions {
        flex-direction: column-reverse;
    }
}
</style>
