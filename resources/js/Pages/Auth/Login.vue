<template>
  <div class="min-h-screen flex items-center justify-center bg-gray-100">
    <div class="bg-white p-8 rounded-lg shadow-md w-96">
      <h2 class="text-2xl font-bold mb-6 text-center">Вход в систему</h2>

      <div v-if="error" class="mb-4 p-3 bg-red-100 text-red-700 rounded-lg text-sm">
        {{ error }}
      </div>

      <form @submit.prevent="handleLogin">
        <div class="mb-4">
          <label class="block text-gray-700 text-sm font-bold mb-2">Email</label>
          <input v-model="form.email" type="email"
            class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-blue-500"
            placeholder="test@example.com" required>
        </div>

        <div class="mb-6">
          <label class="block text-gray-700 text-sm font-bold mb-2">Пароль</label>
          <input v-model="form.password" type="password"
            class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-blue-500" placeholder="••••••••"
            required>
        </div>

        <button type="submit"
          class="w-full bg-blue-500 text-white font-bold py-2 px-4 rounded-lg hover:bg-blue-600 transition duration-200 disabled:opacity-50"
          :disabled="loading">
          {{ loading ? 'Вход...' : 'Войти' }}
        </button>
      </form>
    </div>
  </div>
</template>

<script>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import axios from 'axios'

export default {
  name: 'Login',
  props: {
    user: { default: null },
    isAuthenticated: { default: false }
  },
  emits: ['login-success'],

  setup(props, { emit }) {
    const router = useRouter()
    const form = ref({ email: '', password: '' })
    const error = ref(null)
    const loading = ref(false)

    const handleLogin = async () => {
      loading.value = true
      error.value = null

      try {
        await axios.get('/sanctum/csrf-cookie')
        const response = await axios.post('/api/login', form.value)

        if (response.data.success) {
          localStorage.setItem('token', response.data.token)
          localStorage.setItem('user', JSON.stringify(response.data.user))
          axios.defaults.headers.common['Authorization'] = `Bearer ${response.data.token}`
          emit('login-success', response.data.user)
          router.push('/')
        }
      } catch (err) {
        error.value = err.response?.data?.message || 'Ошибка входа'
      } finally {
        loading.value = false
      }
    }

    return {
      form,
      error,
      loading,
      handleLogin
    }
  }
}
</script>