<template>
  <Dialog
    header="Selecionar exames"
    :visible="visible"
    @update:visible="$emit('update:visible', $event)"
    modal
    :style="{ width: '40rem' }"
  >
    <div
      style="display: flex; flex-direction: column; gap: 16px; padding-top: 4px"
    >
      <div style="display: flex; flex-direction: column; gap: 8px">
        <span>Buscar exame</span>
        <InputText v-model="filter" placeholder="Buscar exame..." />
      </div>

      <DataTable :value="filtered" responsiveLayout="scroll">
        <Column field="name" header="Exame" />

        <Column header="Selecionar" style="width: 140px">
          <template #body="slotProps">
            <div style="display: flex; justify-content: center">
              <Button
                label="Adicionar"
                @click="$emit('select', slotProps.data)"
              />
            </div>
          </template>
        </Column>
      </DataTable>
    </div>
  </Dialog>
</template>

<script>
import api from "@/services/api";

import Dialog from "primevue/dialog";
import DataTable from "primevue/datatable";
import Column from "primevue/column";
import InputText from "primevue/inputtext";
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
    DataTable,
    Column,
    InputText,
    Button,
  },

  data() {
    return {
      exams: [],
      filter: "",
    };
  },

  computed: {
    filtered() {
      return this.exams.filter((e) =>
        e.name.toLowerCase().includes(this.filter.toLowerCase())
      );
    },
  },

  async mounted() {
    const res = await api.get("/exams");

    this.exams = res.data.data;
  },
};
</script>
