<template>
  <div>
    <transition name="fade">
      <div v-if="isOpen" class="bg-white shadow-lg rounded-xl p-8 mt-10 w-full">
        <!-- Ações -->
        <div class="flex justify-end space-x-2">
          <printer-icon
            @click="printExams"
            size="1.4x"
            class="custom-class text-gray-600 hover:text-gray-700 cursor-pointer mr-1"
          ></printer-icon>
          <trash-2-icon
            @click="dismissRequestExam"
            size="1.4x"
            class="custom-class text-red-500 hover:text-red-700 cursor-pointer"
          ></trash-2-icon>
        </div>

        <!-- Barra de pesquisa e botão -->
        <div class="flex flex-col space-y-2">
          <label
            for="exams"
            class="mb-2 font-semibold text-gray-700 dark:text-white inline-flex"
          >
            <align-left-icon
              size="1.4x"
              class="custom-class mr-2"
            ></align-left-icon>
            Nova Solicitação
          </label>
          <div class="flex space-x-3">
            <div class="flex flex-col w-full flex-grow">
              <input
                type="text"
                id="exam"
                v-model="searchTerm"
                @input="searchExams"
                placeholder="Digite o nome do exame"
                class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
              />
            </div>
            <button
              @click="isExamPackagesModalOpen = true"
              type="button"
              class="px-4 py-2 w-auto bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 whitespace-nowrap inline-flex items-center mr-1 justify-center"
            >
              <package-icon size="1.2x" class="mr-1"></package-icon>
              Pacote de Exames
            </button>
          </div>
        </div>

        <!-- Feedback pesquisa -->
        <div class="max-w-max">
          <ul
            v-if="showSuggestions && filteredExams.length"
            class="border border-gray-300 rounded-md mt-1 bg-white shadow-md max-h-48 overflow-auto"
          >
            <li
              v-for="exam in filteredExams"
              :key="exam.id"
              @click="!isExamSelected(exam) && selectExam(exam)"
              class="px-3 py-2 hover:bg-gray-100 cursor-pointer"
              :class="{
                'bg-gray-200 text-gray-400 cursor-not-allowed':
                  isExamSelected(exam),
              }"
            >
              {{ exam.name }}
            </li>
          </ul>
          <div
            v-else-if="searchTerm.length >= 2 && showSuggestions"
            class="border border-gray-300 rounded-md mt-1 bg-white shadow-md max-h-48 overflow-auto py-2 px-3"
          >
            😰 Nenhum exame encontrado
          </div>
        </div>

        <!-- 1 Container dos exames avulsos -->
        <div
          v-if="selectedExams.length"
          class="mt-4 border-blue-300 border-dotted rounded-lg border-2 px-6 py-8"
        >
          <!-- Titulo / Açoes -->
          <div class="flex">
            <div class="w-1/2 text-lg">Exames avulsos</div>
            <div class="w-1/3">
              <span class="mr-3">Impressão:</span>
              <select
                v-model.number="avulsoGroup"
                @change="setAvulsoGroup"
                class="px-3 py-2 border border-gray-300 rounded-md bg-white text-gray-700 shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 hover:border-gray-400 transition-colors"
              >
                <option value="">Selecionar</option>
                <option value="0">Individual</option>
                <option value="1">Grupo 1</option>
                <option value="2">Grupo 2</option>
                <option value="3">Grupo 3</option>
                <option value="4">Grupo 4</option>
                <option value="5">Grupo 5</option>
              </select>
            </div>
            <div class="w-1/3 text-right">
              <span
                class="text-red-600 cursor-pointer"
                @click="selectedExams = []"
                >Remover pacote</span
              >
            </div>
          </div>

          <!-- Cabeçalho -->
          <div class="mt-5 space-y-4">
            <div class="flex font-bold">
              <div class="py-3 border-b-4 w-1/5">Exame</div>
              <div class="py-3 border-b-4 w-1/5 text-center">Lateralidade</div>
              <div class="py-3 border-b-4 w-1/5 text-center">Comentário</div>
              <div class="py-3 border-b-4 w-1/5 text-center">Impressão</div>
              <div class="py-3 border-b-4 w-1/5 text-center"></div>
            </div>

            <!-- Corpo -->
            <div
              v-for="exam in selectedExams"
              :key="exam.id"
              class="flex items-center space-x-4"
              :id="'avulso-linha-' + exam.id"
            >
              <div class="w-1/5" :id="'avulso-name-' + exam.id">
                {{ exam.name }}
              </div>
              <div class="w-1/5 text-center">
                <select
                  v-model="exam.laterality"
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 disabled:opacity-50"
                >
                  <option value="">Selecione...</option>
                  <option value="1">OD - Olho Direito</option>
                  <option value="2">OE - Olho Esquerdo</option>
                  <option value="3">AO - Ambos os Olhos</option>
                </select>
              </div>
              <textarea
                v-model="exam.comment"
                class="w-1/5 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 h-24 resize-none disabled:opacity-50"
              ></textarea>
              <div class="w-1/5 text-center flex items-center justify-center">
                <select
                  v-model.number="exam.group"
                  name="grupos-avulsos-individual"
                  id="grupos-avulsos-individual"
                  class="px-3 py-2 border border-gray-300 rounded-md bg-white text-gray-700 shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 hover:border-gray-400 transition-colors"
                >
                  <option value="0">Individual</option>
                  <option value="1">Grupo 1</option>
                  <option value="2">Grupo 2</option>
                  <option value="3">Grupo 3</option>
                  <option value="4">Grupo 4</option>
                  <option value="5">Grupo 5</option>
                </select>
              </div>
              <div class="items-center flex justify-end w-1/5">
                <trash-2-icon
                  @click="removeAvulsoExams(exam.id)"
                  size="1.4x"
                  class="custom-class text-red-500 hover:text-red-700 cursor-pointer"
                ></trash-2-icon>
              </div>
            </div>

            <!-- Observação avulso -->
            <div class="w-full">
              <label
                for="observation"
                class="block mb-2 font-semibold text-gray-700"
              >
                Observação
              </label>
              <textarea
                id="observation"
                v-model="avulsoObservation"
                placeholder="Digite aqui..."
                class="w-full min-h-[100px] px-4 py-2 border border-gray-300 rounded-md resize-y focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
              ></textarea>
            </div>
          </div>
        </div>

        <!-- 2 Container dos pacotes -->
        <div
          class="mt-4 border-blue-300 border-dotted rounded-lg border-2 px-6 py-8"
          v-for="pkg in selectedPackage"
          :key="pkg.id"
        >
          <!-- Titulo / Açoes -->
          <div class="flex">
            <div class="w-1/2 text-lg">{{ pkg.name }}</div>
            <div class="w-1/3">
              <span class="mr-3">Impressão:</span>
              <select
                v-model.number="pkgGroup[pkg.id]"
                @change="setPackageGroup(pkg.id)"
                class="px-3 py-2 border border-gray-300 rounded-md bg-white text-gray-700 shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 hover:border-gray-400 transition-colors"
              >
                <option value="0">Individual</option>
                <option value="1">Grupo 1</option>
                <option value="2">Grupo 2</option>
                <option value="3">Grupo 3</option>
                <option value="4">Grupo 4</option>
                <option value="5">Grupo 5</option>
              </select>
            </div>
            <div class="w-1/3 text-right">
              <span
                class="text-red-600 cursor-pointer"
                @click="removePackage(pkg.id)"
                >Remover pacote</span
              >
            </div>
          </div>

          <!-- Cabeçalho -->
          <div class="mt-5 space-y-4">
            <div class="flex font-bold">
              <div class="py-3 border-b-4 w-1/5">Exame</div>
              <div class="py-3 border-b-4 w-1/5 text-center">Lateralidade</div>
              <div class="py-3 border-b-4 w-1/5">Comentário</div>
              <div class="py-3 border-b-4 w-1/5 text-center">Impressão</div>
              <div class="py-3 border-b-4 w-1/5"></div>
            </div>

            <!-- Corpo pacotes -->
            <div
              v-for="exam in pkg.exams"
              :key="exam.id"
              class="flex items-center space-x-4"
            >
              <div class="w-1/5">{{ exam.name }}</div>
              <div class="w-1/5 text-center">
                <select
                  v-model="exam.laterality"
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 disabled:opacity-50"
                >
                  <option value="">Selecione...</option>
                  <option value="1">OD - Olho Direito</option>
                  <option value="2">OE - Olho Esquerdo</option>
                  <option value="3">AO - Ambos os Olhos</option>
                </select>
              </div>
              <textarea
                v-model="exam.comment"
                class="w-1/5 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 h-24 resize-none disabled:opacity-50"
              ></textarea>
              <div class="w-1/5 text-center flex items-center justify-center">
                <select
                  v-model.number="exam.group"
                  name="grupos-avulsos-individual"
                  id="grupos-avulsos-individual"
                  class="px-3 py-2 border border-gray-300 rounded-md bg-white text-gray-700 shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 hover:border-gray-400 transition-colors"
                >
                  <option value="0">Individual</option>
                  <option value="1">Grupo 1</option>
                  <option value="2">Grupo 2</option>
                  <option value="3">Grupo 3</option>
                  <option value="4">Grupo 4</option>
                  <option value="5">Grupo 5</option>
                </select>
              </div>
              <div class="items-center flex justify-end">
                <trash-2-icon
                  @click="removePackageExam(pkg.id, exam.id)"
                  size="1.4x"
                  class="custom-class text-red-500 hover:text-red-700 cursor-pointer"
                ></trash-2-icon>
              </div>
            </div>

            <!-- Observação pacotes -->
            <div class="w-full">
              <label
                for="observation"
                class="block mb-2 font-semibold text-gray-700"
              >
                Observação
              </label>
              <textarea
                id="observation"
                placeholder="Digite aqui..."
                v-model="pkgObservation[pkg.id]"
                class="w-full min-h-[100px] px-4 py-2 border border-gray-300 rounded-md resize-y focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
              ></textarea>
            </div>
          </div>
        </div>
      </div>
    </transition>

    <ExamPackagesModal
      :open="isExamPackagesModalOpen"
      @close="isExamPackagesModalOpen = false"
      @addToRequest="addToRequest"
    ></ExamPackagesModal>
  </div>
