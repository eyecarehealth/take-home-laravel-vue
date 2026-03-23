<template>
    <div class="modal fade show" tabindex="-1" style="display: block; background: rgba(0,0,0,0.5);" role="dialog">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable" style="max-width: 900px;">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold">Pacote de exames</h5>
                    <button type="button" class="btn-close" @click="$emit('close')"></button>
                </div>
                
                <div class="modal-body">
                    <div class="d-flex justify-content-between gap-3 mb-4">
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0">
                                <i class="bi bi-search text-muted"></i>
                            </span>
                            <input 
                                type="text" 
                                class="form-control border-start-0 ps-0" 
                                placeholder="Buscar exames"
                                v-model="searchQuery"
                                @input="debounceSearch"
                            >
                        </div>
                        <button class="btn btn-outline-primary text-nowrap fw-bold" @click="createPackage">
                            Novo Pacote de Exames
                        </button>
                    </div>

                    <div v-if="loading" class="text-center py-5">
                        <div class="spinner-border text-primary" role="status"></div>
                    </div>

                    <div v-else>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr class="text-muted small fw-bold border-bottom-0">
                                        <th style="width: 40px;"></th>
                                        <th style="width: 40%;">Pacote de Exame</th>
                                        <th>Observação</th>
                                        <th style="width: 100px;"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="pkg in packages" :key="pkg.id" :class="{'table-active': isSelected(pkg)}">
                                        <td>
                                            <div class="form-check">
                                                <input class="form-check-input cursor-pointer" type="checkbox" 
                                                    :checked="isSelected(pkg)"
                                                    @change="toggleSelection(pkg)">
                                            </div>
                                        </td>
                                        <td class="fw-bold">{{ pkg.name }}</td>
                                        <td class="text-muted small">{{ pkg.observations }}</td>
                                        <td class="text-end">
                                            <i class="bi bi-pencil text-primary me-3 cursor-pointer" @click="editPackage(pkg)"></i>
                                            <i class="bi bi-trash text-danger cursor-pointer" @click="deletePackage(pkg)"></i>
                                        </td>
                                    </tr>
                                    <tr v-if="packages.length === 0">
                                        <td colspan="4" class="text-center py-4 text-muted">Nenhum pacote encontrado.</td>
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

                <div class="modal-footer border-top-0 pt-0">
                    <button class="btn btn-primary px-4 fw-bold" 
                        :disabled="selectedPackages.length === 0"
                        @click="confirmSelection">
                        Usar Pacote na Consulta
                    </button>
                </div>
            </div>
        </div>

        <confirmation-modal 
            v-if="showConfirmation"
            :title="confirmationTitle"
            :message="confirmationMessage"
            :zIndex="1060"
            @cancel="closeConfirmation"
            @confirm="confirmAction"
        />

        <package-form-modal
            v-if="showPackageForm"
            :package="editingPackage"
            :zIndex="1070"
            @close="closePackageForm"
            @saved="onPackageSaved"
        />
    </div>
</template>

<script>
import axios from 'axios';
import _ from 'lodash';
import ConfirmationModal from '../ui/ConfirmationModal.vue';
import PackageFormModal from './PackageFormModal.vue';

export default {
    name: 'ExamPackageModal',
    components: {
        ConfirmationModal,
        PackageFormModal
    },
    data() {
        return {
            packages: [],
            selectedPackages: [],
            searchQuery: '',
            currentPage: 1,
            totalPages: 1,
            loading: false,
            limit: 5,
            showConfirmation: false,
            confirmationTitle: '',
            confirmationMessage: '',
            confirmationCallback: null,
            showPackageForm: false,
            editingPackage: null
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
        this.fetchPackages();
    },
    methods: {
        fetchPackages(page = 1) {
            this.loading = true;
            this.currentPage = page;
            axios.get('/api/packages', {
                params: {
                    page: this.currentPage,
                    limit: this.limit,
                    search: this.searchQuery
                }
            })
            .then(({ data }) => {
                this.packages = data.data;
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
        debounceSearch: _.debounce(function() {
             this.fetchPackages(1);
        }, 500),
        changePage(page) {
            if (page >= 1 && page <= this.totalPages) {
                this.fetchPackages(page);
            }
        },
        isSelected(pkg) {
            return this.selectedPackages.some(p => p.id === pkg.id);
        },
        toggleSelection(pkg) {
            if (this.isSelected(pkg)) {
                this.selectedPackages = this.selectedPackages.filter(p => p.id !== pkg.id);
            } else {
                this.selectedPackages.push(pkg);
            }
        },
        createPackage() {
            this.editingPackage = null;
            this.showPackageForm = true;
        },
        editPackage(pkg) {
            this.editingPackage = pkg;
            this.showPackageForm = true;
        },
        closePackageForm() {
            this.showPackageForm = false;
            this.editingPackage = null;
        },
        onPackageSaved() {
            this.fetchPackages(this.currentPage);
        },
        deletePackage(pkg) {
            this.showConfirmationDialog('Excluir Pacote', `Excluir pacote ${pkg.name}?`, () => {
                axios.delete(`/api/packages/${pkg.id}`)
                    .then(() => {
                        this.fetchPackages();
                        this.selectedPackages = this.selectedPackages.filter(p => p.id !== pkg.id);
                    });
            });
        },
        confirmSelection() {
            this.$emit('select', this.selectedPackages);
            this.$emit('close');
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
        }
    }
}
</script>

<style scoped>
.modal.show {
    display: block;
}
.cursor-pointer {
    cursor: pointer;
}
.table-responsive {
    max-height: 400px;
    overflow-y: auto;
}
</style>