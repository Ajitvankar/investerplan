<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ref } from 'vue';
const mobileMenuOpen = ref(false)
</script>

<style>
.logo {
  width: 115px;
  height: 80px;
  padding: 10px;
}
</style>
<template>
  <div class="min-h-screen bg-gray-950 text-white flex flex-col">

    <!-- ✅ Header with Logo and Mobile Menu -->
    <header class="bg-gray-900 w-full px-6 flex items-center justify-between shadow-md">
      <!-- Logo -->
      <Link :href="route('home')" class="flex items-center gap-3">
        <img src="/public/logo.png" alt="Logo" class="h-10 w-auto logo" />
      </Link>

      <!-- Desktop Navigation -->
      <nav class="hidden md:flex gap-6 text-gray-300">
        <Link :href="route('home')" class="hover:text-green-500">Home</Link>
        <Link :href="route('plan')" class="hover:text-green-500">Plan</Link>
        <Link :href="route('about')" class="block hover:text-green-500">About</Link>
        <Link :href="route('contact')" class="hover:text-green-500">Contact</Link>
      </nav>

      <!-- Mobile Menu Button -->
      <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden focus:outline-none">
        <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path v-if="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M4 6h16M4 12h16M4 18h16" />
          <path v-else stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M6 18L18 6M6 6l12 12" />
        </svg>
      </button>
    </header>

    <!-- ✅ Mobile Menu -->
    <transition name="fade">
      <div v-if="mobileMenuOpen" class="md:hidden bg-gray-900 px-6 py-4 space-y-4 shadow-lg">
        <Link :href="route('home')" class="block hover:text-green-500">Home</Link>
        <Link :href="route('plan')" class="block hover:text-green-500">Plan</Link>
        <Link :href="route('about')" class="block hover:text-green-500">About</Link>
        <Link :href="route('contact')" class="block hover:text-green-500">Contact</Link>
      </div>
    </transition>
    
    <!-- Hero Section -->
    <section class="flex flex-col items-center justify-center text-center px-6 py-12">
      <h1 class="text-4xl md:text-6xl font-bold bg-gradient-to-r from-green-400 to-emerald-600 bg-clip-text text-transparent">
        Get in Touch
      </h1>
      <p class="mt-4 text-lg text-gray-300 max-w-2xl">
        We’re here to help you with your investment journey. Reach out to us anytime for questions,
        support, or partnership opportunities.
      </p>

      <div class="mt-6 flex flex-col gap-2 sm:gap-4">
        <Link
            v-if="$page.props.auth.user"
            :href="route('dashboard')"
            class="inline-block rounded-sm border border-[#19140035] px-5 py-1.5 text-sm leading-normal text-[#1b1b18] hover:border-[#1915014a] dark:border-[#3E3E3A] dark:text-[#EDEDEC] dark:hover:border-[#62605b]"
        >
            Dashboard
        </Link>
        <template v-else>
            <div>
              <Link
                :href="route('login')"
                class="px-6 py-3 rounded-xl bg-green-600 hover:bg-green-700 transition shadow-lg font-semibold"
                style="margin: 5px;"
            >
                Log in
            </Link>
            <Link
                :href="route('register')"
                class="px-6 py-3 rounded-xl border border-gray-600 hover:bg-gray-800 transition"
                style="margin: 5px;"
            >
                Register
            </Link>
            </div>
        </template>
    </div>
    </section>

    <!-- Contact Info Section -->
    <section class="bg-gray-900 py-12">
      <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
        <div class="p-6 rounded-xl bg-gray-800 border border-gray-700 shadow-lg">
          <div class="text-green-500 text-3xl mb-2">📍</div>
          <h3 class="font-semibold text-lg">Office Address</h3>
          <p class="text-gray-400 mt-2">Level 10, 123 Collins Street, Melbourne, VIC 3000, Australia</p>
        </div>
        <div class="p-6 rounded-xl bg-gray-800 border border-gray-700 shadow-lg">
          <div class="text-green-500 text-3xl mb-2">📧</div>
          <h3 class="font-semibold text-lg">Email Us</h3>
          <p class="text-gray-400 mt-2">support@yourinvestmentco.com</p>
        </div>
        <div class="p-6 rounded-xl bg-gray-800 border border-gray-700 shadow-lg">
          <div class="text-green-500 text-3xl mb-2">📞</div>
          <h3 class="font-semibold text-lg">Call Us</h3>
          <p class="text-gray-400 mt-2">+61 3 9123 4567</p>
        </div>
      </div>
    </section>

    <!-- Contact Form Section -->
    <section class="py-16 px-6 bg-gray-950">
      <div class="max-w-3xl mx-auto bg-gray-900 p-8 rounded-xl shadow-lg border border-gray-800">
        <h2 class="text-2xl font-bold text-center mb-6">Send Us a Message</h2>
        <form class="space-y-6">
          <div>
            <label for="name" class="block text-sm font-medium text-gray-300">Name</label>
            <input
              id="name"
              type="text"
              placeholder="Enter your full name"
              class="mt-1 w-full rounded-lg bg-gray-800 border border-gray-700 text-white px-4 py-2 focus:ring-2 focus:ring-green-500 focus:outline-none"
            />
          </div>
          <div>
            <label for="email" class="block text-sm font-medium text-gray-300">Email</label>
            <input
              id="email"
              type="email"
              placeholder="Enter your email address"
              class="mt-1 w-full rounded-lg bg-gray-800 border border-gray-700 text-white px-4 py-2 focus:ring-2 focus:ring-green-500 focus:outline-none"
            />
          </div>
          <div>
            <label for="subject" class="block text-sm font-medium text-gray-300">Subject</label>
            <input
              id="subject"
              type="text"
              placeholder="What’s your query about?"
              class="mt-1 w-full rounded-lg bg-gray-800 border border-gray-700 text-white px-4 py-2 focus:ring-2 focus:ring-green-500 focus:outline-none"
            />
          </div>
          <div>
            <label for="message" class="block text-sm font-medium text-gray-300">Message</label>
            <textarea
              id="message"
              rows="5"
              placeholder="Write your message here"
              class="mt-1 w-full rounded-lg bg-gray-800 border border-gray-700 text-white px-4 py-2 focus:ring-2 focus:ring-green-500 focus:outline-none"
            ></textarea>
          </div>
          <button
            type="submit"
            class="w-full px-6 py-3 rounded-xl bg-green-600 hover:bg-green-700 transition shadow-lg font-semibold"
          >
            Send Message
          </button>
        </form>
      </div>
    </section>
    <!-- Call to Action -->
    <section class="bg-gray-900 py-16 text-center px-6">
      <h2 class="text-3xl md:text-4xl font-bold mb-6">Ready to Start Your Journey?</h2>
      <p class="text-gray-400 mb-8">
        Join thousands of investors who trust us to grow their wealth every day.
      </p>
      <div class="flex justify-center gap-4">
        <Link
          :href="route('home')"
          class="px-6 py-3 rounded-xl bg-green-600 hover:bg-green-700 transition shadow-lg font-semibold"
        >
          Get Started
        </Link>
        <Link
          :href="route('contact')"
          class="px-6 py-3 rounded-xl border border-gray-600 hover:bg-gray-800 transition"
        >
          Contact Us
        </Link>
      </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-500 text-center py-6">
      © {{ new Date().getFullYear() }} Your Investment Co. All rights reserved.
    </footer>
  </div>
</template>
