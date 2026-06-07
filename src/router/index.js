import { createRouter, createWebHistory } from 'vue-router'

import Login from '../views/Login.vue'
import Dashboard from '../views/Dashboard.vue'
import Products from '../views/Products.vue'
import ProductForm from '../views/ProductForm.vue'


const routes = [
  {
    path: '/',
    redirect: '/login'
  },
  {
    path: '/login',
    component: Login
  },
  {
    path: '/dashboard',
    component: Dashboard
  },
  {
    path: '/products',
    component: Products
  },
  {
    path: '/products/add',
    component: ProductForm
  },
  {
  path: '/products/edit/:id',
  component: ProductForm
}
]

export default createRouter({
  history: createWebHistory(),
  routes
})