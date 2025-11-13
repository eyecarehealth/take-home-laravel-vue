<script setup lang="ts">
import { useExamsStore } from "@/modules/exams/store";
import { reactive, watch } from "vue";
import { lock, unlock } from "tua-body-scroll-lock";
import { useValidation } from "@/ui/hooks/useValidation";
import { CreateExamSchema } from "@/modules/exams/validation";
import * as z from "zod";
import Modal from "@/modules/shared/components/organisms/Modal/Modal.vue";
import FormControl from "@/modules/shared/components/molecules/Form/FormControl.vue";

const store = useExamsStore();

watch(
  () => store.isShowingModal,
  (value: boolean) => (value ? lock() : unlock())
);

const { values, handleSubmit, errors } = useValidation({
  schema: CreateExamSchema,
  initialValues: {
    name: "",
  },
});

const onSubmit = (data: z.Infer<typeof CreateExamSchema>) => {
  console.log({ data });
};
</script>

<template>
  <Modal
    title="Cadastrar Exame"
    :show="store.isShowingModal"
    @close="store.hideModal()"
    @submit="handleSubmit(onSubmit)"
  >
    <FormControl
      label="Nome"
      v-model="values.name"
      name="name"
      :errors="errors.name?.join(', ')"
    />
  </Modal>
</template>
