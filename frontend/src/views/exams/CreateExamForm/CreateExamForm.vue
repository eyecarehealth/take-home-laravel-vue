<template>
    <div class="form">

        <div class="group">
            <label>Nome do exame</label>
            <input type="text" :value="formData.name" @input="updateField('name', $event.target.value)" required />
        </div>

        <div class="group">
            <label>Lateralidade</label>
            <select :value="formData.laterality" @change="updateField('laterality', $event.target.value)" required>
                <option value="OD">OD — Olho Direito</option>
                <option value="OE">OE — Olho Esquerdo</option>
                <option value="AO">AO — Ambos</option>
            </select>
        </div>

        <div class="group">
            <label>Tipo</label>
            <select :value="formData.group" @change="updateField('group', $event.target.value)" required>
                <option value="Individual">Individual</option>
                <option value="Grupo 1">Grupo 1</option>
                <option value="Grupo 2">Grupo 2</option>
                <option value="Grupo 2">Grupo 3</option>
                <option value="Grupo 3">Grupo 4</option>
                <option value="Grupo 4">Grupo 5</option>
            </select>
        </div>

        <div class="group">
            <label>Comentário</label>
            <textarea :value="formData.comment" @input="updateField('comment', $event.target.value)"></textarea>
        </div>

    </div>
</template>

<script>
export default {
    name: "CreateExamForm",

    props: {
        formData: { type: Object, required: true }
    },

    methods: {
        updateField(key, value) {
            const copy = { ...this.formData };
            copy[key] = value;
            this.$emit("update:formData", copy);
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
</style>
