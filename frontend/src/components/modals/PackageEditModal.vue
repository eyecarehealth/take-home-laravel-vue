<template>
  <v-dialog v-model="showModal" max-width="800px" persistent>
    <v-card class="edit-package-modal">
      <!-- Header -->
      <div class="modal-header">
        <h2 class="modal-title">Editar pacote de exames</h2>
        <v-btn icon small class="close-btn" @click="closeModal">
          <i class="pi pi-times"></i>
        </v-btn>
      </div>

      <div class="modal-content">
        <!-- Package Name -->
        <div class="mb-6">
          <label class="field-label">Nome do Pacote de Exames</label>
          <v-text-field
            v-model="packageName"
            placeholder="Nome"
            outlined
            dense
            class="form-field"
            hide-details="auto"
            :error-messages="errors.packageName"
          ></v-text-field>
        </div>

        <!-- Observation -->
        <div class="mb-6">
          <label class="field-label">Observação</label>
          <v-text-field
            v-model="observation"
            placeholder="Observação"
            outlined
            dense
            class="form-field"
            hide-details
          ></v-text-field>
        </div>

        <!-- Exams Section -->
        <div class="mb-6">
          <label class="field-label">Exames</label>
          <v-select
            v-model="selectedExamId"
            :items="availableExams"
            item-text="name"
            item-value="id"
            placeholder="Selecione um exame"
            outlined
            dense
            class="form-field"
            hide-details
          ></v-select>
        </div>

        <!-- Laterality and Comment Section -->
        <div class="d-flex gap-4 mb-4">
          <v-select
            v-model="examLaterality"
            :items="lateralityOptions"
            item-text="text"
            item-value="value"
            placeholder="Selecionar Lateralidade"
            outlined
            dense
            class="form-field flex-grow-1"
            hide-details
          ></v-select>
          
          <v-text-field
            v-model="examComment"
            placeholder="Insira um comentário"
            outlined
            dense
            class="form-field flex-grow-1"
            hide-details
          ></v-text-field>
          
          <v-btn
            color="primary"
            class="add-exam-btn"
            :disabled="!selectedExamId"
            @click="addExamToPackage"
          >
            Adicionar Exame
          </v-btn>
        </div>

        <!-- Exams Table -->
        <div v-if="packageExams.length > 0" class="exams-table-section">
          <div class="table-header">
            <div class="header-col">Exames</div>
            <div class="header-col">Lateralidade</div>
            <div class="header-col">Comentário</div>
            <div class="header-col-action">Ações</div>
          </div>
          
          <div class="table-body">
            <div 
              v-for="(exam, index) in packageExams" 
              :key="`exam-${index}`"
              class="table-row"
            >
              <div class="table-col exam-name">{{ exam.name }}</div>
              <div class="table-col">{{ exam.laterality || '-' }}</div>
              <div class="table-col">{{ exam.comment || '-' }}</div>
              <div class="table-col-action">
                <v-btn icon small class="remove-exam-btn" @click="removeExam(index)">
                  <i class="pi pi-trash" style="font-size: 12px; color: #f44336;"></i>
                </v-btn>
              </div>
            </div>
          </div>
        </div>

        <!-- Empty State -->
        <div v-if="packageExams.length === 0" class="empty-exams-state">
          <i class="pi pi-inbox" style="font-size: 48px; color: #9e9e9e;"></i>
          <div class="text-body-1 grey--text mt-4">Nenhum exame adicionado ainda</div>
        </div>
      </div>

      <!-- Footer -->
      <div class="modal-footer">
        <v-btn
          class="save-package-btn"
          :disabled="!canSave"
          :loading="isSaving"
          @click="updatePackage"
        >
          Atualizar Pacote
        </v-btn>
      </div>
    </v-card>
  </v-dialog>
</template>

<script>
import axios from 'axios'
import ExamService from '../../services/ExamService.js'
import PackageService from '../../services/PackageService.js'

