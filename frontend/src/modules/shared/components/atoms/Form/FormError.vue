<script setup lang="ts">
const { errors } = defineProps<{ errors?: string }>();
</script>

<template>
  <p class="mt-2.5 text-sm text-rose-900" v-if="errors">
    {{ errors }}
  </p>
</template>
