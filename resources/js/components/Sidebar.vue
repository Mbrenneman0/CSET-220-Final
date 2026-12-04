<script setup>
    import { Link } from '@inertiajs/vue3';

    import { usePage } from '@inertiajs/vue3';

    const page = usePage();

    const role = page.props.auth.user.role.role_name;

    const patients = role+'/patients';
    const employees = role+'/employees';
    const caregroup = role+'/patients';
    const roster = role+'/roster';
    const payments = role+'/payments';
    const reports = role+'/reports';
</script>

<template>
    <aside>
        <h2>Navigation</h2>

        <nav>
            <Link href="/dashboard">Dashboard</Link>
            <Link :href="patients">Patients</Link>
            <Link v-if="['admin', 'supervisor'].includes(role)" :href="employees">Employees</Link>
            <Link href="#">Care Groups</Link>
            <Link :href="roster">Schedules</Link>
            <Link v-if="['admin'].includes(role)" :href="payments">Payments</Link>
            <Link v-if="['admin', 'supervisor'].includes(role)" :href="reports">Reports</Link>

            <form action="/logout" method="POST">

                <button type="submit" varient="destructive">Logout</button>
            </form>
        </nav>
    </aside>
</template>