export default {
  name: 'PackageEditModal',
  props: {
    packageData: {
      type: Object,
      required: true
    }
  },
  data() {
    return {
      showModal: true,
      packageName: '',
      observation: '',
      selectedExamId: null,
      examLaterality: null,
      examComment: '',
      packageExams: [],
      availableExams: [],
      isSaving: false,
      errors: {
        packageName: []
      },
      lateralityOptions: [
        { text: 'OD (Olho Direito)', value: 'OD' },
        { text: 'OE (Olho Esquerdo)', value: 'OE' },
        { text: 'Ambos os olhos', value: 'AO' }
      ]
    }
  },
  computed: {
    canSave() {
      return this.packageName.trim().length > 0 && this.packageExams.length > 0
    }
  },
  async mounted() {
    await this.loadAvailableExams()
    this.initializeData()
    // Listen for new exams created in other components
    window.addEventListener('exam-created', this.handleNewExam)
  },
  beforeDestroy() {
    window.removeEventListener('exam-created', this.handleNewExam)
  },
  methods: {
    async loadAvailableExams() {
      this.availableExams = await ExamService.getExams()
    },

    initializeData() {
      this.packageName = this.packageData.name || ''
      this.observation = this.packageData.observations || ''
      
      // Initialize package exams from the existing data
      if (this.packageData.exams && Array.isArray(this.packageData.exams)) {
        this.packageExams = this.packageData.exams.map(exam => ({
          id: exam.id,
          name: exam.name,
          laterality: exam.laterality || null,
          comment: exam.comment || '',
          group: exam.group || 'Grupo 1'
        }))
      }
    },


    addExamToPackage() {
      if (!this.selectedExamId) return

      const selectedExam = this.availableExams.find(exam => exam.id === this.selectedExamId)
      if (!selectedExam) return

      // Check if exam already exists
      const existingExam = this.packageExams.find(exam => exam.id === this.selectedExamId)
      if (existingExam) {
        alert('Este exame já foi adicionado ao pacote')
        return
      }

      const newExam = {
        id: selectedExam.id,
        name: selectedExam.name,
        laterality: this.examLaterality,
        comment: this.examComment,
        group: 'Grupo 1' // Default group
      }

      this.packageExams.push(newExam)

      // Reset form
      this.selectedExamId = null
      this.examLaterality = null
      this.examComment = ''
    },

    async updatePackage() {
      this.errors.packageName = []

      if (!this.packageName.trim()) {
        this.errors.packageName.push('Nome do pacote é obrigatório')
        return
      }

      if (this.packageExams.length === 0) {
        alert('Adicione pelo menos um exame ao pacote')
        return
      }

      this.isSaving = true

      try {
        const packageData = {
          name: this.packageName.trim(),
          observations: this.observation.trim() || null,
          exams: this.packageExams
        }

        const updatedPackage = await PackageService.updatePackage(this.packageData.id, packageData)
        this.$emit('package-updated', updatedPackage)
        this.closeModal()
        
      } catch (error) {
        console.error('Erro ao atualizar pacote:', error)
        console.error('Detalhes do erro:', error.response?.data)
        
        let errorMessage = 'Erro ao atualizar pacote. Tente novamente.'
        if (error.response?.data?.message) {
          errorMessage = error.response.data.message
        } else if (error.response?.data?.errors) {
          errorMessage = Object.values(error.response.data.errors).flat().join(', ')
        }
        
        alert(errorMessage)
      } finally {
        this.isSaving = false
      }
    },

    removeExam(index) {
      this.packageExams.splice(index, 1)
    },

    async handleNewExam(event) {
      const newExam = event.detail
      // Atualiza a lista de exames disponíveis
      this.availableExams = await ExamService.getExams()
    },

    closeModal() {
      this.showModal = false
      this.$emit('close')
    }
  }
}
</script>

<style scoped>
@import url('https://unpkg.com/primeicons@7.0.0/primeicons.css');

.pi {
  font-family: 'primeicons' !important;
  font-style: normal;
  font-weight: normal !important;
  font-variant: normal;
  text-transform: none;
  line-height: 1;
  display: inline-block;
  -webkit-font-smoothing: antialiased;
  -moz-osx-font-smoothing: grayscale;
}

.edit-package-modal {
  font-family: 'Inter', sans-serif !important;
  background: #f8f8fc !important;
  border-radius: 8px !important;
  border: 1px solid #e0e5f4 !important;
}

.modal-header {
  background: #f8f8fc;
  padding: 12px 20px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  border-bottom: 1px solid #e0e5f4;
}

