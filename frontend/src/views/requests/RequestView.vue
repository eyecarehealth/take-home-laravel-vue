<template>
    <div>

        <header class="page-header">
            <h1>Nova Solicitação</h1>
            <button class="btn-primary" @click="submitRequest">
                Finalizar Solicitação
            </button>
        </header>

        <Loading v-if="isLoading" text="Carregando informações..." />

        <div v-else class="request-grid">

            <ExamSelector :exams="exams" :selectedExams="selectedExams" @toggle="toggleExam" />

            <PackageSelector :packages="packages" :selectedPackages="selectedPackages" @toggle="togglePackage" />

            <SelectionList :selectedExams="selectedExams" :selectedPackages="selectedPackages" @removeExam="toggleExam"
                @removePackage="togglePackage" />

        </div>

    </div>
</template>

<script>
import Loading from "@/components/loading/Loading.vue";
import ExamSelector from "@/components/request/ExamSelector.vue";
import PackageServiceApi from "@/services/api/packages.service";
import PackageSelector from "@/components/request/PackageSelector.vue";
import SelectionList from "@/components/request/SelectionList.vue";
import ExamServiceApi from "@/services/api/exams.service";
import RequestServiceApi from "@/services/api/request.service";


export default {
    components: { Loading, ExamSelector, PackageSelector, SelectionList },

    data() {
        return {
            exams: [],
            packages: [],
            selectedExams: [],
            selectedPackages: [],
            isLoading: false
        };
    },

    methods: {
        async loadData() {
            this.isLoading = true;

            try {
                const [examRes, packageRes] = await Promise.all([
                    ExamServiceApi.getAll(),
                    PackageServiceApi.getAll()
                ]);

                this.exams = examRes.data;
                this.packages = packageRes.data;
            } catch (err) {
                console.error("Erro ao carregar dados:", err);
            } finally {
                this.isLoading = false;
            }
        },

        toggleExam(id) {
            const set = new Set(this.selectedExams);
            set.has(id) ? set.delete(id) : set.add(id);
            this.selectedExams = Array.from(set);
        },

        togglePackage(id) {
            const set = new Set(this.selectedPackages);
            set.has(id) ? set.delete(id) : set.add(id);
            this.selectedPackages = Array.from(set);
        },

        async submitRequest() {
            if (this.selectedExams.length === 0 && this.selectedPackages.length === 0) {
                return alert("Selecione ao menos um exame ou pacote!");
            }

            const avulsos = this.exams
                .filter(ex => this.selectedExams.includes(ex.id))
                .map(ex => ({
                    name: ex.name,
                    laterality: "Ambos os olhos",
                    comment: "",
                }));

            const autoPackage = avulsos.length > 0 ? [{
                name: "Exames avulsos",
                group: "Grupo 1",
                exams: avulsos,
            }] : [];

            const selectedPackObjects = this.packages
                .filter(p => this.selectedPackages.includes(p.id))
                .map(p => ({
                    name: p.name,
                    group: "Grupo 1",
                    exams: p.exams.map(ex => ({
                        name: ex.name,
                        laterality: "Ambos os olhos",
                        comment: "",
                    })),
                }));

            const payload = {
                packages: [
                    ...autoPackage,
                    ...selectedPackObjects
                ],
            };

            try {
                const response = await RequestServiceApi.generateFile(payload);

                if (!response.ok) throw new Error("Falha ao gerar PDF");

                const blob = await response.blob();
                const url = window.URL.createObjectURL(blob);
                const link = document.createElement("a");
                link.href = url;
                link.download = "solicitacao.pdf";
                link.click();

                alert("PDF gerado com sucesso!");

            } catch (err) {
                console.error("Erro ao gerar PDF:", err);
                alert("Erro ao gerar PDF.");
            }
        }

    },

    async mounted() {
        await this.loadData();
    }
};
</script>

<style scoped>
.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.request-grid {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr;
    gap: 24px;
    margin-top: 20px;
}
</style>
