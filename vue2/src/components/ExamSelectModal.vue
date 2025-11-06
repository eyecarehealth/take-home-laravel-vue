<template>
  <BaseModal :visible="visible" title="Adicionar exame avulso" @close="$emit('close')">
    <div class="search-block">
      <input
        v-model="search"
        type="search"
        placeholder="Buscar exame por nome"
        @input="handleSearch"
      />
    </div>

    <div v-if="store.state.loading.exams" class="info muted">Carregando exames...</div>
    <div v-else-if="!filteredExams.length" class="info muted">Nenhum exame encontrado.</div>

    <ul class="list">
      <li v-for="exam in filteredExams" :key="exam.id">
        <div>
          <strong>{{ exam.name }}</strong>
          <p class="muted">{{ exam.comment }}</p>
          <small class="pill">Grupo: {{ exam.group }}</small>
        </div>
        <button class="btn btn-primary" type="button" @click="selectExam(exam)">
          Adicionar
        </button>
      </li>
    </ul>
  </BaseModal>
</template>

<script>
import BaseModal from './BaseModal.vue'
import store from '@/store/requestStore'

export default {
  name: 'ExamSelectModal',
  components: { BaseModal },
  props: {
    visible: {
      type: Boolean,
      default: false
    }
  },
  data: () => ({
    search: '',
    store
  }),
  computed: {
    filteredExams() {
      if (!this.search) return this.store.state.exams
      const term = this.search.toLowerCase()
      return this.store.state.exams.filter(
        (exam) =>
          exam.name.toLowerCase().includes(term) ||
          exam.comment?.toLowerCase().includes(term)
      )
    }
  },
  methods: {
    async handleSearch() {
      await this.store.fetchExams(this.search)
    },
    async selectExam(exam) {
      await this.store.addExamItem(exam.id)
      this.$emit('close')
    }
  }
}
</script>

<style scoped>
.search-block {
  margin-bottom: 16px;
}

.search-block input {
  width: 100%;
  padding: 10px 12px;
  border: 1px solid var(--color-border);
  border-radius: 8px;
}

.list {
  list-style: none;
  margin: 0;
  padding: 0;
  display: flex;
  flex-direction: column;
  gap: 16px;
}

.list li {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 16px;
  padding-bottom: 16px;
  border-bottom: 1px solid rgba(213, 224, 235, 0.6);
}

.list li:last-child {
  border-bottom: none;
  padding-bottom: 0;
}

.info {
  margin-bottom: 12px;
}

.pill {
  display: inline-block;
  margin-top: 6px;
  padding: 4px 8px;
  border-radius: 999px;
  background: rgba(15, 142, 199, 0.12);
  color: var(--color-secondary);
}
</style>
