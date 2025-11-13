<script setup lang="ts">
defineProps<{
  title: string;
  width?: number;
}>();
</script>

<template>
  <th
    scope="col"
    :class="['px-6 py-3 font-medium']"
    :style="{ width: width ? `${width}px` : undefined }"
  >
    {{ title }}
  </th>
</template>
