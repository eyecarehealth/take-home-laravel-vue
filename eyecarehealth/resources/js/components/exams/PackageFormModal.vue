<template>
    <div class="modal fade show" tabindex="-1" :style="{ display: 'block', background: 'rgba(0,0,0,0.5)', zIndex: zIndex }" role="dialog">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable" style="max-width: 750px;">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold">
                        {{ isEditing ? 'Editar pacote de exames' : 'Criar novo pacote de exames' }}
                    </h5>
                    <button type="button" class="btn-close" @click="$emit('close')"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Nome do Pacote de Exames</label>
                        <input
                            type="text"
                            class="form-control"
                            placeholder="Nome"
                            v-model="form.name"
                        >
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold small">Observação</label>
                        <input
                            type="text"
                            class="form-control"
                            placeholder="Observação"
                            v-model="form.observations"
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small">Exames</label>
                        <select class="form-select mb-2" v-model="examInput.examId" @change="onExamSelect">
                            <option value="" disabled></option>
                            <option v-for="exam in availableExams" :key="exam.id" :value="exam.id">
                                {{ exam.name }}
                            </option>
                        </select>

                        <select class="form-select mb-2" v-model="examInput.laterality">
                            <option value="" disabled>Selecionar Lateralidade</option>
                            <option value="AO">Ambos os olhos</option>
                            <option value="OD">Olho Direito</option>
                            <option value="OE">Olho Esquerdo</option>
                        </select>

                        <input
                            type="text"
                            class="form-control mb-3"
                            placeholder="Insira um comentário"
                            v-model="examInput.comment"
                        >

                        <div class="d-flex justify-content-end">
                            <button
                                class="btn btn-primary fw-bold px-4"
                                :disabled="!examInput.examId"
                                @click="addExam"
                            >
                                Adicionar Exame
                            </button>
                        </div>
                    </div>

                    <div class="table-responsive" v-if="form.exams.length > 0">
                        <table class="table align-middle">
                            <thead>
                                <tr class="text-muted small fw-bold">
                                    <th>Exames</th>
                                    <th>Lateralidade</th>
                                    <th>Comentário</th>
                                    <th style="width: 40px;"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(item, index) in form.exams" :key="index">
                                    <td class="fw-bold">{{ item.name }}</td>
                                    <td class="text-muted small">{{ lateralityLabel(item.laterality) }}</td>
                                    <td class="text-muted small">{{ item.comment }}</td>
                                    <td class="text-end">
                                        <i class="bi bi-trash text-danger cursor-pointer" @click="removeExam(index)"></i>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="modal-footer border-top-0 pt-0">
                    <button
                        class="btn btn-primary px-4 fw-bold"
                        :disabled="saving || form.exams.length === 0 || !form.name"
                        @click="save"
                    >
                        <span v-if="saving" class="spinner-border spinner-border-sm me-2" role="status"></span>
                        Salvar Pacote
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import axios from 'axios';

export default {
    name: 'PackageFormModal',
    props: {
        package: { type: Object, default: null },
        zIndex: { type: Number, default: 1060 }
    },
    data() {
        return {
            availableExams: [],
            form: {
                name: '',
                observations: '',
                exams: []
            },
            examInput: {
                examId: '',
                laterality: '',
                comment: ''
            },
            saving: false
        }
    },
    computed: {
        isEditing() {
            return !!this.package;
        }
    },
    mounted() {
        this.fetchExams();
        if (this.isEditing) {
            this.form.name = this.package.name;
            this.form.observations = this.package.observations || '';
            this.form.exams = (this.package.exams || []).map(e => ({
                id: e.id,
                name: e.name,
                laterality: e.laterality || '',
                comment: e.comment || ''
            }));
        }
    },
    methods: {
        fetchExams() {
            axios.get('/api/exams')
                .then(({ data }) => {
                    this.availableExams = data;
                })
                .catch(error => {
                    console.error(error);
                });
        },
        onExamSelect() {
            const exam = this.availableExams.find(e => e.id === this.examInput.examId);
            if (!exam) return;
            this.examInput.laterality = exam.laterality || '';
            this.examInput.comment = exam.comment || '';
        },
        addExam() {
            const exam = this.availableExams.find(e => e.id === this.examInput.examId);
            if (!exam) return;

            this.form.exams.push({
                id: exam.id,
                name: exam.name,
                laterality: this.examInput.laterality,
                comment: this.examInput.comment
            });

            this.examInput.examId = '';
            this.examInput.laterality = '';
            this.examInput.comment = '';
        },
        removeExam(index) {
            this.form.exams.splice(index, 1);
        },
        lateralityLabel(value) {
            const map = { AO: 'Ambos os olhos', OD: 'Olho Direito', OE: 'Olho Esquerdo' };
            return map[value] || value;
        },
        save() {
            this.saving = true;
            const payload = {
                name: this.form.name,
                observations: this.form.observations,
                exams: this.form.exams.map(e => e.id)
            };

            const request = this.isEditing
                ? axios.put(`/api/packages/${this.package.id}`, payload)
                : axios.post('/api/packages', payload);

            request
                .then(() => {
                    this.$emit('saved');
                    this.$emit('close');
                })
                .catch(error => {
                    console.error(error);
                })
                .finally(() => {
                    this.saving = false;
                });
        }
    }
}
</script>

<style scoped>
.cursor-pointer {
    cursor: pointer;
}
</style>
