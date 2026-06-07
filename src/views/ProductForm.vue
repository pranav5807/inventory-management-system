<template>
  <div>
    <h1>Add Product</h1>

    <form @submit.prevent="saveProduct">

      <p>
        <input
          v-model="form.name"
          placeholder="Product Name"
        >
      </p>

      <p>
        <input
          v-model="form.sku"
          placeholder="SKU"
        >
      </p>

      <p>
        <input
          type="number"
          v-model="form.price"
          placeholder="Price"
        >
      </p>

      <p>
        <input
          type="number"
          v-model="form.quantity"
          placeholder="Quantity"
        >
      </p>

      <p>
        <select v-model="form.status">
          <option value="active">Active</option>
          <option value="inactive">Inactive</option>
        </select>
      </p>

      <button type="submit">
        Save Product
      </button>

    </form>

    <div v-if="message">
      {{ message }}
    </div>

  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import api from '../services/api'

const route = useRoute()
const router = useRouter()

const message = ref('')

const form = ref({
  name: '',
  sku: '',
  price: '',
  quantity: '',
  status: 'active'
})

const loadProduct = async () => {

  if (route.params.id) {

    const response = await api.get(
      `/products/${route.params.id}`
    )

    form.value = response.data
  }
}

const saveProduct = async () => {

  try {

    if (route.params.id) {

      await api.put(
        `/products/${route.params.id}`,
        form.value
      )

      message.value =
        'Product Updated Successfully'

    } else {

      await api.post(
        '/products',
        form.value
      )

      message.value =
        'Product Added Successfully'
    }

    router.push('/products')

  }catch (error) {

  console.log(error)

  console.log(error.response)

  alert(JSON.stringify(error.response?.data))

}
}

onMounted(() => {
  loadProduct()
})
</script>