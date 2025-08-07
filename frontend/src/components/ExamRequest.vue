<template>
  <div class="exam-request-container">
    <div class="header">
      <h2>Solicitação de Exames</h2>
      <div class="actions">
        <button class="btn btn-primary" @click="openNewExamModal">
          Cadastrar Novo Exame
        </button>
        <button class="btn btn-primary" @click="openNewPackageModal">
          Novo pacote de Exames
        </button>
        <button class="btn btn-secondary" @click="openPackagesModal">
          Pacote de exames
        </button>
      </div>
    </div>

    <!-- Modal para criação de exame -->
    <div class="modal" v-if="showNewExamModal">
      <div class="modal-content">
        <div class="modal-header">
          <h3>Novo Exame</h3>
          <button class="close-button" @click="showNewExamModal = false">&times;</button>
        </div>

        <div class="modal-body">
          <div class="form-group">
            <label for="exam-name">Nome do Exame</label>
            <input
                type="text"
                id="exam-name"
                class="form-control"
                v-model="newExam.name"
                placeholder="Digite o nome do exame"
            />
          </div>

          <div class="form-group">
            <label for="exam-laterality">Lateralidade</label>
            <select
                id="exam-laterality"
                class="form-control"
                v-model="newExam.laterality"
            >
              <option disabled value="">Selecione a lateralidade</option>
              <option value=""></option>
              <option value="Ambos os Olhos">Ambos os Olhos</option>
              <option value="Olho Direito">Olho Direito</option>
              <option value="Olho Esquerdo">Olho Esquerdo</option>
            </select>
          </div>

          <div class="form-group">
            <label for="exam-comment">Observações</label>
            <textarea
                id="exam-comment"
                class="form-control"
                v-model="newExam.comment"
                placeholder="Digite observações sobre o exame"
                rows="3"
            ></textarea>
          </div>

          <div class="form-group">
            <label for="exam-group">Grupo</label>
            <select
                id="exam-group"
                class="form-control"
                v-model="newExam.group"
            >
              <option disabled value="">Selecione o grupo</option>
              <option value="Grupo 1">Grupo 1</option>
              <option value="Grupo 2">Grupo 2</option>
              <option value="Grupo 3">Grupo 3</option>
              <option value="Grupo 4">Grupo 4</option>
              <option value="Grupo 5">Grupo 5</option>
            </select>
          </div>
        </div>

        <div class="modal-footer">
          <button class="btn btn-secondary" @click="showNewExamModal = false">Cancelar</button>
          <button
              class="btn btn-primary"
              @click="saveNewExam"
              :disabled="!newExam.name || !newExam.comment || !newExam.group"
          >
            Salvar
          </button>
        </div>
      </div>
    </div>

    <!-- Modal para criação de pacote -->
    <div class="modal" v-if="showNewPackageModal">
      <div class="modal-content">
        <div class="modal-header">
          <h3>Novo Pacote de Exames</h3>
          <button class="close-button" @click="showNewPackageModal = false">&times;</button>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label for="package-name">Nome do Pacote</label>
            <input type="text" id="package-name" class="form-control" v-model="newPackage.name" placeholder="Digite o nome do pacote">
          </div>
          <div class="form-group">
            <label for="package-observations">Observações</label>
            <textarea id="package-observations" class="form-control" v-model="newPackage.observations" placeholder="Digite observações (opcional)" rows="3"></textarea>
          </div>
          <div class="form-group">
            <label>Exames</label>
            <div class="package-exams-selection">
              <div v-if="selectedExamsForPackage.length === 0" class="no-exams">
                Nenhum exame selecionado
              </div>
              <div v-else class="selected-exams-list">
                <div v-for="(exam, index) in selectedExamsForPackage" :key="index" class="selected-exam-item">
                  <div class="exam-name">{{ exam.name }}</div>
                  <button class="btn-remove" @click="removeExamFromPackage(index)">
                    <i class="fas fa-times"></i>
                  </button>
                </div>
              </div>
            </div>
          </div>
          <div class="form-group">
            <label>Adicionar Exames</label>
            <div class="search-container">
              <input 
                type="text" 
                class="search-input" 
                placeholder="Pesquisar exames..."
                v-model="packageExamSearchTerm"
                @input="searchExamsForPackage"
              />
            </div>
            <div class="exams-for-package">
              <div v-if="filteredExamsForPackage.length === 0" class="no-exams">
                Nenhum exame encontrado
              </div>
              <div v-else class="exam-items">
                <div 
                  v-for="exam in filteredExamsForPackage" 
                  :key="exam.id" 
                  class="exam-item"
                  @click="selectExamForPackage(exam)"
                >
                  {{ exam.name }}
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-secondary" @click="showNewPackageModal = false">Cancelar</button>
          <button class="btn btn-primary" @click="savePackage" :disabled="!newPackage.name || selectedExamsForPackage.length === 0">Salvar</button>
        </div>
      </div>
    </div>

    <div class="modal" v-if="showPackagesModal">
      <div class="modal-content">
        <div class="modal-header">
          <h3>Selecionar Pacote de Exames</h3>
          <button class="close-button" @click="showPackagesModal = false">&times;</button>
        </div>

        <div class="modal-body">
          <div v-if="loadingPackages">Carregando pacotes...</div>

          <div v-else-if="packages.length === 0">
            Nenhum pacote encontrado.
          </div>

          <table v-else class="table">
            <thead>
            <tr>
              <th>Nome</th>
              <th>Observações</th>
              <th>Ações</th>
            </tr>
            </thead>
            <tbody>
            <tr v-for="packageItem in packages" :key="packageItem.id">
              <td>{{ packageItem.name }}</td>
              <td>{{ packageItem.observations }}</td>
              <td>
                <button class="btn btn-primary btn-sm" @click="insertPackage(packageItem)">
                  Inserir
                </button>
              </td>
            </tr>
            </tbody>
          </table>
        </div>

        <div class="modal-footer">
          <button class="btn btn-secondary" @click="showPackagesModal = false">Fechar</button>
        </div>
      </div>
    </div>

    <div class="search-section">
      <div class="search-container">
        <input 
          type="text" 
          class="search-input" 
          placeholder="Pesquisar exames..."
          v-model="searchTerm"
          @input="searchExams"
        />
        <button class="search-button">
          <i class="fas fa-search"></i>
        </button>
      </div>
    </div>

    <div class="exams-section">
      <div class="exams-list">
        <div v-if="filteredExams.length === 0" class="no-exams">
          Nenhum exame encontrado
        </div>
        <div v-else class="exam-items">
          <div 
            v-for="exam in filteredExams" 
            :key="exam.id" 
            class="exam-item"
            @click="selectExam(exam)"
          >
            {{ exam.name }}
          </div>
        </div>
      </div>
    </div>

    <div class="selected-exams-section">
      <h3>Exames selecionados</h3>
      <div class="packages-container">
        <div class="package" v-for="(packageItem, index) in selectedPackages" :key="index">
          <div class="package-header">
            <h4>{{ packageItem.name }}</h4>
            <button class="btn-remove" @click="removePackage(index)">
              <i class="fas fa-times"></i>
            </button>
          </div>
