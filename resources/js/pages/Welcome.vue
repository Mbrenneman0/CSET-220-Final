<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import Footer from '@/components/Footer.vue';
import { dashboard, logout } from '@/routes';
import { login, register } from '@/routes/auth';

import '../../css/layouts/welcome.css';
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
                <h2>Care that keeps everyone connected.</h2>
                <p>
                    A shared place for patients, families, caregivers, and
                    healthcare teams to stay informed and coordinate care.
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
