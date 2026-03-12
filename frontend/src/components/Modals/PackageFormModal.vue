<template>
  <Dialog
    header="Cadastrar pacote"
    :visible="visible"
    @update:visible="$emit('update:visible', $event)"
    modal
    :style="{ width: '42rem', maxWidth: '95vw' }"
    :breakpoints="{ '960px': '75vw', '640px': '95vw' }"
  >
    <div
      style="display: flex; flex-direction: column; gap: 16px; padding-top: 4px"
    >
      <div style="display: flex; flex-direction: column; gap: 8px">
        <span>Nome do pacote</span>
        <InputText v-model="form.name" placeholder="Nome do pacote" />
      </div>

      <div style="display: flex; flex-direction: column; gap: 8px">
        <span>Observações</span>
        <InputText v-model="form.observations" placeholder="Observações" />
      </div>

      <div style="display: flex; flex-direction: column; gap: 10px">
        <span>Exames do pacote</span>

        <div
          style="
            max-height: 280px;
            overflow-y: auto;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
          "
        >
          <DataTable :value="exams" responsiveLayout="scroll">
            <Column field="name" header="Exame" />

            <Column header="Selecionar" style="width: 120px">
              <template #body="slotProps">
                <div style="display: flex; justify-content: center">
                  <Checkbox :value="slotProps.data.id" v-model="form.exams" />
                </div>
              </template>
            </Column>
          </DataTable>
        </div>
      </div>
    </div>

    <template #footer>
      <div style="display: flex; justify-content: flex-end; gap: 12px">
        <Button
          label="Fechar"
          class="p-button-text"
          @click="$emit('update:visible', false)"
        />
        <Button label="Salvar pacote" @click="save" />
      </div>
    </template>
  </Dialog>
</template>

<script>
import api from "@/services/api";

import Dialog from "primevue/dialog";
import InputText from "primevue/inputtext";
import DataTable from "primevue/datatable";
import Column from "primevue/column";
import Checkbox from "primevue/checkbox";
import Button from "primevue/button";

export default {
  props: {
    visible: {
      type: Boolean,
      default: false,
    },
  },

  components: {
    Dialog,
    InputText,
    DataTable,
    Column,
    Checkbox,
    Button,
  },

  data() {
    return {
      exams: [],

      form: {
        name: "",
        observations: "",
        exams: [],
      },
    };
  },

  watch: {
    visible(newVal) {
      if (newVal) {
        this.loadExams();
      }
    },
  },

  methods: {
    async loadExams() {
      try {
        const res = await api.get("/exams");
        this.exams = res.data.data;
      } catch (error) {
        console.error("Erro ao carregar exames:", error);
      }
    },
    async save() {
      const res = await api.post("/packages", this.form);

      if (res.status === 201) {
        alert("Pacote criado");
      }

      this.$emit("saved", res.data);

      this.$emit("update:visible", false);

      this.form = {
        name: "",
        observations: "",
        exams: [],
      };
    },
  },
};
</script>
