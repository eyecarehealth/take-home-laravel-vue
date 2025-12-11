<template>
    <form class="form" @submit.prevent="submit">
        <Modal :isOpen="isOpen" width="500px" @close="closeModal">

            <template #header>
                <h2>Criar exame</h2>
            </template>

            <template #section>
                <CreateExamForm :formData.sync="formData" />
            </template>

            <template #footer>
                <button class="btn-outline" @click="closeModal">Voltar</button>
                <button class="btn-primary" type="submit" :disabled="isLoading">
                    {{ isLoading ? "Criando..." : "Criar" }}

                </button>
            </template>

        </Modal>
    </form>
</template>

<script>
import Modal from "@/components/modal/Modal.vue";
import CreateExamForm from "./CreateExamForm.vue";
import ExamServiceApi from "@/services/api/exams.service";

export default {
    name: "CreateExamFormContainer",

    components: { Modal, CreateExamForm },

    props: {
        isOpen: { type: Boolean, required: true }
    },

    data() {
        return {
            formData: {
                name: "",
                laterality: "",
                group: "",
                comment: ""
            },
            isLoading: false
        };
    },

    methods: {
        closeModal() {
            this.$emit("close");
        },

        async submit() {
            this.isLoading = true;
            try {
                await ExamServiceApi.create(this.formData);
                this.$emit("saved");
                this.reset();
            }
            catch (ex) {
                console.log("Erro ao criar um exame", ex)
            }
            finally { this.isLoading = false; }

        },
        reset() {
            this.formData = {
                name: "",
                laterality: "",
                group: "",
                comment: ""
            };
        }
    }
};
</script>