<!--
          <div class="package-exams">
            <table v-if="packageItem.name === 'Exames avulsos' && packageItem.exams.length > 0" class="exams-table">
              <thead>
                <tr>
                  <th>Nome do Exame</th>
                  <th>Lateralidade</th>
                  <th>Observações</th>
                  <th>Grupo</th>
                  <th>Ações</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(exam, examIndex) in packageItem.exams" :key="examIndex">
                  <td>{{ exam.name }}</td>
                  <td>
                    <select v-model="exam.laterality" class="inline-edit-select">
                      <option value="Ambos os Olhos">Ambos os Olhos</option>
                      <option value="Olho Direito">Olho Direito</option>
                      <option value="Olho Esquerdo">Olho Esquerdo</option>
                    </select>
                  </td>
                  <td>
                    <input type="text" v-model="exam.comment" class="inline-edit-input" placeholder="Digite um comentário...">
                  </td>
                  <td>
                    <select v-model="exam.group" class="inline-edit-select">
                      <option value="Grupo 1">Grupo 1</option>
                      <option value="Grupo 2">Grupo 2</option>
                      <option value="Grupo 3">Grupo 3</option>
                      <option value="Grupo 4">Grupo 4</option>
                      <option value="Grupo 5">Grupo 5</option>
                    </select>
                  </td>
                  <td class="exam-actions">
                    <button class="btn-remove" @click="removeExam(packageItem, examIndex)">
                      <i class="fas fa-trash"></i>
                    </button>
                  </td>
                </tr>
              </tbody>
            </table>
            <div v-else-if="packageItem.name !== 'Exames avulsos'" class="exam" v-for="(exam, examIndex) in packageItem.exams" :key="examIndex">
              <div class="exam-info">
                <div class="exam-name">Nome do Exame: {{ exam.name }}</div>
                <div class="exam-laterality" v-if="exam.laterality">
                  Lateralidade: {{ exam.laterality }}
                </div>
                <div class="exam-comment" v-if="exam.comment">
                  {{ exam.comment }}
                </div>
                <div class="exam-group">
                  Grupo: {{ exam.group }}
                </div>
              </div>
              <div class="exam-actions">
                <button class="btn-remove" @click="removeExam(packageItem, examIndex)">
                  <i class="fas fa-trash"></i>
                </button>
              </div>
            </div>
            <div v-else-if="packageItem.name === 'Exames avulsos' && packageItem.exams.length === 0" class="no-exams">
              Nenhum exame selecionado
            </div>
          </div>
