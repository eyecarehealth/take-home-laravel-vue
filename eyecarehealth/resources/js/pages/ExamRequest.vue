<template>
    <main-layout>
        <div class="p-4">
            <div class="card border-1 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom-0">
                    <h5 class="mb-0 fw-bold">Solicitação de Exames</h5>
                    <div class="d-flex gap-3 text-secondary">
                        <i class="bi bi-file-text fs-5 cursor-pointer" title="PDF" @click="printPdf"></i>
                        <i class="bi bi-trash fs-5 cursor-pointer text-danger" title="Limpar tudo" @click="clearAll"></i>
                    </div>
                </div>
                <div class="card-body">
                    <div class="d-flex gap-3 mb-4">
                        <div class="flex-grow-1">
                            <exam-autocomplete @select="addExam" />
                        </div>
                        <button class="btn btn-primary px-4 text-nowrap fw-bold" @click="openPackageModal">
                            Pacote de exames
                        </button>
                    </div>

                    <exam-package-modal 
                        v-if="showPackageModal" 
                        @close="showPackageModal = false"
                        @select="addPackageExams"
                    />

                    <confirmation-modal 
                        v-if="showConfirmation"
                        :title="confirmationTitle"
                        :message="confirmationMessage"
                        @cancel="closeConfirmation"
                        @confirm="confirmAction"
                    />

                    <toast-notification 
                        v-if="showToast"
                        :message="toastMessage"
                        :type="toastType"
                        @close="showToast = false"
                    />

                    <div class="d-flex flex-column gap-3">
                        <div v-for="(pkg, pkgIndex) in selectedPackages" :key="pkg.id" class="border border-primary border-2 border-dashed rounded p-3">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="fw-bold">{{ pkg.name }}</span>
                                <div class="d-flex gap-3 align-items-center">
                                    <div class="d-flex align-items-center">
                                        <span class="text-muted me-2 small fw-bold">Impressão:</span>
                                        <select v-model="pkg.group" class="form-select form-select-sm border-0 bg-light fw-bold text-secondary" style="width: auto;" @change="applyPackageGroup(pkg)">
                                            <option value="">Selecionar</option>
                                            <option v-for="group in availableGroups" :key="group" :value="group">
                                                {{ group }}
                                            </option>
                                        </select>
                                    </div>
                                    <span class="text-danger small fw-bold cursor-pointer" @click="confirmRemovePackage(pkgIndex)">Remover pacote</span>
                                </div>
                            </div>
                            <div class="row px-2 mb-2 text-muted fw-bold small">
                                <div class="col-4">Exame</div>
                                <div class="col-2">Lateralidade</div>
                                <div class="col-3">Comentário</div>
                                <div class="col-2 text-center">Impressão</div>
                                <div class="col-1"></div>
                            </div>
                            <div class="d-flex flex-column gap-2">
                                <div v-for="(exam, examIndex) in pkg.exams" :key="exam.localId" class="row px-2 py-2 align-items-center bg-white rounded border-bottom">
                                    <div class="col-4 fw-bold text-dark">{{ exam.name }}</div>
                                    <div class="col-2">
                                        <select class="form-select form-select-sm text-secondary" v-model="exam.laterality">
                                            <option value="">Lateralidade</option>
                                            <option value="AO">Ambos os Olhos</option>
                                            <option value="OD">Olho Direito</option>
                                            <option value="OE">Olho Esquerdo</option>
                                        </select>
                                    </div>
                                    <div class="col-3">
                                        <input type="text" class="form-control form-control-sm" placeholder="Descrever" v-model="exam.comment">
                                    </div>
                                    <div class="col-2 text-center">
                                        <select class="form-select form-select-sm text-secondary" v-model="exam.group">
                                            <option v-for="group in availableGroups" :key="group" :value="group">
                                                {{ group }}
                                            </option>
                                        </select>
                                    </div>
                                    <div class="col-1 text-end">
                                        <i class="bi bi-trash text-danger cursor-pointer" @click="removePackageExam(pkgIndex, examIndex)"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-3">
                                <span class="text-muted fw-bold small">Observação</span>
                                <input type="text" class="form-control form-control-sm mt-1" placeholder="Observação" v-model="pkg.observations">
                            </div>
                        </div>

                        <div v-if="selectedExams.length > 0" class="border border-primary border-2 border-dashed rounded p-3">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="text-primary fw-bold">Exames avulsos</span>
                                <div class="d-flex gap-3 align-items-center">
                                    <div class="d-flex align-items-center">
                                        <span class="text-muted me-2 small fw-bold">Impressão:</span>
                                        <select v-model="globalGroup" class="form-select form-select-sm border-0 bg-light fw-bold text-secondary" style="width: auto;">
                                            <option v-for="group in availableGroups" :key="group" :value="group">
                                                {{ group }}
                                            </option>
                                        </select>
                                    </div>
                                    <span class="text-danger small fw-bold cursor-pointer" @click="confirmClearExams">Remover pacote</span>
                                </div>
                            </div>
                            <div class="row px-2 mb-2 text-muted fw-bold small">
                                <div class="col-4">Exame</div>
                                <div class="col-2">Lateralidade</div>
                                <div class="col-3">Comentário</div>
                                <div class="col-2 text-center">Impressão</div>
                                <div class="col-1"></div>
                            </div>
                            <div class="d-flex flex-column gap-2">
                                <div v-for="(exam, index) in selectedExams" :key="exam.localId" class="row px-2 py-2 align-items-center bg-white rounded hover-shadow border-bottom">
                                    <div class="col-4 fw-bold text-dark">{{ exam.name }}</div>
                                    <div class="col-2">
                                        <select class="form-select form-select-sm text-secondary" v-model="exam.laterality">
                                            <option value="AO">Ambos os olhos</option>
                                            <option value="OD">Olho Direito</option>
                                            <option value="OE">Olho Esquerdo</option>
                                        </select>
                                    </div>
                                    <div class="col-3">
                                        <input type="text" class="form-control form-control-sm" placeholder="Descrever" v-model="exam.comment">
                                    </div>
                                    <div class="col-2 text-center">
                                        <select class="form-select form-select-sm text-secondary" v-model="exam.group">
                                            <option v-for="group in availableGroups" :key="group" :value="group">
                                                {{ group }}
                                            </option>
                                        </select>
                                    </div>
                                    <div class="col-1 text-end">
                                        <i class="bi bi-trash text-danger cursor-pointer" @click="confirmRemoveExam(index)"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main-layout>
