<script setup lang="ts">
import FormError from "@/modules/shared/components/atoms/Form/FormError.vue";

defineProps<{
  exams: Array<{
    id: number;
    name: string;
    laterality: string;
    comment: string;
  }>;
  errors?: string;
}>();
</script>

<template>
  <div>
    <div
      class="relative overflow-x-auto bg-white shadow-xs rounded-xl border border-gray-200"
    >
      <table class="w-full text-sm text-left rtl:text-right text-body">
        <thead
          class="text-sm text-body bg-gray-50 border-b rounded-base border-gray-200"
        >
          <tr>
            <th class="p-1.5">Exame</th>
            <th class="p-1.5">Lateralidade</th>
            <th class="p-1.5">Observações</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="exam in exams">
            <td class="p-1.5">{{ exam.name }}</td>
            <td class="p-1.5">{{ exam.laterality }}</td>
            <td class="p-1.5">{{ exam.comment }}</td>
          </tr>
        </tbody>
      </table>
    </div>
    <FormError :errors="errors" />
  </div>
</template>
