<template>
  <Dialog
    header="Cadastrar exame"
    :visible="visible"
    @update:visible="$emit('update:visible', $event)"
    modal
    :style="{ width: '38rem' }"
  >
    <div
      style="display: flex; flex-direction: column; gap: 16px; padding-top: 4px"
    >
      <div style="display: flex; flex-direction: column; gap: 8px">
        <span>Nome do exame</span>
        <InputText v-model="form.name" placeholder="Nome" />
      </div>

      <div style="display: flex; gap: 12px; flex-wrap: wrap">
        <div
          style="
            display: flex;
            flex: 1 1 180px;
            flex-direction: column;
            gap: 8px;
          "
        >
          <span>Lateralidade</span>
          <Dropdown
            v-model="form.laterality"
            :options="laterality"
            placeholder="Selecione"
          />
        </div>

        <div
          style="
            display: flex;
            flex: 1 1 180px;
            flex-direction: column;
            gap: 8px;
          "
        >
          <span>Grupo</span>
          <Dropdown
            v-model="form.group"
            :options="groups"
            placeholder="Selecione"
          />
        </div>
      </div>

      <div style="display: flex; flex-direction: column; gap: 8px">
        <span>Comentário</span>
        <InputText v-model="form.comment" placeholder="Comentário" />
      </div>
    </div>

    <template #footer>
      <div style="display: flex; justify-content: flex-end; gap: 12px">
        <Button
          label="Fechar"
          class="p-button-text"
          @click="$emit('update:visible', false)"
        />
        <Button label="Salvar" @click="save" />
      </div>
    </template>
  </Dialog>
</template>

<script>
import api from "@/services/api";

import Dialog from "primevue/dialog";
import InputText from "primevue/inputtext";
import Dropdown from "primevue/dropdown";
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
    Dropdown,
    Button,
  },

  data() {
    return {
      laterality: ["OD", "OE", "AO"],

      groups: [
        "Individual",
        "Grupo 1",
        "Grupo 2",
        "Grupo 3",
        "Grupo 4",
        "Grupo 5",
      ],

      form: {
        name: "",
        laterality: null,
        comment: "",
        group: null,
      },
    };
  },

  methods: {
    async save() {
      const res = await api.post("/exams", this.form);

      if (res.status === 201) {
        alert("Exame criado com sucesso");
      }

      this.$emit("saved", res.data);

      this.$emit("update:visible", false);

      this.form = {
        name: "",
        laterality: null,
        comment: "",
        group: null,
      };
    },
  },
};
</script>
