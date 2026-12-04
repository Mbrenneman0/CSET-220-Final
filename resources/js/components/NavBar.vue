<script setup>
import '../../css/components/nav_bar.css'

defineProps({
    activeButton: {
        type: String,
        default: 'cases'
    }
});

const emit = defineEmits(['change']);
</script>

<template>
    <div class="navBar">

        <button
            type="button"
            :class="{ active: activeButton === 'cases' }"
            @click="emit('change', 'cases')"
        >
            Active Cases
        </button>

        <button
            type="button"
            :class="{ active: activeButton === 'applicants' }"
            @click="emit('change', 'applicants')"
        >
            Applicants
        </button>

        <button
            type="button"
            :class="{ active: activeButton === 'notes' }"
            @click="emit('change', 'notes')"
        >
            Client Notes
        </button>

    </div>
</template>