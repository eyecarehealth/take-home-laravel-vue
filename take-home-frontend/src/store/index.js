import Vue from 'vue';
import Vuex from 'vuex';

import exams from './modules/exams';
import packages from './modules/packages';

Vue.use(Vuex);

export default new Vuex.Store({
  modules: {
    exams,
    packages,
  },
});
