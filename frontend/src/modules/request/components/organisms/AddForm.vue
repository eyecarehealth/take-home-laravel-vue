<script setup lang="ts">
import AddDetached from "@/modules/request/components/atoms/AddDetached.vue";
import AddPackage from "@/modules/request/components/atoms/AddPackage.vue";
import { Exam } from "@/modules/exams/types";
import { Package } from "@/modules/packages/types";

const emits = defineEmits(["addDetached", "addPackage"]);

const onDetachedAdd = (exam: Exam) => {
  emits("addDetached", exam);
};

const onPackageAdd = (p: Package) => {
  emits("addPackage", p);
};
</script>

<template>
  <div class="flex gap-4 flex-col md:flex-row">
    <AddDetached @add="onDetachedAdd" />
    <AddPackage @add="onPackageAdd" />
  </div>
</template>