.modal-title {
  font-size: 18px;
  font-weight: 600;
  color: #1e2a4a;
  margin: 0;
}

.close-btn {
  background: transparent !important;
  color: #8798d5 !important;
  width: 32px !important;
  height: 32px !important;
}

.close-btn i {
  font-size: 16px;
}

.modal-content {
  padding: 20px;
  background: #f8f8fc;
}

.field-label {
  display: block;
  font-weight: 600;
  font-size: 14px;
  color: #1e2a4a;
  margin-bottom: 8px;
}

.form-field {
  margin-bottom: 0 !important;
}

.form-field >>> .v-input__control {
  background: #FFFFFF !important;
  border-radius: 8px !important;
  border-color: #e0e5f4 !important;
}

.form-field >>> .v-input__slot {
  padding-left: 12px !important;
  padding-right: 12px !important;
}

.form-field >>> .v-input__slot fieldset {
  border-color: #e0e5f4 !important;
  border-radius: 8px !important;
}

.form-field >>> input {
  color: #989ead !important;
}

.form-field >>> .v-select__selection {
  color: #989ead !important;
}

.add-exam-btn {
  background: #305bf2 !important;
  color: #d9e1fc !important;
  font-weight: 500 !important;
  text-transform: none !important;
  border-radius: 4px !important;
  height: 40px !important;
  white-space: nowrap;
  font-family: 'Inter', sans-serif !important;
}

.exams-table-section {
  border: 1px solid #e0e5f4;
  border-radius: 8px;
  overflow: hidden;
  margin-top: 16px;
  background: #FFFFFF;
}

.table-header {
  display: grid;
  grid-template-columns: 1fr 150px 200px 60px;
  background-color: #f8f8fc;
  border-bottom: 1px solid #e0e5f4;
}

.header-col {
  padding: 12px 16px;
  font-weight: 600;
  font-size: 14px;
  color: #1e2a4a;
}

.table-body {
  max-height: 300px;
  overflow-y: auto;
  background: #FFFFFF;
}

.table-row {
  display: grid;
  grid-template-columns: 1fr 150px 200px 60px;
  border-bottom: 1px solid #f0f2f8;
}

.table-row:last-child {
  border-bottom: none;
}

.table-col {
  padding: 12px 16px;
  font-size: 14px;
  color: #989ead;
  display: flex;
  align-items: center;
}

.exam-name {
  font-weight: 500;
  color: #1e2a4a;
}

.header-col-action {
  padding: 12px 16px;
  font-weight: 600;
  font-size: 14px;
  color: #1e2a4a;
  text-align: center;
}

.table-col-action {
  padding: 12px 16px;
  font-size: 14px;
  color: #989ead;
  display: flex;
  align-items: center;
  justify-content: center;
}

.remove-exam-btn {
  width: 28px !important;
  height: 28px !important;
  border-radius: 4px !important;
  background: #f0f2f8 !important;
  color: #8798d5 !important;
}

.remove-exam-btn i {
  color: #f44336 !important;
  font-size: 12px;
}

.empty-exams-state {
  text-align: center;
  padding: 40px 20px;
  border: 2px dashed #e0e5f4;
  border-radius: 8px;
  margin-top: 16px;
  background: #FFFFFF;
}

.empty-exams-state i {
  color: #8798d5;
}

.empty-exams-state .text-body-1 {
  color: #989ead !important;
}

.modal-footer {
  background: #f8f8fc;
  padding: 20px;
  border-top: 1px solid #e0e5f4;
  display: flex;
  justify-content: flex-end;
}

.save-package-btn {
  background: #305bf2 !important;
  color: #d9e1fc !important;
  font-weight: 500 !important;
  text-transform: none !important;
  border-radius: 4px !important;
  height: 40px !important;
  padding: 0 24px !important;
  font-family: 'Inter', sans-serif !important;
  font-size: 14px !important;
}

.gap-4 {
  gap: 16px;
}

.mb-6 {
  margin-bottom: 24px;
}

.mb-4 {
  margin-bottom: 16px;
}

.d-flex {
  display: flex;
}

.flex-grow-1 {
  flex-grow: 1;
}
</style>