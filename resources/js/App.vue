<template>
  <div id="app">
    <MainLayout v-if="isAuthenticated" :user="user">
      <router-view />
    </MainLayout>

    <main v-else>
      <router-view :user="user" :is-authenticated="isAuthenticated" @login-success="handleLoginSuccess" />
    </main>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import axios from 'axios'
import MainLayout from './Layouts/MainLayout.vue'

const router = useRouter()
const user = ref(null)
const isAuthenticated = ref(false)

const checkAuth = () => {
  const token = localStorage.getItem('token')
  const userStr = localStorage.getItem('user')

  if (token && userStr) {
    try {
      user.value = JSON.parse(userStr)
      isAuthenticated.value = true
      axios.defaults.headers.common['Authorization'] = `Bearer ${token}`
    } catch (e) {
      logout()
    }
  }
}

const handleLoginSuccess = (userData) => {
  user.value = userData
  isAuthenticated.value = true
}

const logout = async () => {
  try {
    await axios.post('/api/logout')
  } catch (error) {
    console.error('Logout error:', error)
  } finally {
    localStorage.removeItem('token')
    localStorage.removeItem('user')
    delete axios.defaults.headers.common['Authorization']
    user.value = null
    isAuthenticated.value = false
    router.push('/login')
  }
}

onMounted(() => {
  checkAuth()
})

defineExpose({
  handleLoginSuccess
})
</script>