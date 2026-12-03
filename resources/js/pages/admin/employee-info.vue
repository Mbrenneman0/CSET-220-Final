<script setup>
import { ref } from 'vue';

const props = defineProps({
    employee: {
        type: Object,
        required: true,
    },
});

const emit = defineEmits(['close', 'save-salary']);

const isEditingSalary = ref(false);
const salary = ref(props.employee.salary ?? '');

function editSalary() {
    salary.value = props.employee.salary ?? '';
    isEditingSalary.value = true;
}

function cancelSalaryEdit() {
    salary.value = props.employee.salary ?? '';
    isEditingSalary.value = false;
}

function saveSalary() {
    emit('save-salary', {
        employee: props.employee,
        salary: Number(salary.value),
    });
    isEditingSalary.value = false;
}
</script>

<template>
    <div class="patient-overlay" @click.self="emit('close')">
        <section class="patient-panel" aria-labelledby="employee-name">
            <button
                type="button"
                class="close-button"
                aria-label="Close employee details"
                @click="emit('close')"
            >
                &times;
            </button>

            <h2 id="employee-name">{{ employee.name }}</h2>

            <div class="patient-details">
                <p><strong>Employee ID:</strong> {{ employee.employee_id ?? employee.id }}</p>
                <p><strong>Email:</strong> {{ employee.email }}</p>
                <p><strong>Phone:</strong> {{ employee.phone }}</p>
                <p><strong>Role:</strong> {{ employee.role }}</p>

                <div>
                    <strong>Salary:</strong>
                    <span v-if="!isEditingSalary"> {{ employee.salary }}</span>

                    <form v-else @submit.prevent="saveSalary">
                        <label for="employee-salary">Salary</label>
                        <input
                            id="employee-salary"
                            v-model="salary"
                            type="number"
                            min="0"
                            step="0.01"
                            required
                        />
                        <button type="submit">Save Salary</button>
                        <button type="button" @click="cancelSalaryEdit">Cancel</button>
                    </form>

                    <button
                        v-if="!isEditingSalary"
                        type="button"
                        @click="editSalary"
                    >
                        Change Salary
                    </button>
                </div>
            </div>
        </section>
    </div>
</template>
