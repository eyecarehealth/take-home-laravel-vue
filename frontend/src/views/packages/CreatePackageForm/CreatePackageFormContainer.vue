<template>
    <form class="form" @submit.prevent="submit">
        <Modal :isOpen="isOpen" width="500px" @close="closeModal">

            <template #header>
                <h2>Adicionar pacote</h2>
            </template>

            <template #section>
                <CreatePackageForm 
                    :formData.sync="formData"
                    :exams="exams"
                />
            </template>

            <template #footer>
                <button class="btn-outline" type="button" @click="closeModal">
                    Voltar
                </button>

                <button 
                    class="btn-primary" 
                    type="submit"
                    :disabled="isLoading"
                >
                    {{ isLoading ? "Criando..." : "Criar" }}
                </button>
            </template>

        </Modal>
    </form>
</template>

<script>
import Modal from "@/components/modal/Modal.vue";
import CreatePackageForm from "./CreatePackageForm.vue";
import PackageServiceApi from "@/services/api/packages.service";
import ExamServiceApi from "@/services/api/exams.service";

export default {
    name: "CreatePackageFormContainer",

    components: { Modal, CreatePackageForm },

    props: {
        isOpen: { type: Boolean, required: true }
    },

    data() {
        return {
            exams: [],
            formData: {
                name: "",
                observations: "",
                exams: []
            },
            isLoading: false
        };
    },

    async beforeCreate() {
        const { data } = await ExamServiceApi.getAll();
        this.exams = data;
    },

    methods: {
        closeModal() {
            this.$emit("close");
        },

        async submit() {
            if (this.isLoading) return;

            this.isLoading = true;

            try {
                await PackageServiceApi.create(this.formData);

                this.$emit("saved");

                this.reset();
            }
            catch (ex) {
                console.log("Erro ao criar um pacote", ex);
            }
            finally {
                this.isLoading = false;
            }
        },

        reset() {
            this.formData = {
                name: "",
                observations: "",
                exams: []
            };
        }
    }
};
</script>
