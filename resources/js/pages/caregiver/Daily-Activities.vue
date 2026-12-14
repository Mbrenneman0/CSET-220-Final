<script setup>
import { router } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import CaregiverController from '@/actions/App/Http/Controllers/CaregiverController';

import '../../../css/pages/daily-activities.css';

const props = defineProps({
    patient: {
        type: Object,
        required: true,
    },
    activities: {
        type: Array,
        default: () => [],
    },
    appointments: {
        type: Array,
        default: () => [],
    },
    reportDate: {
        type: String,
        default: null,
    },
    readOnly: {
        type: Boolean,
        default: false,
    },
});

const emit = defineEmits(['close']);
const savingActivity = ref(null);

const tasks = [
    { key: 'morning_med', label: 'Morning medication' },
    { key: 'afternoon_med', label: 'Afternoon medication' },
    { key: 'night_med', label: 'Night medication' },
    { key: 'morning_meal', label: 'Morning meal' },
    { key: 'afternoon_meal', label: 'Afternoon meal' },
    { key: 'night_meal', label: 'Night meal' },
];

const dailyActivity = computed(() => props.activities[0] ?? null);
const displayDate = computed(() =>
    props.reportDate ?? dailyActivity.value?.date ?? 'today',
);

const activityStatuses = computed(() =>
    tasks.map((task) => {
        const completed = dailyActivity.value?.[task.key] === true;

        return {
            ...task,
            status: dailyActivity.value
                ? (completed ? 'Completed' : 'Pending')
                : 'Not recorded',
            completed,
        };
    }),
);

function updateActivity(activity, completed) {
    if (props.readOnly || savingActivity.value !== null) {
        return;
    }

    savingActivity.value = activity;

    router.post(
        CaregiverController.MarkActivity.url({ patient: props.patient.patient_id }),
        { activity, completed },
        {
            preserveScroll: true,
            onFinish: () => {
                savingActivity.value = null;
            },
        },
    );
}
</script>

<template>
    <div class="patient-info-overlay" @click.self="emit('close')">
        <section
            class="patient-info-panel"
            role="dialog"
            aria-modal="true"
            aria-labelledby="daily-activities-title"
        >
            <button
                type="button"
                class="close-button"
                aria-label="Close daily activities"
                @click="emit('close')"
            >
                &times;
            </button>

            <h2 id="daily-activities-title">Daily Activities</h2>
            <p class="daily-activities-patient">{{ patient.name }}</p>
            <p class="daily-activities-date">
                For {{ displayDate }}
            </p>

            <ul class="daily-activities-list">
                <li v-for="activity in activityStatuses" :key="activity.key">
                    <span>{{ activity.label }}</span>
                    <div v-if="props.readOnly" class="daily-activities-control">
                        <span
                            class="daily-activities-status"
                            :class="{ 'is-complete': activity.completed }"
                        >
                            {{ activity.status }}
                        </span>
                    </div>
                    <label v-else class="daily-activities-control">
                        <input
                            type="checkbox"
                            :checked="activity.completed"
                            :disabled="savingActivity !== null"
                            @change="updateActivity(activity.key, $event.target.checked)"
                        />
                        <span
                            class="daily-activities-status"
                            :class="{ 'is-complete': activity.completed }"
                        >
                            {{ savingActivity === activity.key ? 'Saving...' : activity.status }}
                        </span>
                    </label>
                </li>
            </ul>

            <section v-if="props.reportDate !== null" class="daily-appointments">
                <h3>Doctor Appointments</h3>
                <ul class="daily-activities-list">
                    <li v-if="props.appointments.length === 0">
                        <span>Doctor appointment</span>
                        <span class="daily-activities-status">No appointment scheduled</span>
                    </li>
                    <li v-for="appointment in props.appointments" :key="appointment.id">
                        <span class="daily-appointment-details">
                            <strong v-if="appointment.doctor">{{ appointment.doctor }}</strong>
                            <span v-if="appointment.time">{{ appointment.time }}</span>
                        </span>
                        <span
                            class="daily-activities-status"
                            :class="{ 'is-complete': appointment.completed }"
                        >
                            {{ appointment.completed ? 'Completed' : 'Not completed' }}
                        </span>
                    </li>
                </ul>
            </section>
        </section>
    </div>
</template>