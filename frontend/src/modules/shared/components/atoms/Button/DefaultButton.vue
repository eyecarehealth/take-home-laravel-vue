<script setup lang="ts"></script>

<template>
  <button
    type="button"
    class="text-white cursor-pointer bg-blue-700 box-border border border-transparent hover:bg-blue-800 focus:ring-4 focus:ring-blue-200 shadow-xs font-medium leading-5 rounded-xl text-sm px-4 py-2.5 focus:outline-none"
    @click="$emit('click')"
  >
    <slot />
  </button>
</template>
