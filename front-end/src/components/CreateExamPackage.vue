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
      class="fixed inset-0 bg-gray-900 bg-opacity-80 flex items-center justify-center z-50 overflow-y-auto"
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

        <h3 class="text-xl font-semibold mb-4 inline-flex">
          <package-icon size="1.4x" class="custom-class mr-1"></package-icon>
          Criar pacote de exames
        </h3>

        <form class="space-y-4" @submit.prevent="submitForm">
          <div class="flex flex-col">
            <label for="name" class="mb-1 font-medium text-gray-700"
              >Nome</label
            >
            <input
              v-model.trim="form.name"
              placeholder="Nome do pacote"
              type="text"
              id="name"
              name="name"
              maxlength="255"
              required
              :disabled="loading"
              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 disabled:opacity-50"
            />
          </div>

          <div class="flex flex-col">
            <label for="observations" class="mb-1 font-medium text-gray-700"
              >Observação</label
            >
            <textarea
              v-model.trim="form.observations"
              id="observations"
              name="observations"
              required
              :disabled="loading"
              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 h-24 resize-none disabled:opacity-50"
            ></textarea>
          </div>

          <div class="flex flex-col">
            <label for="exam" class="mb-1 font-medium text-gray-700"
              >Exame</label
            >

            <input
              type="text"
              id="exam"
              v-model="searchTerm"
              @input="searchExams"
              placeholder="Digite o nome do exame"
              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
            />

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

          <div class="flex flex-col">
            <div
              v-if="selectedExams.length"
              class="mt-4 overflow-hidden rounded-lg"
            >
              <table class="min-w-full">
                <thead class="bg-gray-100">
                  <tr>
                    <th class="px-4 py-2 border-b">Exame</th>
                    <th class="px-4 py-2 border-b">Lateralidade</th>
                    <th class="px-4 py-2 border-b">Comentário</th>
                    <th class="px-4 py-2 border-b text-right">Ações</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="exam in selectedExams" :key="exam.id">
                    <td class="px-4 py-2 border-b">{{ exam.name }}</td>
                    <td class="px-4 py-2 border-b text-center">
                      {{ exam.laterality_label }}
                    </td>
                    <td class="px-4 py-2 border-b text-center">
                      {{ exam.comment }}
                    </td>
                    <td class="px-4 py-2 border-b">
                      <div
                        @click="removeExam(exam)"
                        class="w-full text-center cursor-pointer"
                      >
                        ❌
                      </div>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          <div class="flex justify-end">
            <button
              type="submit"
              :disabled="loading"
              class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:opacity-50 disabled:cursor-not-allowed"
            >
              <span v-if="!loading">Salvar</span>
              <span v-else>Salvando...</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </transition>
</template>

<script>
import { api } from "../services/api";
import { PackageIcon } from "vue-feather-icons";

export default {
  name: "CreateExamPackage",
  components: { PackageIcon },
  props: {
    open: { type: Boolean, required: true },
  },
  data() {
    return {
      isOpen: this.open,
      loading: false,
      exams: [],
      form: {
        name: "",
        observations: "",
      },
      searchTerm: "",
      filteredExams: [],
      selectedExams: [],
      showSuggestions: false,
    };
  },
  watch: {
    open(val) {
      this.isOpen = val;
    },
    isOpen(val) {
      if (val) {
        document.body.style.overflow = "hidden";
      } else {
        document.body.style.overflow = "";
        this.$emit("close");
      }
    },
  },
  methods: {
    closeModal() {
      this.isOpen = false;
    },

    resetForm() {
      this.form.name = "";
      this.form.observations = "";
      this.selectedExams = [];
      this.searchTerm = "";
    },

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

    async submitForm() {
      if (this.loading) return;
      this.loading = true;

      const payload = {
        name: this.form.name,
        observations: this.form.observations,
        exam_ids: this.selectedExams.map((item) => item.id),
      };

      try {
        const { data } = await api.post("/packages", payload);

        this.$toast.success("Pacote de exames criado com sucesso!");

        this.$emit("saved", data);

        this.resetForm();
        this.closeModal();
      } catch (error) {
        this.$toast.error("Erro ao salvar pacote de exames.");
      } finally {
        this.loading = false;
      }
    },
  },
};
</script>