-->
          <div class="package-exams">
            <!-- Se houver exames, mostramos a tabela -->
            <table v-if="packageItem.exams.length > 0" class="exams-table">
              <thead>
              <tr>
                <th>Nome do Exame</th>
                <th>Lateralidade</th>
                <th>Observações</th>
                <th>Grupo</th>
                <th>Ações</th>
              </tr>
              </thead>
              <tbody>
              <tr v-for="(exam, examIndex) in packageItem.exams" :key="examIndex">
                <!-- Nome sempre texto -->
                <td>{{ exam.name }}</td>

                <!-- Lateralidade: editable se for "Exames avulsos", senão texto -->
                <td>
<!--                  <template v-if="packageItem.name === 'Exames avulsos'">-->
                    <select v-model="exam.laterality" class="inline-edit-select">
                      <option value="Ambos os Olhos">Ambos os Olhos</option>
                      <option value="Olho Direito">Olho Direito</option>
                      <option value="Olho Esquerdo">Olho Esquerdo</option>
                    </select>
<!--
                  </template>
                  <template v-else>
                    {{ exam.laterality || '-' }}
                  </template>
-->
                </td>

                <!-- Observações: editable se for "Exames avulsos", senão texto -->
                <td>
<!--                  <template v-if="packageItem.name === 'Exames avulsos'">-->
                    <input
                        type="text"
                        v-model="exam.comment"
                        class="inline-edit-input"
                        placeholder="Digite um comentário..."
                    />
<!--
                  </template>
                  <template v-else>
                    {{ exam.comment || '-' }}
                  </template>
-->
                </td>

                <!-- Grupo: editable se for "Exames avulsos", senão texto -->
                <td>
<!--                  <template v-if="packageItem.name === 'Exames avulsos'">-->
                    <select v-model="exam.group" class="inline-edit-select">
                      <option value="Grupo 1">Grupo 1</option>
                      <option value="Grupo 2">Grupo 2</option>
                      <option value="Grupo 3">Grupo 3</option>
                      <option value="Grupo 4">Grupo 4</option>
                      <option value="Grupo 5">Grupo 5</option>
                    </select>
<!--
                  </template>
                  <template v-else>
                    {{ exam.group }}
                  </template>
-->
                </td>

                <!-- Ações: sempre botão de remover -->
                <td class="exam-actions">
                  <button class="btn-remove" @click="removeExam(packageItem, examIndex)">
                    <i class="fas fa-trash"></i>
                  </button>
                </td>
              </tr>
              </tbody>
            </table>

            <!-- Caso não haja exames, mensagem padrão -->
            <div v-else class="no-exams">
              Nenhum exame selecionado
            </div>
          </div>

        </div>
      </div>
    </div>

    <div class="footer-actions">
      <button class="btn btn-success" @click="printExams" :disabled="!hasSelectedExams">
        Imprimir
      </button>
    </div>
  </div>
