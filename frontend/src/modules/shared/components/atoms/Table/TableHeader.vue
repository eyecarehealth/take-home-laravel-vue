<script setup lang="ts">
defineProps<{
  title: string;
  width?: string;
}>();
</script>

<template>
  <th scope="col" :class="['px-6 py-3 font-medium', width || '']">
    {{ title }}
  </th>
</template>
