<template>
  <v-main>
    <v-row>
      <v-col cols="12" class="main-container">
        <v-card class="request-exams__card" elevation="2" outlined>
          <v-card-title>
            <h3>Solicitação de exames</h3>

            <v-spacer></v-spacer>

            <v-btn
              text
              color="info"
              class="mr-4"
              @click="showAddExamSheet = !showAddExamSheet"
            >
              Adicionar exame
            </v-btn>

            <v-tooltip bottom>
              <template v-slot:activator="{ on, attrs }">
                <v-icon
                  class="mr-4"
                  color="info"
                  v-bind="attrs"
                  v-on="on"
                  @click="generatePDF"
                >
                  mdi-file-document-outline
                </v-icon>
              </template>
              <span>Gerar PDF</span>
            </v-tooltip>

            <v-tooltip bottom>
              <template v-slot:activator="{ on, attrs }">
                <v-icon
                  color="error"
                  v-bind="attrs"
                  v-on="on"
                  @click="clearAll"
                >
                  mdi-trash-can
                </v-icon>
              </template>
              <span>Limpar tudo</span>
            </v-tooltip>
          </v-card-title>
          <v-card-actions>
            <v-row class="request-exams__card-actions">
              <v-col cols="9">
                <v-autocomplete
                  v-model="standaloneExam"
                  solo
                  :items="examsList"
                  :loading="isLoading"
                  :disabled="isLoading"
                  item-text="name"
                  item-value="id"
                />
              </v-col>

              <v-col cols="3" class="d-flex justify-center align-center pb-10">
                <v-btn
                  color="info"
                  depressed
                  large
                  @click="showPackageModal = !showPackageModal"
                >
                  Pacote de exames
                </v-btn>
              </v-col>
            </v-row>
          </v-card-actions>
        </v-card>

        <v-card
          v-if="showAddExamSheet"
          elevation="6"
          rounded
          class="request-exams__card my-4 pa-6 pt-0"
        >
          <v-card-title class="pl-0">
            <h3 class="text-left">Criar Novo Exame</h3>

            <v-spacer></v-spacer>

            <v-btn icon color="error" @click="showAddExamSheet = false">
              <v-icon>mdi-close</v-icon>
            </v-btn>
          </v-card-title>

          <v-card-text class="px-0">
            <create-exam @after-finish="showAddExamSheet = false" />
          </v-card-text>
        </v-card>

        <exams-list
          is-standalone
          :items="standaloneExams"
          @removePackage="removePackage"
        />

        <exams-list
          v-for="pack in getSelectedPackages"
          :key="pack.id"
          :currentPack="pack"
          @removePackage="removePackage"
        />

        <packages-modal
          :status="showPackageModal"
          @close="showPackageModal = false"
        />
      </v-col>
    </v-row>
  </v-main>
</template>

<script>
import { mapActions, mapGetters } from 'vuex';
import ExamsList from '@/components/ExamsList.vue';
import PackagesModal from '@/components/PackagesModal.vue';
import CreateExam from '@/components/CreateExam.vue';

export default {
  name: 'HomeView',

  components: {
    ExamsList,
    PackagesModal,
    CreateExam,
  },

  data() {
    return {
      showAddExamSheet: false,
      standaloneExam: null,
      standaloneExams: [],
      examsList: [],
      showPackageModal: false,
    };
  },

  computed: {
    ...mapGetters('exams', {
      getExamsList: 'getExamsList',
      isLoading: 'isLoading',
    }),
    ...mapGetters('packages', {
      getSelectedPackages: 'getSelectedPackages',
    }),
  },

  methods: {
    ...mapActions('exams', {
      fetchExamsList: 'fetchExamsList',
    }),
    ...mapActions('packages', {
      removeSelectedPackage: 'removeSelectedPackage',
      clearAllSelectedPackages: 'clearAllSelectedPackages',
    }),

    removePackage(pack) {
      if (pack === 'standalone') {
        this.standaloneExam = null;
        this.standaloneExams = [];

        this.examsList = this.getExamsList;
      }

      this.removeSelectedPackage(pack);
    },

    async generatePDF() {
      let allExams = [...this.standaloneExams];

      this.getSelectedPackages.forEach((pack) => {
        if (pack.exams && pack.exams.length > 0) {
          allExams = allExams.concat(pack.exams);
        }
      });

      if (allExams.length === 0) {
        alert('Por favor, adicione pelo menos um exame para gerar o PDF.');
        return;
      }

      try {
        const response = await fetch('http://localhost:8080/api/gerar-pdf', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            Accept: 'application/pdf',
          },
          body: JSON.stringify({ exams: allExams }),
        });

        if (!response.ok) throw new Error('Erro ao gerar o PDF da solicitação');

        const blob = await response.blob();
        const url = window.URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = url;
        link.setAttribute('download', 'solicitacao-exames.pdf');
        document.body.appendChild(link);
        link.click();
        link.remove();
      } catch (error) {
        console.error('Falha ao gerar o documento:', error);
        alert('Houve um erro ao tentar gerar o PDF.');
      }
    },

    clearAll() {
      this.clearAllSelectedPackages();
      this.removePackage('standalone');
    },
  },

  async mounted() {
    await this.fetchExamsList();
  },

  watch: {
    getExamsList(newval) {
      this.examsList = newval;
    },

    standaloneExam(newVal, oldest) {
      if (!oldest) {
        this.standaloneExams.push(
          this.examsList.filter(({ id }) => id === newVal)[0],
        );

        this.examsList = this.examsList.filter(({ id }) => id !== newVal);
        this.standaloneExam = null;
      }
    },
  },
};
</script>

<style>
.main-container {
  width: 100vw;
  display: flex;
  justify-content: center;
  align-items: center;
  flex-direction: column;
  padding: 32px;
}

.request-exams__card {
  width: 80%;
  padding: 4px 8px;
}

.request-exams__card-actions {
  height: max-content;
}
</style>
