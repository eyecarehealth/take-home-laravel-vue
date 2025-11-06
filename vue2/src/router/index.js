import Vue from 'vue'
import VueRouter from 'vue-router'
import ExamRequestView from '../views/ExamRequestView.vue'

Vue.use(VueRouter)

const routes = [
  {
    path: '/',
    name: 'exam-request',
    component: ExamRequestView
  }
]

const router = new VueRouter({
  mode: 'history',
  base: process.env.BASE_URL,
  routes
})

export default router
