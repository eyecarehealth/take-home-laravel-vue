<script setup lang="ts">
import FormLabel from "@/modules/shared/components/atoms/Form/FormLabel.vue";
import FormInput from "@/modules/shared/components/atoms/Form/FormInput.vue";
import FormError from "@/modules/shared/components/atoms/Form/FormError.vue";

defineProps<{
  label: string;
  name: any;
  errors?: string;
  value: string;
}>();

const emits = defineEmits(["input"]);

const onInput = (val: string) => {
  emits("input", val);
};
</script>

<template>
  <div>
    <FormLabel :for="name" :has-error="!!errors">{{ label }}</FormLabel>
    <FormInput
      :value="value"
      @input="onInput"
      :id="name"
      :has-error="!!errors"
    />
    <FormError :errors="errors" />
  </div>
</template>
