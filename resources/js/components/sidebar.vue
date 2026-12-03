<script setup lang="ts">
import { usePage } from '@inertiajs/vue3';

const page = usePage();
</script>

<template>
    <aside>
        <h2>Navigation</h2>

        <nav>
            <a href="/dashboard">Dashboard</a>
            <a href="/admin/patients">Patients</a>
            <a href="#">Employees</a>
            <a href="#">Care Groups</a>
            <a href="#">Schedules</a>
            <a href="#">Payments</a>
            <a href="#">Reports</a>

            <form v-if="page.props.auth.user" action="/logout" method="POST">
                
                <button type="submit" variant="destructive">Logout</button>
            </form>
        </nav>
    </aside>
</template>