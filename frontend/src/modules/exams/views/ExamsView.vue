<script setup lang="ts">
import { ref } from "vue";
import PageTemplate from "@/modules/shared/components/templates/Page/PageTemplate.vue";
import ExamsList from "@/modules/exams/components/organisms/ExamsList.vue";
import { Exam } from "@/modules/exams/types";
import CreateExamModal from "@/modules/exams/components/organisms/CreateExamModal.vue";
import DefaultButton from "@/modules/shared/components/atoms/Button/DefaultButton.vue";
import { useExamsStore } from "@/modules/exams/store";

const store = useExamsStore();

const exams = ref<Exam[]>(
  new Array(50).fill(1).map((n, i) => ({
    id: 1,
    name: "Hemograma Completo",
    createdAt: new Date(),
    updatedAt: new Date(),
  }))
);
</script>

<template>
  <PageTemplate title="Lista de Exames">
    <template v-slot:header-right>
      <DefaultButton @click="store.showModal">Cadastrar Exame</DefaultButton>
    </template>
    <CreateExamModal />
    <ExamsList :exams="exams" />
  </PageTemplate>
</template>
