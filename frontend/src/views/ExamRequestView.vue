<template>
  <div style="max-width: 1100px; margin: 0 auto; padding: 24px">
    <div style="margin-bottom: 20px">
      <h2>Solicitação de exames</h2>
    </div>

    <div style="display: flex; flex-wrap: wrap; gap: 12px; margin-bottom: 16px">
      <Button
        label="Cadastrar exame"
        icon="pi pi-plus"
        @click="showExamModal = true"
      />
      <Button
        label="Cadastrar pacote"
        icon="pi pi-plus"
        @click="openPackageModal"
      />
    </div>

    <div
      style="
        display: grid;
        grid-template-columns: repeat(2, minmax(280px, 1fr));
        gap: 16px;
        margin-bottom: 20px;
        padding: 16px;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        background: #fafafa;
      "
    >
      <div style="display: flex; align-items: center; gap: 12px; min-width: 0">
        <Dropdown
          v-model="examId"
          style="flex: 1; min-width: 0"
          :options="exams"
          optionLabel="name"
          optionValue="id"
          placeholder="Selecione um exame"
        />

        <Button
          label="Adicionar exame avulso"
          icon="pi pi-plus"
          @click="addSelectedExam"
        />
      </div>

      <div style="display: flex; align-items: center; gap: 12px; min-width: 0">
        <Dropdown
          v-model="packageId"
          style="flex: 1; min-width: 0"
          :options="packages"
          optionLabel="name"
          optionValue="id"
          placeholder="Selecione um pacote"
        />

        <Button
          label="Adicionar pacote"
          icon="pi pi-plus"
          @click="addPackage"
        />
      </div>
    </div>

    <div style="margin-bottom: 20px">
      <label
        for="order-observations"
        style="display: block; margin-bottom: 8px; font-weight: 600"
      >
        Indicacao e Observações gerais
      </label>
      <InputText
        id="order-observations"
        v-model="orderObservations"
        style="width: 100%"
        placeholder="Observações do pedido"
      />
    </div>

    <DataTable :value="selectedExams" responsiveLayout="scroll">
      <Column field="name" header="Exame" />

      <Column field="laterality" header="Lateralidade" />

      <Column field="group" header="Grupo impressão" />

      <Column header="Remover">
        <template #body="slotProps">
          <Button icon="pi pi-trash" @click="removeExam(slotProps.data.id)" />
        </template>
      </Column>
    </DataTable>

    <div
      style="
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 20px;
      "
    >
      <Button label="Gerar pedido" @click="submitOrder" />

      <Button
        v-if="orderId"
        label="Baixar PDF"
        icon="pi pi-file-pdf"
        @click="downloadPdf"
      />
    </div>

    <!-- modais -->

    <ExamFormModal :visible.sync="showExamModal" @saved="handleExamSaved" />

    <PackageFormModal
      :visible.sync="showPackageModal"
      @saved="handlePackageSaved"
    />
  </div>
</template>

<script>
import api from "@/services/api";

import ExamFormModal from "@/components/Modals/ExamFormModal.vue";
import PackageFormModal from "@/components/Modals/PackageFormModal.vue";

import DataTable from "primevue/datatable";
import Column from "primevue/column";
import Dropdown from "primevue/dropdown";
import InputText from "primevue/inputtext";
import Button from "primevue/button";

export default {
  components: {
    DataTable,
    Column,
    InputText,
    Dropdown,
    Button,
    ExamFormModal,
    PackageFormModal,
  },

  data() {
    return {
      examId: null,
      exams: [],
      packageId: null,
      packages: [],
      orderObservations: "",

      selectedExams: [],

      orderId: null,

      showExamModal: false,
      showPackageModal: false,
    };
  },

  async mounted() {
    await Promise.all([this.loadExams(), this.loadPackages()]);
  },

  methods: {
    async loadExams() {
      const res = await api.get("/exams");
      this.exams = res.data.data;
    },

    async loadPackages() {
      const res = await api.get("/packages");
      this.packages = res.data.data;
    },

    addExam(exam) {
      const exists = this.selectedExams.find((e) => e.id === exam.id);

      if (!exists) {
        this.selectedExams.push({ ...exam });
      }
    },

    addSelectedExam() {
      if (!this.examId) {
        alert("Selecione um exame antes de adicionar.");
        return;
      }

      const exam = this.exams.find((item) => item.id === this.examId);

      if (exam) {
        this.addExam(exam);
      }

      this.examId = null;
    },

    removeExam(id) {
      this.selectedExams = this.selectedExams.filter((e) => e.id !== id);
    },

    async addPackage() {
      if (!this.packageId) {
        alert("Selecione um pacote antes de adicionar.");
        return;
      }

      const res = await api.get(`/packages/${this.packageId}`);

      res.data.exams.forEach((e) => {
        this.addExam(e);
      });

      this.packageId = null;
    },

    async submitOrder() {
      const examIds = this.selectedExams.map((e) => e.id);

      const res = await api.post("/exam-orders", {
        patient_name: "João Silva",
        doctor_name: "Dr Carlos",
        observations: this.orderObservations,
        exams: examIds,
      });

      this.orderId = res.data.id;

      alert("Pedido enviado");
    },

    downloadPdf() {
      window.open(`http://localhost:8000/api/exam-orders/${this.orderId}/pdf`);
    },

    openPackageModal() {
      this.showPackageModal = true;
    },

    async handleExamSaved(exam) {
      await this.loadExams();
      this.examId = exam.id;
    },

    async handlePackageSaved(pkg) {
      await this.loadPackages();
      this.packageId = pkg.id;
    },
  },
};
</script>
