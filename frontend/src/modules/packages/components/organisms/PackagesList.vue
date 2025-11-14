<script setup lang="ts">
import DataTable from "@/modules/shared/components/organisms/Table/DataTable.vue";
import TableCell from "@/modules/shared/components/atoms/Table/TableCell.vue";
import { useMutation, useQuery, useQueryClient } from "@tanstack/vue-query";
import { Column } from "@/modules/shared/components/atoms/Table/types";
import Vue from "vue";
import { POSITION } from "vue-toastification";
import { Package } from "@/modules/packages/types";
import { ListPackagesResponse } from "@/domain/responses/package.responses";

const columns: Array<Column> = [
  { key: "actions", title: "Remover", width: 100 },
  { key: "name", title: "Nome" },
];

const queryClient = useQueryClient();

const { mutateAsync } = useMutation<void, Error, number>({
  mutationFn: async (id) => {
    await fetch(`//localhost:8000/api/packages/${id}`, {
      method: "delete",
      headers: { "Content-Type": "application/json" },
    });
  },
});

const { data: packages, isLoading } = useQuery<Package[]>({
  queryKey: ["list-packages"],
  queryFn: async () => {
    const response = await fetch("//localhost:8000/api/packages", {
      headers: {
        "content-type": "application/json",
      },
    });
    const json = (await response.json()) as ListPackagesResponse;

    return json.data.packages.map(
      ({ id, name, exams, createdAt, updatedAt }) => ({
        id,
        name,
        exams: exams.map((exam) => ({
          id: exam.id,
          name: exam.name,
          createdAt: new Date(Date.parse(exam.createdAt)),
          updatedAt: new Date(Date.parse(exam.updatedAt)),
        })),
        createdAt: new Date(Date.parse(createdAt)),
        updatedAt: new Date(Date.parse(updatedAt)),
      })
    ) as any;
  },
});

const removePackage = async (id: number) => {
  await mutateAsync(id);
  Vue.$toast.success("Pacote de exame removido com sucesso!", {
    position: POSITION.BOTTOM_RIGHT,
  });
  await queryClient.invalidateQueries({
    queryKey: ["list-packages"],
  });
};
</script>

<template>
  <div v-if="isLoading" class="text-center pb-5">Carregando</div>
  <DataTable v-else :columns="columns" :data="packages">
    <template #row="{ item }">
      <tr class="bg-white border-b border-gray-200">
        <TableCell>
          <a
            href="#"
            @click="removePackage(item.id)"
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
