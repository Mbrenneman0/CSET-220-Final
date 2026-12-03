<script setup>
    import Header from '../components/header.vue';
    import Sidebar from '../components/sidebar.vue';
    import Footer from '../components/footer.vue';

    import { Toaster } from 'vue-sonner';
    import 'vue-sonner/style.css';
</script>

<template>
    <div class="app-layout">

        <Header />

        <div class="main-layout">

            <Sidebar />

            <main>
                <slot></slot>
            </main>

        </div>

        <Footer />

        <Toaster 
            position="bottom-left"
            rich-colors
            close-button
            :duration="10000"
        />
    </div>

    
</template>