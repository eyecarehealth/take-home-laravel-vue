<template>
  <v-dialog v-model="showModal" max-width="1000px" persistent>
    <v-card class="package-modal">
      <!-- Header -->
      <div class="modal-header">
        <h2 class="modal-title">Pacote de exames</h2>
        <v-btn icon small class="close-btn" @click="closeModal">
          <i class="pi pi-times"></i>
        </v-btn>
      </div>

      <div class="modal-content">
        <!-- Search and New Package Button -->
        <div class="search-section mb-6">
          <v-text-field
            v-model="searchTerm"
            placeholder="Buscar pacotes"
            outlined
            dense
            class="search-field"
            hide-details
          >
            <template v-slot:prepend-inner>
              <i class="pi pi-search search-icon"></i>
            </template>
          </v-text-field>
          
          <v-btn
            class="new-package-btn"
            @click="openCreateModal"
          >
            Novo Pacote de Exames
          </v-btn>
        </div>

        <!-- Package List Header -->
        <div class="package-list-header">
          <div class="header-col-name">Pacote de Exame</div>
          <div class="header-col-obs">Observação</div>
          <div class="header-col-actions"></div>
        </div>

        <!-- Package List -->
        <div class="package-list" v-if="!isLoading">
          <div 
            v-for="packageItem in filteredDisplayPackages"
            :key="packageItem.key"
            class="package-row"
            :class="{ 'selected': packageItem.isSelected }"
          >
            <div class="package-col-name">
              <v-checkbox
                v-model="packageItem.isSelected"
                color="primary"
                class="package-checkbox"
                hide-details
                @change="toggleSelection(packageItem.key)"
              ></v-checkbox>
              <span class="package-name">{{ packageItem.title }}</span>
            </div>
            
            <div class="package-col-obs">
              <span class="package-observation">{{ packageItem.observations || '-' }}</span>
            </div>
            
            <div class="package-col-actions">
              <i class="pi pi-pencil action-icon edit-icon" @click="editPackage(packageItem)"></i>
              <i class="pi pi-trash action-icon delete-icon" @click="deletePackage(packageItem)"></i>
            </div>
          </div>
        </div>

        <!-- Loading State -->
        <div v-if="isLoading" class="text-center pa-8">
          <v-progress-circular indeterminate color="primary"></v-progress-circular>
          <div class="mt-4">Carregando pacotes...</div>
        </div>

        <!-- Empty State -->
        <div v-if="!isLoading && filteredDisplayPackages.length === 0" class="text-center pa-8">
          <i class="pi pi-inbox" style="font-size: 48px; color: #9e9e9e;"></i>
          <div class="text-h6 grey--text mt-4">Nenhum pacote encontrado</div>
        </div>

        <!-- Pagination -->
        <div class="pagination-container mt-6" v-if="!isLoading && filteredDisplayPackages.length > 0">
          <v-pagination
            v-model="currentPage"
            :length="totalPages"
            :total-visible="5"
            color="primary"
            class="custom-pagination"
          ></v-pagination>
        </div>
      </div>

      <!-- Footer -->
      <div class="modal-footer">
        <v-btn
          class="use-package-btn"
          :disabled="selectedCount === 0"
          @click="confirmSelection"
        >
          Usar Pacote na Consulta
        </v-btn>
      </div>
    </v-card>
    
    <!-- Create Package Modal -->
    <PackageCreateModal
      v-if="showCreateModal"
      @close="onCreateModalClose"
      @package-created="onPackageCreated"
    />
    
    <!-- Edit Package Modal -->
    <PackageEditModal
      v-if="showEditModal && selectedPackageForEdit"
      :package-data="selectedPackageForEdit"
      @close="onEditModalClose"
      @package-updated="onPackageUpdated"
    />
  </v-dialog>
</template>

<script>
import axios from 'axios'
import PackageCreateModal from './PackageCreateModal.vue'
import PackageEditModal from './PackageEditModal.vue'
import PackageService from '../../services/PackageService.js'

