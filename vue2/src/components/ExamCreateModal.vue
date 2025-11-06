<template>
  <BaseModal :visible="visible" title="Novo exame" @close="handleClose">
    <form class="form" @submit.prevent="handleSubmit">
      <div class="form-row">
        <label>Nome do exame *</label>
        <input v-model="form.name" required placeholder="Nome do exame" />
      </div>
      <div class="form-row">
        <label>Lateralidade</label>
        <select v-model="form.laterality">
          <option value="">-</option>
          <option v-for="opt in lateralityOptions" :key="opt" :value="opt">
            {{ opt }}
          </option>
        </select>
      </div>
      <div class="form-row">
        <label>Grupo de impressão *</label>
        <select v-model="form.group" required>
          <option disabled value="">Selecione um grupo</option>
          <option v-for="group in groupOptions" :key="group" :value="group">
            {{ group }}
          </option>
        </select>
      </div>
      <div class="form-row form-row--full">
        <label>Comentário *</label>
        <textarea v-model="form.comment" rows="3" required></textarea>
      </div>
      <footer class="actions" slot="footer">
        <button class="btn btn-outline" type="button" @click="handleClose">Cancelar</button>
        <button class="btn btn-primary" type="submit" :disabled="store.state.loading.exams">
          Salvar exame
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
  name: 'ExamCreateModal',
  components: { BaseModal },
  props: {
    visible: {
      type: Boolean,
      default: false
    }
  },
  data: () => ({
    store,
    lateralityOptions: LATERALITIES,
    groupOptions: GROUPS,
    form: {
      name: '',
      laterality: '',
      group: '',
      comment: ''
    }
  }),
  watch: {
    visible(val) {
      if (val) {
        this.reset()
      }
    }
  },
  methods: {
    reset() {
      this.form = {
        name: '',
        laterality: '',
        group: '',
        comment: ''
      }
    },
    handleClose() {
      this.$emit('close')
    },
    async handleSubmit() {
      await store.createExam({
        name: this.form.name,
        laterality: this.form.laterality || null,
        group: this.form.group,
        comment: this.form.comment
      })
      await store.fetchExams()
      this.handleClose()
    }
  }
}
</script>

<style scoped>
.form {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 16px 20px;
}

.form-row {
  display: flex;
  flex-direction: column;
  gap: 6px;
}

.form-row--full {
  grid-column: span 2;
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

textarea {
  resize: vertical;
}

.actions {
  display: flex;
  justify-content: flex-end;
  gap: 12px;
  grid-column: span 2;
}
</style>
