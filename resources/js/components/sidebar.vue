<template>
    <aside>
        <h2>Navigation</h2>

        <nav>
            <a href="#">Dashboard</a>
            <a href="#">Patients</a>
            <a href="#">Employees</a>
            <a href="#">Care Groups</a>
            <a href="#">Schedules</a>
            <a href="#">Payments</a>
            <a href="#">Reports</a>

            <form action="/logout" method="POST">
                
                <button type="submit" variant="destructive">Logout</button>
            </form>
        </nav>
    </aside>
</template>