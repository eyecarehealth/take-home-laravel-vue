<template>
  <transition
    enter-active-class="transition ease-out duration-300"
    enter-class="opacity-0 scale-95"
    enter-to-class="opacity-100 scale-100"
    leave-active-class="transition ease-in duration-200"
    leave-class="opacity-100 scale-100"
    leave-to-class="opacity-0 scale-95"
  >
    <div
      v-if="isOpen"
      class="fixed inset-0 bg-gray-900 bg-opacity-50 flex items-center justify-center z-50"
      @mousedown.self="closeModal"
    >
      <div class="bg-white rounded-lg shadow-lg p-6 w-full max-w-2xl relative">
        <button
          @click="closeModal"
          class="absolute top-3 right-3 text-gray-500 hover:text-gray-800"
          aria-label="Fechar modal"
        >
          ✕
        </button>

        <h3 class="text-xl font-semibold mb-4">Pacote de exames</h3>

        <!-- Cabeçalho -->
        <div
          class="flex font-semibold text-gray-700 border-b border-gray-300 pb-2 mb-2"
        >
          <div class="w-1/4">Selecionar</div>
          <div class="w-2/4">Pacote de exames</div>
          <div class="w-2/4">Observação</div>
        </div>

        <!-- Lista -->
        <div class="space-y-2 min-h-[160px]">
          <div
            v-for="examPackage in examPackages"
            :key="examPackage.id"
            class="flex items-center border-b border-gray-200 py-2"
          >
            <div class="w-1/4">
              <input
                type="checkbox"
                :checked="isPackagedAlreadySelected(examPackage.id)"
                @change="selectExamPackage(examPackage)"
              />
            </div>
            <div class="w-2/4 truncate" :title="examPackage.name">
              {{ examPackage.name }}
            </div>
            <div class="w-2/4 truncate" :title="examPackage.observations">
              {{ examPackage.observations ?? '-' }}
            </div>
          </div>

          <!-- Sem dados -->
          <div
            v-if="examPackages.length === 0"
            class="text-center text-gray-500 py-8"
          >
            Nenhum pacote encontrado.
          </div>
        </div>

        <!-- Paginação -->
        <div
          v-if="lastPage > 1"
          class="mt-4 flex items-center justify-between text-sm"
        >
          <div class="flex items-center space-x-2">
            <label for="per-page" class="text-gray-600">Por página:</label>
            <select
              id="per-page"
              v-model.number="perPage"
              @change="changePerPage"
              class="border rounded px-2 py-1"
            >
              <option :value="5">5</option>
              <option :value="10">10</option>
              <option :value="20">20</option>
              <option :value="50">50</option>
            </select>
          </div>

          <!-- Paginação -->
          <div class="flex items-center space-x-2">
            <button
              @click="goToPage(currentPage - 1)"
              :disabled="currentPage === 1"
              class="px-2 py-1 border rounded disabled:opacity-50"
            >
              «
            </button>

            <span> Página {{ currentPage }} de {{ lastPage }} </span>

            <button
              @click="goToPage(currentPage + 1)"
              :disabled="currentPage === lastPage"
              class="px-2 py-1 border rounded disabled:opacity-50"
            >
              »
            </button>
          </div>
        </div>

        <!-- Botão -->
        <div class="mt-6 flex justify-end">
          <button
            @click="useExamPackageInRequest"
            class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
          >
            Usar pacote na consulta
          </button>
        </div>
      </div>
    </div>
  </transition>
</template>

<script>
import { api } from "../services/api";

export default {
  name: "ExamPackagesModal",
  props: {
    open: {
      type: Boolean,
      required: true,
    },
  },
  data() {
    return {
      isOpen: this.open,
      examPackages: [],
      selectedExamPackages: [],
      currentPage: 1,
      lastPage: 1,
      perPage: 10,
      total: 0,
    };
  },
  watch: {
    open(val) {
      this.isOpen = val;
    },
    isOpen(val) {
      if (val) {
        this.currentPage = 1;
        this.fetchExamPackages();
      } else {
        this.$emit("close");
      }
    },
  },
  methods: {
    closeModal() {
      this.isOpen = false;
    },

    async fetchExamPackages(page = null) {
      if (page !== null) {
        this.currentPage = page;
      }

      try {
        const { data } = await api.get("/packages", {
          params: {
            page: this.currentPage,
            per_page: this.perPage,
          },
        });

        this.examPackages = data.data;
        this.currentPage = data.meta.current_page;
        this.lastPage = data.meta.last_page;
        this.perPage = data.meta.per_page;
        this.total = data.meta.total;
      } catch (error) {
        console.error("Erro ao buscar pacotes de exames:", error);
      }
    },

    goToPage(page) {
      if (page < 1 || page > this.lastPage) return;
      this.fetchExamPackages(page);
    },

    changePerPage() {
      this.currentPage = 1;
      this.fetchExamPackages();
    },

    selectExamPackage(pkg) {
      const index = this.selectedExamPackages.findIndex((p) => p.id === pkg.id);
      if (index === -1) {
        this.selectedExamPackages.push(pkg);
      } else {
        this.selectedExamPackages.splice(index, 1);
      }
    },

    isPackagedAlreadySelected(pkgId) {
      return this.selectedExamPackages.some((p) => p.id === pkgId);
    },

    useExamPackageInRequest() {
      this.$emit("addToRequest", [...this.selectedExamPackages]);
      this.closeModal();
    },
  },
  mounted() {
    this.fetchExamPackages();
  },
};
</script>
