<template>
  <div class="exams-table">
    <!-- Header -->
    <div class="table-header">
      <div class="col-exam">Exame</div>
      <div class="col-laterality">Lateralidade</div>
      <div class="col-comment">Comentário</div>
      <div class="col-impression">Impressão</div>
      <div class="col-actions"></div>
    </div>

    <!-- Exam Rows -->
    <div 
      v-for="exam in exams"
      :key="getExamKey(exam)"
      class="table-row"
    >
      <div class="col-exam">
        <span class="exam-name">{{ exam.name }}</span>
      </div>
      
      <div class="col-laterality">
        <v-select
          v-model="exam.laterality"
          :items="lateralityOptions"
          placeholder="Lateralidade"
          dense
          outlined
          class="table-select"
          hide-details
          append-icon=""
          @change="onExamUpdate(exam)"
        >
          <template v-slot:append>
            <i class="pi pi-chevron-down dropdown-icon" style="font-size: 12px;"></i>
          </template>
        </v-select>
      </div>
      
      <div class="col-comment">
        <v-text-field
          v-model="exam.comment"
          placeholder="Descrever"
          dense
          outlined
          class="table-input"
          hide-details
          @input="onExamUpdate(exam)"
        />
      </div>
      
      <div class="col-impression">
        <v-select
          v-model="exam.group"
          :items="groupOptions"
          dense
          flat
          solo
          class="table-select-borderless"
          hide-details
          append-icon=""
          @change="onExamUpdate(exam)"
        >
          <template v-slot:append>
            <i class="pi pi-chevron-down dropdown-icon" style="font-size: 12px;"></i>
          </template>
        </v-select>
      </div>
      
      <div class="col-actions">
        <v-btn 
          icon 
          small
          @click="removeExam(exam.id)"
          class="action-btn trash-btn"
        >
          <i class="pi pi-trash trash-icon" style="font-size: 14px;"></i>
        </v-btn>
      </div>
    </div>

    <!-- Observation Row -->
    <div v-if="exams.length > 0" class="observation-row">
      <div class="observation-label">Observação:</div>
      <div class="observation-field">
        <v-text-field
          v-model="observation"
          :placeholder="isEditable ? 'Observações gerais sobre os exames' : 'Observações do pacote'"
          dense
          outlined
          class="observation-input"
          hide-details
          @input="onObservationUpdate"
        />
      </div>
    </div>

    <!-- Empty State -->
    <div v-if="exams.length === 0" class="empty-state">
      <div class="empty-message">
        <span>{{ emptyMessage }}</span>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'ExamTable',
  props: {
    exams: {
      type: Array,
      required: true,
      default: () => []
    },
    lateralityOptions: {
      type: Array,
      required: true,
      default: () => []
    },
    groupOptions: {
      type: Array,
      required: true,
      default: () => []
    },
    emptyMessage: {
      type: String,
      default: 'Nenhum exame selecionado.'
    },
    keyPrefix: {
      type: String,
      default: 'exam'
    },
    observation: {
      type: String,
      default: ''
    },
    isEditable: {
      type: Boolean,
      default: true
    }
  },
  methods: {
    getExamKey(exam) {
      return `${this.keyPrefix}-${exam.id}`
    },
    
    removeExam(examId) {
      this.$emit('remove-exam', examId)
    },
    
    onExamUpdate(exam) {
      this.$emit('exam-updated', exam)
    },
    
    onObservationUpdate() {
      this.$emit('observation-updated', this.observation)
    }
  }
}
</script>

<style scoped>
@import url('https://unpkg.com/primeicons@7.0.0/primeicons.css');

/* PrimeIcons fallback */
@font-face {
  font-family: 'primeicons';
  src: url('https://unpkg.com/primeicons@7.0.0/fonts/primeicons.eot');
  src: url('https://unpkg.com/primeicons@7.0.0/fonts/primeicons.eot?#iefix') format('embedded-opentype'),
       url('https://unpkg.com/primeicons@7.0.0/fonts/primeicons.woff2') format('woff2'),
       url('https://unpkg.com/primeicons@7.0.0/fonts/primeicons.woff') format('woff'),
       url('https://unpkg.com/primeicons@7.0.0/fonts/primeicons.ttf') format('truetype');
  font-weight: normal;
  font-style: normal;
  font-display: auto;
}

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

/* Table */
.exams-table {
  background: #FFFFFF;
}

