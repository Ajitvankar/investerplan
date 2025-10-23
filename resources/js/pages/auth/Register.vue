<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AuthBase from '@/layouts/AuthLayout.vue';
import { Form, Head, Link } from '@inertiajs/vue3';
import { LoaderCircle } from 'lucide-vue-next';
import { onMounted, ref } from 'vue';

const referralCode = ref('');
onMounted(() => {
  const urlParams = new URLSearchParams(window.location.search);
  referralCode.value = urlParams.get('referral') || '';
})
</script>

<template>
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
      <!-- Title -->
      <div class="flex justify-between items-center mb-6">
        <div class="text-left">
          <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
            Create an Account 🚀
          </h1>
          <p class="text-gray-600 dark:text-gray-400 text-sm mt-1">
            Enter your details below to get started
          </p>
        </div>
        <Link
          :href="route('home')"
          class="px-6 py-3 rounded-xl bg-green-600 hover:bg-green-700 transition shadow-lg font-semibold"
        >
          Home
        </Link>
      </div>

      <!-- Form -->
      <Form
        method="post"
        :action="route('register')"
        :reset-on-success="['password', 'password_confirmation']"
        v-slot="{ errors, processing }"
        class="flex flex-col gap-6"
      >
        <div class="grid gap-4">
          <!-- Hidden Referral -->
          <Input id="referral_code" type="hidden" name="referral_code" v-model="referralCode" />

          <!-- First Name -->
          <div class="grid gap-2">
            <Label for="name" class="text-gray-800 dark:text-gray-200">First Name</Label>
            <Input
              id="name"
              type="text"
              name="name"
              required
              autofocus
              :tabindex="1"
              autocomplete="name"
              placeholder="Enter your first name"
              class="rounded-lg border-gray-300 focus:ring-2 focus:ring-indigo-500"
            />
            <InputError :message="errors.name" />
          </div>

          <!-- Last Name -->
          <div class="grid gap-2">
            <Label for="last_name" class="text-gray-800 dark:text-gray-200">Last Name</Label>
            <Input
              id="last_name"
              type="text"
              name="last_name"
              required
              :tabindex="2"
              autocomplete="last_name"
              placeholder="Enter your last name"
              class="rounded-lg border-gray-300 focus:ring-2 focus:ring-indigo-500"
            />
            <InputError :message="errors.last_name" />
          </div>

          <!-- Email -->
          <div class="grid gap-2">
            <Label for="email" class="text-gray-800 dark:text-gray-200">Email</Label>
            <Input
              id="email"
              type="email"
              name="email"
              required
              :tabindex="3"
              autocomplete="email"
              placeholder="Enter your email id"
              class="rounded-lg border-gray-300 focus:ring-2 focus:ring-indigo-500"
            />
            <InputError :message="errors.email" />
          </div>

          <!-- Password -->
          <div class="grid gap-2">
            <Label for="password" class="text-gray-800 dark:text-gray-200">Password</Label>
            <Input
              id="password"
              type="password"
              name="password"
              required
              :tabindex="4"
              autocomplete="new-password"
              placeholder="••••••••"
              class="rounded-lg border-gray-300 focus:ring-2 focus:ring-indigo-500"
            />
            <InputError :message="errors.password" />
          </div>

          <!-- Confirm Password -->
          <div class="grid gap-2">
            <Label for="password_confirmation" class="text-gray-800 dark:text-gray-200">Confirm Password</Label>
            <Input
              id="password_confirmation"
              type="password"
              name="password_confirmation"
              required
              :tabindex="5"
              autocomplete="new-password"
              placeholder="••••••••"
              class="rounded-lg border-gray-300 focus:ring-2 focus:ring-indigo-500"
            />
            <InputError :message="errors.password_confirmation" />
          </div>

          <!-- Button -->
          <Button
            type="submit"
            class="w-full mt-4 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg shadow-lg py-2 transition-all duration-200"
            :tabindex="6"
            :disabled="processing"
          >
            <LoaderCircle v-if="processing" class="w-4 h-4 animate-spin inline-block mr-2" />
            Create Account
          </Button>
        </div>

        <!-- Login Link -->
        <div class="text-sm text-center text-gray-600 dark:text-gray-400 mt-6">
          Already have an account?
          <TextLink :href="route('login')" class="text-indigo-600 hover:underline font-medium" :tabindex="7">
            Log in
          </TextLink>
        </div>
      </Form>
    </div>
  </div>
</template>


<style scoped>
@keyframes fade-in {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}
.animate-fade-in {
  animation: fade-in 0.6s ease-out;
}
</style>
