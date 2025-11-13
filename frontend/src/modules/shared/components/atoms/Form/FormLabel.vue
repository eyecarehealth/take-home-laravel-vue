<script setup lang="ts">
defineProps<{
  for: string;
  hasError?: boolean;
}>();
</script>

<template>
  <label
    :for="$props.for"
    :class="['block mb-2.5 text-sm font-medium', hasError && 'text-rose-900']"
  >
    <slot />
  </label>
</template>
