<template>
    <div class="form">

        <div class="group">
            <label>Nome do pacote</label>
            <input type="text" :value="formData.name" @input="updateField('name', $event.target.value)"
                placeholder="Ex: Pacote Premium" required />
        </div>

        <div class="group">
            <label>Observações</label>
            <textarea :value="formData.observations" @input="updateField('observations', $event.target.value)"
                placeholder="Ex: Inclui exames de retina e visão"></textarea>
        </div>

        <div class="group">
            <label>Exames incluídos <span class="info">(Você pode selecionar mais de um)</span></label>

            <div class="checkbox-group">
                <div v-for="exam in exams" :key="exam.id" class="checkbox-item">
                    <input type="checkbox" :value="exam.id" :checked="formData.exams.includes(exam.id)"
                        @change="toggleExam(exam.id)" :id="'exam-' + exam.id" />
                    <label :for="'exam-' + exam.id" style="display: flex; align-items: center; gap: 7px;"> {{ exam.name }} <span style="font-size: 12px;">({{ exam.group }})</span></label>
                </div>
            </div>

            <small v-if="formData.exams.length === 0" class="alert-empty">Nenhum exame selecionado</small>
            <small v-else class="text">{{ formData.exams.length }} exame(s) selecionado(s)</small>
        </div>

    </div>
</template>

<script>
export default {
    name: "CreatePackageForm",

    props: {
        formData: { type: Object, required: true },
        exams: { type: Array, required: true }
    },

    methods: {
        updateField(key, value) {
            this.$emit("update:formData", { ...this.formData, [key]: value });
        },

        toggleExam(id) {
            const set = new Set(this.formData.exams);
            set.has(id) ? set.delete(id) : set.add(id);
            this.updateField("exams", Array.from(set));
        }
    }
};
</script>

<style scoped>
.form {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.group {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

input[type="text"],
textarea {
    padding: 8px;
    border-radius: 5px;
    border: 1px solid #ccc;
}

.checkbox-group {
    display: flex;
    flex-direction: column;
    gap: 8px;
    max-height: 200px;
    overflow-y: auto;
    border: 1px solid #eee;
    padding: 8px;
    border-radius: 4px;
}

.checkbox-item {
    display: flex;
    align-items: center;
    gap: 6px;
}

.alert-empty {
    color: #aea006;
    font-size: 12px;
}

.info {
    color: #4AAE9B;
    font-weight: bold;
    font-size: 12px;
}
</style>
