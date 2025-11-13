<script setup lang="ts">
import ModalTitle from "@/modules/shared/components/atoms/Modal/ModalTitle.vue";
import ModalClose from "@/modules/shared/components/atoms/Modal/ModalClose.vue";

const { title } = defineProps<{ title: string }>();
</script>

<template>
  <div
    class="flex items-center justify-between border-b border-gray-200 pb-4 md:pb-5"
  >
    <ModalTitle>{{ title }}</ModalTitle>
    <ModalClose @close="$emit('close')" />
  </div>
</template>
