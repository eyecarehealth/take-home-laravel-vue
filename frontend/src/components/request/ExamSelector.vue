<template>
  <div class="card">
    <h3>Exames</h3>

    <div class="list">
      <div v-for="exam in exams" :key="exam.id" class="item">
        <input
          type="checkbox"
          :id="'exam-' + exam.id"
          :checked="selectedExams.includes(exam.id)"
          @change="$emit('toggle', exam.id)"
        />
        <label :for="'exam-' + exam.id">
          {{ exam.name }} <span class="group">({{ exam.group }})</span>
        </label>
      </div>
    </div>

  </div>
</template>

<script>
export default {
  props: {
    exams: Array,
    selectedExams: Array
  }
};
</script>

<style scoped>
.card {
  border: 1px solid #ddd;
  padding: 16px;
  border-radius: 8px;
}
.list {
  display: flex;
  flex-direction: column;
  gap: 8px;
}
.group {
  font-size: 12px;
  color: #444;
}
.item {
  display: flex;
  align-items: center;
  gap: 8px;
}
</style>
