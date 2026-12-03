<script setup>
    import AdminDash from '../pages/admin/dashboard.vue';
    import SupervisorDash from '../pages/supervisor/dashboard.vue';
    import DoctorDash from '../pages/doctor/dashboard.vue';
    import PatientDash from '../pages/patient/dashboard.vue';
    import FamilyDash from '../pages/family/dashboard.vue';
    import CaregiverDash from '../pages/caregiver/dashboard.vue';

    const role = 'admin'
</script>

<template>
    <AdminDash v-if="role === 'admin'" />
    <SupervisorDash v-else-if="role === 'supervisor'" />
    <DoctorDash v-else-if="role === 'doctor'" />
    <PatientDash v-else-if="role === 'patient'" />
    <FamilyDash v-else-if="role === 'family'" />
    <CaregiverDash v-else-if="role === 'caregiver'" />
</template>