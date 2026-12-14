<script setup>
import { onMounted, ref } from 'vue';

const popup = ref(null);
const ready = ref(false);
const visible = ref(true);
const dragging = ref(false);
const position = ref(null);

let dragOffset = { x: 0, y: 0 };

const hiddenKey = 'floating-media-hidden';
const streamUrl = 'https://www.youtube.com/embed/UqFzfqlb60g';

onMounted(() => {
    visible.value = sessionStorage.getItem(hiddenKey) !== 'true';
    ready.value = true;
});

function startDrag(event) {
    if (!popup.value) {
        return;
    }

    const bounds = popup.value.getBoundingClientRect();

    position.value = { left: bounds.left, top: bounds.top };
    dragOffset = {
        x: event.clientX - bounds.left,
        y: event.clientY - bounds.top,
    };
    dragging.value = true;
    event.currentTarget.setPointerCapture(event.pointerId);
}

function movePopup(event) {
    if (!dragging.value || !popup.value) {
        return;
    }

    const bounds = popup.value.getBoundingClientRect();

    position.value = {
        left: Math.max(
            0,
            Math.min(window.innerWidth - bounds.width, event.clientX - dragOffset.x),
        ),
        top: Math.max(
            0,
            Math.min(window.innerHeight - bounds.height, event.clientY - dragOffset.y),
        ),
    };
}

function stopDrag() {
    dragging.value = false;
}

function hidePopup() {
    visible.value = false;
}
</script>

<template>
    <aside
        v-if="ready && visible"
        ref="popup"
        class="floating-media"
        :style="
            position
                ? {
                    left: `${position.left}px`,
                    top: `${position.top}px`,
                    right: 'auto',
                    bottom: 'auto',
                }
                : {}
        "
    >
        <header
            class="floating-media__header"
            @pointerdown="startDrag"
            @pointermove="movePopup"
            @pointerup="stopDrag"
            @pointercancel="stopDrag"
        >
            <span>QVC Live</span>

            <!-- <button
                type="button"
                aria-label="Hide video"
                @pointerdown.stop
                @click="hidePopup"
            >
                &times;
            </button> -->
        </header>

        <!-- <iframe
            title="QVC Broadcast"
            :src="streamUrl"
            allow="autoplay; encrypted-media; picture-in-picture"
            allowfullscreen
        /> -->
        <iframe width="560" height="315" src="https://www.youtube.com/embed/pTooKFXna48?si=iVJtrw8nGkujPPBw&amp;controls=0&amp;autoplay=1&mute=1" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
    </aside>
</template>

<style scoped>
.floating-media {
    position: fixed;
    right: 1rem;
    bottom: 1rem;
    z-index: 2000;
    width: min(30rem, calc(100vw - 1.5rem));
    overflow: hidden;
    border: 1px solid #cbdce6;
    border-radius: 0.75rem;
    background: white;
    box-shadow: 0 1rem 2rem rgb(0 0 0 / 25%);
}

.floating-media__header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0.5rem 0.75rem;
    background: #2c526b;
    color: white;
    cursor: grab;
    touch-action: none;
    user-select: none;
}

.floating-media__header button {
    border: 0;
    background: transparent;
    color: inherit;
    font: inherit;
    font-size: 1.4rem;
    cursor: pointer;
}

.floating-media iframe {
    display: block;
    width: 100%;
    aspect-ratio: 16 / 9;
    border: 0;
}
</style>