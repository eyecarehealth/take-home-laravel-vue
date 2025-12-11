<template>
  <div class="card">
    <h3>Pacotes</h3>

    <div class="list">
      <div v-for="pack in packages" :key="pack.id" class="item">
        <input
          type="checkbox"
          :id="'pack-' + pack.id"
          :checked="selectedPackages.includes(pack.id)"
          @change="$emit('toggle', pack.id)"
        />
        <label :for="'pack-' + pack.id">
          {{ pack.name }} — {{ pack.exams.length }} exames
        </label>
      </div>
    </div>

  </div>
</template>

<script>
export default {
  props: {
    packages: Array,
    selectedPackages: Array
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
.item {
  display: flex;
  gap: 8px;
  align-items: center;
}
</style>
