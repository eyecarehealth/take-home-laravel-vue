<template>
  <div class="actions-bar">
    <div class="actions">
      <button class="btn btn-primary" type="button" @click="$emit('add-exam')">
        <svg class="icon" viewBox="0 0 24 24" aria-hidden="true">
          <path
            fill="currentColor"
            d="M12 5a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H6a1 1 0 010-2h5V6a1 1 0 011-1z"
          />
        </svg>
        Exame avulso
      </button>
      <button class="btn btn-outline" type="button" @click="$emit('add-package')">
        <svg class="icon" viewBox="0 0 24 24" aria-hidden="true">
          <path
            fill="currentColor"
            d="M3 7.5l9-5 9 5v9l-9 5-9-5v-9zm9-2.88L6.53 7.5 12 10.62l5.47-3.12L12 4.62zm7 4.43l-6 3.42V19.4l6-3.33v-7.02zm-8 10.3v-7.53l-6-3.42v7.02l6 3.93z"
          />
        </svg>
        Pacote de exames
      </button>
      <button class="btn btn-outline" type="button" @click="$emit('create-package')">
        <svg class="icon" viewBox="0 0 24 24" aria-hidden="true">
          <path
            fill="currentColor"
            d="M12 2a5 5 0 110 10 5 5 0 010-10zm0 12a7 7 0 017 7 1 1 0 01-1 1H6a1 1 0 01-1-1 7 7 0 017-7zm0-9a3 3 0 100 6 3 3 0 000-6zm1 8h-2v2H9v2h2v2h2v-2h2v-2h-2v-2z"
          />
        </svg>
        Novo pacote
      </button>
      <button class="btn btn-outline" type="button" @click="$emit('create-exam')">
        <svg class="icon" viewBox="0 0 24 24" aria-hidden="true">
          <path
            fill="currentColor"
            d="M4 4a2 2 0 012-2h7.172a2 2 0 011.414.586l3.828 3.828A2 2 0 0119 7.828V20a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 0v16h10V8h-3a1 1 0 01-1-1V4H6zm7 1.414V6h1.586L13 5.414zM8 10h6v2H8v-2zm0 4h6v2H8v-2z"
          />
        </svg>
        Novo exame
      </button>
    </div>
    <div class="search-group">
      <div class="search-field">
        <svg class="search-icon" viewBox="0 0 24 24" aria-hidden="true">
          <path
            fill="currentColor"
            d="M11 4a7 7 0 015.6 11.2l4.1 4.1a1 1 0 01-1.42 1.42l-4.1-4.1A7 7 0 1111 4zm0 2a5 5 0 100 10 5 5 0 000-10z"
          />
        </svg>
        <input
          v-model="term"
          type="search"
          placeholder="Buscar exames ou pacotes"
          @keyup.enter="emitSearch"
        />
      </div>
      <button class="btn btn-outline" type="button" @click="emitSearch" :disabled="loading">
        <span v-if="loading" class="spinner"></span>
        <span v-else>Buscar</span>
      </button>
    </div>
  </div>
</template>

<script>
export default {
  name: 'ExamActionsBar',
  props: {
    loading: {
      type: Boolean,
      default: false
    }
  },
  data: () => ({
    term: ''
  }),
  methods: {
    emitSearch() {
      this.$emit('search', this.term.trim())
    }
  }
}
</script>

<style scoped>
.actions-bar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 20px;
  gap: 16px;
  flex-wrap: wrap;
}

.actions {
  display: flex;
  gap: 12px;
  flex-wrap: wrap;
}

.btn {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 12px 20px;
  border-radius: 12px;
  border: 1px solid transparent;
  font-weight: 600;
  cursor: pointer;
  transition: transform 0.15s ease, box-shadow 0.15s ease, background 0.15s ease;
}

.btn:active {
  transform: translateY(1px);
}

.btn:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.btn-primary {
  background: linear-gradient(135deg, var(--color-secondary), #0aa1dd);
  color: #fff;
  box-shadow: var(--shadow-button);
}

.btn-primary:hover {
  box-shadow: 0 12px 22px rgba(15, 142, 199, 0.24);
}

.btn-outline {
  background: #fff;
  border-color: rgba(1, 77, 130, 0.18);
  color: var(--color-primary);
}

.btn-outline:hover {
  background: rgba(1, 77, 130, 0.08);
}

.icon {
  width: 16px;
  height: 16px;
}

.search-group {
  display: flex;
  gap: 10px;
  align-items: center;
}

.search-field {
  position: relative;
  display: flex;
  align-items: center;
}

.search-field input {
  padding: 10px 16px 10px 40px;
  border: 1px solid var(--color-border);
  border-radius: 999px;
  background: #fff;
  min-width: 240px;
  box-shadow: inset 0 1px 2px rgba(15, 40, 61, 0.08);
}

.search-field input:focus {
  outline: none;
  border-color: rgba(15, 142, 199, 0.6);
  box-shadow: 0 0 0 3px rgba(15, 142, 199, 0.18);
}

.search-icon {
  position: absolute;
  left: 16px;
  width: 16px;
  height: 16px;
  opacity: 0.6;
}

.spinner {
  width: 16px;
  height: 16px;
  border: 2px solid rgba(15, 142, 199, 0.28);
  border-top-color: var(--color-secondary);
  border-radius: 50%;
  animation: spin 0.6s linear infinite;
}

@keyframes spin {
  from {
    transform: rotate(0);
  }
  to {
    transform: rotate(360deg);
  }
}

@media (max-width: 768px) {
  .actions-bar {
    flex-direction: column;
    align-items: stretch;
  }

  .actions {
    justify-content: stretch;
  }

  .search-group,
  .search-field,
  .search-field input {
    width: 100%;
  }
}
</style>
