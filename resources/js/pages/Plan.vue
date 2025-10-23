<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ref } from 'vue';

const layers = [
        { layer: "LAYER 1", volume: 50000, roi: 5, income: 2500 },
        { layer: "LAYER 2", volume: 200000, roi: 2.5, income: 5000 },
        { layer: "LAYER 3", volume: 300000, roi: 2, income: 6000 },
        { layer: "LAYER 4", volume: 500000, roi: 1.75, income: 8750 },
        { layer: "LAYER 5", volume: 755000, roi: 1.5, income: 11325 },
        { layer: "LAYER 6", volume: 1500000, roi: 1.25, income: 18750 },
        { layer: "LAYER 7", volume: 3000000, roi: 1, income: 30000 },
        { layer: "LAYER 8", volume: 5000000, roi: 0.75, income: 37500 },
        { layer: "LAYER 9", volume: 10000000, roi: 0.5, income: 50000 },
        { layer: "LAYER 10", volume: 30000000, roi: 0.3, income: 90000 },
      ];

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
        Our Investment Plans
      </h1>
      <p class="mt-4 text-lg text-gray-300 max-w-2xl">
        Choose a plan that matches your financial goals. We offer flexible and high-return investment options for everyone.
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

    <!-- Plans Section -->
    <section class="flex-1 py-16 px-6">
      <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-8">
        <!-- Plan 1 -->
        <div
          class="p-8 bg-gray-900 border border-gray-800 rounded-2xl shadow-lg hover:border-green-500 hover:shadow-green-500/20 transition"
          style="padding: 18px;"
          >
          <h2 class="text-2xl font-bold mb-2">Starter</h2>
          <p class="text-gray-400 mb-4">Perfect for beginners</p>
          <h3 class="text-4xl font-extrabold text-green-500 mb-6">$100 – $499</h3>
          <ul class="space-y-3 text-gray-300 mb-6">
            <li>✅ Low risk entry</li>
            <li>✅ Earn Intrest On <span class="font-semibold">(Monday to Friday)</span></li>
            <li>✅ Daily ROI: <span class="font-semibold">0.25%</span> - Duration: <span class="font-semibold">1 Months</span></li>
            <li>✅ Daily ROI: <span class="font-semibold">0.30%</span> - Duration: <span class="font-semibold">3 Months</span></li>
            <li>✅ Daily ROI: <span class="font-semibold">0.35%</span> - Duration: <span class="font-semibold">6 Months</span></li>
            <li>✅ Daily ROI: <span class="font-semibold">0.45%</span> - Duration: <span class="font-semibold">12 Months</span></li>
          </ul>
          <Link
            :href="route('login')"
            class="block w-full py-3 rounded-lg bg-green-600 hover:bg-green-700 transition font-semibold text-center"
          >
            Get Started
          </Link>
        </div>

        <!-- Plan 2 -->
        <div
          class="p-8 bg-gray-900 border-2 border-green-500 rounded-2xl shadow-xl transform scale-105"
          style="padding: 18px;"
          >
          <h2 class="text-2xl font-bold mb-2">Premium</h2>
          <p class="text-gray-400 mb-4">Best value for regular investors</p>
          <h3 class="text-4xl font-extrabold text-green-400 mb-6">$500 – $999</h3>
          <ul class="space-y-3 text-gray-300 mb-6">
            <li>✅ Medium risk, higher rewards</li>
            <li>✅ Earn Intrest On: <span class="font-semibold">(Monday to Friday)</span></li>
            <li>✅ Daily ROI: <span class="font-semibold">0.3%</span> - Duration: <span class="font-semibold">1 Months</span></li>
            <li>✅ Daily ROI: <span class="font-semibold">0.35%</span> - Duration: <span class="font-semibold">3 Months</span></li>
            <li>✅ Daily ROI: <span class="font-semibold">0.40%</span> - Duration: <span class="font-semibold">6 Months</span></li>
            <li>✅ Daily ROI: <span class="font-semibold">0.50%</span> - Duration: <span class="font-semibold">12 Months</span></li>
          </ul>
          <Link
            :href="route('login')"
            class="block w-full py-3 rounded-lg bg-green-600 hover:bg-green-700 transition font-semibold text-center"
          >
            Invest Now
          </Link>
        </div>

        <!-- Plan 3 -->
        <div
          class="p-8 bg-gray-900 border border-gray-800 rounded-2xl shadow-lg hover:border-green-500 hover:shadow-green-500/20 transition"
        style="padding: 18px;"
          >
          <h2 class="text-2xl font-bold mb-2">Elite</h2>
          <p class="text-gray-400 mb-4">For serious wealth builders</p>
          <h3 class="text-4xl font-extrabold text-green-500 mb-6">$1000+</h3>
          <ul class="space-y-3 text-gray-300 mb-6">
            <li>✅ Premium support</li>
            <li>✅ Earn Intrest On: <span class="font-semibold">(Monday to Friday)</span></li>
            <li>✅ Daily ROI: <span class="font-semibold">0.35%</span> - Duration: <span class="font-semibold">1 Months</span></li>
            <li>✅ Daily ROI: <span class="font-semibold">0.40%</span> - Duration: <span class="font-semibold">3 Months</span></li>
            <li>✅ Daily ROI: <span class="font-semibold">0.45%</span> - Duration: <span class="font-semibold">6 Months</span></li>
            <li>✅ Daily ROI: <span class="font-semibold">0.55%</span> - Duration: <span class="font-semibold">12 Months</span></li>
          </ul>
          <Link
            :href="route('login')"
            class="block w-full py-3 rounded-lg bg-green-600 hover:bg-green-700 transition font-semibold text-center"
          >
            Start Premium
          </Link>
        </div>
      </div>
    </section>

    <!-- Layer ROI Section -->
    <section class="px-6 py-16 bg-gray-900">
      <div class="max-w-6xl mx-auto">
        <h2 class="text-3xl font-bold text-center mb-6 bg-gradient-to-r from-green-400 to-emerald-600 bg-clip-text text-transparent">
          Layered Business ROI
        </h2>
        <p class="text-gray-400 text-center mb-8">
          Explore different layers of investment with example business volume, ROI %, and expected total income.
        </p>

        <div class="overflow-x-auto">
          <table class="min-w-full bg-gray-800 rounded-xl overflow-hidden">
            <thead class="bg-gray-700 text-green-400">
              <tr>
                <th class="px-6 py-3 text-left">Layer</th>
                <th class="px-6 py-3 text-left">Example Business Volume</th>
                <th class="px-6 py-3 text-left">Compensation %</th>
                <th class="px-6 py-3 text-left">Total Income</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="(item, index) in layers" :key="index" class="border-b border-gray-700 hover:bg-gray-700/40 transition">
                <td class="px-6 py-3 font-semibold">{{ item.layer }}</td>
                <td class="px-6 py-3">${{ item.volume.toLocaleString() }}</td>
                <td class="px-6 py-3">{{ item.roi }}%</td>
                <td class="px-6 py-3 text-green-400 font-bold">${{ item.income.toLocaleString() }}</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-500 text-center py-6">
      © {{ new Date().getFullYear() }} Your Investment Co. All rights reserved.
    </footer>
  </div>
</template>
