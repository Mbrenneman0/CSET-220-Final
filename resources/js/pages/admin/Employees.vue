<script setup>
import { computed, ref } from 'vue';

import iDataTable from '@/components/IDataTable.vue';

import '../../../css/layouts/dashboard.css';
import '../../../css/pages/patient-info.css';

const props = defineProps({
    employees: {
        type: Array,
        default: () => [],
    },
});

const search = ref('');
const selectedEmployee = ref(null);

const columns = [
    { key: 'name', label: 'Employee Name' },
    { key: 'email', label: 'Email' },
    { key: 'phone', label: 'Phone Number' },
    { key: 'role', label: 'Role' },
];

const filteredEmployees = computed(() => {
    const term = search.value.trim().toLowerCase();

    if (!term) {
        return props.employees;
    }

    return props.employees.filter((employee) =>
        Object.values(employee).some((value) =>
            String(value ?? '').toLowerCase().includes(term),
        ),
    );
});

function openEmployee(employee) {
    selectedEmployee.value = employee;
}

function closeEmployee() {
    selectedEmployee.value = null;
}
</script>

<template>
    <div class="table-wrapper">
        <input
            id="search"
            v-model="search"
            type="search"
            name="search"
            placeholder="Search employees"
        />

        <iDataTable
            :columns="columns"
            :rows="filteredEmployees"
            @select-row="openEmployee"
        />
    </div>

    <div
        v-if="selectedEmployee"
        class="patient-info-overlay"
        @click.self="closeEmployee"
    >
        <section
            class="patient-info-panel"
            role="dialog"
            aria-modal="true"
            aria-labelledby="employee-details-title"
        >
            <button
                type="button"
                class="close-button"
                aria-label="Close employee details"
                @click="closeEmployee"
            >
                &times;
            </button>

            <h2 id="employee-details-title">Employee Details</h2>
            <div class="patient-info-details">
                <p><strong>Name:</strong> {{ selectedEmployee.name }}</p>
                <p><strong>Email:</strong> {{ selectedEmployee.email }}</p>
                <p><strong>Phone:</strong> {{ selectedEmployee.phone }}</p>
                <p><strong>Role:</strong> {{ selectedEmployee.role }}</p>
                <p><strong>Salary:</strong> {{ selectedEmployee.salary }}</p>
            </div>
        </section>
    </div>
</template>
