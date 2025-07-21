<template>
  <div class="mt-10">
    <div class="flex justify-center space-x-4">
      <button
        @click="showExamRequest = true"
        class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600 inline-flex"
      >
        <svg
          class="w-6 h-6 text-white mr-1"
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
            d="M12 7.757v8.486M7.757 12h8.486M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"
          />
        </svg>
        Nova solicitação
      </button>
      <button
        class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600 inline-flex"
      >
        <svg
          class="w-6 h-6 text-white mr-1"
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
            d="M12 7.757v8.486M7.757 12h8.486M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"
          />
        </svg>
        Criar pacote
      </button>
    </div>

    <transition name="fade">
      <div
        v-if="showExamRequest"
        class="bg-white shadow-lg rounded-xl p-8 w-full max-w-md text-center mt-10"
      >
        <h1 class="text-2xl font-bold mb-4">Centralized Div</h1>
        <p class="text-gray-600 mb-4">
          This box is fully centered using Tailwind's flex utilities.
        </p>
      </div>
    </transition>
  </div>
</template>

<script>
export default {
  name: "RequestExams",
  data() {
    return {
      showExamRequest: false,
    };
  },
};
</script>

<style scoped>
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.5s ease;
}
.fade-enter,
.fade-leave-to {
  opacity: 0;
}
</style>
