<script setup lang="ts">
import FormControlSelect from "@/modules/shared/components/molecules/Form/FormControlSelect.vue";
import { ref } from "vue";
import DefaultButton from "@/modules/shared/components/atoms/Button/DefaultButton.vue";
import { useRequestStore } from "@/modules/request/store";

const emits = defineEmits(["add"]);
const store = useRequestStore();

const add = () => {
  if (!Array.isArray(store.packages)) {
    return;
  }

  const packageId = Number.parseInt(store.packageValue);
  const selectedPackage = store.packages.find((p) => p.id === packageId);

  if (!selectedPackage) {
    return;
  }

  emits("add", selectedPackage);
  store.clearPackage();
};
</script>

<template>
  <div v-if="store.isPackagesLoading">Carregando...</div>
  <div v-else class="grow space-y-3">
    <FormControlSelect
      label="Adicionar pacote"
      name="package"
      v-model="store.packageValue"
      :options="store.packagesRecord"
    />
    <DefaultButton
      class="w-full disabled:cursor-default disabled:bg-gray-400"
      :disabled="Number.isNaN(Number.parseInt(store.packageValue))"
      @click="add"
    >
      Adicionar
    </DefaultButton>
  </div>
</template>
