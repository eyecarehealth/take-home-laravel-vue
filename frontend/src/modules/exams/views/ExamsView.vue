<script setup lang="ts">
import PageTemplate from "@/modules/shared/components/templates/Page/PageTemplate.vue";
import ExamsList from "@/modules/exams/components/organisms/ExamsList.vue";
import CreateExamModal from "@/modules/exams/components/organisms/CreateExamModal.vue";
import DefaultButton from "@/modules/shared/components/atoms/Button/DefaultButton.vue";
import { useExamsStore } from "@/modules/exams/store";

const store = useExamsStore();
</script>

<template>
  <PageTemplate title="Lista de Exames">
    <template v-slot:header-right>
      <DefaultButton @click="store.showModal">Cadastrar Exame</DefaultButton>
    </template>
    <CreateExamModal v-if="store.isShowingModal" />
    <ExamsList />
  </PageTemplate>
</template>