</template>

<script>
import axios from 'axios';

axios.get('http://127.0.0.1:8000/api/csrftoken').then(response => {
  axios.defaults.headers.common['X-CSRF-TOKEN'] = response.data.csrf_token;
});

let tokenMeta = document.head.querySelector('meta[name="csrf-token"]');
let csrfToken = tokenMeta ? tokenMeta.content : null;

if (csrfToken) {
  axios.defaults.headers.common['X-CSRF-TOKEN'] = csrfToken.content;
  console.info('CSRF token OK.');
} else {
  console.error('CSRF token not found.');
}

export default {
  name: 'ExamRequest',
  data() {
    return {
      searchTerm: '',
      packageExamSearchTerm: '',
      exams: [],
      filteredExams: [],
      filteredExamsForPackage: [],
      selectedExamsForPackage: [],
      showNewPackageModal: false,

      showNewExamModal: false,
      newExam: {
        name: '',
        laterality: '',
        comment: '',
        group: ''
      },

      newPackage: {
        name: '',
        observations: '',
        exams: []
      },

      showPackagesModal: false,
      packages: [],
      loadingPackages: false,

      selectedPackages: [
        {
          name: 'Exames avulsos',
          observations: '',
          exams: []
        }
      ]
    };
  },
  computed: {
    hasSelectedExams() {
      return this.selectedPackages.some(pkg => pkg.exams.length > 0);
    }
  },
  mounted() {
    this.fetchExams();
  },
  methods: {
    fetchExams() {
      axios.get('http://127.0.0.1:8000/api/exames')
        .then(response => {
          this.exams = response.data;
          this.filteredExams = [...this.exams];
        })
        .catch(error => {
          console.error('Error fetching exams:', error);
          // For demo purposes, add some mock data if API fails
          this.exams = [
            { id: 1, name: 'Tomografia de Coerência Óptica', laterality: 'Ambos os Olhos', comment: '', group: 'Grupo 1' },
            { id: 2, name: 'Retinografia Colorida', laterality: 'Olho Direito', comment: '', group: 'Grupo 1' },
            { id: 3, name: 'Microscopia Especular de Córnea', laterality: 'Olho Esquerdo', comment: '', group: 'Grupo 2' },
            { id: 4, name: 'Topografia Computadorizada de Córnea', laterality: 'Ambos os Olhos', comment: '', group: 'Grupo 2' },
            { id: 5, name: 'Paquimetria Ultrassônica', laterality: 'Ambos os Olhos', comment: '', group: 'Grupo 3' },
            { id: 6, name: 'Biometria Ultrassônica', laterality: 'Olho Direito', comment: '', group: 'Individual' }
          ];
          this.filteredExams = [...this.exams];
        });
    },
    searchExams() {
      if (!this.searchTerm.trim()) {
        this.filteredExams = [...this.exams];
        return;
      }
      
      const term = this.searchTerm.toLowerCase();
      this.filteredExams = this.exams.filter(exam => 
        exam.name.toLowerCase().includes(term)
      );
    },
    selectExam(exam) {
      // Add to "Exames avulsos" package by default
      const newExam = { ...exam };
      // Set default group to "Grupo 1"
      newExam.group = "Grupo 1";
      this.selectedPackages[0].exams.push(newExam);
    },
    removeExam(packageItem, examIndex) {
      packageItem.exams.splice(examIndex, 1);
      
      // If package is empty and not "Exames avulsos", remove it
      if (packageItem.name !== 'Exames avulsos' && packageItem.exams.length === 0) {
        const index = this.selectedPackages.indexOf(packageItem);
        if (index > 0) { // Don't remove the first package (Exames avulsos)
          this.selectedPackages.splice(index, 1);
        }
      }
    },
    removePackage(index) {
      // Don't remove "Exames avulsos"
      if (index > 0) {
        this.selectedPackages.splice(index, 1);
      } else {
        // If it's "Exames avulsos", just clear the exams
        this.selectedPackages[0].exams = [];
      }
    },

    openNewExamModal() {
      // Reset the form
      this.newExam = {
        name: '',
        laterality: 'Ambos os Olhos',
        comment: '',
        group: 'Grupo 1'
      };

      // Show the modal
      this.showNewExamModal = true;
    },

    openNewPackageModal() {
      // Reset the form
      this.newPackage = {
        name: '',
        observations: '',
        exams: []
      };
      this.selectedExamsForPackage = [];
      this.packageExamSearchTerm = '';
      this.filteredExamsForPackage = [...this.exams];
      
      // Show the modal
      this.showNewPackageModal = true;
    },




    searchExamsForPackage() {
      if (!this.packageExamSearchTerm.trim()) {
        this.filteredExamsForPackage = [...this.exams];
        return;
      }
      
      const term = this.packageExamSearchTerm.toLowerCase();
      this.filteredExamsForPackage = this.exams.filter(exam => 
        exam.name.toLowerCase().includes(term)
      );
    },
    
    selectExamForPackage(exam) {
      // Check if exam is already selected
      const isAlreadySelected = this.selectedExamsForPackage.some(
        selectedExam => selectedExam.id === exam.id
      );
      
      if (!isAlreadySelected) {
        this.selectedExamsForPackage.push({ ...exam });
      }
    },
    
    removeExamFromPackage(index) {
      this.selectedExamsForPackage.splice(index, 1);
    },

    saveNewExam() {
      if (!this.newExam.name || !this.newExam.comment || !this.newExam.group) {
        return;
      }

      const examData = {
        name: this.newExam.name,
        laterality: this.newExam.laterality,
        comment: this.newExam.comment,
        group: this.newExam.group
      };
      console.log(examData);
      axios.post('http://127.0.0.1:8000/api/exames', examData, {
        headers: {
          'X-CSRF-TOKEN': csrfToken,
          Accept: 'application/json'
        }
      })
          .then(response => {
            // Opcional: adicionar o novo exame à lista se estiver usando alguma
            // this.exams.push(response.data);

            console.info(response);

            this.showNewExamModal = false;

            alert('Exame cadastrado com sucesso!');

            this.fetchExams();

            this.newExam = {
              name: '',
              laterality: '',
              comment: '',
              group: ''
            };
          })
          .catch(error => {
            console.error('Erro ao salvar exame:', error);
            alert('Erro ao salvar exame. Por favor, tente novamente.\n' + error.message);
          });
    },

    savePackage() {
      if (!this.newPackage.name || this.selectedExamsForPackage.length === 0) {
        return;
      }
      
      // Prepare the package data
      const packageData = {
        name: this.newPackage.name,
        observations: this.newPackage.observations,
        exams: this.selectedExamsForPackage
      };
      
      // Save to the backend
      axios.post('http://127.0.0.1:8000/api/pacotes', packageData, {
        headers: {
          'X-CSRF-TOKEN': csrfToken,
          Accept: 'application/json'
        }
      })
        .then(response => {
          // Add the new package to the selected packages
          this.selectedPackages.push(response.data);
          
          // Close the modal
          this.showNewPackageModal = false;
          
          // Show success message
          alert('Pacote criado com sucesso!');
        })
        .catch(error => {
          console.error('Error creating package:', error);
          alert('Erro ao criar pacote. Por favor, tente novamente.\n' + error.message);
        });
    },
    openPackagesModal() {
      this.showPackagesModal = true;
      this.loadingPackages = true;

      axios.get('http://127.0.0.1:8000/api/listarpacotes', {
        headers: {
          Accept: 'application/json'
        }
      })
          .then(response => {
            console.log(response.data);
            this.packages = response.data;
          })
          .catch(error => {
            console.error('Erro ao carregar pacotes:', error);
            alert('Erro ao buscar pacotes.');
          })
          .finally(() => {
            this.loadingPackages = false;
          });
    },

    insertPackage(packageItem) {
      console.log(packageItem);
      console.log(packageItem.exams);
      // Insere o pacote selecionado na lista de pacotes
      this.selectedPackages.push({
        id: packageItem.id,
        name: packageItem.name,
        observations: packageItem.observations,
        exams: packageItem.exams  // já vem como array do backend
      });

      // Fecha o modal de seleção
      this.showPackagesModal = false;

      // Notificação de sucesso
      alert(`Pacote "${packageItem.name}" inserido com sucesso!`);
    },

    printExams() {
      alert('Imprimir exames');
    }
  }
};
</script>

