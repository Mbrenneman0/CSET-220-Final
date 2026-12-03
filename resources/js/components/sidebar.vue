<script setup>
    import { Link } from '@inertiajs/vue3';
</script>

<template>
    <aside>
        <h2>Navigation</h2>

        <nav>
            <Link href="/dashboard">Dashboard</Link>
            <Link href="/admin/patients">Patients</Link>
            <Link href="/admin/employees">Employees</Link>
            <Link href="#">Care Groups</Link>
            <Link href="/admin/roster">Schedules</Link>
            <Link href="/admin/payments">Payments</Link>
            <Link href="/admin/reports">Reports</Link>

            <form action="/logout" method="POST">

                <button type="submit" varient="destructive">Logout</button>
            </form>
        </nav>
    </aside>
</template>