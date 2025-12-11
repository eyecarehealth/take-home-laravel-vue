<template>
  <div class="card">
    <h3>Selecionados</h3>

    <div v-if="hasNothing" class="empty">
      Nenhum item selecionado
    </div>

    <div v-else class="list">

      <div v-for="id in selectedExams" :key="'exam-' + id" class="selected">
        <span>Exame #{{ id }}</span>
        <button class="remove" @click="$emit('removeExam', id)">x</button>
      </div>

      <div v-for="id in selectedPackages" :key="'pack-' + id" class="selected">
        <span>Pacote #{{ id }}</span>
        <button class="remove" @click="$emit('removePackage', id)">x</button>
      </div>

    </div>

  </div>
</template>

<script>
export default {
  props: {
    selectedExams: Array,
    selectedPackages: Array
  },

  computed: {
    hasNothing() {
      return this.selectedExams.length === 0 && this.selectedPackages.length === 0;
    }
  }
};
</script>

<style scoped>
.card {
  border: 1px solid #ddd;
  padding: 16px;
  border-radius: 8px;
}

.empty {
  color: #777;
  font-size: 14px;
}

.list {
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.selected {
  display: flex;
  justify-content: space-between;
  background: #f6f6f6;
  padding: 6px 10px;
  border-radius: 5px;
}

.remove {
  background: transparent;
  border: none;
  cursor: pointer;
  font-weight: bold;
}
</style>