<style scoped>
.exam-request-container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 25px;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  background-color: #f8f9fa;
  border-radius: 8px;
  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
}

.header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 25px;
  padding-bottom: 15px;
  border-bottom: 1px solid #e9ecef;
}

.header h2 {
  color: #3a3f44;
  font-weight: 600;
  margin: 0;
}

.actions {
  display: flex;
  gap: 12px;
}

.btn {
  padding: 10px 18px;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  font-weight: 600;
  transition: all 0.2s ease;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.btn:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
}

.btn-primary {
  background-color: #5c6bc0;
  color: white;
}

.btn-secondary {
  background-color: #42a5f5;
  color: white;
}

.btn-success {
  background-color: #66bb6a;
  color: white;
  padding: 12px 24px;
  font-size: 16px;
}

.btn:disabled {
  background-color: #cccccc;
  cursor: not-allowed;
}

.search-section {
  margin-bottom: 25px;
}

.search-container {
  display: flex;
  max-width: 500px;
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
  border-radius: 8px;
  overflow: hidden;
}

.search-input {
  flex: 1;
  padding: 12px 16px;
  border: 1px solid #e0e0e0;
  border-right: none;
  border-radius: 8px 0 0 8px;
  font-size: 15px;
  transition: border-color 0.2s;
}

