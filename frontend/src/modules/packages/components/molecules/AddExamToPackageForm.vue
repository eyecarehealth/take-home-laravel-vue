<script setup lang="ts">
import FormControl from "@/modules/shared/components/molecules/Form/FormControl.vue";
import FormControlSelect from "@/modules/shared/components/molecules/Form/FormControlSelect.vue";
import { lateralityLabels } from "@/domain/enum/laterality.enum";
import { useQuery } from "@tanstack/vue-query";
import { ListExamsResponse } from "@/domain/responses/exam.responses";
import DefaultButton from "@/modules/shared/components/atoms/Button/DefaultButton.vue";
import { useValidation } from "@/ui/hooks/useValidation";
import { AddExamToPackageSchema } from "@/modules/packages/validation";
import * as z from "zod";

const emits = defineEmits(["onAdd"]);

const { values, handleSubmit, errors, clear } = useValidation({
  schema: AddExamToPackageSchema,
  initialValues: {
    exam: "",
    laterality: "",
    comment: "",
  },
});

const { data: examList } = useQuery<Record<number, string>>({
  queryKey: ["list-exams-select"],
  queryFn: async () => {
    const response = await fetch("//localhost:8000/api/exams", {
      headers: {
        "content-type": "application/json",
      },
    });
    const json = (await response.json()) as ListExamsResponse;

    return json.data.exams.reduce<(typeof json.data.exams)[number]>(
      (arr, { id, name }) => ({ ...arr, [id]: name }),
      {} as any
    );
  },
});

const addExam = async (data: z.Infer<typeof AddExamToPackageSchema>) => {
  if (!examList.value) {
    return;
  }

  emits("onAdd", { ...data, name: examList.value[parseInt(data.exam)] });
  clear();
};
</script>

<template>
  <div class="p-3 bg-gray-50 border border-gray-300 rounded-xl">
    <span class="block mb-2.5 text-sm text-[16px]">Adicionar exame</span>
    <div class="mb-2" v-if="examList">
      <FormControlSelect
        label="Exame"
        v-model="values.exam"
        name="examId"
        :errors="errors.exam?.join(', ')"
        :options="examList"
      />
    </div>
    <div class="mb-2">
      <FormControlSelect
        label="Lateralidade"
        v-model="values.laterality"
        name="laterality"
        :errors="errors.laterality?.join(', ')"
        :options="lateralityLabels"
      />
    </div>
    <div class="mb-2">
      <FormControl
        label="Comentário"
        v-model="values.comment"
        name="comment"
        :errors="errors.comment?.join(', ')"
      />
    </div>
    <DefaultButton @click="handleSubmit(addExam)">
      Adicionar Exame
    </DefaultButton>
  </div>
</template>
