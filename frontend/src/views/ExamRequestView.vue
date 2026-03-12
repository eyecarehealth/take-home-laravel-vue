<template>
  <div class="exam-request">

    <h2>Solicitação de exames</h2>

    <div class="actions">

      <InputText v-model="examId" placeholder="ID do exame" />

      <Button label="Buscar exame" icon="pi pi-search" @click="searchExam" />

      <InputText v-model="packageId" placeholder="ID do pacote" />

      <Button label="Adicionar pacote" icon="pi pi-plus" class="p-button-success" @click="addPackage" />

    </div>

    <DataTable :value="selectedExams">

      <Column field="name" header="Exame" />

      <Column header="Lateralidade">
        <template #body="slotProps">

          <Dropdown v-model="slotProps.data.laterality" :options="lateralityOptions" />

        </template>
      </Column>

      <Column header="Observações">
        <template #body="slotProps">

          <InputText v-model="slotProps.data.comment" />

        </template>
      </Column>

      <Column field="group" header="Grupo impressão" />

    </DataTable>

    <div class="submit">

      <Button label="Gerar pedido" class="p-button-primary" @click="submitOrder" />

    </div>

  </div>
</template>

<script>

import api from "@/services/api"

import DataTable from "primevue/datatable"
import Column from "primevue/column"
import InputText from "primevue/inputtext"
import Dropdown from "primevue/dropdown"
import Button from "primevue/button"

export default {

  components: {
    DataTable,
    Column,
    InputText,
    Dropdown,
    Button
  },

  data() {
    return {

      examId: null,
      packageId: null,

      selectedExams: [],

      lateralityOptions: [
        "OD",
        "OE",
        "AO"
      ]

    }
  },

  methods: {

    async searchExam() {

      const res = await api.get(`/exams/${this.examId}`)

      this.addExam(res.data)

    },

    async addPackage() {

      const res = await api.get(`/packages/${this.packageId}`)

      res.data.exams.forEach(exam => {
        this.addExam(exam)
      })

    },

    addExam(exam) {

      const exists = this.selectedExams.find(e => e.id === exam.id)

      if (!exists) {
        this.selectedExams.push({ ...exam })
      }

    },

    async submitOrder() {

      const examIds = this.selectedExams.map(e => e.id)

      await api.post("/exam-orders", {

        patient_name: "João Silva",
        doctor_name: "Dr. Carlos",
        observations: "Paciente com dor",

        exams: examIds

      })

      alert("Pedido enviado")

    }

  }

}
</script>

<style scoped>
.exam-request {
  max-width: 900px;
  margin: auto;
}

.actions {
  display: flex;
  gap: 10px;
  margin-bottom: 20px;
}

.submit {
  margin-top: 20px;
}
</style>