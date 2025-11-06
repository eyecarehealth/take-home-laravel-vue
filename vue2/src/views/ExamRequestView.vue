<template>
  <div>
    <div v-if="store.state.notifications.length" class="toast-stack">
      <div
        v-for="note in store.state.notifications"
        :key="note.id"
        :class="['toast', `toast--${note.type}`]"
      >
        <span>{{ note.message }}</span>
        <button type="button" @click="store.dismissNotification(note.id)">×</button>
      </div>
    </div>
    <section class="layout-columns">
      <div class="card">
        <header class="section-title">Dados da solicitação</header>
        <form class="request-form" @submit.prevent="handleSave">
          <div class="form-row">
            <label>Paciente *</label>
            <input v-model="store.state.request.patient_name" required placeholder="Nome do paciente" />
          </div>
          <div class="form-row">
            <label>Documento</label>
          <input
            v-model="store.state.request.patient_document"
            v-mask="'cpf'"
            placeholder="CPF (000.000.000-00)"
          />
          </div>
          <div class="form-row">
            <label>Médico solicitante *</label>
            <input v-model="store.state.request.doctor_name" required placeholder="Nome do médico" />
          </div>
          <div class="form-row">
            <label>Registro profissional</label>
          <input
            v-model="store.state.request.doctor_document"
            v-mask="'crm'"
            placeholder="CRM/UF 000000"
          />
          </div>
          <div class="form-row">
            <label>Data da solicitação *</label>
            <input v-model="store.state.request.requested_at" type="datetime-local" required />
          </div>
          <div class="form-row">
            <label>Observações gerais</label>
            <textarea
              v-model="store.state.request.observations"
              rows="3"
              placeholder="Orientações adicionais para o paciente ou laboratório"
            ></textarea>
          </div>
          <div class="form-actions">
            <button class="btn btn-primary" type="submit" :disabled="store.state.loading.request">
              {{ store.state.request.id ? 'Atualizar solicitação' : 'Criar solicitação' }}
            </button>
          <button class="btn btn-outline" type="button" @click="store.downloadPdf" :disabled="store.state.loading.print">
            Imprimir PDF
          </button>
          </div>
        </form>
      </div>

      <div class="card">
        <header class="section-title">Exames selecionados</header>
        <ExamActionsBar
          :loading="store.state.loading.exams || store.state.loading.packages"
          @add-exam="showExamModal = true"
          @add-package="showPackageModal = true"
          @create-package="showPackageCreateModal = true"
          @create-exam="showExamCreateModal = true"
          @search="handleSearch"
        />
        <div
          v-if="store.state.loading.request && !store.state.request.items.length"
          class="skeleton-list"
        >
          <div class="skeleton-card" v-for="n in 3" :key="n"></div>
        </div>
        <div v-else-if="!store.state.request.items.length" class="empty-state">
          Nenhum exame adicionado até o momento.
        </div>

        <div v-else class="grouped-list">
          <div v-for="(packages, group) in store.groupedItems()" :key="group" class="group-block">
            <div class="group-pill">{{ group }}</div>
            <div v-for="(items, packageName) in packages" :key="packageName" class="package-block">
              <div class="package-header">
                <div>
                  <strong>{{ packageName }}</strong>
                  <span v-if="items[0]?.package_name_snapshot" class="muted">Pacote</span>
                </div>
                <span class="badge">{{ items.length }} exame(s)</span>
              </div>
              <ul class="items-list">
                <li v-for="item in items" :key="item.id">
                  <div class="item-body">
                    <div class="item-name">{{ item.name_snapshot }}</div>
                    <div class="item-controls">
                      <div class="control">
                        <label>Lateralidade</label>
                        <select
                          v-model="item.laterality"
                          @change="handleItemChange(item.id, { laterality: item.laterality })"
                        >
                          <option value="">-</option>
                          <option v-for="opt in lateralityOptions" :key="opt" :value="opt">
                            {{ opt }}
                          </option>
                        </select>
                      </div>
                      <div class="control control--comment">
                        <label>Comentário</label>
                        <textarea
                          v-model="item.comment"
                          rows="2"
                          @blur="handleItemChange(item.id, { comment: item.comment })"
                        ></textarea>
                      </div>
                    </div>
                  </div>
                  <button class="btn btn-danger" type="button" @click="store.removeItem(item.id)">
                    Remover
                  </button>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </section>

    <ExamSelectModal :visible="showExamModal" @close="showExamModal = false" />
    <ExamPackageModal :visible="showPackageModal" @close="showPackageModal = false" />
    <ExamCreateModal :visible="showExamCreateModal" @close="showExamCreateModal = false" />
    <ExamPackageCreateModal :visible="showPackageCreateModal" @close="showPackageCreateModal = false" />
  </div>
