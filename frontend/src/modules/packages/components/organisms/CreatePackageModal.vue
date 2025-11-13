<script setup lang="ts">
import Vue, { set, watch } from "vue";
import { lock, unlock } from "tua-body-scroll-lock";
import { useValidation } from "@/ui/hooks/useValidation";
import * as z from "zod";
import Modal from "@/modules/shared/components/organisms/Modal/Modal.vue";
import FormControl from "@/modules/shared/components/molecules/Form/FormControl.vue";
import { useMutation, useQueryClient } from "@tanstack/vue-query";
import { POSITION } from "vue-toastification";
import { usePackagesStore } from "@/modules/packages/store";
import {
  AddExamToPackageSchema,
  CreatePackageSchema,
} from "@/modules/packages/validation";
import { CreatePackageResponse } from "@/domain/responses/package.responses";
import ExamsAddedToPackageList from "@/modules/packages/components/molecules/ExamsAddedToPackageList.vue";
import AddExamToPackageForm from "@/modules/packages/components/molecules/AddExamToPackageForm.vue";

const store = usePackagesStore();

watch(
  () => store.isShowingModal,
  (value: boolean) => (value ? lock() : unlock())
);

const { values, handleSubmit, errors } = useValidation({
  schema: CreatePackageSchema,
  initialValues: {
    name: "",
    observations: "",
    exams: [],
  },
});

const { mutateAsync } = useMutation<
  any,
  Error,
  z.Infer<typeof CreatePackageSchema>
>({
  mutationFn: async (variables) => {
    const response = await fetch("//localhost:8000/api/packages", {
      method: "post",
      body: JSON.stringify(variables),
      headers: { "Content-Type": "application/json" },
    });
    const json = (await response.json()) as CreatePackageResponse;

    return {
      id: json.data.exam.id,
      name: json.data.exam.name,
      // createdAt: new Date(Date.parse(json.data.exam.createdAt)),
      // updatedAt: new Date(Date.parse(json.data.exam.updatedAt)),
    };
  },
});

const queryClient = useQueryClient();

const onSubmit = async (data: z.Infer<typeof CreatePackageSchema>) => {
  console.log({ data });
  // try {
  //   await mutateAsync(data);
  //   await queryClient.invalidateQueries({
  //     queryKey: ["list-packages"],
  //   });
  //
  //   set(values, "name", "");
  //   store.hideModal();
  //
  //   Vue.$toast.success("Pacote de exames cadastrado com sucesso!", {
  //     position: POSITION.BOTTOM_RIGHT,
  //   });
  // } catch (error) {}
};

const onAdd = (
  data: z.Infer<typeof AddExamToPackageSchema> & { name: string }
) => {
  values.exams.push({
    name: data.name,
    comment: data.comment,
    id: parseInt(data.exam),
    laterality: data.laterality,
  });
};
</script>

<template>
  <Modal
    title="Cadastrar Pacote de Exame"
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
    <FormControl
      label="Observações"
      v-model="values.observations"
      name="observations"
      :errors="errors.observations?.join(', ')"
    />
    <AddExamToPackageForm @onAdd="onAdd" />
    <ExamsAddedToPackageList
      :exams="values.exams"
      :errors="errors.exams?.join(', ')"
    />
  </Modal>
</template>
