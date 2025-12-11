<template>
  <div>

    <header class="page-header">
      <h1>Lista de pacotes</h1>
      <button class="btn-primary" @click="toggleCreateModal">
        Novo pacote de Exames
      </button>
    </header>

    <Loading v-if="isLoading" text="Buscando informações..." />


    <div v-if="packages.length > 0" class="table-wrapper">
      <TableComponent :columns="['id', 'nome', 'quantidade_exames', 'criado_em']" :rows="packages">
        <template #actions="{ row }">
          <div class="actions">
            <button class="btn-danger" @click="onRemovePackageById(row.id)">
              <Trash :size="18" />
            </button>
          </div>
        </template>
      </TableComponent>
    </div>
    <EmptyListFallback v-else />

    <CreatePackageFormContainer :isOpen="isCreatePackageModalOpen" @close="toggleCreateModal" @saved="onEventWhenSaved" />
  </div>
</template>

<script>
import Loading from "@/components/loading/Loading.vue";
import TableComponent from "@/components/table/TableComponent.vue";
import PackageServiceApi from "@/services/api/packages.service";
import { Trash } from "lucide-vue";
import CreatePackageFormContainer from "./CreatePackageForm/CreatePackageFormContainer.vue";
import EmptyListFallback from "@/components/Fallbacks/EmptyListFallback.vue";

export default {
  components: { TableComponent, Loading, Trash, CreatePackageFormContainer, EmptyListFallback },

  data() {
    return {
      packages: [],
      isLoading: false,
      isCreatePackageModalOpen: false
    };
  },

  methods: {
    formatToTabeleModel(list) {
      return list.map(item => ({
        id: item.id,
        nome: item.name,
        criado_em: new Date(item.created_at).toLocaleDateString("pt-BR"),
        quantidade_exames: item?.exams?.length ?? 0
      }));
    },

    async loadPackages() {
      this.isLoading = true;
      try {
        const { data } = await PackageServiceApi.getAll();
        this.packages = this.formatToTabeleModel(data);
      } catch (error) {
        console.error("Erro ao carregar pacotes:", error);
      } finally {
        this.isLoading = false;
      }
    },

    onEventWhenSaved() {
      this.toggleCreateModal();
      this.loadPackages();
    },

    async onRemovePackageById(id) {
      try {
        await PackageServiceApi.remove(id);

        alert(`"Sucesso ao remover pacote de id: ${id}`);

        await this.loadPackages();
      } catch (error) {
        console.error("Erro ao remover pacote:", error);
      }
    },

    toggleCreateModal() {
      this.isCreatePackageModalOpen = !this.isCreatePackageModalOpen;
    },
  },

  async mounted() {
    await this.loadPackages();
  }
};
</script>

<style scoped>
.fallback-empty {
  text-align: left;
  font-weight: bold;
  font-size: 18px;
}

.page-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
}


.btn-action {
  display: flex;
  align-items: center;
  gap: 4px;
  background: #eeeeee;
  padding: 6px 10px;
  border-radius: 6px;
  cursor: pointer;
  border: none;
}

.table-wrapper {
  margin-top: 20px;
}

.actions {
  display: flex;
  gap: 10px;
}
</style>