</template>

<script>
import { api } from "../services/api";
import {
  PrinterIcon,
  Trash2Icon,
  AlignLeftIcon,
  PackageIcon,
} from "vue-feather-icons";
import ExamPackagesModal from "./ExamPackagesModal.vue";

export default {
  name: "RequestExams",
  components: {
    PrinterIcon,
    Trash2Icon,
    AlignLeftIcon,
    PackageIcon,
    ExamPackagesModal,
  },
  data() {
    return {
      isOpen: this.open,
      exams: [],
      searchTerm: "",
      filteredExams: [],
      selectedExams: [],
      showSuggestions: false,
      isExamPackagesModalOpen: false,
      selectedPackage: [],
      pkgObservation: [],
      avulsoObservation: "",
      avulsoGroup: "",
      pkgGroup: {},
    };
  },

  props: {
    open: {
      type: Boolean,
      required: true,
    },
  },
  watch: {
    open(val) {
      this.isOpen = val;
    },
    isOpen(val) {
      if (!val) this.$emit("close");
    },
  },
  methods: {
    async searchExams() {
      if (this.searchTerm.length < 2) {
        this.showSuggestions = false;
        return;
      }

      try {
        const { data } = await api.get(`/exams?search=${this.searchTerm}`);
        this.filteredExams = data;
        this.showSuggestions = true;
      } catch (error) {
        console.error("Erro ao buscar exames:", error);
      }
    },
    selectExam(exam) {
      const exists = this.isExamSelected(exam);
      if (!exists) {
        this.selectedExams.push(exam);
      }
      this.searchTerm = "";
      this.showSuggestions = false;
    },

    isExamSelected(exam) {
      return this.selectedExams.some((e) => e.id === exam.id);
    },
    removeExam(exam) {
      this.selectedExams = this.selectedExams.filter((e) => e.id !== exam.id);
    },
    dismissRequestExam() {
      this.isOpen = false;
      this.searchTerm = "";
      this.filteredExams = [];
      this.selectedExams = [];
      this.showSuggestions = false;
      this.isExamPackagesModalOpen = false;
      this.selectedPackage = [];
      this.pkgObservation = {};
      this.avulsoObservation = "";
      this.avulsoGroup = "";
      this.pkgGroup = {};
    },
    isPackageAlreadyAdded(pkgId) {
      return this.selectedPackage.some((p) => p.id === pkgId);
    },
    addToRequest(selectedPkgs) {
      const newPkgs = selectedPkgs
        .filter((pkg) => !this.isPackageAlreadyAdded(pkg.id))
        .map((pkg) => JSON.parse(JSON.stringify(pkg)));

      if (newPkgs.length) this.selectedPackage.push(...newPkgs);
    },
    async printExams() {
      try {
        if (!this.selectedExams.length && !this.selectedPackage.length) {
          return;
        }

        const payload = [];

        if (this.selectedExams.length > 0) {
          payload.push(this.selectedExams);
        }

        if (this.selectedPackage.length > 0) {
          payload.push(this.selectedPackage);
        }

        if (payload.length === 0) {
          console.warn("Nenhum exame ou pacote selecionado.");
          return;
        }

        payload.push(this.avulsoObservation);
        payload.push(this.pkgObservation);

        const response = await api.post("/exams/print", payload, {
          responseType: "blob",
        });

        const timestamp = Date.now();
        let filename = `pedido_exames_${timestamp}`;
        const contentDisposition = response.headers["content-disposition"];
        if (contentDisposition) {
          const match = contentDisposition.match(/filename="?([^"]+)"?/);
          if (match && match[1]) filename = match[1];
        }

        const blob = new Blob([response.data], {
          type: response.headers["content-type"],
        });
        const url = window.URL.createObjectURL(blob);
        const link = document.createElement("a");
        link.href = url;
        link.setAttribute("download", filename);
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        window.URL.revokeObjectURL(url);
      } catch (error) {
        console.error("Erro ao gerar impressão:", error);
      }
    },
    removeAvulsoExams(examToRemoveId) {
      this.selectedExams = this.selectedExams.filter((exam) => {
        return exam.id !== examToRemoveId;
      });
    },
    removePackageExam(pkgId, examId) {
      const pkg = this.selectedPackage.find((p) => p.id === pkgId);
      if (!pkg) return;
      pkg.exams = pkg.exams.filter((e) => e.id !== examId);
    },
    removePackage(id) {
      this.selectedPackage = this.selectedPackage.filter((p) => p.id !== id);
      this.$delete(this.pkgGroup, id);
    },

    setAvulsoGroup() {
      const g = this.avulsoGroup;
      if (g === "") return;
      this.selectedExams.forEach((e) => {
        e.group = g;
      });
    },

    setPackageGroup(pkgId) {
      const g = this.pkgGroup[pkgId];
      if (g === "") return;
      const pkg = this.selectedPackage.find((p) => p.id === pkgId);
      if (!pkg) return;
      pkg.exams.forEach((e) => {
        e.group = g;
      });
    },
  },
};
</script>

<style scoped>
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.5s ease;
}
.fade-enter,
.fade-leave-to {
  opacity: 0;
}
</style>
