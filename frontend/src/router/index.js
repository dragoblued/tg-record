import { createRouter, createWebHistory } from 'vue-router'
import HomePage from '../views/HomePage.vue'
import ServicesPage from '../views/ServicesPage.vue'
import StaffPage from '../views/StaffPage.vue'

const routes = [
  {
    path: '/',
    name: 'home',
    component: HomePage,
  },
  {
    path: '/services',
    name: 'services',
    component: ServicesPage,
  },
  {
    path: '/staff',
    name: 'staff',
    component: StaffPage,
  },
]

const router = createRouter({
  history: createWebHistory(),
  routes,
})

export default router
