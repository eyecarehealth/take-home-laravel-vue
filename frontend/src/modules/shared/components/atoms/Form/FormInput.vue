<script setup lang="ts">
const { hasError, value } = defineProps<{
  hasError?: boolean;
  value: string;
}>();
</script>

<template>
  <input
    type="text"
    :class="[
      'border text-sm rounded-xl block w-full px-3 py-2.5 shadow-xs placeholder:text-fg-danger-strong',
      hasError ? 'border-rose-200' : 'border-gray-300',
      hasError ? 'bg-rose-50' : 'bg-white',
      hasError ? 'text-rose-900' : 'text-gray-900',
      hasError ? 'focus:border-rose-700' : '',
      hasError ? 'focus:ring-rose-700' : '',
      'outline-none',
    ]"
    v-bind="$props"
    :value="value"
    @input="(e) => $emit('input', e.target.value)"
  />
</template>
