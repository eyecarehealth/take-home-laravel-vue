/* eslint-disable no-unused-vars */
const URL = 'http://localhost:8080/api/pacotes';

export default {
  namespaced: true,
  state: {
    packages: [],
    loading: false,
    selectedPackages: [],
  },
  getters: {
    getPackages(state) {
      return state.packages;
    },
    isLoading(state) {
      return state.loading;
    },
    getSelectedPackages(state) {
      return state.selectedPackages;
    },
  },
  mutations: {
    SET_PACKAGES_LIST(state, data) {
      state.packages = data || [];
    },
    SET_IS_LOADING(state, data) {
      state.loading = data;
    },
    SET_SELECTED_PACKAGES(state, data) {
      state.selectedPackages.push(data);
    },
    EXCLUDE_ALL_SELECTED_PACKAGES(state) {
      state.selectedPackages = [];
    },
  },
  actions: {
    async fetchPackages({ commit }) {
      commit('SET_IS_LOADING', true);

      try {
        const response = await fetch(URL, {
          method: 'GET',
          headers: {
            Accept: 'application/json',
            'Content-Type': 'application/json',
          },
        });

        const data = await response.json();

        commit('SET_PACKAGES_LIST', data.data ? data.data : data);
      } catch (error) {
        commit('SET_PACKAGES_LIST', []);
      } finally {
        commit('SET_IS_LOADING', false);
      }
    },

    selectPackages({ commit }, data) {
      data.forEach((element) => {
        commit('SET_SELECTED_PACKAGES', element);
      });
    },

    clearAllSelectedPackages({ commit }) {
      commit('EXCLUDE_ALL_SELECTED_PACKAGES');
    },

    removeSelectedPackage({ commit, getters }, data) {
      const remainingPackages = getters.getSelectedPackages.filter(
        (el) => el.id !== data,
      );

      commit('EXCLUDE_ALL_SELECTED_PACKAGES');

      remainingPackages.forEach((el) => {
        commit('SET_SELECTED_PACKAGES', el);
      });
    },

    async savePackage({ _ }, payload) {
      try {
        const formattedPayload = {
          ...payload,
          exams: payload.exams.map((el) => el.id),
        };

        delete formattedPayload?.id;

        const response = await fetch(
          `${URL}${payload?.id ? `/${payload?.id}` : ''}`,
          {
            method: payload?.id ? 'PUT' : 'POST',
            headers: {
              Accept: 'application/json',
              'Content-Type': 'application/json',
            },
            body: JSON.stringify(formattedPayload),
          },
        );

        const data = await response.json();
        return data;
      } catch (error) {
        console.log('🚀 ~ error:', error);
        return {};
      }
    },
    async deletePackage({ _ }, id) {
      try {
        const response = await fetch(`${URL}/${id}`, {
          method: 'DELETE',
          headers: {
            Accept: 'application/json',
            'Content-Type': 'application/json',
          },
        });

        const data = await response.json();
        return data;
      } catch (error) {
        console.log('🚀 ~ error:', error);
        return {};
      }
    },
  },
};