</template>

<script>
import store from '@/store/requestStore'
import ExamActionsBar from '@/components/ExamActionsBar.vue'
import ExamSelectModal from '@/components/ExamSelectModal.vue'
import ExamPackageModal from '@/components/ExamPackageModal.vue'
import ExamCreateModal from '@/components/ExamCreateModal.vue'
import ExamPackageCreateModal from '@/components/ExamPackageCreateModal.vue'

export default {
  name: 'ExamRequestView',
  components: {
    ExamActionsBar,
    ExamSelectModal,
    ExamPackageModal,
    ExamCreateModal,
    ExamPackageCreateModal
  },
  data: () => ({
    store,
    lateralityOptions: ['OD', 'OE', 'AO'],
    showExamModal: false,
    showPackageModal: false,
    showExamCreateModal: false,
    showPackageCreateModal: false
  }),
  mounted() {
    this.store.fetchExams()
    this.store.fetchPackages()
  },
  methods: {
    async handleSave() {
      await store.saveRequest()
      store.pushNotification({ type: 'success', message: 'Solicitação salva com sucesso.' })
    },
    async handleSearch(term) {
      await Promise.all([store.fetchExams(term), store.fetchPackages(term)])
    },
    async handleItemChange(itemId, changes) {
      await store.updateItem(itemId, changes)
    }
  }
}
</script>

<style scoped>
.request-form {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 16px 24px;
}

.form-row {
  display: flex;
  flex-direction: column;
}

.form-row label {
  font-size: 13px;
  font-weight: 600;
  margin-bottom: 6px;
  color: var(--color-muted);
}

input,
textarea {
  border: 1px solid var(--color-border);
  border-radius: 8px;
  padding: 10px 12px;
  font-size: 14px;
  transition: border-color 0.2s, box-shadow 0.2s;
}

input:focus,
textarea:focus {
  outline: none;
  border-color: var(--color-secondary);
  box-shadow: 0 0 0 3px rgba(15, 142, 199, 0.15);
}

textarea {
  resize: vertical;
}

.form-row:nth-child(5),
.form-row:nth-child(6) {
  grid-column: span 2;
}

.form-actions {
  grid-column: span 2;
  display: flex;
  gap: 12px;
  justify-content: flex-end;
}

.toast-stack {
  position: fixed;
  top: 24px;
  right: 24px;
  display: flex;
  flex-direction: column;
  gap: 12px;
  z-index: 1010;
}

.toast {
  min-width: 260px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 12px 16px;
  border-radius: 12px;
  color: #fff;
  box-shadow: 0 18px 36px rgba(15, 40, 61, 0.18);
  font-weight: 500;
}

.toast button {
  border: none;
  background: transparent;
  font-size: 18px;
  cursor: pointer;
  color: inherit;
}

