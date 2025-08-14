import { createRouter, createWebHistory } from 'vue-router'
import HomeView from '../views/HomeView.vue'
import productos from '../views/productos.vue'
import ventas from '../views/Ventas.vue'
import detalles from '../views/Detalles.vue'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: '/',
      name: 'home',
      component: HomeView,
    },
    {
      path: '/productos',
      name: 'productos',
      component: productos,
    },
    {
      path: '/detalles',
      name: 'detalles',
      component: detalles,
    },
    {
      path: '/ventas',
      name: 'ventas',
      component: ventas,
    },
    {
      path: '/about',
      name: 'about',
      // route level code-splitting
      // this generates a separate chunk (About.[hash].js) for this route
      // which is lazy-loaded when the route is visited.
      component: () => import('../views/AboutView.vue'),
    },
  ],
})

export default router
