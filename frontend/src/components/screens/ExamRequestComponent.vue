<template>
  <div class="exam-selection-container">
    
    <!-- Main Card -->
    <v-card class="exam-selection-card" elevation="2">
      <!-- Header -->
      <div class="card-header">
        <h2 class="header-title">Solicitação de exames</h2>
        <div class="header-actions">
          <v-btn icon small class="header-btn" @click="openCreateExamModal">
            <i class="pi pi-file-plus" style="font-size: 16px;"></i>
          </v-btn>
          <v-btn icon small class="header-btn" @click="downloadPDF">
            <i class="pi pi-file" style="font-size: 16px;"></i>
          </v-btn>
          <v-btn icon small class="header-btn close-btn">
            <i class="pi pi-trash" style="font-size: 16px;"></i>
          </v-btn>
        </div>
      </div>

      <!-- Content -->
      <div class="card-content">
        <!-- Search and Package Button -->
        <div class="top-section">
          <v-select
            v-model="selectedExamId"
            :items="availableExamOptions"
            item-text="name"
            item-value="id"
            placeholder="Selecionar exame"
            outlined
            dense
            class="search-field"
            @change="addExamFromSelect"
            clearable
            searchable
            filterable
            append-icon=""
            :menu-props="{ closeOnContentClick: true }"
          >
            <template v-slot:prepend-inner>
              <i class="pi pi-search search-icon" style="font-size: 16px;"></i>
            </template>
            <template v-slot:append>
              <i class="pi pi-chevron-down dropdown-icon" style="font-size: 12px;"></i>
            </template>
          </v-select>
          
          <v-btn 
            class="package-btn" 
            color="primary"
            @click="showPackageModal = true"
          >
            Pacote de exames
          </v-btn>
        </div>

        <!-- Exames Avulsos Section -->
        <div v-if="selectedExams.length > 0" class="exames-section">
          <div class="section-header">
            <div class="section-title">
              Exames avulsos
            </div>
            <div class="section-controls">
              <span class="impression-label">Impressão:</span>
              <v-select
                v-model="defaultGroup"
                :items="groupOptions"
                dense
                flat
                solo
                class="group-select-borderless"
                hide-details
                append-icon=""
              >
                <template v-slot:append>
                  <i class="pi pi-chevron-down dropdown-icon" style="font-size: 12px;"></i>
                </template>
              </v-select>
              <span 
                class="remove-package"
                @click="removeAllExams"
              >
                Remover pacote
              </span>
            </div>
          </div>

          <!-- Exams Table -->
          <ExamTable
            :exams="selectedExams"
            :laterality-options="lateralityOptions"
            :group-options="groupOptions"
            empty-message="Nenhum exame selecionado. Use o campo de pesquisa acima para adicionar exames."
            key-prefix="exam"
            :observation="examsObservation"
            :is-editable="true"
            @remove-exam="removeExam"
            @exam-updated="onExamUpdated"
            @observation-updated="onExamsObservationUpdated"
          />
        </div>

        <!-- Package Sections -->
        <div 
          v-for="packageItem in selectedPackages" 
          :key="`package-${packageItem.id}`"
          class="exames-section package-section"
        >
          <div class="section-header">
            <div class="section-title">
              {{ packageItem.name }}
            </div>
            <div class="section-controls">
              <span class="impression-label">Impressão:</span>
              <v-select
                v-model="packageItem.defaultGroup"
                :items="groupOptions"
                dense
                flat
                solo
                class="group-select-borderless"
                hide-details
                append-icon=""
                @change="updatePackageGroup(packageItem.id, packageItem.defaultGroup)"
              >
                <template v-slot:append>
                  <i class="pi pi-chevron-down dropdown-icon" style="font-size: 12px;"></i>
                </template>
              </v-select>
              <span 
                class="remove-package"
                @click="removePackage(packageItem.id)"
              >
                Remover pacote
              </span>
            </div>
          </div>

          <!-- Package Exams Table -->
          <ExamTable
            :exams="packageItem.exams || []"
            :laterality-options="lateralityOptions"
            :group-options="groupOptions"
            empty-message="Este pacote não possui exames configurados"
            :key-prefix="`pkg-${packageItem.id}-exam`"
            :observation="packageItem.observations || ''"
            :is-editable="true"
            @exam-updated="onPackageExamUpdated"
            @observation-updated="(obs) => onPackageObservationUpdated(packageItem.id, obs)"
            @remove-exam="(examId) => removePackageExam(packageItem.id, examId)"
          />
        </div>
      </div>
    </v-card>

    <!-- Search Results Dropdown -->
    <div 
      v-if="showSearchResults && searchResults.length > 0"
      class="search-results"
    >
      <div 
        v-for="exam in searchResults" 
        :key="exam.id"
        class="search-result-item"
        @click="addExam(exam)"
      >
        {{ exam.name }}
      </div>
    </div>

    <!-- Package Modal -->
    <PackageSelectionModal 
      v-if="showPackageModal" 
      @close="showPackageModal = false"
      @select="addSelectedPackages"
    />

    <!-- Exam Create Modal -->
    <ExamCreateModal
      v-if="showCreateExamModal"
      @close="onCreateExamModalClose"
      @exam-created="onExamCreated"
    />
  </div>
