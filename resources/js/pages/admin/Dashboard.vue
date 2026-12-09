<script setup>
    import { ref, computed } from 'vue';

    import DataTable from '@/components/DataTable.vue';
    import AppLayout from '@/layouts/AppLayout.vue';

    import '../../../css/layouts/dashboard.css'

    defineOptions({
        layout: AppLayout
    });

</script>

<template>
    <div class="table-wrapper">
        <!-- <input type="search" name="search" id="search" placeholder="Search &#128269;"></input>

        <DataTable 
            :columns="currentColumns"
            :rows="currentRows"
        /> -->
    </div>

</template>
