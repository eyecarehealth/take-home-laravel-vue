import Vue from 'vue'
import App from './App.vue'
import router from './router'
import './styles/base.css'
import mask from './directives/mask'

Vue.config.productionTip = false

Vue.directive('mask', mask)

new Vue({
  router,
  render: h => h(App)
}).$mount('#app')