.search-input:focus {
  outline: none;
  border-color: #42a5f5;
}

.search-button {
  padding: 12px 18px;
  background-color: #42a5f5;
  color: white;
  border: none;
  border-radius: 0 8px 8px 0;
  cursor: pointer;
  transition: background-color 0.2s;
}

.search-button:hover {
  background-color: #2196F3;
}

.exams-section {
  margin-bottom: 35px;
  border: 1px solid #e0e0e0;
  border-radius: 8px;
  padding: 20px;
  max-height: 300px;
  overflow-y: auto;
  background-color: white;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
}

.exam-items {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
  gap: 12px;
}

.exam-item {
  padding: 14px;
  background-color: #f5f8ff;
  border-radius: 6px;
  cursor: pointer;
  transition: all 0.2s ease;
  border: 1px solid #e6eeff;
}

.exam-item:hover {
  background-color: #e6eeff;
  transform: translateY(-2px);
  box-shadow: 0 3px 6px rgba(0, 0, 0, 0.08);
}

.selected-exams-section {
  margin-bottom: 35px;
}

.selected-exams-section h3 {
  color: #3a3f44;
  font-weight: 600;
  margin-bottom: 15px;
  padding-bottom: 10px;
  border-bottom: 1px solid #e9ecef;
}

.packages-container {
  display: flex;
  flex-direction: column;
  gap: 25px;
}

.package {
  border: 1px solid #e0e0e0;
  border-radius: 8px;
  overflow: hidden;
  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
  background-color: white;
}

.package-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 15px 20px;
  background-color: #f8f9fa;
  border-bottom: 1px solid #e0e0e0;
}

.package-header h4 {
  margin: 0;
  color: #3a3f44;
  font-weight: 600;
}

.package-exams {
  padding: 20px;
}

.exam {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  padding: 10px;
  border-bottom: 1px solid #eee;
}

.exam:last-child {
  border-bottom: none;
}

.exam-info {
  flex: 1;
}

.exam-name {
  font-weight: bold;
  margin-bottom: 5px;
}

.exam-laterality, .exam-comment, .exam-group {
  font-size: 14px;
  color: #666;
  margin-bottom: 3px;
}

.exam-actions {
  display: flex;
  gap: 5px;
}

