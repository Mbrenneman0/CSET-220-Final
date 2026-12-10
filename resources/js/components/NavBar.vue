<script setup>
import '../../css/components/nav_bar.css'

defineProps({
    activeButton: {
        type: String,
        default: '1'
    }
});

const emit = defineEmits(['change']);
const careGroups = [
    { id: '1', label: 'Care Group 1' },
    { id: '2', label: 'Care Group 2' },
    { id: '3', label: 'Care Group 3' },
    { id: '4', label: 'Care Group 4' },
];
</script>

<template>
    <nav class="navBar" aria-label="Care groups">
        <button
            v-for="group in careGroups"
            :key="group.id"
            type="button"
            :class="{ active: activeButton === group.id }"
            :aria-pressed="activeButton === group.id"
            @click="emit('change', group.id)"
        >
            {{ group.label }}
        </button>
    </nav>
</template>
