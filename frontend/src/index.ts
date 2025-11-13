import Vue from "vue";
import App from "./App.vue";
import "./app.css";
import { VueQueryPlugin } from "@tanstack/vue-query";
import { createPinia, PiniaVuePlugin } from "pinia";
import router from "./router";
import VueRouter from "vue-router";

// Vue.config.productionTip = false

const pinia = createPinia();

Vue.use(PiniaVuePlugin);
Vue.use(VueRouter);
Vue.use(VueQueryPlugin);

//
new Vue({
  router,
  pinia,
  render: (h) => h(App),
}).$mount("#app");
