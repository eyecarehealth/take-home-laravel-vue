<template>
  <BaseModal :visible="visible" title="Novo pacote de exames" @close="handleClose">
    <form class="form" @submit.prevent="handleSubmit">
      <div class="form-row form-row--full">
        <label>Nome do pacote *</label>
        <input v-model="form.name" required placeholder="Nome do pacote" />
      </div>
      <div class="form-row form-row--full">
        <label>Observações</label>
        <textarea v-model="form.observations" rows="2" placeholder="Orientações do pacote"></textarea>
      </div>

      <div class="divider"></div>

      <div class="form-row form-row--full">
        <label>Adicionar exame ao pacote</label>
        <div class="exam-picker">
          <select v-model="selectedExamId">
            <option disabled value="">Selecione um exame</option>
            <option v-for="exam in store.state.exams" :key="exam.id" :value="exam.id">
              {{ exam.name }}
            </option>
          </select>
          <button class="btn btn-primary" type="button" @click="addItem" :disabled="!selectedExamId">
            Incluir exame
          </button>
        </div>
      </div>

      <div class="items-list" v-if="form.items.length">
        <div v-for="(item, index) in form.items" :key="item.tempId" class="item-row">
          <header>
            <strong>{{ item.exam_name }}</strong>
            <button type="button" class="btn btn-link" @click="removeItem(index)">Remover</button>
          </header>
          <div class="item-grid">
            <div class="control">
              <label>Ordem de impressão</label>
              <input v-model.number="item.sort_order" type="number" min="0" />
            </div>
            <div class="control">
              <label>Grupo</label>
              <select v-model="item.group">
                <option value="">Usar grupo do exame</option>
                <option v-for="group in groupOptions" :key="group" :value="group">{{ group }}</option>
              </select>
            </div>
            <div class="control">
              <label>Lateralidade</label>
              <select v-model="item.laterality">
                <option value="">Usar padrão</option>
                <option v-for="opt in lateralityOptions" :key="opt" :value="opt">{{ opt }}</option>
              </select>
            </div>
            <div class="control control--comment">
              <label>Comentário</label>
              <textarea v-model="item.comment" rows="2"></textarea>
            </div>
          </div>
        </div>
      </div>

      <footer class="actions" slot="footer">
        <button class="btn btn-outline" type="button" @click="handleClose">Cancelar</button>
        <button
          class="btn btn-primary"
          type="submit"
          :disabled="store.state.loading.packages || !form.items.length"
        >
          Salvar pacote
        </button>
      </footer>
    </form>
  </BaseModal>
</template>

<script>
import BaseModal from './BaseModal.vue'
import store from '@/store/requestStore'

const GROUPS = ['Individual', 'Grupo 1', 'Grupo 2', 'Grupo 3', 'Grupo 4', 'Grupo 5']
const LATERALITIES = ['OD', 'OE', 'AO']

export default {
  name: 'ExamPackageCreateModal',
  components: { BaseModal },
  props: {
    visible: {
      type: Boolean,
      default: false
    }
  },
  data: () => ({
    store,
    selectedExamId: '',
    groupOptions: GROUPS,
    lateralityOptions: LATERALITIES,
    form: {
      name: '',
      observations: '',
      items: []
    }
  }),
  watch: {
    visible(val) {
      if (val) {
        this.reset()
        if (!this.store.state.exams.length) {
          this.store.fetchExams()
        }
      }
    }
  },
  methods: {
    reset() {
      this.form = {
        name: '',
        observations: '',
        items: []
      }
      this.selectedExamId = ''
    },
    handleClose() {
      this.$emit('close')
    },
    addItem() {
      const exam = this.store.state.exams.find((exam) => exam.id === this.selectedExamId)
      if (!exam) return
      this.form.items.push({
        tempId: Date.now() + Math.random(),
        exam_id: exam.id,
        exam_name: exam.name,
        sort_order: this.form.items.length,
        group: exam.group || '',
        laterality: exam.laterality || '',
        comment: exam.comment || ''
      })
      this.selectedExamId = ''
    },
    removeItem(index) {
      this.form.items.splice(index, 1)
    },
    async handleSubmit() {
      const payload = {
        name: this.form.name,
        observations: this.form.observations,
        items: this.form.items.map((item) => ({
          exam_id: item.exam_id,
          sort_order: item.sort_order ?? 0,
          group: item.group || null,
          laterality: item.laterality || null,
          comment: item.comment || null
        }))
      }

      await store.createPackage(payload)
      await store.fetchPackages()
      this.handleClose()
    }
  }
}
</script>

<style scoped>
.form {
  display: flex;
  flex-direction: column;
  gap: 16px;
}

.form-row {
  display: flex;
  flex-direction: column;
  gap: 6px;
}

.divider {
  height: 1px;
  background: var(--color-border);
  margin: 8px 0;
}

label {
  font-size: 12px;
  font-weight: 600;
  color: var(--color-muted);
}

input,
select,
textarea {
  border: 1px solid var(--color-border);
  border-radius: 8px;
  padding: 10px 12px;
}

.exam-picker {
  display: flex;
  gap: 12px;
  align-items: center;
}

.exam-picker select {
  flex: 1;
}

.items-list {
  display: flex;
  flex-direction: column;
  gap: 16px;
}

.item-row {
  border: 1px solid var(--color-border);
  border-radius: 12px;
  padding: 16px;
  background: #fafdff;
  display: flex;
  flex-direction: column;
  gap: 12px;
}

.item-row header {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.item-grid {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 12px 16px;
}

.control {
  display: flex;
  flex-direction: column;
  gap: 6px;
}

.control--comment {
  grid-column: span 3;
}

textarea {
  resize: vertical;
}

.actions {
  display: flex;
  justify-content: flex-end;
  gap: 12px;
}

@media (max-width: 768px) {
  .item-grid {
    grid-template-columns: 1fr;
  }

  .control--comment {
    grid-column: span 1;
  }
}
</style>
