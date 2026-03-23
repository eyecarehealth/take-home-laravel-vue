<template>
    <div class="modal fade show" tabindex="-1" :style="{ display: 'block', background: 'rgba(0,0,0,0.5)', zIndex: zIndex }" role="dialog">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 520px;">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold text-primary">
                        {{ isEditing ? 'Editar Exame' : 'Novo Exame' }}
                    </h5>
                    <button type="button" class="btn-close" @click="$emit('close')"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Nome</label>
                        <input type="text" class="form-control" placeholder="Nome do exame" v-model="form.name">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small">Lateralidade</label>
                        <select class="form-select" v-model="form.laterality">
                            <option value="">Nenhuma</option>
                            <option value="AO">Ambos os Olhos</option>
                            <option value="OD">Olho Direito</option>
                            <option value="OE">Olho Esquerdo</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small">Grupo</label>
                        <select class="form-select" v-model="form.group">
                            <option value="Individual">Individual</option>
                            <option value="Grupo 1">Grupo 1</option>
                            <option value="Grupo 2">Grupo 2</option>
                            <option value="Grupo 3">Grupo 3</option>
                            <option value="Grupo 4">Grupo 4</option>
                            <option value="Grupo 5">Grupo 5</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small">Comentário</label>
                        <input type="text" class="form-control" placeholder="Comentário padrão" v-model="form.comment">
                    </div>
                </div>

                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light text-secondary fw-bold" @click="$emit('close')">Cancelar</button>
                    <button
                        type="button"
                        class="btn btn-primary fw-bold px-4"
                        :disabled="saving || !form.name || !form.group"
                        @click="save"
                    >
                        <span v-if="saving" class="spinner-border spinner-border-sm me-2" role="status"></span>
                        Salvar
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import axios from 'axios';

export default {
    name: 'ExamFormModal',
    props: {
        exam: { type: Object, default: null },
        zIndex: { type: Number, default: 1060 }
    },
    data() {
        return {
            form: {
                name: '',
                laterality: '',
                group: 'Individual',
                comment: ''
            },
            saving: false
        }
    },
    computed: {
        isEditing() {
            return !!this.exam;
        }
    },
    mounted() {
        if (this.isEditing) {
            this.form.name = this.exam.name;
            this.form.laterality = this.exam.laterality || '';
            this.form.group = this.exam.group || 'Individual';
            this.form.comment = this.exam.comment || '';
        }
    },
    methods: {
        save() {
            this.saving = true;
            const request = this.isEditing
                ? axios.put(`/api/exams/${this.exam.id}`, this.form)
                : axios.post('/api/exams', this.form);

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
