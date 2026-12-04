<script setup>
    import { ref, computed } from 'vue';

    import NavBar from '@/components/nav_bar.vue';
    import DataTable from '@/components/DataTable.vue';
    import AppLayout from '@/layouts/AppLayout.vue';

    import '../../../css/pages/admin_dash.css'

    defineOptions({
        layout: AppLayout
    });

    // Currently selected tab
    const activeTab = ref('cases');

    // Change active tab
    function changeTab(tab) {
        activeTab.value = tab;
    }

    const columns = {
    cases: [
        { key: 'name', label: 'Patient Name' },
        { key: 'health', label: 'Daily Activities' },
        { key: 'phone', label: 'Phone Number' },
        { key: 'dob', label: 'DOB' },
        { key: 'is_approved', label: 'Approved Date' }
    ],

    applicants: [
        { key: 'role', label: 'Account Type' },
        { key: 'name', label: 'Applicant Name' },
        { key: 'phone', label: 'Phone Number' },
        { key: 'email', label: 'Email' },
        { key: 'date', label: 'Application Date' }
    ],

    notes: [
        { key: 'name', label: 'Patient Name' },
        { key: 'contact', label: 'Emergency Contact' },
        { key: 'relation', label: 'Contact Relation' },
        { key: 'date', label: 'Date Added' }
    ]};
    
    const patients = [];
    const applicants = [];
    const notes = [];

    // Dynamically select columns
    const currentColumns = computed(() => columns[activeTab.value]);

    // Dynamically select table data
    const currentRows = computed(() => {
        switch (activeTab.value) {
            case 'cases':
                return patients;

            case 'applicants':
                return applicants;

            case 'notes':
                return notes;

            default:
                return [];
        }
    });
</script>

<template>
    <NavBar
        :active-button="activeTab"
        @change="changeTab"
    />

    <div class="table-wrapper">
        <input type="search" name="search" id="search" placeholder="Search &#128269;"></input>

        <DataTable 
            :columns="currentColumns"
            :rows="currentRows"
        />
    </div>

</template>
