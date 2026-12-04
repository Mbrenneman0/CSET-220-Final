<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import Footer from '@/components/Footer.vue';
import { home } from '@/routes';

defineProps<{
    title?: string;
    description?: string;
}>();
</script>

<template>
    <div class="auth-page">
        <header>
            <h1><Link :href="home()">OldPeople.Com</Link></h1>
        </header>

        <main>
            <div class="auth-card">
                <slot />
            </div>
        </main>

        <Footer />
    </div>
</template>

<style scoped>
.auth-page {
    display: flex;
    min-height: 100vh;
    flex-direction: column;
    background: #e8eef2;
}

.auth-page header a {
    color: inherit;
    text-decoration: none;
}

.auth-page main {
    display: flex;
    flex: 1;
    align-items: center;
    justify-content: center;
    padding: 2rem 1rem;
}

.auth-card {
    width: min(100%, 30rem);
    padding: 2rem;
    border: 1px solid #cbdce6;
    border-radius: 1rem;
    background: #fff;
}

.auth-card :deep(h1) {
    margin: 0 0 1.5rem;
    color: #2c526b;
    text-align: center;
}

.auth-card :deep(form) {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.auth-card :deep(form > div:first-of-type) {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.auth-card :deep(form > div:first-of-type > div) {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.auth-card :deep(form > div:last-of-type) {
    text-align: center;
}

.auth-card :deep(label) {
    color: #2c526b;
    font-weight: 600;
}

.auth-card :deep(input) {
    width: 100%;
    min-height: 2.75rem;
    padding: 0.65rem 0.8rem;
    border: 1px solid #cbdce6;
    border-radius: 0.5rem;
}

.auth-card :deep(.relative) {
    position: relative;
}

.auth-card :deep(.relative > button[type='button']) {
    position: absolute;
    top: 0;
    right: 0;
    display: flex;
    width: 2.75rem;
    height: 2.75rem;
    align-items: center;
    justify-content: center;
    padding: 0;
    border: 0;
    background: transparent;
    cursor: pointer;
}

.auth-card :deep(button[type='submit']) {
    min-height: 2.75rem;
    border: 0;
    border-radius: 0.5rem;
    color: #fff;
    background: #2c526b;
    font: inherit;
    font-weight: 700;
    cursor: pointer;
}

.auth-card :deep(a) {
    color: #2c526b;
    font-weight: 600;
}

@media (max-width: 520px) {
    .auth-card {
        padding: 1.5rem;
    }
}
</style>
