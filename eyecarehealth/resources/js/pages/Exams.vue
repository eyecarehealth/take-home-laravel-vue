<template>
    <main-layout>
        <div class="p-4">
            <div class="card border-1 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom-0">
                    <h5 class="mb-0 fw-bold">Exames</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between gap-3 mb-4">
                        <div class="input-group" style="max-width: 400px;">
                            <span class="input-group-text bg-white border-end-0">
                                <i class="bi bi-search text-muted"></i>
                            </span>
                            <input
                                type="text"
                                class="form-control border-start-0 ps-0"
                                placeholder="Buscar exames..."
                                v-model="searchQuery"
                                @input="debounceSearch"
                            >
                        </div>
                        <button class="btn btn-primary fw-bold text-nowrap" @click="openCreate">
                            <i class="bi bi-plus-lg me-2"></i>Novo Exame
                        </button>
                    </div>

                    <div v-if="loading" class="text-center py-5">
                        <div class="spinner-border text-primary" role="status"></div>
                    </div>

                    <div v-else>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr class="text-muted small fw-bold">
                                        <th>Nome</th>
                                        <th>Lateralidade</th>
                                        <th>Grupo</th>
                                        <th>Comentário</th>
                                        <th style="width: 80px;"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="exam in exams" :key="exam.id">
                                        <td class="fw-bold">{{ exam.name }}</td>
                                        <td class="text-muted small">{{ lateralityLabel(exam.laterality) }}</td>
                                        <td class="text-muted small">{{ exam.group }}</td>
                                        <td class="text-muted small">{{ exam.comment }}</td>
                                        <td class="text-end">
                                            <i class="bi bi-pencil text-primary me-3 cursor-pointer" @click="openEdit(exam)"></i>
                                            <i class="bi bi-trash text-danger cursor-pointer" @click="deleteExam(exam)"></i>
                                        </td>
                                    </tr>
                                    <tr v-if="exams.length === 0">
                                        <td colspan="5" class="text-center py-4 text-muted">Nenhum exame encontrado.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="d-flex justify-content-end mt-3" v-if="totalPages > 1">
                            <nav>
                                <ul class="pagination pagination-sm mb-0">
                                    <li class="page-item" :class="{ disabled: currentPage === 1 }">
                                        <button class="page-link border-0 text-secondary" @click="changePage(currentPage - 1)">
                                            <i class="bi bi-chevron-left"></i>
                                        </button>
                                    </li>
                                    <li v-for="page in visiblePages" :key="page" class="page-item" :class="{ active: currentPage === page }">
                                        <button class="page-link border-0 rounded mx-1 fw-bold"
                                            :class="currentPage === page ? 'bg-primary text-white' : 'text-secondary'"
                                            @click="changePage(page)">
                                            {{ page }}
                                        </button>
                                    </li>
                                    <li class="page-item" :class="{ disabled: currentPage === totalPages }">
                                        <button class="page-link border-0 text-secondary" @click="changePage(currentPage + 1)">
                                            <i class="bi bi-chevron-right"></i>
                                        </button>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <exam-form-modal
            v-if="showForm"
            :exam="editingExam"
            @close="closeForm"
            @saved="onSaved"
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
    </main-layout>
</template>

<script>
import axios from 'axios';
import _ from 'lodash';
import MainLayout from '../layouts/MainLayout.vue';
import ExamFormModal from '../components/exams/ExamFormModal.vue';
import ConfirmationModal from '../components/ui/ConfirmationModal.vue';
import ToastNotification from '../components/ui/ToastNotification.vue';

export default {
    name: 'ExamsPage',
    components: {
        MainLayout,
        ExamFormModal,
        ConfirmationModal,
        ToastNotification
    },
    data() {
        return {
            exams: [],
            searchQuery: '',
            currentPage: 1,
            totalPages: 1,
            loading: false,
            limit: 10,
            showForm: false,
            editingExam: null,
            showConfirmation: false,
            confirmationTitle: '',
            confirmationMessage: '',
            confirmationCallback: null,
            showToast: false,
            toastMessage: '',
            toastType: 'success'
        }
    },
    computed: {
        visiblePages() {
            let pages = [];
            let start = Math.max(1, this.currentPage - 2);
            let end = Math.min(this.totalPages, start + 4);
            if (end - start < 4) {
                start = Math.max(1, end - 4);
            }
            for (let i = start; i <= end; i++) {
                pages.push(i);
            }
            return pages;
        }
    },
    mounted() {
        this.fetchExams();
    },
    methods: {
        fetchExams(page = 1) {
            this.loading = true;
            this.currentPage = page;
            axios.get('/api/exams', {
                params: {
                    page: this.currentPage,
                    limit: this.limit,
                    search: this.searchQuery
                }
            })
            .then(({ data }) => {
                this.exams = data.data;
                this.currentPage = data.current_page;
                this.totalPages = data.last_page;
            })
            .catch(error => {
                console.error(error);
            })
            .finally(() => {
                this.loading = false;
            });
        },
        debounceSearch: _.debounce(function () {
            this.fetchExams(1);
        }, 500),
        changePage(page) {
            if (page >= 1 && page <= this.totalPages) {
                this.fetchExams(page);
            }
        },
        lateralityLabel(value) {
            const map = { AO: 'Ambos os Olhos', OD: 'Olho Direito', OE: 'Olho Esquerdo' };
            return map[value] || '-';
        },
        openCreate() {
            this.editingExam = null;
            this.showForm = true;
        },
        openEdit(exam) {
            this.editingExam = exam;
            this.showForm = true;
        },
        closeForm() {
            this.showForm = false;
            this.editingExam = null;
        },
        onSaved() {
            this.fetchExams(this.currentPage);
            this.showToastMessage('Exame salvo com sucesso', 'success');
        },
        deleteExam(exam) {
            axios.delete(`/api/exams/${exam.id}`)
                .then(() => {
                    this.fetchExams(this.currentPage);
                    this.showToastMessage('Exame excluído com sucesso', 'success');
                })
                .catch(error => {
                    if (error.response && error.response.status === 409) {
                        const packages = error.response.data.packages;
                        const list = packages.join(', ');
                        this.showConfirmationDialog(
                            'Exame vinculado a pacotes',
                            `Este exame está vinculado ao(s) pacote(s): ${list}. Deseja desvincular e excluir o exame?`,
                            () => this.forceDeleteExam(exam)
                        );
                    } else {
                        this.showToastMessage('Erro ao excluir exame', 'error');
                    }
                });
        },
        forceDeleteExam(exam) {
            axios.delete(`/api/exams/${exam.id}`, { params: { force: true } })
                .then(() => {
                    this.fetchExams(this.currentPage);
                    this.showToastMessage('Exame excluído com sucesso', 'success');
                })
                .catch(() => {
                    this.showToastMessage('Erro ao excluir exame', 'error');
                });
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
        }
    }
}
</script>

<style scoped>
.cursor-pointer {
    cursor: pointer;
}
</style>
