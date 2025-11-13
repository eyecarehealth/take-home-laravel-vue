<script setup lang="ts">
import { useExamsStore } from "@/modules/exams/store";
import Vue, { set, watch } from "vue";
import { lock, unlock } from "tua-body-scroll-lock";
import { useValidation } from "@/ui/hooks/useValidation";
import { CreateExamSchema } from "@/modules/exams/validation";
import * as z from "zod";
import Modal from "@/modules/shared/components/organisms/Modal/Modal.vue";
import FormControl from "@/modules/shared/components/molecules/Form/FormControl.vue";
import { useMutation, useQueryClient } from "@tanstack/vue-query";
import { CreateExamResponse } from "@/domain/responses/exam.responses";
import { Exam } from "@/modules/exams/types";
import { POSITION } from "vue-toastification";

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

const { mutateAsync } = useMutation<
  Exam,
  Error,
  z.Infer<typeof CreateExamSchema>
>({
  mutationFn: async (variables) => {
    const response = await fetch("//localhost:8000/api/exams", {
      method: "post",
      body: JSON.stringify(variables),
      headers: { "Content-Type": "application/json" },
    });
    const json = (await response.json()) as CreateExamResponse;

    return {
      id: json.data.exam.id,
      name: json.data.exam.name,
      createdAt: new Date(Date.parse(json.data.exam.createdAt)),
      updatedAt: new Date(Date.parse(json.data.exam.updatedAt)),
    };
  },
});

const queryClient = useQueryClient();

const onSubmit = async (data: z.Infer<typeof CreateExamSchema>) => {
  try {
    await mutateAsync(data);
    await queryClient.invalidateQueries({
      queryKey: ["list-exams"],
    });

    set(values, "name", "");
    store.hideModal();

    Vue.$toast.success("Exame cadastrado com sucesso!", {
      position: POSITION.BOTTOM_RIGHT,
    });
  } catch (error) {}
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
