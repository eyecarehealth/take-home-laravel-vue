<template>
  <div
    class="flex items-center border-t border-gray-200 space-x-4 pt-4 md:pt-5"
  >
    <slot />
    <button
      type="button"
      class="text-white cursor-pointer bg-gray-500 box-border border border-transparent hover:bg-gray-600 focus:ring-4 focus:ring-gray-300 shadow-xs font-medium leading-5 rounded-xl text-sm px-4 py-2.5 focus:outline-none"
      @click="$emit('close')"
    >
      Fechar
    </button>
  </div>
</template>
