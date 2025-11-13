import { defineStore } from "pinia";
import { ref } from "vue";

export const usePackagesStore = defineStore("packages", () => {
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
