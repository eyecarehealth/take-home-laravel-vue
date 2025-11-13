<!-- src/components/templates/PageTemplate.vue -->
<script setup lang="ts">
defineProps<{
  title: string;
}>();
</script>

<template>
  <section class="bg-white">
    <div class="container mx-auto">
      <div class="flex flex-wrap -mx-4">
        <div class="w-full px-4">
          <h1 class="text-3xl font-bold mb-8">{{ title }}</h1>
          <slot></slot>
        </div>
      </div>
    </div>
  </section>
</template>
