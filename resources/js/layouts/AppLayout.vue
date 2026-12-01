<script setup>
    import Header from '../components/header.vue';
    import Sidebar from '../components/sidebar.vue';
    import Footer from '../components/footer.vue';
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

    </div>
</template>