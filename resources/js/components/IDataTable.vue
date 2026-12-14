<script setup>
import '../../css/components/tables.css';
defineProps({
    columns: {
        type: Array,
        required: true
    },
    rows: {
        type: Array,
        required: true
    }
});

const emit = defineEmits(['select-row']);

function getValue(row, key) {
    return key.split('.').reduce(
        (value, property) => value?.[property],
        row
    );
}

function formatValue(row, column) {
    const value = getValue(row, column.key);

    if (
        typeof value === 'string' &&
        /^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}/.test(value)
    ) {
        return new Date(value).toLocaleString('en-US', {
            year: 'numeric',
            month: '2-digit',
            day: '2-digit',
            hour: 'numeric',
            minute: '2-digit',
            hour12: true
        });
    }

    return value;
}

</script>

<template>
    <div class="table-container">
        <table class="data-table">

            <!-- Table Headers -->
            <thead>
                <tr>
                    <th v-for="column in columns" :key="column.key">
                        {{ column.label }}
                    </th>
                </tr>
            </thead>

            <!-- Table Data -->
            <tbody>
                <tr v-for="(row, index) in rows" :key="row.id ?? row.patient_id ?? index">

                    <td v-for="column in columns" :key="column.key">

                        <!-- Make the patient name clickable -->
                        <button
                            v-if="column.key === 'name' || column.key === 'patient_name'"
                            type="button"
                            class="patient-link"
                            @click="emit('select-row', row)"
                        >
                            {{ formatValue(row, column) }}
                        </button>

                        <slot
                            v-else
                            :name="`cell-${column.key}`"
                            :row="row"
                            :value="formatValue(row, column)"
                        >
                            <span>{{ formatValue(row, column) }}</span>
                        </slot>

                    </td>
                </tr>
                <tr v-if="rows.length === 0">
                    <td :colspan="columns.length">
                        No records found.
                    </td>
                </tr>
            </tbody>

        </table>
    </div>
</template>
