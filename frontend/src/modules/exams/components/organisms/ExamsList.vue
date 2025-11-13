<script setup lang="ts">
import DataTable from "@/modules/shared/components/organisms/Table/DataTable.vue";
import TableCell from "@/modules/shared/components/atoms/Table/TableCell.vue";
import { Exam } from "@/modules/exams/types";

defineProps<{
  exams: Exam[];
}>();

const columns = [
  { key: "id", title: "ID" },
  { key: "name", title: "Nome" },
];
</script>

<template>
  <DataTable :columns="columns" :data="exams">
    <template #row="{ item }">
      <tr class="bg-white border-b border-gray-200">
        <TableCell>{{ item.id }}</TableCell>
        <TableCell>{{ item.name }}</TableCell>
      </tr>
    </template>
  </DataTable>
</template>
