import Vue from 'vue'
import App from './App.vue'
import vuetify from './plugins/vuetify'
import PrimeIcon from './components/ui/PrimeIcon.vue'

Vue.component('PrimeIcon', PrimeIcon)

Vue.config.productionTip = false

new Vue({
  vuetify,
  render: h => h(App),
}).$mount('#app')