.toast--success {
  background: linear-gradient(135deg, #0d9488, #14b8a6);
}

.toast--error {
  background: linear-gradient(135deg, #dc2626, #ef4444);
}

.toast--info {
  background: linear-gradient(135deg, #0f8ec7, #3ba7dd);
}

@media (max-width: 640px) {
  .toast-stack {
    top: auto;
    bottom: 16px;
    right: 16px;
    left: 16px;
  }
}

.btn-link {
  border: none;
  color: var(--color-secondary);
  background: transparent;
  padding: 0;
}

.empty-state {
  padding: 16px;
  border: 1px dashed var(--color-border);
  border-radius: 12px;
  text-align: center;
  color: var(--color-muted);
}

.skeleton-list {
  display: flex;
  flex-direction: column;
  gap: 16px;
}

.skeleton-card {
  height: 88px;
  border-radius: 16px;
  background: linear-gradient(90deg, rgba(213, 224, 235, 0.35) 25%, rgba(213, 224, 235, 0.6) 50%, rgba(213, 224, 235, 0.35) 75%);
  background-size: 200% 100%;
  animation: shimmer 1.4s ease infinite;
}

@keyframes shimmer {
  from {
    background-position: 200% 0;
  }
  to {
    background-position: -200% 0;
  }
}

.grouped-list {
  display: flex;
  flex-direction: column;
  gap: 16px;
}

.group-pill {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 6px 14px;
  border-radius: 999px;
  background: rgba(1, 77, 130, 0.1);
  color: var(--color-primary);
  font-weight: 600;
  margin-bottom: 12px;
  font-size: 13px;
}

.package-block {
  border: 1px solid rgba(15, 142, 199, 0.2);
  border-radius: 16px;
  padding: 16px 18px;
  background: linear-gradient(135deg, rgba(250, 253, 255, 0.9), #fff);
  box-shadow: 0 10px 20px rgba(15, 142, 199, 0.08);
}

.package-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 14px;
}

.package-header strong {
  display: block;
  font-size: 16px;
  color: var(--color-dark);
}

.badge {
  display: inline-flex;
  padding: 4px 10px;
  border-radius: 999px;
  background: rgba(15, 142, 199, 0.16);
  color: var(--color-primary);
  font-size: 12px;
  font-weight: 600;
}

.items-list {
  list-style: none;
  margin: 0;
  padding: 0;
  display: flex;
  flex-direction: column;
  gap: 12px;
}

.items-list li {
  display: flex;
  gap: 18px;
  padding: 16px;
  border-radius: 14px;
  background: rgba(246, 251, 255, 0.9);
  border: 1px solid rgba(213, 224, 235, 0.5);
}



.item-body {
  flex: 1;
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.item-name {
  font-weight: 600;
}

.item-controls {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 12px 16px;
  background: #fff;
  border-radius: 12px;
  padding: 12px;
  border: 1px solid rgba(15, 142, 199, 0.12);
}

.control {
  display: flex;
  flex-direction: column;
  gap: 6px;
}

.control label {
  font-size: 12px;
  font-weight: 600;
  color: var(--color-muted);
}

.control select,
.control textarea {
  border: 1px solid var(--color-border);
  border-radius: 8px;
  padding: 8px 10px;
  font-size: 13px;
  resize: vertical;
}

.control select:focus,
.control textarea:focus {
  outline: none;
  border-color: var(--color-secondary);
  box-shadow: 0 0 0 3px rgba(15, 142, 199, 0.15);
}

.control--comment {
  grid-column: span 1;
}

.btn-link {
  align-self: flex-start;
}

@media (max-width: 768px) {
  .request-form {
    grid-template-columns: 1fr;
  }

  .form-row:nth-child(5),
  .form-row:nth-child(6),
  .form-actions {
    grid-column: auto;
  }

  .item-controls {
    grid-template-columns: 1fr;
  }
}

@media (max-width: 1024px) {
  .request-form {
    grid-template-columns: 1fr;
  }

  .form-row:nth-child(5),
  .form-row:nth-child(6),
  .form-actions {
    grid-column: auto;
  }
}
</style>
