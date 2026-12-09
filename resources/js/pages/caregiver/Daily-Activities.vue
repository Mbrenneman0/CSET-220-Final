<script setup>
import { computed } from 'vue';

import '../../../css/pages/patient-info.css';

const props = defineProps({
    patient: {
        type: Object,
        required: true,
    },
    activities: {
        type: Array,
        default: () => [],
    },
});

const emit = defineEmits(['close']);

const tasks = [
    { key: 'morning_med', label: 'Morning medication' },
    { key: 'afternoon_med', label: 'Afternoon medication' },
    { key: 'night_med', label: 'Night medication' },
    { key: 'morning_meal', label: 'Morning meal' },
    { key: 'afternoon_meal', label: 'Afternoon meal' },
    { key: 'night_meal', label: 'Night meal' },
];

const dailyActivity = computed(() => props.activities[0] ?? null);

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
                {{ dailyActivity?.date ? `For ${dailyActivity.date}` : 'For today' }}
            </p>

            <ul class="daily-activities-list">
                <li v-for="activity in activityStatuses" :key="activity.key">
                    <span>{{ activity.label }}</span>
                    <span
                        class="daily-activities-status"
                        :class="{ 'is-complete': activity.completed }"
                    >
                        {{ activity.status }}
                    </span>
                </li>
            </ul>
        </section>
    </div>
</template>

<style scoped>
.daily-activities-patient {
    margin: -0.75rem 0 0.25rem;
    color: #456173;
    font-weight: 600;
}

.daily-activities-date {
    margin: 0;
    color: #607786;
}

.daily-activities-list {
    display: grid;
    gap: 0;
    margin: 1rem 0 0;
    padding: 0;
    list-style: none;
}

.daily-activities-list li {
    display: flex;
    justify-content: space-between;
    gap: 1rem;
    padding: 0.85rem 0;
    border-bottom: 1px solid #e8eeec;
}

.daily-activities-list li:last-child {
    border-bottom: 0;
}

.daily-activities-status {
    color: #8a5a18;
    font-weight: 600;
    text-align: right;
}

.daily-activities-status.is-complete {
    color: #1d5e4d;
}

@media (max-width: 480px) {
    .daily-activities-list li {
        align-items: flex-start;
        flex-direction: column;
        gap: 0.25rem;
    }

    .daily-activities-status {
        text-align: left;
    }
}
</style>