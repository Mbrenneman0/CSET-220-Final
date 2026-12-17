<script setup>
    import { Link, usePage } from '@inertiajs/vue3';
    import { roles as adminRoles } from '@/routes/admin';

    const page = usePage();

    const role = page.props.auth.user.role.role_name;
    const rolePrefix = role === 'family_member' ? 'family' : role;

    const patients = `/${rolePrefix}/patients`;
    const employees = `/${rolePrefix}/employees`;
    const roster = `/${rolePrefix}/roster`;
    const payments = `/${rolePrefix}/payments`;
    const reports = `/${rolePrefix}/reports`;
    const registrationApproval = `/${rolePrefix}/registration-approval`;
</script>

<template>
    <aside>
        <h2>Navigation</h2>

        <nav>
            <Link href="/dashboard">Dashboard</Link>
            <Link v-if="['admin', 'supervisor', 'doctor', 'caregiver'].includes(role)" :href="patients">Patients</Link>
            <Link v-if="['admin', 'supervisor'].includes(role)" :href="employees">Employees</Link>
            <Link :href="roster">Schedules</Link>
            <Link v-if="['admin'].includes(role)" :href="payments">Payments</Link>
            <Link v-if="['admin', 'supervisor'].includes(role)" :href="reports">Reports</Link>
            <Link v-if="['admin', 'supervisor'].includes(role)" :href="registrationApproval">Registration Approvals</Link>
            <Link v-if="['admin', 'supervisor'].includes(role)" href="/appointments/create">Create Appointment</Link>
            <Link v-if="role === 'admin'" :href="adminRoles.url()">Roles</Link>

            <form action="/logout" method="POST">

                <button type="submit" varient="destructive">Logout</button>
            </form>
        </nav>
    </aside>
</template>