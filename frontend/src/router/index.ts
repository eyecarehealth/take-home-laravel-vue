import VueRouter from "vue-router";
import ExamsPage from "../modules/exams/views/ExamsView.vue";

const router = new VueRouter({
  mode: "history",
  base: import.meta.env.BASE_URL,
  routes: [
    // {
    //   path: "/",
    //   name: "home",
    //   component: IndexPage,
    // },
    {
      path: "/exams",
      name: "exams",
      component: ExamsPage,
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
