<script setup lang="ts">
import PageTemplate from "@/modules/shared/components/templates/Page/PageTemplate.vue";
import DefaultButton from "@/modules/shared/components/atoms/Button/DefaultButton.vue";
import { usePackagesStore } from "@/modules/packages/store";
import PackagesList from "@/modules/packages/components/organisms/PackagesList.vue";
import CreatePackageModal from "@/modules/packages/components/organisms/CreatePackageModal.vue";

const store = usePackagesStore();
</script>

<template>
  <PageTemplate title="Lista de Pacotes de Exames">
    <template v-slot:header-right>
      <DefaultButton @click="store.showModal">Cadastrar Pacote</DefaultButton>
    </template>
    <CreatePackageModal v-if="store.isShowingModal" />
    <PackagesList />
  </PageTemplate>
</template>