export default {
  name: 'PackageSelectionModal',
  components: {
    PackageCreateModal,
    PackageEditModal
  },
  data() {
    return {
      showModal: true,
      displayPackages: [],
      selectedKeys: [],
      isLoading: true,
      searchTerm: '',
      currentPage: 1,
      itemsPerPage: 5,
      showCreateModal: false,
      showEditModal: false,
      selectedPackageForEdit: null
    }
  },
  computed: {
    selectedCount() {
      return this.selectedKeys.length
    },
    filteredDisplayPackages() {
      let filtered = this.displayPackages
      
      if (this.searchTerm.trim()) {
        const searchLower = this.searchTerm.toLowerCase()
        filtered = this.displayPackages.filter(item => {
          return (
            item.title.toLowerCase().includes(searchLower) ||
            (item.observations && item.observations.toLowerCase().includes(searchLower))
          )
        })
      }
      
      // Pagination
      const start = (this.currentPage - 1) * this.itemsPerPage
      const end = start + this.itemsPerPage
      return filtered.slice(start, end)
    },
    totalPages() {
      const total = this.searchTerm.trim() 
        ? this.displayPackages.filter(item => {
            const searchLower = this.searchTerm.toLowerCase()
            return (
              item.title.toLowerCase().includes(searchLower) ||
              (item.observations && item.observations.toLowerCase().includes(searchLower))
            )
          }).length
        : this.displayPackages.length
      return Math.ceil(total / this.itemsPerPage)
    }
  },
  async mounted() {
    await this.loadPackageData()
  },
  methods: {
    async loadPackageData() {
      this.isLoading = true
      this.displayPackages = []
      this.selectedKeys = []
      
      try {
        const packages = await PackageService.getPackages(true)
        const safePackages = this.convertToDisplayFormat(packages)
        
        this.displayPackages = safePackages
        
      } catch (error) {
        console.error('Error loading packages:', error)
        this.displayPackages = []
      } finally {
        this.isLoading = false
      }
    },
    
    convertToDisplayFormat(rawData) {
      const displayItems = []
      
      if (!Array.isArray(rawData)) {
        return displayItems
      }
      
      for (let i = 0; i < rawData.length; i++) {
        const rawItem = rawData[i]
        
        if (!rawItem || typeof rawItem !== 'object' || !rawItem.id || !rawItem.name) {
          continue
        }
        
        const examList = this.processExamList(rawItem.exams || [])
        
        const displayItem = {
          key: `package-${rawItem.id}`,
          id: rawItem.id,
          title: String(rawItem.name || 'Sem nome'),
          observations: rawItem.observations ? String(rawItem.observations) : null,
          examList: examList,
          isSelected: false,
          originalData: rawItem
        }
        
        displayItems.push(displayItem)
      }
      
      return displayItems
    },
    
    processExamList(exams) {
      const processedExams = []
      
      if (!Array.isArray(exams)) {
        return processedExams
      }
      
      for (let i = 0; i < exams.length; i++) {
        const exam = exams[i]
        
        if (!exam || typeof exam !== 'object' || !exam.id || !exam.name) {
          continue
        }
        
        const examInfo = {
          key: `exam-${exam.id}-${i}`,
          name: String(exam.name || 'Sem nome'),
          group: String(exam.group || 'Sem grupo'),
          laterality: exam.laterality ? String(exam.laterality) : null
        }
        
        processedExams.push(examInfo)
      }
      
      return processedExams
    },
    
    
    toggleSelection(key) {
      const packageIndex = this.displayPackages.findIndex(item => item.key === key)
      if (packageIndex !== -1) {
        const isSelected = this.displayPackages[packageIndex].isSelected
        
        if (isSelected) {
          if (!this.selectedKeys.includes(key)) {
            this.selectedKeys.push(key)
          }
        } else {
          const keyIndex = this.selectedKeys.indexOf(key)
          if (keyIndex > -1) {
            this.selectedKeys.splice(keyIndex, 1)
          }
        }
      }
    },
    
    confirmSelection() {
      const selectedPackages = this.displayPackages
        .filter(item => item.isSelected)
        .map(item => item.originalData)
      
      
      this.$emit('select', selectedPackages)
      this.closeModal()
    },
    
    closeModal() {
      this.showModal = false
      this.$emit('close')
    },
    
    openCreateModal() {
      this.showCreateModal = true
    },
    
    onPackageCreated() {
      this.showCreateModal = false
      // Reload packages to include the new one
      this.loadPackageData()
    },
    
    onCreateModalClose() {
      this.showCreateModal = false
    },
    
    async editPackage(packageItem) {
      try {
        // Fetch the full package data with exams
        const packageData = await PackageService.getPackage(packageItem.id)
        this.selectedPackageForEdit = packageData
        this.showEditModal = true
      } catch (error) {
        console.error('Error loading package for edit:', error)
        alert('Erro ao carregar dados do pacote. Tente novamente.')
      }
    },
    
    async deletePackage(packageItem) {
      if (!confirm(`Tem certeza que deseja excluir o pacote "${packageItem.title}"?`)) {
        return
      }
      
      try {
        await axios.delete(`http://localhost:8000/api/packages/${packageItem.id}`, {
          timeout: 8000
        })
        
        // Reload packages to reflect the deletion
        await this.loadPackageData()
        alert('Pacote excluído com sucesso!')
      } catch (error) {
        console.error('Error deleting package:', error)
        alert('Erro ao excluir pacote. Tente novamente.')
      }
    },
    
    onEditModalClose() {
      this.showEditModal = false
      this.selectedPackageForEdit = null
    },
    
    onPackageUpdated() {
      this.showEditModal = false
      this.selectedPackageForEdit = null
      // Reload packages to show updated data
      this.loadPackageData()
    },
    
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

.package-modal {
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

.search-section {
  display: flex;
  gap: 16px;
  align-items: center;
}

.search-field {
  border-radius: 8px;
  flex: 1;
}

.search-field >>> .v-input__control {
  background: #FFFFFF !important;
  border-radius: 8px !important;
  border-color: #e0e5f4 !important;
}

.search-field >>> .v-input__slot {
  padding-left: 12px !important;
  padding-right: 12px !important;
}

.search-field >>> .v-input__slot fieldset {
  border-color: #e0e5f4 !important;
  border-radius: 8px !important;
}

.search-field >>> input {
  color: #989ead !important;
}

.search-field >>> .v-input__prepend-inner {
  margin-top: 12px !important;
}

.search-icon {
  color: #8798d5 !important;
  font-size: 16px !important;
  margin-right: 8px;
}

.new-package-btn {
  background: #FFFFFF !important;
  color: #017bff !important;
  font-weight: 500 !important;
  text-transform: none !important;
  border-radius: 4px !important;
  border: 1px solid #7e98f6 !important;
  height: 40px !important;
  font-family: 'Inter', sans-serif !important;
  flex-shrink: 0;
}

.package-list-header {
  display: grid;
  grid-template-columns: 1fr 1fr 80px;
  gap: 16px;
  padding: 12px 0;
  border-bottom: 1px solid #e0e5f4;
  font-weight: 600;
  font-size: 14px;
  color: #555e7c;
}

.package-list {
  overflow: visible;
  max-height: none;
}

.package-row {
  display: grid;
  grid-template-columns: 1fr 1fr 80px;
  gap: 16px;
  padding: 16px 0;
  border-bottom: 1px solid #f0f2f8;
  align-items: center;
  transition: background-color 0.2s;
}

.package-row:hover {
  background-color: #f0f2f8;
}

.package-row.selected {
  background-color: #e6edff;
}

.package-col-name {
  display: flex;
  align-items: center;
  gap: 12px;
}

.package-checkbox {
  margin: 0 !important;
  padding: 0 !important;
}

.package-name {
  font-weight: 500;
  color: #555e7c;
}

.package-col-obs {
  color: #555e7c;
  font-size: 14px;
}

.package-col-actions {
  display: flex;
  gap: 12px;
  justify-content: flex-end;
  align-items: center;
}

.action-icon {
  font-size: 16px;
  cursor: pointer;
  padding: 4px;
  transition: opacity 0.2s;
}

.action-icon:hover {
  opacity: 0.7;
}

.edit-icon {
  color: #8798d5 !important;
}

.delete-icon {
  color: #f44336 !important;
}

.pagination-container {
  display: flex;
  justify-content: flex-end;
}

.custom-pagination >>> .v-pagination__item {
  font-weight: 600;
  color: #0a80ff !important;
  background: white !important;
  border: 1px solid #e0e5f4 !important;
  box-shadow: none !important;
}

.custom-pagination >>> .v-pagination__item--active {
  background: #0e3de2 !important;
  color: white !important;
  border: 1px solid #0e3de2 !important;
  box-shadow: none !important;
}

.custom-pagination >>> .v-pagination__navigation {
  color: #0a80ff !important;
  background: white !important;
  border: 1px solid #e0e5f4 !important;
  box-shadow: none !important;
}

.modal-footer {
  background: #f8f8fc;
  padding: 20px;
  border-top: 1px solid #e0e5f4;
  display: flex;
  justify-content: flex-end;
}

.use-package-btn {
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

.use-package-btn:disabled {
  background: #7894f7 !important;
  opacity: 1 !important;
  color: white !important;
}

.gap-4 {
  gap: 16px;
}

.mb-6 {
  margin-bottom: 24px;
}

.d-flex {
  display: flex;
}

.flex-grow-1 {
  flex-grow: 1;
}
</style>