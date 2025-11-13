<script setup lang="ts">
import TableCell from "@/modules/shared/components/atoms/Table/TableCell.vue";

interface Column {
  key: string;
  title: string;
}

defineProps<{
  item: Record<string, any>;
  columns: Column[];
}>();
</script>

<template>
  <tr class="bg-white border-b border-gray-200">
    <TableCell v-for="(column, index) in columns" :key="column.key">
      {{ item[column.key] }}
    </TableCell>
  </tr>
</template>
