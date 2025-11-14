import VueRouter from "vue-router";
import RequestView from "../modules/request/views/RequestView.vue";
import ExamsView from "../modules/exams/views/ExamsView.vue";
import PackagesView from "../modules/packages/views/PackagesView.vue";

const router = new VueRouter({
  mode: "history",
  base: import.meta.env.BASE_URL,
  routes: [
    {
      path: "/",
      name: "request",
      component: RequestView,
    },
    {
      path: "/exams",
      name: "exams",
      component: ExamsView,
    },
    {
      path: "/packages",
      name: "packages",
      component: PackagesView,
    },
    // {
    //   path: "/about",
    //   name: "about",
    //   // route level code-splitting
    //   // this generates a separate chunk (About.[hash].js) for this route
    //   // which is lazy-loaded when the route is visited.
    //   component: () => import("../pages/about.vue"),
    // },
  ],
});

export default router;
