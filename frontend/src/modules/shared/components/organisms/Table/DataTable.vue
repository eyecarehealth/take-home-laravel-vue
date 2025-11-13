<script setup lang="ts">
import TableHeader from "../../atoms/Table/TableHeader.vue";

interface Column {
  key: string;
  title: string;
  width?: string;
}

defineProps<{
  columns: Column[];
  data: any[];
}>();
</script>

<template>
  <div
    class="relative overflow-x-auto bg-white shadow-xs rounded-xl border border-gray-200"
  >
    <table class="w-full text-sm text-left rtl:text-right text-body">
      <thead
        class="text-sm text-body bg-gray-50 border-b rounded-base border-gray-200"
      >
        <tr>
          <TableHeader
            v-for="column in columns"
            :key="column.key"
            :title="column.title"
            :width="column.width"
          />
        </tr>
      </thead>
      <tbody>
        <slot
          name="row"
          v-for="(item, index) in data"
          :item="item"
          :index="index"
        ></slot>
      </tbody>
    </table>
  </div>
</template>
