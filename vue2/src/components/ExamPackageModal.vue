<template>
  <BaseModal :visible="visible" title="Pacotes de exames" @close="$emit('close')">
    <div class="search-block">
      <input
        v-model="search"
        type="search"
        placeholder="Buscar pacote por nome"
        @input="handleSearch"
      />
    </div>

    <div v-if="store.state.loading.packages" class="info muted">Carregando pacotes...</div>
    <div v-else-if="!filteredPackages.length" class="info muted">Nenhum pacote encontrado.</div>

    <ul class="list">
      <li v-for="packageItem in filteredPackages" :key="packageItem.id">
        <div>
          <strong>{{ packageItem.name }}</strong>
          <p class="muted" v-if="packageItem.observations">{{ packageItem.observations }}</p>
          <small class="pill">{{ packageItem.items?.length || 0 }} exame(s)</small>
        </div>
        <button class="btn btn-primary" type="button" @click="selectPackage(packageItem)">
          Adicionar pacote
        </button>
      </li>
    </ul>
  </BaseModal>
</template>

<script>
import BaseModal from './BaseModal.vue'
import store from '@/store/requestStore'

export default {
  name: 'ExamPackageModal',
  components: { BaseModal },
  props: {
    visible: {
      type: Boolean,
      default: false
    }
  },
  data: () => ({
    search: '',
    store
  }),
  computed: {
    filteredPackages() {
      if (!this.search) return this.store.state.packages
      const term = this.search.toLowerCase()
      return this.store.state.packages.filter((pack) =>
        pack.name.toLowerCase().includes(term)
      )
    }
  },
  methods: {
    async handleSearch() {
      await this.store.fetchPackages(this.search)
    },
    async selectPackage(packageItem) {
      await this.store.addPackage(packageItem.id)
      this.$emit('close')
    }
  }
}
</script>

<style scoped>
.search-block {
  margin-bottom: 16px;
}

.search-block input {
  width: 100%;
  padding: 10px 12px;
  border: 1px solid var(--color-border);
  border-radius: 8px;
}

.list {
  list-style: none;
  margin: 0;
  padding: 0;
  display: flex;
  flex-direction: column;
  gap: 16px;
}

.list li {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 16px;
  padding-bottom: 16px;
  border-bottom: 1px solid rgba(213, 224, 235, 0.6);
}

.list li:last-child {
  border-bottom: none;
  padding-bottom: 0;
}

.info {
  margin-bottom: 12px;
}

.pill {
  display: inline-block;
  margin-top: 6px;
  padding: 4px 8px;
  border-radius: 999px;
  background: rgba(1, 77, 130, 0.12);
  color: var(--color-primary);
}
</style>
