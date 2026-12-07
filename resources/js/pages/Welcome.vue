<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { dashboard } from '@/routes';
import { login, register } from '@/routes/auth';

import '../../css/pages/welcome.css';
</script>

<template>
    <Head title="Welcome" />

    <main class="welcome">
        <section class="welcome-card">
            <div class="brand-mark" aria-hidden="true">+</div>
            <h1>Welcome</h1>
            <p>Sign in or create an account to continue.</p>

            <nav aria-label="Entry links">
                <Link
                    v-if="$page.props.auth?.user"
                    class="entry-link primary-link"
                    :href="dashboard()"
                >
                    Go to dashboard
                </Link>
                <template v-else>
                    <Link class="entry-link secondary-link" :href="login()">
                        Log in
                    </Link>
                    <Link class="entry-link primary-link" :href="register()">
                        Register
                    </Link>
                </template>
            </nav>
        </section>
    </main>
</template>
