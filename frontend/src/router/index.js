import Vue from 'vue'
import VueRouter from 'vue-router'

import RequestView from '@/views/requests/RequestView.vue'
import ExamsList from '@/views/exams/ExamsList.vue'
import PackageList from '@/views/packages/PackageList.vue'

Vue.use(VueRouter)

export const routes = [
  { label: "Início", path: '/', redirect: '/exams', },
  { label: "Exames", path: '/exams', component: ExamsList, },
  { label: "Pacotes", path: '/packages', component: PackageList },
  { label: "Solicitação", path: '/request', component: RequestView },
]

const router = new VueRouter({
  mode: 'history',
  routes
})

export default router
