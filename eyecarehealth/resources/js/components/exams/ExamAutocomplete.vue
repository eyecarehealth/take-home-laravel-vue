<template>
    <div class="position-relative">
        <div class="input-group">
            <span class="input-group-text bg-white border-end-0">
                <i class="bi bi-search text-muted"></i>
            </span>
            <input 
                type="text" 
                class="form-control border-start-0 ps-0" 
                placeholder="Buscar exames..."
                v-model="query"
                @input="searchExams"
                @focus="onFocus"
            >
            <button v-if="query" class="btn bg-white border border-start-0" @click="clearSearch">
                <i class="bi bi-x text-muted"></i>
            </button>
        </div>

        <div v-if="showResults && (results.length > 0 || isLoading)" class="autocomplete-results shadow-sm border rounded mt-1 bg-white">
            <div v-if="isLoading" class="p-3 text-center text-muted">
                <div class="spinner-border spinner-border-sm" role="status"></div>Buscando...
            </div>
            
            <ul v-else class="list-group list-group-flush">
                <li v-for="exam in results" :key="exam.id" 
                    class="list-group-item list-group-item-action cursor-pointer"
                    @click="selectExam(exam)">
                    {{ exam.name }}
                </li>
            </ul>
        </div>
        
        <div v-if="showResults && !isLoading && query && results.length === 0" class="autocomplete-results shadow-sm border rounded mt-1 bg-white p-3 text-center text-muted">
            Nenhum exame encontrado.
        </div>
    </div>
</template>

<script>
import axios from 'axios';

export default {
    name: 'ExamAutocomplete',
    data() {
        return {
            query: '',
            allExams: [],
            results: [],
            isLoading: false,
            showResults: false
        }
    },
    methods: {
        searchExams() {
            if (this.query === '') {
                this.results = this.allExams;
            } else {
                this.results = this.allExams.filter(item => 
                    item.name.toLowerCase().includes(this.query.toLowerCase())
                );
            }
        },

        fetchExams() {
            this.isLoading = true;
            axios.get('/api/exams')
                .then(({ data }) => {
                    this.allExams = data;
                    this.results = data;
                })
                .catch(() => {
                    this.allExams = [];
                })
                .finally(() => {
                    this.isLoading = false;
                });
        },

        onFocus() {
            this.showResults = true;
            if (this.allExams.length === 0) {
                this.fetchExams();
            } else {
                this.searchExams();
            }
        },

        selectExam(exam) {
            this.$emit('select', exam);
            this.clearSearch();
        },

        clearSearch() {
            this.query = '';
            this.results = this.allExams;
            this.showResults = false;
        },
        
        closeDropdown(e) {
            if (!this.$el.contains(e.target)) {
                this.showResults = false;
            }
        }
    },
    mounted() {
        this.fetchExams();
        document.addEventListener('click', this.closeDropdown);
    },
    beforeDestroy() {
        document.removeEventListener('click', this.closeDropdown);
    }
}
</script>

<style scoped>

.autocomplete-results {
    position: absolute;
    top: 100%;
    left: 0;
    width: 100%;
    z-index: 1000;
    max-height: 250px;
    overflow-y: auto;
}

.cursor-pointer {
    cursor: pointer;
}
</style>
