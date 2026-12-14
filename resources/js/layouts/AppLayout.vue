<script setup>
    import Header from '../components/Header.vue';
    import Sidebar from '../components/Sidebar.vue';
    import Footer from '../components/Footer.vue';

    import { Toaster } from 'vue-sonner';
    import 'vue-sonner/style.css';

    import QVC from '../components/QVC.vue';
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

        <QVC />
    </div>

    
</template>