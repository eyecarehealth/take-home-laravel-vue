<script setup lang="ts">
import FormControlSelect from "@/modules/shared/components/molecules/Form/FormControlSelect.vue";
import DefaultButton from "@/modules/shared/components/atoms/Button/DefaultButton.vue";
import { useRequestStore } from "@/modules/request/store";

const emits = defineEmits(["add"]);
const store = useRequestStore();

const add = () => {
  if (!Array.isArray(store.exams)) {
    return;
  }

  const examId = Number.parseInt(store.examValue);
  const exam = store.exams.find((exam) => exam.id === examId);

  if (!exam) {
    return;
  }

  emits("add", exam);
  store.clearExam();
};
</script>

<template>
  <div v-if="store.isPackagesLoading">Carregando...</div>
  <div v-else class="grow space-y-3">
    <FormControlSelect
      label="Adicionar exame avulso"
      name="detached"
      v-model="store.examValue"
      :options="store.examsRecord"
    />
    <DefaultButton
      class="w-full disabled:cursor-default disabled:bg-gray-400"
      :disabled="Number.isNaN(Number.parseInt(store.examValue))"
      @click="add"
    >
      Adicionar
    </DefaultButton>
  </div>
</template>
