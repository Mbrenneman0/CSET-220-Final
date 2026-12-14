<script setup>
import { useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

import { CreateUserRole } from '@/actions/App/Http/Controllers/AdminController';
import DataTable from '@/components/DataTable.vue';

import '../../../css/layouts/dashboard.css';

const props = defineProps({
    roles: {
        type: Array,
        default: () => [],
    },
});

const search = ref('');
const form = useForm({
    role_name: '',
    role_level: null,
});

const columns = [
    { key: 'role_id', label: 'Role ID' },
    { key: 'role_name', label: 'Role Name' },
    { key: 'role_level', label: 'Role Level' },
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
    form.role_name = form.role_name.trim();
    form.post(CreateUserRole.url(), {
        onSuccess: () => form.reset(),
    });
}
</script>

<template>
    <div>
        <form class="table-wrapper" @submit.prevent="submitRole">
            <label for="role-name">New role</label>
            <input
                id="role-name"
                v-model="form.role_name"
                type="text"
                name="role_name"
                required
            />
            <div v-if="form.errors.role_name">{{ form.errors.role_name }}</div>
            <label for="role-level">Role Level</label>
            <input
                id="role-level"
                v-model.number="form.role_level"
                type="number"
                name="role_level"
                min="0"
                max="65535"
                required
            />
            <div v-if="form.errors.role_level">{{ form.errors.role_level }}</div>
            <button type="submit" :disabled="form.processing">Add Role</button>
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
