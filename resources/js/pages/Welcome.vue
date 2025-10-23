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
    <section class="flex-1 flex flex-col items-center justify-center text-center px-6 py-12">
      <h1
        style="padding: 5px;"
        class="text-4xl md:text-6xl font-bold bg-gradient-to-r from-green-400 to-emerald-600 bg-clip-text text-transparent"
      >
        Smart Moves, Bigger returns
      </h1>
      <p class="mt-4 text-lg text-gray-300 max-w-2xl">
        Join thousands of investors growing their wealth with secure, transparent, and high-return investment opportunities.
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

    <!-- Stats Section -->
    <section class="bg-gray-900 py-12">
      <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
        <div>
          <h2 class="text-4xl font-bold text-green-500">10K+</h2>
          <p class="text-gray-400">Active Investors</p>
        </div>
        <div>
          <h2 class="text-4xl font-bold text-green-500">15%</h2>
          <p class="text-gray-400">Average ROI</p>
        </div>
        <div>
          <h2 class="text-4xl font-bold text-green-500">$50M+</h2>
          <p class="text-gray-400">Funds Managed</p>
        </div>
      </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-16 px-6 bg-gray-950">
      <div class="max-w-6xl mx-auto text-center mb-12">
        <h2 class="text-3xl md:text-4xl font-bold">Why Choose Us?</h2>
        <p class="text-gray-400 mt-2">Your trusted partner in smart investments.</p>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <div class="p-6 rounded-xl bg-gray-900 border border-gray-800 hover:border-green-600 transition shadow-lg">
          <div class="text-green-500 text-3xl mb-4">🔒</div>
          <h3 class="font-semibold text-xl mb-2">Secure Transactions</h3>
          <p class="text-gray-400">Your funds are protected with bank-level security and encryption.</p>
        </div>
        <div class="p-6 rounded-xl bg-gray-900 border border-gray-800 hover:border-green-600 transition shadow-lg">
          <div class="text-green-500 text-3xl mb-4">⚡</div>
          <h3 class="font-semibold text-xl mb-2">Real-Time Trading</h3>
          <p class="text-gray-400">Access global markets with live updates and instant execution.</p>
        </div>
        <div class="p-6 rounded-xl bg-gray-900 border border-gray-800 hover:border-green-600 transition shadow-lg">
          <div class="text-green-500 text-3xl mb-4">📈</div>
          <h3 class="font-semibold text-xl mb-2">High Returns</h3>
          <p class="text-gray-400">Maximize your profit potential with smart investment strategies.</p>
        </div>
      </div>
    </section>

    <!-- Certificate Section -->
    <section class="bg-gray-950 py-16 px-6">
      <div class="max-w-4xl mx-auto text-center">
        <h2 class="text-3xl md:text-4xl font-bold text-green-500 mb-6">Our Certification</h2>
        <p class="text-gray-400 mb-6">We are officially registered and certified for secure investment operations.</p>

        <!-- Fallback Certificate Image -->
        <div class="flex justify-center mt-6">
          <img
            src="https://globaltradeu.com/public/lqRKsNoFODZvD8k97KlLEHds25kDL6o9xelMgbuLYySlK.png"
            alt="Certificate"
            class="rounded-lg border border-green-600 shadow-lg select-none pointer-events-none"
            oncontextmenu="return false"
            draggable="false"
          />
        </div>
      </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-500 text-center py-6">
      © {{ new Date().getFullYear() }} Your Investment Co. All rights reserved.
    </footer>
  </div>
</template>
