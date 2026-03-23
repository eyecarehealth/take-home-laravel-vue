/* eslint-disable import/no-extraneous-dependencies */
import Vue from 'vue';
import Vuetify from 'vuetify/lib/framework';

Vue.use(Vuetify);

export default new Vuetify({
  icons: {
    iconfont: 'mdi', // Define o conjunto de ícones como Material Design Icons
  },
  theme: {
    // Opções de tema (você pode customizar as cores aqui)
    themes: {
      light: {
        primary: '#3f51b5',
        secondary: '#b0bec5',
        accent: '#8c9eff',
        error: '#b71c1c',
      },
    },
  },
});
