import Vue from "vue";
import App from "./App.vue";
import "./assets/tailwind.css";
import Toast from "vue-toastification";
import "vue-toastification/dist/index.css";
import api from "./services/api";

Vue.config.productionTip = false;

Vue.use(Toast);

Vue.prototype.$api = api;

new Vue({
  render: (h) => h(App),
}).$mount("#app");