.table-header {
  display: grid;
  grid-template-columns: 1fr 160px 1fr 120px 40px;
  gap: 12px;
  padding: 12px 0px 8px 0px;
  border-bottom: 1px solid #e0e5f4;
  font-size: 13px;
  color: #646d88;
  font-weight: 600;
  font-family: 'Inter', sans-serif !important;
}

.table-row {
  display: grid;
  grid-template-columns: 1fr 160px 1fr 120px 40px;
  gap: 12px;
  padding: 12px 0px;
  border-bottom: 1px solid #e0e5f4;
  align-items: center;
}

.exam-name {
  font-size: 14px;
  color: #838aa0;
  font-weight: 500;
  font-family: 'Inter', sans-serif !important;
}

.table-select,
.table-input {
  font-size: 13px;
}

.table-select >>> .v-input__control,
.table-input >>> .v-input__control {
  min-height: 32px !important;
}

.table-select >>> .v-select__selection,
.table-input >>> input {
  font-size: 13px !important;
}

.action-btn {
  margin: 0 !important;
  width: 32px !important;
  height: 32px !important;
}

.trash-btn {
  background: transparent !important;
}

.trash-btn .trash-icon {
  color: #de4e50 !important;
  font-size: 18px !important;
}

.trash-btn:hover {
  background: rgba(222, 78, 80, 0.1) !important;
}

.dropdown-icon {
  color: #7f91d2 !important;
  font-size: 14px !important;
  pointer-events: none;
}

/* Centralizar setas dos selects */
.table-select >>> .v-input__append-inner {
  display: flex !important;
  align-items: center !important;
  height: 100% !important;
  margin-top: 0 !important;
}

.table-select-borderless {
  width: 100%;
}

.table-select-borderless >>> .v-input__control {
  background: transparent !important;
  border: none !important;
  box-shadow: none !important;
  min-height: 18px !important;
}

.table-select-borderless >>> .v-input__slot {
  background: transparent !important;
  border: none !important;
  box-shadow: none !important;
  padding: 0 !important;
  margin: 0 !important;
}

.table-select-borderless >>> .v-select__selection {
  color: #646d88 !important;
  font-weight: 600 !important;
  font-size: 13px !important;
}

/* Field borders and backgrounds */
.table-select >>> .v-input__control,
.table-input >>> .v-input__control {
  background: #FFFFFF !important;
  border-color: #e0e5f4 !important;
}

.table-select >>> .v-input__slot {
  padding-left: 8px !important;
  padding-right: 8px !important;
}

.table-select >>> .v-input__slot fieldset,
.table-input >>> .v-input__slot fieldset {
  border-color: #e0e5f4 !important;
}

/* Hide details div */
.table-select >>> .v-text-field__details,
.table-input >>> .v-text-field__details {
  display: none !important;
}

/* Placeholder colors */
.table-select >>> .v-select__selection,
.table-input >>> input::placeholder {
  color: #bbc4d0 !important;
}

.table-select >>> .v-input__placeholder,
.table-input >>> .v-text-field__placeholder {
  color: #bbc4d0 !important;
}

.empty-state {
  padding: 32px;
  text-align: center;
}

.empty-message {
  color: #9e9e9e;
  font-size: 14px;
  font-style: italic;
}

/* Observation Row */
.observation-row {
  display: flex;
  flex-direction: column;
  gap: 8px;
  padding: 16px 0px;
  border-top: 1px solid #e0e5f4;
  margin-top: 8px;
}

.observation-label {
  font-size: 13px;
  color: #505c85;
  font-weight: 600;
  font-family: 'Inter', sans-serif !important;
}

.observation-field {
  width: 100%;
}

.observation-input >>> .v-input__control {
  background: #FFFFFF !important;
  border-color: #e0e5f4 !important;
}

.observation-input >>> .v-input__slot fieldset {
  border-color: #e0e5f4 !important;
}

.observation-input >>> .v-text-field__details {
  display: none !important;
}

.observation-input >>> input::placeholder {
  color: #bbc4d0 !important;
}

.observation-input >>> input {
  color: #989ead !important;
}

/* Cor global para todos os inputs e selects */
.table-select >>> input,
.table-input >>> input,
.observation-input >>> input {
  color: #989ead !important;
}

.table-select >>> .v-select__selection {
  color: #989ead !important;
}

.table-select >>> .v-list-item__title {
  color: #989ead !important;
}

</style>
