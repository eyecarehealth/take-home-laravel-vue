<script setup lang="ts">
const props = defineProps<{
  for: string;
  hasError?: boolean;
}>();
</script>

<template>
  <label
    :for="props.for"
    :class="[
      'block mb-2.5 text-sm font-medium',
      props.hasError && 'text-rose-900',
    ]"
  >
    <slot />
  </label>
</template>
