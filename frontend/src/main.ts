import Vue from "vue";
import router from "./router";
import AddModules from "./modules/index";
import store from "./store";
import App from "./App.vue";
import "./assets/main.css";

AddModules({ app: Vue, store, router });

// Vue.config.productionTip = false

new Vue({
  router,
  // pinia: createPinia(),
  render: (h) => h(App),
}).$mount("#app");
