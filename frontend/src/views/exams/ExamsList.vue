<template>
  <div>

    <header class="page-header">
      <h1>Lista de exames</h1>
      <button class="btn-primary" @click="toggleCreateModal">
        Adicionar novo exame
      </button>
    </header>

    <Loading v-if="isLoading" text="Buscando informações..." />


    <div v-if="exams.length > 0" class="table-wrapper">
      <TableComponent :columns="['id', 'nome', 'lateralidade', 'tipo', 'criado_em']" :rows="exams">
        <template #actions="{ row }">
          <div class="actions">
            <button class="btn-danger" @click="onRemoveExamById(row.id)">
              <Trash :size="18" />
            </button>
          </div>
        </template>
      </TableComponent>
    </div>
    <EmptyListFallback v-else/>

    <CreateExamFormContainer :isOpen="isCreateExamModalOpen" @close="toggleCreateModal" @saved="onEventWhenSaved" />
  </div>
</template>

<script>
import Loading from "@/components/loading/Loading.vue";
import TableComponent from "@/components/table/TableComponent.vue";
import ExamServiceApi from "@/services/api/exams.service";
import { Trash } from "lucide-vue";
import CreateExamFormContainer from "./CreateExamForm/CreateExamFormContainer.vue";
import EmptyListFallback from "@/components/Fallbacks/EmptyListFallback.vue";

export default {
  components: { TableComponent, Loading,  Trash, CreateExamFormContainer, EmptyListFallback},

  data() {
    return {
      exams: [],
      isLoading: false,
      isCreateExamModalOpen: false
    };
  },

  methods: {
    formatExams(list) {
      return list.map(exam => ({
        id: exam.id,
        nome: exam.name,
        lateralidade: exam.laterality,
        tipo: exam.group,
        criado_em: new Date(exam.created_at).toLocaleDateString("pt-BR")
      }));
    },

    async loadExams() {
      this.isLoading = true;
      try {
        const { data } = await ExamServiceApi.getAll();
        this.exams = this.formatExams(data);
      } catch (error) {
        console.error("Erro ao carregar exames:", error);
      } finally {
        this.isLoading = false;
      }
    },

    onEditExamById(id) {
      console.log("Editar:", id);
    },

    onEventWhenSaved() {
      this.toggleCreateModal(); 
      this.loadExams(); 
    },

    async onRemoveExamById(id) {
      try {
        await ExamServiceApi.remove(id);

        alert(`"Sucesso ao remover exame de id: ${id}`);

        await this.loadExams();
      } catch (error) {
        console.error("Erro ao remover exame:", error);
      }
    },

    toggleCreateModal() {
      this.isCreateExamModalOpen = !this.isCreateExamModalOpen;
    },
  },

  async mounted() {
    await this.loadExams();
  }
};
</script>

<style scoped>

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
