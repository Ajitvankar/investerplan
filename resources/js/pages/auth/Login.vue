<script setup lang="ts">
import { Head, useForm, Link } from '@inertiajs/vue3'
import { ref } from 'vue'

const form = useForm({
  email: '',
  password: '',
  remember: false,
})

const processing = ref(false)
const status = ref('')
const canResetPassword = true

const submit = () => {
  processing.value = true
  form.post(route('login'), {
    onFinish: () => {
      processing.value = false
    },
  })
}
</script>

<template>
  <Head title="Login" />

  <div
    class="min-h-screen flex flex-col items-center justify-center bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500 p-6"
  >
    <!-- ✅ Logo on Top -->
    <img
      src="/public/logo.png"
      alt="Logo"
      class="h-20 w-auto mb-6 animate-fade-in"
    />

    <div
      class="w-full max-w-md bg-white/90 dark:bg-gray-900/90 backdrop-blur-lg rounded-2xl shadow-2xl p-8 animate-fade-in"
    >
      <!-- Title + Home Button -->
      <div class="flex justify-between items-center mb-6">
        <div class="text-left">
          <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
            Welcome Back 👋
          </h1>
          <p class="text-gray-600 dark:text-gray-400 text-sm mt-1">
            Log in to continue to your dashboard
          </p>
        </div>
        <Link
          :href="route('home')"
          class="px-6 py-3 rounded-xl bg-green-600 hover:bg-green-700 transition shadow-lg font-semibold"
        >
          Home
        </Link>
      </div>

      <!-- Status Message -->
      <div
        v-if="status"
        class="mb-4 text-sm font-medium text-center text-green-600"
      >
        {{ status }}
      </div>

      <!-- Login Form -->
      <form @submit.prevent="submit" class="flex flex-col gap-6">
        <div class="grid gap-4">
          <!-- Email -->
          <div class="grid gap-2">
            <label
              for="email"
              class="text-gray-800 dark:text-gray-200 text-sm font-medium"
              >Email address</label
            >
            <input
              v-model="form.email"
              id="email"
              type="email"
              name="email"
              required
              autofocus
              autocomplete="email"
              placeholder="you@example.com"
              class="rounded-lg border-gray-300 focus:ring-2 focus:ring-indigo-500 px-3 py-2"
            />
            <div v-if="form.errors.email" class="text-red-500 text-sm">
              {{ form.errors.email }}
            </div>
          </div>

          <!-- Password -->
          <div class="grid gap-2">
            <div class="flex items-center justify-between">
              <label
                for="password"
                class="text-gray-800 dark:text-gray-200 text-sm font-medium"
                >Password</label
              >
              <a
                v-if="canResetPassword"
                :href="route('password.request')"
                class="text-sm text-indigo-600 hover:underline"
              >
                Forgot password?
              </a>
            </div>
            <input
              v-model="form.password"
              id="password"
              type="password"
              name="password"
              required
              autocomplete="current-password"
              placeholder="••••••••"
              class="rounded-lg border-gray-300 focus:ring-2 focus:ring-indigo-500 px-3 py-2"
            />
            <div v-if="form.errors.password" class="text-red-500 text-sm">
              {{ form.errors.password }}
            </div>
          </div>

          <!-- Remember Me -->
          <div class="flex items-center">
            <input
              v-model="form.remember"
              id="remember"
              type="checkbox"
              class="mr-2 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
            />
            <label
              for="remember"
              class="text-gray-700 dark:text-gray-300 text-sm"
              >Remember me</label
            >
          </div>

          <!-- Button -->
          <button
            type="submit"
            :disabled="processing"
            class="w-full mt-4 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg shadow-lg py-2 transition-all duration-200 flex justify-center items-center"
          >
            <svg
              v-if="processing"
              class="w-4 h-4 animate-spin mr-2"
              xmlns="http://www.w3.org/2000/svg"
              fill="none"
              viewBox="0 0 24 24"
            >
              <circle
                class="opacity-25"
                cx="12"
                cy="12"
                r="10"
                stroke="currentColor"
                stroke-width="4"
              />
              <path
                class="opacity-75"
                fill="currentColor"
                d="M4 12a8 8 0 018-8v8H4z"
              />
            </svg>
            Log in
          </button>
        </div>

        <!-- Register Link -->
        <div
          class="text-sm text-center text-gray-600 dark:text-gray-400 mt-6"
        >
          Don’t have an account?
          <a
            :href="route('register')"
            class="text-indigo-600 hover:underline font-medium"
            >Sign up</a
          >
        </div>
      </form>
    </div>
  </div>
</template>

<style scoped>
@keyframes fade-in {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}
.animate-fade-in {
  animation: fade-in 0.6s ease-out;
}
</style>
