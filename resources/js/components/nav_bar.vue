<script setup>
import { ref } from 'vue';

// Stores the currently active button
const activeButton = ref('cases');

// Changes the active button
function setActive(button) {
    activeButton.value = button;
}
</script>

<template>
    <div class="navBar">

        <button
            :class="{ active: activeButton === 'cases' }"
            @click="setActive('cases')"
        >
            Active Cases
        </button>

        <button
            :class="{ active: activeButton === 'applicants' }"
            @click="setActive('applicants')"
        >
            Applicants
        </button>

        <button
            :class="{ active: activeButton === 'notes' }"
            @click="setActive('notes')"
        >
            Client Notes
        </button>

    </div>
</template>