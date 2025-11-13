import { defineStore } from "pinia";
import { ref, watch } from "vue";

export const useExamsStore = defineStore("exams", () => {
  const isShowingModal = ref(false);

  const showModal = () => {
    isShowingModal.value = true;
  };

  const hideModal = () => {
    isShowingModal.value = false;
  };

  return {
    isShowingModal,
    showModal,
    hideModal,
  };
});
