<script setup>
import { computed, ref } from 'vue';

import DataTable from '@/components/DataTable.vue';

import '../../../css/layouts/dashboard.css';

const props = defineProps({
    roles: {
        type: Array,
        default: () => [],
    },
});

const emit = defineEmits(['create-role']);

const search = ref('');
const roleName = ref('');

const columns = [
    { key: 'role_id', label: 'Role ID' },
    { key: 'role_name', label: 'Role Name' },
];

const filteredRoles = computed(() => {
    const term = search.value.trim().toLowerCase();

    if (!term) {
        return props.roles;
    }

    return props.roles.filter((role) =>
        Object.values(role).some((value) =>
            String(value ?? '').toLowerCase().includes(term),
        ),
    );
});

function submitRole() {
    emit('create-role', { role_name: roleName.value.trim() });
}
</script>

<template>
    <div>
        <form class="table-wrapper" @submit.prevent="submitRole">
            <label for="role-name">New role</label>
            <input
                id="role-name"
                v-model="roleName"
                type="text"
                name="role_name"
                required
            />
            <button type="submit">Add Role</button>
        </form>

        <div class="table-wrapper">
            <input
                id="search"
                v-model="search"
                type="search"
                name="search"
                placeholder="Search roles"
            />
            <DataTable :columns="columns" :rows="filteredRoles" />
        </div>
    </div>
</template>
