<script setup>
import { reactive } from 'vue';

import '../../../css/layouts/dashboard.css';

const props = defineProps({
    medications: {
        type: Array,
        default: () => [],
    },
    currentMeds: {
        type: Object,
        default: () => ({}),
    },
    saving: Boolean,
});

const emit = defineEmits(['create-prescription']);

const form = reactive({
    morning_med: props.currentMeds?.morning_med ?? null,
    afternoon_med: props.currentMeds?.afternoon_med ?? null,
    night_med: props.currentMeds?.night_med ?? null,
    comments: '',
});

const medicationTimes = [
    { key: 'morning_med', label: 'Morning medication' },
    { key: 'afternoon_med', label: 'Afternoon medication' },
    { key: 'night_med', label: 'Night medication' },
];

function submitPrescription() {
    emit('create-prescription', { ...form });
}
</script>

<template>
    <form class="table-wrapper" @submit.prevent="submitPrescription">

        <template v-for="time in medicationTimes" :key="time.key">

            <label :for="time.key">
                {{ time.label }}
            </label>

            <select :id="time.key" v-model="form[time.key]">
                <option :value="null">None</option>

                <option
                    v-for="medication in medications"
                    :key="medication.medication_id"
                    :value="medication.medication_id"
                >
                    {{ medication.medication_name }}
                </option>
            </select>

        </template>

        <label for="prescription-comments">Comments</label>

        <textarea
            id="prescription-comments"
            v-model="form.comments"
            maxlength="2048"
            required
        />

        <button type="submit" :disabled="saving">
            Create Prescription
        </button>

    </form>
</template>
