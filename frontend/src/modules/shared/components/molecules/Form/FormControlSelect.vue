<script setup lang="ts">
import FormLabel from "@/modules/shared/components/atoms/Form/FormLabel.vue";
import FormError from "@/modules/shared/components/atoms/Form/FormError.vue";
import FormSelect from "@/modules/shared/components/atoms/Form/FormSelect.vue";

defineProps<{
  label: string;
  name: any;
  errors?: string;
  value: string;
  options: Record<string | number, string>;
}>();

const emits = defineEmits(["input"]);

const onInput = (val: string) => {
  emits("input", val);
};
</script>

<template>
  <div :class="$props.class">
    <FormLabel :for="name" :has-error="!!errors">{{ label }}</FormLabel>
    <FormSelect
      :value="value"
      @input="onInput"
      :id="name"
      :has-error="!!errors"
      :options="options"
    />
    <FormError :errors="errors" />
  </div>
</template>
