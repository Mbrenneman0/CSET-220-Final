<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import Footer from '@/components/Footer.vue';
import { dashboard, logout } from '@/routes';
import { login, register } from '@/routes/auth';

import '../../css/pages/welcome.css';
</script>

<template>
    <Head title="OldPeople.Com" />

    <div class="welcome-page">
        <header>
            <h1>OldPeople.Com</h1>
            <nav class="hOptions">
                <template v-if="$page.props.auth?.user">
                    <Link :href="dashboard()">Dashboard</Link>
                    <Link :href="logout()" method="post" as="button">
                        Log out
                    </Link>
                </template>
                <template v-else>
                    <Link :href="login()">Log in</Link>
                    <Link :href="register()" as="button"> Create account </Link>
                </template>
            </nav>
        </header>

        <main class="welcome-main">
            <section class="welcome-card">
                <h2>Care that probably won't help anyone...</h2>
                <p>
                    A place for patient data to definitely not get stolen and
                    sold to the highest bidder...and for patients to definitely
                    not be sold on the black market...
                </p>

                <div class="welcome-actions">
                    <Link
                        v-if="$page.props.auth?.user"
                        :href="dashboard()"
                        class="welcome-primary"
                    >
                        Go to dashboard
                    </Link>
                    <template v-else>
                        <Link :href="login()" class="welcome-primary">
                            Log in
                        </Link>
                        <Link :href="register()">Create account</Link>
                    </template>
                </div>
            </section>
        </main>

        <Footer />
    </div>
</template>

<style scoped>
.welcome-page {
    display: flex;
    min-height: 100vh;
    flex-direction: column;
    background: #e8eef2;
}

.welcome-page header a {
    color: inherit;
    text-decoration: none;
}

.welcome-main {
    display: grid;
    flex: 1;
    place-items: center;
    padding: 2rem 1rem;
}

.welcome-card {
    width: min(100%, 55rem);
    padding: clamp(2rem, 5vw, 4rem);
    border: 1px solid #cbdce6;
    border-radius: 1rem;
    background: #fff;
}

.welcome-card h2 {
    color: #2c526b;
    font-size: clamp(2rem, 5vw, 3.5rem);
}

.welcome-card p {
    margin-top: 1rem;
    color: #526473;
    line-height: 1.6;
}

.welcome-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 0.75rem;
    margin-top: 1.5rem;
}

.welcome-actions a {
    padding: 0.65rem 1rem;
    border: 1px solid #2c526b;
    border-radius: 0.5rem;
    color: #2c526b;
    font-weight: 700;
    text-decoration: none;
}

.welcome-actions .welcome-primary {
    color: #fff;
    background: #2c526b;
}
</style>
