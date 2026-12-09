<script setup>
import { reactive } from 'vue';

import '../../../css/layouts/dashboard.css';

defineProps({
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

const emit = defineEmits(['create-roster']);

const form = reactive({
    date: '',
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
    emit('create-roster', { ...form });
}
</script>

<template>
    <div>
        <form class="table-wrapper" @submit.prevent="submitRoster">
            <label for="roster-date">Date</label>
            <input id="roster-date" v-model="form.date" type="date" required />

            <label for="roster-supervisor">Supervisor</label>
            <select id="roster-supervisor" v-model="form.supervisor_id" required>
                <option value="" disabled>Select a supervisor</option>
                <option v-for="person in supervisors" :key="person.id" :value="person.id">
                    {{ person.name }}
                </option>
            </select>

            <label for="roster-doctor">Doctor</label>
            <select id="roster-doctor" v-model="form.doctor_id" required>
                <option value="" disabled>Select a doctor</option>
                <option v-for="person in doctors" :key="person.id" :value="person.id">
                    {{ person.name }}
                </option>
            </select>

            <template v-for="slot in caregiverSlots" :key="slot.key">
                <label :for="slot.key">{{ slot.label }}</label>
                <select :id="slot.key" v-model="form[slot.key]">
                    <option value="">No caregiver assigned</option>
                    <option v-for="person in caregivers" :key="person.id" :value="person.id">
                        {{ person.name }}
                    </option>
                </select>
            </template>

            <button type="submit">Create Roster</button>
        </form>
    </div>
</template>
