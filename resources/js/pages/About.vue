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
        <Link :href="route('about')" class="hover:text-green-500">About</Link>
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

    <!-- Hero / Intro -->
    <section class="flex-1 flex flex-col items-center justify-center text-center px-6 py-16">
      <h1 class="text-4xl md:text-6xl font-bold bg-gradient-to-r from-green-400 to-emerald-600 bg-clip-text text-transparent">
        About Us
      </h1>
      <p class="mt-6 text-lg text-gray-300 max-w-3xl leading-relaxed">
        We are committed to redefining the way people invest. With transparency, security, and
        innovation at the core, we help individuals and businesses grow their wealth through
        smart, data-driven investment solutions.
      </p>
      <!-- Buttons (unchanged) -->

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

    <!-- Rest of your sections remain unchanged -->
     <!-- Mission & Vision --> 
      <section class="bg-gray-900 py-16 px-6"> 
        <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-12"> 
          <div class="p-6 rounded-xl bg-gray-950 border border-gray-800 hover:border-green-600 transition shadow-lg"> 
            <h2 class="text-2xl font-bold text-green-500 mb-4">🌍 Our Mission</h2> 
            <p class="text-gray-400 leading-relaxed"> To empower every investor with tools and opportunities that ensure financial freedom, long-term growth, and peace of mind. </p> 
          </div> 
          <div class="p-6 rounded-xl bg-gray-950 border border-gray-800 hover:border-green-600 transition shadow-lg"> 
            <h2 class="text-2xl font-bold text-green-500 mb-4">🚀 Our Vision</h2> 
            <p class="text-gray-400 leading-relaxed"> To become the most trusted and innovative investment platform globally, helping millions of people achieve their financial goals. </p> 
          </div> 
      </div> 
    </section> 
    <!-- Core Values --> 
     <section class="py-16 px-6 bg-gray-950"> 
      <div class="max-w-6xl mx-auto text-center mb-12"> 
        <h2 class="text-3xl md:text-4xl font-bold">Our Core Values</h2> 
        <p class="text-gray-400 mt-2">Principles that guide everything we do.</p> 
      </div> <div class="grid grid-cols-1 md:grid-cols-3 gap-8"> 
        <div class="p-6 rounded-xl bg-gray-900 border border-gray-800 hover:border-green-600 transition shadow-lg"> 
          <div class="text-green-500 text-3xl mb-4">🤝</div> 
            <h3 class="font-semibold text-xl mb-2">Trust & Transparency</h3> 
            <p class="text-gray-400">We ensure clarity in every transaction and decision.</p> 
          </div> 
          <div class="p-6 rounded-xl bg-gray-900 border border-gray-800 hover:border-green-600 transition shadow-lg"> 
            <div class="text-green-500 text-3xl mb-4">💡</div> 
            <h3 class="font-semibold text-xl mb-2">Innovation</h3> 
            <p class="text-gray-400">Adapting technology to deliver smarter solutions.</p> 
          </div> 
          <div class="p-6 rounded-xl bg-gray-900 border border-gray-800 hover:border-green-600 transition shadow-lg"> 
            <div class="text-green-500 text-3xl mb-4">📊</div> 
              <h3 class="font-semibold text-xl mb-2">Results Driven</h3> 
              <p class="text-gray-400">Focused on maximizing returns for our investors.</p> 
            </div> 
          </div> 
      </section> 
            <!-- CTA --> 
      <section class="bg-gray-900 py-16 text-center px-6"> 
        <h2 class="text-3xl md:text-4xl font-bold mb-6">Ready to Start Your Journey?</h2> 
        <p class="text-gray-400 mb-8"> Join thousands of investors who trust us to grow their wealth every day. </p> 
        <div class="flex justify-center gap-4"> 
          <Link :href="route('home')" class="px-6 py-3 rounded-xl bg-green-600 hover:bg-green-700 transition shadow-lg font-semibold" > Get Started </Link> 
          <Link :href="route('contact')" class="px-6 py-3 rounded-xl border border-gray-600 hover:bg-gray-800 transition" > Contact Us </Link> 
        </div> 
      </section>

    <footer class="bg-gray-900 text-gray-500 text-center py-6">
      © {{ new Date().getFullYear() }} Your Investment Co. All rights reserved.
    </footer>
  </div>
</template>