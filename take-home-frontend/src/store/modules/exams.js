/* eslint-disable no-unused-vars */
const URL = 'http://localhost:8080/api/exames';

export default {
  namespaced: true,
  state: {
    examsList: [],
    loading: false,
  },
  getters: {
    getExamsList(state) {
      return state.examsList;
    },
    isLoading(state) {
      return state.loading;
    },
  },
  mutations: {
    SET_EXAMS_LIST(state, data) {
      state.examsList = data;
    },
    SET_IS_LOADING(state, data) {
      state.loading = data;
    },
  },
  actions: {
    async fetchExamsList({ commit }) {
      commit('SET_IS_LOADING', true);

      try {
        const response = await fetch(`${URL}?per_page=100`, {
          method: 'GET',
          headers: {
            Accept: 'application/json',
            'Content-Type': 'application/json',
          },
        });

        const data = await response.json();

        commit('SET_EXAMS_LIST', data.data ? data.data : data);
      } catch (error) {
        commit('SET_EXAMS_LIST', []);
      } finally {
        commit('SET_IS_LOADING', false);
      }
    },
    async saveExam({ commit }, payload) {
      try {
        const response = await fetch(URL, {
          method: payload?.id ? 'PUT' : 'POST',
          headers: {
            Accept: 'application/json',
            'Content-Type': 'application/json',
          },
          body: JSON.stringify(payload),
        });

        const data = await response.json();
        return data;
      } catch (error) {
        console.log("🚀 ~ error:", error);
        return {};
      }
    },
  },
};
