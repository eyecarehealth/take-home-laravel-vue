import "./app.css";
import Vue from "vue";
import App from "@/modules/shared/views/App.vue";
import { VueQueryPlugin } from "@tanstack/vue-query";
import { createPinia, PiniaVuePlugin } from "pinia";
import router from "./router";
import VueRouter from "vue-router";
import Toast from "vue-toastification";
import "vue-toastification/dist/index.css";

// Vue.config.productionTip = false

const pinia = createPinia();

Vue.use(PiniaVuePlugin);
Vue.use(VueRouter);
Vue.use(VueQueryPlugin);
Vue.use(Toast, {
  transition: "Vue-Toastification__bounce",
  maxToasts: 20,
  newestOnTop: true,
});

//
new Vue({
  router,
  pinia,
  render: (h) => h(App),
}).$mount("#app");
