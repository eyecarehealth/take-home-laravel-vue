<script setup lang="ts">
import DefaultButton from "@/modules/shared/components/atoms/Button/DefaultButton.vue";
import { useExamsStore } from "@/modules/exams/store";
import { watch } from "vue";
import { lock, unlock } from "tua-body-scroll-lock";

const store = useExamsStore();

watch(
  () => store.isShowingModal,
  (value: boolean) => (value ? lock() : unlock())
);
</script>

<template>
  <div
    class="fixed z-1 left-0 top-0 flex h-full min-h-screen w-full items-center justify-center bg-black/70 px-4 py-5"
    :class="{ hidden: !store.isShowingModal }"
  >
    <div
      id="default-modal"
      tabindex="-1"
      aria-hidden="true"
      class="overflow-y-auto flex items-center overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-full max-h-full"
    >
      <div class="relative p-4 w-full max-w-2xl max-h-full">
        <div
          class="relative bg-white border border-gray-200 rounded-xl shadow-sm p-4 md:p-6"
        >
          <div
            class="flex items-center justify-between border-b border-gray-200 pb-4 md:pb-5"
          >
            <h3 class="text-lg font-medium text-heading">Terms of Service</h3>
            <button
              type="button"
              class="text-body bg-transparent hover:bg-neutral-tertiary hover:text-heading rounded-base text-sm w-9 h-9 ms-auto inline-flex justify-center items-center"
              @click="store.hideModal"
            >
              <svg
                class="w-5 h-5"
                aria-hidden="true"
                xmlns="http://www.w3.org/2000/svg"
                width="24"
                height="24"
                fill="none"
                viewBox="0 0 24 24"
              >
                <path
                  stroke="currentColor"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M6 18 17.94 6M18 18 6.06 6"
                />
              </svg>
              <span class="sr-only">Close modal</span>
            </button>
          </div>
          <!-- Modal body -->
          <div class="space-y-4 md:space-y-6 py-4 md:py-6">Adicionar Exame</div>
          <!-- Modal footer -->
          <div
            class="flex items-center border-t border-gray-200 space-x-4 pt-4 md:pt-5"
          >
            <DefaultButton
              data-modal-hide="default-modal"
              type="button"
              class="text-white bg-brand box-border border border-transparent hover:bg-brand-strong focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none"
            >
              I accept
            </DefaultButton>
            <DefaultButton
              data-modal-hide="default-modal"
              type="button"
              class="text-body bg-neutral-secondary-medium box-border border border-default-medium hover:bg-neutral-tertiary-medium hover:text-heading focus:ring-4 focus:ring-neutral-tertiary shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none"
            >
              Decline
            </DefaultButton>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
