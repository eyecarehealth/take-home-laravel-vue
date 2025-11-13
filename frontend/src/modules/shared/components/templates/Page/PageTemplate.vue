<!-- src/components/templates/PageTemplate.vue -->
<script setup lang="ts">
defineProps<{
  title: string;
}>();
</script>

<template>
  <section class="bg-white">
    <div class="container mx-auto">
      <div class="flex flex-wrap">
        <div class="w-full px-4">
          <div class="flex mb-4 py-3 gap-4 items-center">
            <h2 class="text-3xl font-bold grow-1">{{ title }}</h2>
            <slot name="header-right"></slot>
          </div>
          <slot />
        </div>
      </div>
    </div>
  </section>
</template>
