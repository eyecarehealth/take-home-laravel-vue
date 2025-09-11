<template>
  <v-dialog v-model="showModal" max-width="600px" persistent>
    <v-card class="create-exam-modal">
      <!-- Header -->
      <div class="modal-header">
        <h2 class="modal-title">Criar novo exame</h2>
        <v-btn icon small class="close-btn" @click="closeModal">
          <i class="pi pi-times"></i>
        </v-btn>
      </div>

      <div class="modal-content">
        <!-- Exam Name -->
        <div class="mb-6">
          <label class="field-label">Nome do Exame</label>
          <v-text-field
            v-model="examName"
            placeholder="Nome do exame"
            outlined
            dense
            class="form-field"
            hide-details="auto"
            :error-messages="errors.examName"
          ></v-text-field>
        </div>

        <!-- Group -->
        <div class="mb-6">
          <label class="field-label">Grupo de Impressão</label>
          <v-select
            v-model="examGroup"
            :items="groupOptions"
            placeholder="Selecione o grupo"
            outlined
            dense
            class="form-field"
            hide-details="auto"
            :error-messages="errors.examGroup"
          ></v-select>
        </div>

        <!-- Laterality -->
        <div class="mb-6">
          <label class="field-label">Lateralidade (Opcional)</label>
          <v-select
            v-model="examLaterality"
            :items="lateralityOptions"
            item-text="text"
            item-value="value"
            placeholder="Selecionar Lateralidade"
            outlined
            dense
            class="form-field"
            hide-details
            clearable
          ></v-select>
        </div>

        <!-- Comment -->
        <div class="mb-6">
          <label class="field-label">Comentário (Opcional)</label>
          <v-textarea
            v-model="examComment"
            placeholder="Comentário adicional sobre o exame"
            outlined
            dense
            rows="3"
            class="form-field"
            hide-details
          ></v-textarea>
        </div>
      </div>

      <!-- Footer -->
      <div class="modal-footer">
        <v-btn
          class="cancel-btn"
          @click="closeModal"
        >
          Cancelar
        </v-btn>
        <v-btn
          class="save-exam-btn"
          :disabled="!canSave"
          :loading="isSaving"
          @click="saveExam"
        >
          Salvar Exame
        </v-btn>
      </div>
    </v-card>
  </v-dialog>
</template>

<script>
import axios from 'axios'

export default {
  name: 'ExamCreateModal',
  data() {
    return {
      showModal: true,
      examName: '',
      examGroup: '',
      examLaterality: null,
      examComment: '',
      isSaving: false,
      errors: {
        examName: [],
        examGroup: []
      },
      groupOptions: [
        'Grupo 1',
        'Grupo 2',
        'Grupo 3',
        'Grupo 4',
        'Grupo 5'
      ],
      lateralityOptions: [
        { text: 'OD (Olho Direito)', value: 'OD' },
        { text: 'OE (Olho Esquerdo)', value: 'OE' },
        { text: 'Ambos os olhos', value: 'AO' }
      ]
    }
  },
  computed: {
    canSave() {
      return this.examName.trim().length > 0 && this.examGroup.trim().length > 0
    }
  },
  methods: {
    async saveExam() {
      this.errors.examName = []
      this.errors.examGroup = []

      if (!this.examName.trim()) {
        this.errors.examName.push('Nome do exame é obrigatório')
        return
      }

      if (!this.examGroup.trim()) {
        this.errors.examGroup.push('Grupo de impressão é obrigatório')
        return
      }

      this.isSaving = true

      try {
        const examData = {
          name: this.examName.trim(),
          group: this.examGroup,
          laterality: this.examLaterality,
          comment: this.examComment.trim() || null
        }

        const response = await axios.post('http://localhost:8000/api/exams', examData, {
          timeout: 10000
        })

        
        this.$emit('exam-created', response.data)
        this.closeModal()
        
      } catch (error) {
        console.error('Erro ao criar exame:', error)
        console.error('Detalhes do erro:', error.response?.data)
        
        let errorMessage = 'Erro ao criar exame. Tente novamente.'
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

.create-exam-modal {
  font-family: 'Inter', sans-serif !important;
  background: #f8f8fc !important;
  border-radius: 8px !important;
  border: 1px solid #e0e5f4 !important;
}

.modal-header {
  background: transparent;
  padding: 12px 20px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  border-bottom: 1px solid #e0e5f4;
}

.modal-title {
  font-size: 18px;
  font-weight: 600;
  color: #223168;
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
  color: #555e7c;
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
  color: #555e7c !important;
}

.form-field >>> .v-select__selection {
  color: #555e7c !important;
}

.modal-footer {
  background: #f8f8fc;
  padding: 20px;
  border-top: 1px solid #e0e5f4;
  display: flex;
  justify-content: flex-end;
  gap: 12px;
}

.cancel-btn {
  background: #FFFFFF !important;
  color: #017bff !important;
  font-weight: 500 !important;
  text-transform: none !important;
  border-radius: 8px !important;
  border: 1px solid #7e98f6 !important;
  height: 40px !important;
  font-family: 'Inter', sans-serif !important;
  font-size: 14px !important;
  padding: 0 24px !important;
}

.save-exam-btn {
  background: #0e3de2 !important;
  color: white !important;
  font-weight: 500 !important;
  text-transform: none !important;
  border-radius: 8px !important;
  height: 40px !important;
  padding: 0 24px !important;
  font-family: 'Inter', sans-serif !important;
  font-size: 14px !important;
}

.save-exam-btn:disabled {
  background: #7894f7 !important;
  opacity: 1 !important;
  color: white !important;
}
</style>