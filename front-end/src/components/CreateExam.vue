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
      class="fixed inset-0 bg-gray-900 bg-opacity-80 flex items-center justify-center z-50"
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
          <activity-icon size="1.4x" class="custom-class mr-1"></activity-icon>
          Criar exame
        </h3>

        <form class="space-y-4" @submit.prevent="submitForm">
          <div class="flex flex-col">
            <label for="name" class="mb-1 font-medium text-gray-700"
              >Nome</label
            >
            <input
              v-model.trim="form.name"
              placeholder="Nome do exame"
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
            <label for="laterality" class="mb-1 font-medium text-gray-700"
              >Lateralidade</label
            >
            <select
              v-model="form.laterality"
              id="laterality"
              name="laterality"
              :disabled="loading"
              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 disabled:opacity-50"
            >
              <option value="">Selecione...</option>
              <option value="1">OD - Olho Direito</option>
              <option value="2">OE - Olho Esquerdo</option>
              <option value="3">AO - Ambos os Olhos</option>
            </select>
          </div>

          <div class="flex flex-col">
            <label for="group" class="mb-1 font-medium text-gray-700"
              >Grupo</label
            >
            <select
              v-model="form.group"
              id="group"
              name="group"
              :disabled="loading"
              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 disabled:opacity-50"
            >
              <option value="0" selected="selected">Individual</option>
              <option value="1">Grupo 1</option>
              <option value="2">Grupo 2</option>
              <option value="3">Grupo 3</option>
              <option value="4">Grupo 4</option>
              <option value="5">Grupo 5</option>
            </select>
          </div>

          <div class="flex flex-col">
            <label for="comment" class="mb-1 font-medium text-gray-700"
              >Comentário</label
            >
            <textarea
              v-model.trim="form.comment"
              id="comment"
              name="comment"
              required
              :disabled="loading"
              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 h-24 resize-none disabled:opacity-50"
            ></textarea>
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
import { ActivityIcon } from "vue-feather-icons";

export default {
  name: "CreateExam",
  components: { ActivityIcon },
  props: {
    open: { type: Boolean, required: true },
  },
  data() {
    return {
      isOpen: this.open,
      loading: false,
      form: {
        name: "",
        laterality: "",
        group: 0,
        comment: "",
      },
    };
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
    closeModal() {
      this.isOpen = false;
    },

    resetForm() {
      this.form.name = "";
      this.form.laterality = "";
      this.form.group = "";
      this.form.comment = "";
    },

    async submitForm() {
      if (this.loading) return;
      this.loading = true;

      const payload = {
        name: this.form.name,
        laterality: this.form.laterality ? Number(this.form.laterality) : null,
        group: this.form.group ? Number(this.form.group) : 0,
        comment: this.form.comment,
      };

      try {
        const { data } = await api.post("/exams", payload);

        this.$toast.success("Exame criado com sucesso!");

        this.$emit("saved", data);

        this.resetForm();
        this.closeModal();
      } catch (error) {
        this.$toast.error("Erro ao salvar exame.");
      } finally {
        this.loading = false;
      }
    },
  },
};
</script>
