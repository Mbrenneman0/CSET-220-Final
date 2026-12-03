<script setup>
    import { Link } from '@inertiajs/vue3';
</script>

<template>
    <aside>
        <h2>Navigation</h2>

        <nav>
<<<<<<< HEAD
            <Link href="/dashboard">Dashboard</Link>
            <Link href="/admin/patients">Patients</Link>
            <Link href="/admin/employees">Employees</Link>
            <Link href="#">Care Groups</Link>
            <Link href="/admin/roster">Schedules</Link>
            <Link href="/admin/payments">Payments</Link>
            <Link href="/admin/reports">Reports</Link>

            <form action="/logout" method="POST">

                <button type="submit" varient="destructive">Logout</button>
=======
            <a href="/dashboard">Dashboard</a>
            <a href="/admin/patients">Patients</a>
            <a href="#">Employees</a>
            <a href="#">Care Groups</a>
            <a href="#">Schedules</a>
            <a href="#">Payments</a>
            <a href="#">Reports</a>

            <form action="/logout" method="POST">
                
                <button type="submit" variant="destructive">Logout</button>
>>>>>>> e28b4b4f9991e62b11df59bdfbb2b3eca0e14087
            </form>
        </nav>
    </aside>
</template>