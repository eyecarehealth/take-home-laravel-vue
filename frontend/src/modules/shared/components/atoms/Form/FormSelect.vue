<script setup lang="ts">
const { options } = defineProps<{
  hasError?: boolean;
  value: string;
  options: Record<string | number, string>;
}>();

const emits = defineEmits(["input"]);

const onInput = (e: any) => {
  emits("input", e.target.value);
};
</script>

<template>
  <select
    :value="value"
    v-bind="(({ options, ...props }) => props)($props)"
    :class="[
      'border text-sm rounded-xl block w-full px-3 py-2.5 shadow-xs placeholder:text-fg-danger-strong',
      hasError ? 'border-rose-200' : 'border-gray-300',
      hasError ? 'bg-rose-50' : 'bg-white',
      hasError ? 'text-rose-900' : 'text-gray-900',
      hasError ? 'focus:border-rose-700' : '',
      hasError ? 'focus:ring-rose-700' : '',
      'outline-none',
    ]"
    @input="onInput"
  >
    <option disabled value="" selected>Selecione...</option>
    <option v-for="(option, key) in options" :value="key">
      {{ option }}
    </option>
  </select>
</template>
