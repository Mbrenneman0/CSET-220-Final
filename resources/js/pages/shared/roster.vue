<script setup>
import { router } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';

import DataTable from '@/components/DataTable.vue';
import NewRoster from '@/pages/admin/New-Roster.vue';

import '../../../css/layouts/dashboard.css';

const props = defineProps({
    rosters: {
        type: Array,
        default: () => [],
    },
    hasMore: {
        type: Boolean,
        default: false,
    },
    canCreateRoster: {
        type: Boolean,
        default: false,
    },
    showCreateRoster: {
        type: Boolean,
        default: false,
    },
    defaultRosterDate: {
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

const search = ref('');
const loading = ref(false);
const loadedRosters = ref([...props.rosters]);
const hasMore = ref(props.hasMore);
const createRosterOpen = ref(props.showCreateRoster);

const columns = [
    { key: 'date', label: 'Date' },
    { key: 'supervisor', label: 'Supervisor' },
    { key: 'doctor', label: 'Doctor' },
    { key: 'caregiver_1', label: 'Caregiver 1' },
    { key: 'caregiver_2', label: 'Caregiver 2' },
    { key: 'caregiver_3', label: 'Caregiver 3' },
    { key: 'caregiver_4', label: 'Caregiver 4' },
];

const filteredRosters = computed(() => {
    const term = search.value.trim().toLowerCase();

    if (!term) {
        return loadedRosters.value;
    }

    return loadedRosters.value.filter((roster) =>
        Object.values(roster).some((value) =>
            String(value ?? '').toLowerCase().includes(term),
        ),
    );
});

watch(() => props.rosters, (rosters) => {
    if (loading.value) {
        loadedRosters.value.push(...rosters);
    } else {
        loadedRosters.value = [...rosters];
    }
});

watch(() => props.hasMore, (value) => {
    hasMore.value = value;
});

function loadMore() {
    loading.value = true;

    router.get(
        window.location.pathname,
        { offset: loadedRosters.value.length },
        {
            preserveState: true,
            preserveScroll: true,
            onFinish: () => {
                loading.value = false;
            },
        },
    );
}
</script>

<template>
    <div>
        <div class="table-wrapper">
            <div id="roster-opts">
                <button
                    v-if="props.canCreateRoster"
                    id="create"
                    type="button"
                    aria-label="Create roster"
                    title="Create roster"
                    @click="createRosterOpen = true"
                >
                    &#128203;
                </button>
                <input
                    id="search"
                    v-model="search"
                    type="search"
                    name="search"
                    placeholder="Search rosters"
                />
            </div>
            <DataTable :columns="columns" :rows="filteredRosters" />
            <button v-if="hasMore" type="button" :disabled="loading" @click="loadMore">
                {{ loading ? 'Loading...' : 'Load More' }}
            </button>
        </div>
        <NewRoster
            v-if="createRosterOpen"
            :default-date="props.defaultRosterDate"
            :supervisors="props.supervisors"
            :doctors="props.doctors"
            :caregivers="props.caregivers"
            @close="createRosterOpen = false"
        />
    </div>
</template>
