<script setup>
    import AdminDash from '../pages/admin/dashboard.vue';
    import SupervisorDash from '../pages/supervisor/dashboard.vue';
    import DoctorDash from '../pages/doctor/dashboard.vue';
    import PatientDash from '../pages/patient/dashboard.vue';
    import FamilyDash from '../pages/family/dashboard.vue';
    import CaregiverDash from '../pages/caregiver/dashboard.vue';

    import { usePage } from '@inertiajs/vue3';

    const page = usePage();

    const role = page.props.auth.user.role.role_name;
</script>

<template>
    <AdminDash v-if="role === 'admin'" />

    <SupervisorDash v-else-if="role === 'supervisor'" />

    <DoctorDash v-else-if="role === 'doctor'" />

    <PatientDash v-else-if="role === 'patient'" />

    <FamilyDash v-else-if="role === 'family_member'" />

    <CaregiverDash v-else-if="role === 'caregiver'" />

    <div v-else>
        No dashboard available for this role.
    </div>
</template>