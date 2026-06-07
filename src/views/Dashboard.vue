<template>
  <div>
    <h1>Dashboard</h1>

    <h3>Total Products : {{ dashboard.total_products }}</h3>

    <h3>Active Products : {{ dashboard.active_products }}</h3>

    <h3>Inactive Products : {{ dashboard.inactive_products }}</h3>

    <h3>Total Stock : {{ dashboard.total_stock_quantity }}</h3>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import api from '../services/api'

const dashboard = ref({})

const loadDashboard = async () => {
  const response = await api.get('/dashboard')
  dashboard.value = response.data
}

onMounted(() => {
  loadDashboard()
})
</script>