</template>

<script>
import MainLayout from '../layouts/MainLayout.vue';
import ExamAutocomplete from '../components/exams/ExamAutocomplete.vue';
import ExamPackageModal from '../components/exams/ExamPackageModal.vue';
import ConfirmationModal from '../components/ui/ConfirmationModal.vue';
import ToastNotification from '../components/ui/ToastNotification.vue';
import { generateExamPdf } from '../utils/generateExamPdf';

export default {
    name: "ExamRequestPage",
    components: {
        MainLayout,
        ExamAutocomplete,
        ExamPackageModal,
        ConfirmationModal,
        ToastNotification
    },
    data() {
        return {
            selectedExams: [],
            selectedPackages: [],
            globalGroup: 'Grupo 1',
            availableGroups: [],
            showPackageModal: false,
            showConfirmation: false,
            confirmationTitle: '',
            confirmationMessage: '',
            confirmationCallback: null,
            showToast: false,
            toastMessage: '',
            toastType: 'success'
        }
    },
    mounted() {
        axios.get('/api/exams/groups')
            .then(({ data }) => {
                this.availableGroups = data;
                if (data.includes('Grupo 1')) {
                    this.globalGroup = 'Grupo 1';
                } else if (data.length > 0) {
                    this.globalGroup = data[0];
                }
            })
            .catch(() => {
                this.availableGroups = ['Individual'];
            });
    },
    methods: {
        addExam(exam, showToast = true) {
            this.selectedExams.push({
                ...exam,
                localId: Math.random().toString(36).substr(2, 9),
                laterality: 'AO',
                comment: '',
                group: 'Individual'
            });
            if (showToast) {
                this.showToastMessage('Exame adicionado', 'success');
            }
        },
        confirmRemoveExam(index) {
            this.showConfirmationDialog('Remover exame', 'Tem certeza que deseja remover este exame?', () => {
                this.selectedExams.splice(index, 1);
                this.showToastMessage('Exame removido', 'success');
            });
        },
        clearAll() {
            if (this.selectedExams.length > 0 || this.selectedPackages.length > 0) {
                this.showConfirmationDialog('Limpar tudo', 'Deseja remover todos os exames da lista?', () => {
                    this.selectedExams = [];
                    this.selectedPackages = [];
                    this.showToastMessage('Lista limpa com sucesso', 'success');
                });
            }
        },
        confirmClearExams() {
            this.showConfirmationDialog('Remover exames avulsos', 'Deseja remover todos os exames avulsos?', () => {
                this.selectedExams = [];
                this.showToastMessage('Exames avulsos removidos', 'success');
            });
        },
        confirmRemovePackage(pkgIndex) {
            const pkg = this.selectedPackages[pkgIndex];
            this.showConfirmationDialog('Remover pacote', `Deseja remover o pacote "${pkg.name}"?`, () => {
                this.selectedPackages.splice(pkgIndex, 1);
                this.showToastMessage('Pacote removido', 'success');
            });
        },
        removePackageExam(pkgIndex, examIndex) {
            this.selectedPackages[pkgIndex].exams.splice(examIndex, 1);
        },
        applyPackageGroup(pkg) {
            if (!pkg.group) return;
            pkg.exams.forEach(exam => {
                exam.group = pkg.group;
            });
        },
        openPackageModal() {
            this.showPackageModal = true;
        },
        addPackageExams(packages) {
            if (!packages || packages.length === 0) return;

            packages.forEach(pkg => {
                this.selectedPackages.push({
                    id: pkg.id,
                    name: pkg.name,
                    observations: pkg.observations || '',
                    group: '',
                    exams: (pkg.exams || []).map(e => ({
                        localId: Math.random().toString(36).substr(2, 9),
                        id: e.id,
                        name: e.name,
                        laterality: e.laterality || '',
                        comment: e.comment || '',
                        group: 'Grupo 1'
                    }))
                });
            });
            this.showToastMessage('Pacote adicionado com sucesso', 'success');
            this.showPackageModal = false;
        },

        showConfirmationDialog(title, message, callback) {
            this.confirmationTitle = title;
            this.confirmationMessage = message;
            this.confirmationCallback = callback;
            this.showConfirmation = true;
        },
        confirmAction() {
            if (this.confirmationCallback) {
                this.confirmationCallback();
            }
            this.closeConfirmation();
        },
        closeConfirmation() {
            this.showConfirmation = false;
            this.confirmationTitle = '';
            this.confirmationMessage = '';
            this.confirmationCallback = null;
        },
        showToastMessage(message, type = 'success') {
            this.toastMessage = message;
            this.toastType = type;
            this.showToast = true;
            setTimeout(() => {
                this.showToast = false;
            }, 3000);
        },
        printPdf() {
            if (this.selectedPackages.length === 0 && this.selectedExams.length === 0) {
                this.showToastMessage('Nenhum exame para imprimir', 'error');
                return;
            }
            generateExamPdf(this.selectedPackages, this.selectedExams);
        }
    }
}
</script>

<style scoped>
.border-dashed {
    border-style: dashed !important;
}
.cursor-pointer {
    cursor: pointer;
}
</style>