<script setup lang="ts">
import type { HTMLAttributes } from "vue"
import { Loader2Icon } from "@lucide/vue"

const props = defineProps<{
  class?: HTMLAttributes["class"]
}>()
</script>

<template>
  <Loader2Icon
    role="status"
    aria-label="Loading"
    class="spinner"
    :class="props.class"
  />
</template>

<style scoped>
.spinner {
  width: 1rem; /* replaces size-4 */
  height: 1rem; /* replaces size-4 */
  animation: spin 1s linear infinite; /* replaces animate-spin */
}

@keyframes spin {
  from {
    transform: rotate(0deg);
  }
  to {
    transform: rotate(360deg);
  }
}
</style>