</template>

<script>
import axios from 'axios'
import PackageSelectionModal from '../modals/PackageSelectionModal.vue'
import ExamCreateModal from '../modals/ExamCreateModal.vue'
import ExamTable from '../ui/ExamTable.vue'
import ExamService from '../../services/ExamService.js'
import PDFService from '../../services/PDFService.js'


export default {
  name: 'ExamRequestComponent',
  components: {
    PackageSelectionModal,
    ExamCreateModal,
    ExamTable
  },
  data() {
    return {
      searchTerm: '',
      selectedExamId: null,
      selectedExams: [],
      selectedPackages: [],
      availableExams: [],
      showPackageModal: false,
      showCreateExamModal: false,
      defaultGroup: 'Grupo 1',
      examsObservation: '',
      showSearchResults: false,
      groupOptions: [
        { text: 'Individual', value: 'Individual' },
        { text: 'Grupo 1', value: 'Grupo 1' },
        { text: 'Grupo 2', value: 'Grupo 2' },
        { text: 'Grupo 3', value: 'Grupo 3' },
        { text: 'Grupo 4', value: 'Grupo 4' },
        { text: 'Grupo 5', value: 'Grupo 5' }
      ],
      lateralityOptions: [
        { text: 'OD (Olho Direito)', value: 'OD' },
        { text: 'OE (Olho Esquerdo)', value: 'OE' },
        { text: 'Ambos os olhos', value: 'AO' }
      ]
    }
  },
  computed: {
    availableExamOptions() {
      return this.availableExams.filter(exam => 
        !this.selectedExams.find(selected => selected.id === exam.id)
      )
    },
    searchResults() {
      if (!this.searchTerm || this.searchTerm.length < 2) return []
      
      const term = this.searchTerm.toLowerCase()
      return this.availableExams.filter(exam => 
        exam.name.toLowerCase().includes(term) &&
        !this.selectedExams.find(selected => selected.id === exam.id)
      ).slice(0, 10)
    }
  },
  watch: {
    searchTerm() {
      this.showSearchResults = this.searchTerm.length >= 2
    }
  },
  async mounted() {
    await this.loadExamData()
  },
  methods: {
    async loadExamData() {
      this.availableExams = await ExamService.getExams()
    },
    
    addExamFromSelect() {
      if (this.selectedExamId) {
        const exam = this.availableExams.find(e => e.id === this.selectedExamId)
        if (exam) {
          this.addExam(exam)
          this.selectedExamId = null
        }
      }
    },
    
    addExam(exam) {
      if (!this.selectedExams.find(selected => selected.id === exam.id)) {
        this.selectedExams.push({
          id: exam.id,
          name: exam.name,
          laterality: exam.laterality || null,
          comment: exam.comment || '',
          group: exam.group || this.defaultGroup
        })
      }
      this.searchTerm = ''
      this.showSearchResults = false
    },
    
    removeExam(examId) {
      const index = this.selectedExams.findIndex(exam => exam.id === examId)
      if (index !== -1) {
        this.selectedExams.splice(index, 1)
      }
    },
    
    removeAllExams() {
      this.selectedExams = []
    },
    
    addSelectedPackages(packages) {
      packages.forEach(pkg => {
        const alreadyExists = this.selectedPackages.find(selected => selected.id === pkg.id)
        
        if (!alreadyExists) {
          const packageWithExams = {
            ...pkg,
            exams: pkg.exams || [],
            defaultGroup: 'Grupo 1'
          }
          this.selectedPackages.push(packageWithExams)
        }
      })
    },
    
    removePackage(packageId) {
      const index = this.selectedPackages.findIndex(pkg => pkg.id === packageId)
      if (index !== -1) {
        this.selectedPackages.splice(index, 1)
      }
    },
    
    updatePackageGroup(packageId, newGroup) {
      const packageIndex = this.selectedPackages.findIndex(pkg => pkg.id === packageId)
      if (packageIndex !== -1) {
        this.selectedPackages[packageIndex].defaultGroup = newGroup
      }
    },
    
    onExamUpdated() {
      // Método chamado quando um exame avulso é atualizado
    },
    
    onPackageExamUpdated() {
      // Método chamado quando um exame de pacote é atualizado
    },
    
    onExamsObservationUpdated(observation) {
      this.examsObservation = observation
    },
    
    onPackageObservationUpdated(packageId, observation) {
      const packageIndex = this.selectedPackages.findIndex(pkg => pkg.id === packageId)
      if (packageIndex !== -1) {
        this.selectedPackages[packageIndex].observations = observation
      }
    },
    
    removePackageExam(packageId, examId) {
      const packageIndex = this.selectedPackages.findIndex(pkg => pkg.id === packageId)
      if (packageIndex !== -1) {
        const examIndex = this.selectedPackages[packageIndex].exams.findIndex(exam => exam.id === examId)
        if (examIndex !== -1) {
          this.selectedPackages[packageIndex].exams.splice(examIndex, 1)
        }
      }
    },
    
    async downloadPDF() {
      if (this.selectedExams.length === 0 && this.selectedPackages.length === 0) {
        alert('Selecione pelo menos um exame ou pacote para gerar o PDF')
        return
      }
      
      try {
        const data = {
          selectedExams: this.selectedExams,
          selectedPackages: this.selectedPackages,
          patient_name: 'João Silva',
          doctor_name: 'Dr. Maria Santos',
          doctor_crm: '12345-SP'
        }
        
        await PDFService.generateExamReports(data)
        
      } catch (error) {
        alert('Erro ao gerar o PDF. Verifique o console para mais detalhes.')
      }
    },

    openCreateExamModal() {
      this.showCreateExamModal = true
    },

    onCreateExamModalClose() {
      this.showCreateExamModal = false
    },

    async onExamCreated(newExam) {
      this.showCreateExamModal = false
      
      // Adiciona o novo exame ao cache do serviço
      ExamService.addExamToCache(newExam)
      
      // Atualiza a lista local
      this.availableExams = await ExamService.getExams()
      
      // Adiciona o exame à lista de exames selecionados
      this.addExam(newExam)
      
      // Notifica outros componentes sobre o novo exame
      window.dispatchEvent(new CustomEvent('exam-created', { 
        detail: newExam 
      }))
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

.exam-selection-container {
  min-height: 100vh;
  background: #c9d0eb;
  padding: 20px;
  display: flex;
  justify-content: center;
  align-items: flex-start;
  font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
}

.exam-selection-card {
  width: 100%;
  max-width: 1000px;
  background: #f8f8fc !important;
  border-radius: 8px !important;
  border-left: 1px solid #e0e5f4 !important;
  border-right: 1px solid #e0e5f4 !important;
  border-bottom: 1px solid #e0e5f4 !important;
}

.card-header {
  background: #f8f8fc;
  padding: 12px 20px;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.header-title {
  margin: 0;
  font-size: 16px;
  font-weight: 600;
  color: #354789;
  font-family: 'Inter', sans-serif;
}

.header-actions {
  display: flex;
  gap: 8px;
}

.header-btn {
  width: 32px !important;
  height: 32px !important;
  background: #f1f3f4 !important;
}

.close-btn {
  background: transparent !important;
}

.close-btn i {
  color: #de4e50 !important;
}

.card-content {
  padding: 16px;
}

.top-section {
  display: flex;
  gap: 16px;
  align-items: flex-start;
  margin-bottom: 20px;
}

.search-field {
  flex: 1;
}

.package-btn {
  background: #305bf2 !important;
  color: #d9e1fc !important;
  font-weight: 500 !important;
  text-transform: none !important;
  border-radius: 4px !important;
  padding: 0 20px !important;
  height: 40px !important;
  margin-top: 0px !important;
  flex-shrink: 0;
}

.exames-section {
  border: 2px dashed #97abf6;
  border-radius: 8px;
  padding: 16px;
  background: #FFFFFF;
  margin-bottom: 16px;
}

.package-section {
  border: 2px dashed #97abf6 !important;
  background: #FFFFFF !important;
}

.section-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 12px;
  font-size: 14px;
}

.section-title {
  color: #2b4cbc;
  font-weight: 600;
}

.section-controls {
  display: flex;
  align-items: center;
  gap: 12px;
  font-size: 14px;
}

.impression-label {
  color: #646d88;
  font-weight: 600;
}

.group-select-borderless {
  width: 100px;
}

.group-select-borderless >>> .v-input__control {
  background: transparent !important;
  border: none !important;
  box-shadow: none !important;
  min-height: 18px !important;
}

.group-select-borderless >>> .v-input__slot {
  background: transparent !important;
  border: none !important;
  box-shadow: none !important;
  padding: 0 !important;
  margin: 0 !important;
}

.group-select-borderless >>> .v-select__selection {
  color: #646d88 !important;
  font-weight: 600 !important;
  font-size: 14px !important;
}

.remove-package {
  color: #f66b5f;
  cursor: pointer;
  font-size: 14px;
  font-weight: 500;
}

.search-icon {
  color: #8798d5 !important;
  font-size: 20px !important;
  margin-right: 8px;
}

.dropdown-icon {
  color: #7f91d2 !important;
  font-size: 14px !important;
  pointer-events: none;
}

.search-field >>> .v-input__append-inner,
.group-select >>> .v-input__append-inner {
  display: flex !important;
  align-items: center !important;
  height: 100% !important;
  margin-top: 0 !important;
}

.search-field >>> .v-input__control,
.group-select >>> .v-input__control {
  background: #FFFFFF !important;
  border-color: #e0e5f4 !important;
}

.search-field >>> .v-input__control {
  overflow: hidden !important;
  border-radius: 8px !important;
}

.search-field >>> .v-input__slot {
  padding-left: 8px !important;
  padding-right: 8px !important;
}

.search-field >>> .v-input__slot fieldset,
.group-select >>> .v-input__slot fieldset {
  border-color: #e0e5f4 !important;
}

.search-field >>> .v-input__slot fieldset {
  border-radius: 8px !important;
}

.search-field >>> .v-text-field__details,
.group-select >>> .v-text-field__details {
  display: none !important;
}

.search-field >>> input,
.group-select >>> input,
.table-select >>> input,
.table-input >>> input {
  color: #989ead !important;
}

.search-field >>> .v-select__selection,
.group-select >>> .v-select__selection,
.table-select >>> .v-select__selection {
  color: #989ead !important;
}

* {
  font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif !important;
}

.mdi::before,
.mdi-set {
  font-family: "Material Design Icons" !important;
}

.section-title,
.impression-label,
.remove-package,
.exam-name,
.table-header,
.package-btn {
  font-family: 'Inter', sans-serif !important;
}
</style>
