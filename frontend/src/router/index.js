import { createRouter, createWebHistory } from 'vue-router'
import HomePage from '../views/HomePage.vue'
import ServicesPage from '../views/ServicesPage.vue'
import StaffPage from '../views/StaffPage.vue'
import BookingByService from '../views/BookingByService.vue'
import ConsentPage from '../views/ConsentPage.vue'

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
    path: '/booking-by-service',
    name: 'booking-by-service',
    component: BookingByService,
  },
  {
    path: '/staff',
    name: 'staff',
    component: StaffPage,
  },
  {
    path: '/consent',
    name: 'consent',
    component: ConsentPage,
  },
]

const router = createRouter({
  history: createWebHistory(),
  routes,
})

export default router
