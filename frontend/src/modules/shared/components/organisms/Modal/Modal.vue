<script setup lang="ts">
import ModalFooter from "@/modules/shared/components/molecules/Modal/ModalFooter.vue";
import ModalContent from "@/modules/shared/components/atoms/Modal/ModalContent.vue";
import ModalHeader from "@/modules/shared/components/molecules/Modal/ModalHeader.vue";
import DefaultButton from "@/modules/shared/components/atoms/Button/DefaultButton.vue";

const { show, title } = defineProps<{
  show: boolean;
  title: string;
}>();
</script>

<template>
  <div
    class="fixed z-1 left-0 top-0 flex h-full min-h-screen w-full items-center justify-center bg-black/70 px-4 py-5"
    :class="{ hidden: !show }"
  >
    <div
      tabindex="-1"
      aria-hidden="true"
      class="overflow-y-auto flex items-center overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-full max-h-full"
    >
      <div class="relative p-4 w-full max-w-2xl">
        <form
          class="relative bg-white border border-gray-200 rounded-xl shadow-sm p-4 md:p-6"
          @submit.prevent="$emit('submit')"
        >
          <ModalHeader :title="title" @close="$emit('close')" />
          <ModalContent>
            <slot />
          </ModalContent>
          <ModalFooter @close="$emit('close')">
            <DefaultButton
              type="submit"
              class="text-white bg-brand box-border border border-transparent hover:bg-brand-strong focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none"
            >
              Salvar
            </DefaultButton>
          </ModalFooter>
        </form>
      </div>
    </div>
  </div>
</template>
