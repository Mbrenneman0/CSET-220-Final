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
                <tr v-for="(row, index) in rows" :key="row.patient_id ?? row.id ?? index">

                    <td v-for="column in columns" :key="column.key">

                        <!-- Make the patient name clickable -->
                        <button
                            v-if="column.key === 'name'"
                            class="patient-link"
                            @click="$emit('select-row', row)"
                        >
                            {{ row[column.key] }}
                        </button>

                        <!-- Display all other columns normally -->
                        <span v-else>
                            {{ row[column.key] }}
                        </span>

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
