


<template>
  <div>
    <h1>Products</h1>

    <input
      type="text"
      v-model="search"
      placeholder="Search by Name or SKU"
      @input="loadProducts"
    />

    <br><br>
    <button @click="sortBy='name'; loadProducts()">
  Sort By Name
</button>

<button @click="sortBy='price'; loadProducts()">
  Sort By Price
</button>

    <table border="1" cellpadding="10">
      <thead>
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>SKU</th>
          <th>Price</th>
          <th>Quantity</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>

      <tbody>
        <tr v-for="product in products" :key="product.id">
          <td>{{ product.id }}</td>
          <td>{{ product.name }}</td>
          <td>{{ product.sku }}</td>
          <td>{{ product.price }}</td>
          <td>{{ product.quantity }}</td>
          <td>
  <button @click="toggleStatus(product)">
    {{ product.status }}
  </button>
</td>
            <td>
  <button @click="editProduct(product.id)">
    Edit
  </button>

  &nbsp;

  <button @click="deleteProduct(product.id)">
    Delete
  </button>
</td>
        </tr>
     

      </tbody>
    </table>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import api from '../services/api'

const router = useRouter()

const products = ref([])
const search = ref('')
const sortBy = ref('')

const loadProducts = async () => {
  const response = await api.get(
    `/products?search=${search.value}&sort=${sortBy.value}`
  )

  products.value = response.data.data
}

const editProduct = (id) => {
  router.push(`/products/edit/${id}`)
}

const deleteProduct = async (id) => {

  if (!confirm('Delete Product?')) {
    return
  }

  await api.delete(`/products/${id}`)

  loadProducts()
}

const toggleStatus = async (product) => {

  const newStatus =
    product.status === 'active'
      ? 'inactive'
      : 'active'

  await api.put(
    `/products/${product.id}`,
    {
      name: product.name,
      sku: product.sku,
      price: product.price,
      quantity: product.quantity,
      status: newStatus
    }
  )

  loadProducts()
}

onMounted(() => {
  loadProducts()
})
</script>