.btn-edit, .btn-remove {
  background: none;
  border: none;
  cursor: pointer;
  padding: 8px;
  color: #757575;
  border-radius: 4px;
  transition: all 0.2s ease;
}

.btn-edit {
  color: #42a5f5;
}

.btn-edit:hover {
  background-color: rgba(66, 165, 245, 0.1);
  color: #1976d2;
}

.btn-remove {
  color: #ef5350;
}

.btn-remove:hover {
  background-color: rgba(239, 83, 80, 0.1);
  color: #d32f2f;
}

.footer-actions {
  display: flex;
  justify-content: flex-end;
  padding-top: 20px;
  margin-top: 10px;
  border-top: 1px solid #e9ecef;
}

.no-exams {
  text-align: center;
  padding: 25px;
  color: #757575;
  font-style: italic;
  background-color: #f8f9fa;
  border-radius: 6px;
  border: 1px dashed #e0e0e0;
}

.exams-table {
  width: 100%;
  border-collapse: separate;
  border-spacing: 0;
  margin-bottom: 15px;
  border-radius: 8px;
  overflow: hidden;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
}

.exams-table th {
  background-color: #f0f4f8;
  padding: 14px 16px;
  text-align: left;
  font-weight: 600;
  color: #3a3f44;
  border-bottom: 2px solid #e0e6ed;
  position: sticky;
  top: 0;
}

.exams-table td {
  padding: 12px 16px;
  border-bottom: 1px solid #edf2f7;
  vertical-align: middle;
  transition: background-color 0.15s;
}

.exams-table tr:last-child td {
  border-bottom: none;
}

.exams-table tr:hover td {
  background-color: #f8fafc;
}

.exams-table .exam-actions {
  display: flex;
  gap: 8px;
  justify-content: center;
}

/* Modal Styles */
.modal {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background-color: rgba(0, 0, 0, 0.5);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 1000;
}

.modal-content {
  background-color: white;
  border-radius: 8px;
  width: 90%;
  max-width: 500px;
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
}

.modal-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 15px 20px;
  border-bottom: 1px solid #eee;
}

.modal-header h3 {
  margin: 0;
}

.close-button {
  background: none;
  border: none;
  font-size: 24px;
  cursor: pointer;
  color: #666;
}

.modal-body {
  padding: 20px;
}

.modal-footer {
  padding: 15px 20px;
  border-top: 1px solid #eee;
  display: flex;
  justify-content: flex-end;
  gap: 10px;
}

.form-group {
  margin-bottom: 15px;
}

.form-group label {
  display: block;
  margin-bottom: 5px;
  font-weight: bold;
}

.form-control {
  width: 100%;
  padding: 8px 12px;
  border: 1px solid #ddd;
  border-radius: 4px;
  font-size: 14px;
}

.exam-name-display, .exam-group-display {
  padding: 8px 0;
  font-size: 14px;
}

.inline-edit-select, .inline-edit-input {
  width: 100%;
  padding: 8px 12px;
  border: 1px solid #e0e0e0;
  border-radius: 6px;
  font-size: 14px;
  background-color: #fff;
  transition: all 0.2s ease;
  color: #3a3f44;
}

.inline-edit-select:hover, .inline-edit-input:hover {
  border-color: #bdbdbd;
}

.inline-edit-select:focus, .inline-edit-input:focus {
  border-color: #42a5f5;
  outline: none;
  box-shadow: 0 0 0 3px rgba(66, 165, 245, 0.2);
}

/* Additional styles for package creation modal */
.package-exams-selection {
  margin-top: 10px;
  max-height: 150px;
  overflow-y: auto;
  border: 1px solid #e0e0e0;
  border-radius: 6px;
  padding: 10px;
  background-color: #f8f9fa;
}

.selected-exams-list {
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.selected-exam-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 8px 12px;
  background-color: #e6eeff;
  border-radius: 4px;
  border: 1px solid #c7d9ff;
}

.exams-for-package {
  margin-top: 10px;
  max-height: 200px;
  overflow-y: auto;
  border: 1px solid #e0e0e0;
  border-radius: 6px;
  padding: 10px;
  background-color: white;
}
</style>