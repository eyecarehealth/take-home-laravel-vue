<script setup lang="ts">
import DataTable from "@/modules/shared/components/organisms/Table/DataTable.vue";
import TableCell from "@/modules/shared/components/atoms/Table/TableCell.vue";
import { Exam } from "@/modules/exams/types";
import { useMutation, useQuery, useQueryClient } from "@tanstack/vue-query";
import {
  CreateExamResponse,
  ListExamsResponse,
} from "@/domain/responses/exam.responses";
import { Column } from "@/modules/shared/components/atoms/Table/types";
import * as z from "zod";
import { CreateExamSchema } from "@/modules/exams/validation";
import Vue from "vue";
import { POSITION } from "vue-toastification";

const columns: Array<Column> = [
  { key: "actions", title: "Remover", width: 100 },
  { key: "name", title: "Nome" },
];

const queryClient = useQueryClient();

const { mutateAsync } = useMutation<void, Error, number>({
  mutationFn: async (id) => {
    await fetch(`//localhost:8000/api/exams/${id}`, {
      method: "delete",
      headers: { "Content-Type": "application/json" },
    });
  },
});

const { data: exams, isLoading } = useQuery<Exam[]>({
  queryKey: ["list-exams"],
  queryFn: async () => {
    const response = await fetch("//localhost:8000/api/exams", {
      headers: {
        "content-type": "application/json",
      },
    });
    const json = (await response.json()) as ListExamsResponse;

    return json.data.exams.map(({ id, name, createdAt, updatedAt }) => ({
      id,
      name,
      createdAt: new Date(Date.parse(createdAt)),
      updatedAt: new Date(Date.parse(updatedAt)),
    }));
  },
});

const removeExam = async (id: number) => {
  await mutateAsync(id);
  Vue.$toast.success("Exame removido com sucesso!", {
    position: POSITION.BOTTOM_RIGHT,
  });
  await queryClient.invalidateQueries({
    queryKey: ["list-exams"],
  });
};
</script>

<template>
  <div v-if="isLoading" class="text-center pb-5">Carregando</div>
  <DataTable v-else :columns="columns" :data="exams">
    <template #row="{ item }">
      <tr class="bg-white border-b border-gray-200">
        <TableCell>
          <a
            href="#"
            @click="removeExam(item.id)"
            class="underline hover:text-blue-400 active:text-red-300"
          >
            Remover
          </a>
        </TableCell>
        <TableCell>{{ item.name }}</TableCell>
      </tr>
    </template>
  </DataTable>
</template>
