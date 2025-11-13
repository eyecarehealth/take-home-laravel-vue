<script setup lang="ts">
import FormLabel from "@/modules/shared/components/atoms/Form/FormLabel.vue";
import FormInput from "@/modules/shared/components/atoms/Form/FormInput.vue";
import FormError from "@/modules/shared/components/atoms/Form/FormError.vue";

const { label, name, errors, value } = defineProps<{
  label: string;
  name: any;
  errors?: string;
  value: string;
}>();

const emits = defineEmits(["input"]);
</script>

<template>
  <div>
    <FormLabel :for="name" :has-error="!!errors">{{ label }}</FormLabel>
    <FormInput
      :value="value"
      @input="(val) => emits('input', val)"
      :id="name"
      :has-error="!!errors"
    />
    <FormError :errors="errors" />
  </div>
</template>
