<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { User, type BreadcrumbItem } from '@/types';
import { Head, router, usePage } from '@inertiajs/vue3';
import { onBeforeMount, onMounted, ref } from 'vue';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: '/dashboard',
    },
];
const page = usePage();
const user = page.props.auth.user as User;
const totalInvester = ref(0);
const totalInvestment = ref(0);
const intrestEarn = ref(0);
const LevelEarning = ref(0);
const withrowalRequest = ref(0);
const withrowalamount = ref(0);

const currency = ref("USD")
const symbol = ref("BINANCE:BTCUSDT")
const interval = ref("60")

// Available pairs
const PAIRS = {
  USD: [
    { label: "BTC/USDT (Binance)", value: "BINANCE:BTCUSDT" },
    { label: "ETH/USDT (Binance)", value: "BINANCE:ETHUSDT" },
    { label: "SOL/USDT (Binance)", value: "BINANCE:SOLUSDT" },
  ],
  INR: [
    { label: "BTC/INR (WazirX)", value: "WAZIRX:BTCINR" },
    { label: "ETH/INR (WazirX)", value: "WAZIRX:ETHINR" },
    { label: "SOL/INR (WazirX)", value: "WAZIRX:SOLINR" },
  ],
}

const chartContainer = ref(null)

function loadChart() {
  if (!window.TradingView) return
  chartContainer.value.innerHTML = ""
  const div = document.createElement("div")
  div.id = "tradingview_chart"
  div.style.height = "100%"
  chartContainer.value.appendChild(div)

  new window.TradingView.widget({
    container_id: "tradingview_chart",
    autosize: true,
    symbol: symbol.value,
    interval: interval.value,
    timezone: "Asia/Kolkata",
    theme: "light",
    style: "1",
    locale: "en",
    enable_publishing: false,
    hide_top_toolbar: false,
    hide_legend: false,
    allow_symbol_change: true,
    save_image: false,
    studies: ["VWAP@tv-basicstudies"],
    withdateranges: true,
    range: "12M",
    details: true,
    support_host: "https://www.tradingview.com",
  })
}

async function fetchTotal(){
    try {
        const response = await fetch(`/api/totalInvestment/`+user.id);
        if (!response.ok) throw new Error("Failed to fetch levels");
        const result = await response.json();
        totalInvestment.value = result.totalInvestment;
        intrestEarn.value = result.intrestEarn;
        LevelEarning.value = result.LevelEarning; 
        totalInvester.value = result.totalInvester; 
        withrowalRequest.value = result.withrowalRequest;
        withrowalamount.value = result.withrowalamount;
    // eslint-disable-next-line @typescript-eslint/no-unused-vars
    } catch (err: any) {
        // error.value = err.message;
    }
}
async function pageload(){    
    fetchTotal();
    const script = document.createElement("script")
    script.src = "https://s3.tradingview.com/tv.js"
    script.onload = () => loadChart()
    document.head.appendChild(script)
    loadChart();
}
onMounted(
    () => pageload()
);
onBeforeMount(() => {
  if (!user) {
        router.visit('/login') // ✅ redirect using inertia
        return
    }
});
</script>

<template>
    <Head title="Dashboard" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 rounded-xl p-4 overflow-x-auto">
            <div class="grid auto-rows-min gap-4 md:grid-cols-3">

                <!-- if admin -->
                 <div v-if="user.role=='admin'" class="relative aspect-video overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border p-4 bg-white dark:bg-gray-800 shadow">
                    <div class="h-full flex flex-col justify-center items-center">
                        <h5 class="text-lg font-semibold">Total Invester</h5>
                        <p class="text-3xl font-bold text-primary">{{ totalInvester }}</p>
                    </div>
                </div>

                <!-- Card 1 -->
                <div class="relative aspect-video overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border p-4 bg-white dark:bg-gray-800 shadow">
                    <div class="h-full flex flex-col justify-center items-center">
                        <h5 class="text-lg font-semibold">Total Fund</h5>
                        <p class="text-3xl font-bold text-primary">{{ totalInvestment.toLocaleString('en-IN', { minimumFractionDigits: 2 }) }}$</p>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="relative aspect-video overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border p-4 bg-white dark:bg-gray-800 shadow">
                <div class="h-full flex flex-col justify-center items-center">
                    <h5 class="text-lg font-semibold">Total Stake Earn</h5>
                    <p class="text-3xl font-bold text-success">{{ intrestEarn.toLocaleString('en-IN', { minimumFractionDigits: 2 }) }}$</p>
                </div>
                </div>

                <!-- Card 3 -->
                <div class="relative aspect-video overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border p-4 bg-white dark:bg-gray-800 shadow">
                    <div class="h-full flex flex-col justify-center items-center">
                        <h5 class="text-lg font-semibold">Total Layer Earning</h5>
                        <p class="text-3xl font-bold text-warning">{{ LevelEarning.toLocaleString('en-IN', { minimumFractionDigits: 2 }) }}$</p>
                    </div>
                </div>

                <!-- if admin -->
                 <div class="relative aspect-video overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border p-4 bg-white dark:bg-gray-800 shadow">
                    <div class="h-full flex flex-col justify-center items-center">
                        <h5 class="text-lg font-semibold">Pending Withrowal Request</h5>
                        <p class="text-3xl font-bold text-primary">{{ withrowalRequest }}</p>
                    </div>
                </div>

                <div class="relative aspect-video overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border p-4 bg-white dark:bg-gray-800 shadow">
                    <div class="h-full flex flex-col justify-center items-center">
                        <h5 class="text-lg font-semibold">Pending Withrowal Fund</h5>
                        <p class="text-3xl font-bold text-primary">{{ withrowalamount }}$</p>
                    </div>
                </div>
                
                
            </div>



            <!-- Big Content Area -->
            <div class="relative min-h-[100vh] flex-1 rounded-xl border border-sidebar-border/70 md:min-h-min dark:border-sidebar-border p-6 bg-white dark:bg-gray-800 shadow">
                <h4 class="text-xl font-semibold mb-4">Trading Overview</h4>
                <div>
                    <!-- Controls -->
                    <div class="flex gap-4 mb-4">
                    <select v-model="currency" @change="symbol = PAIRS[currency][0].value">
                        <option value="USD">USD (Binance)</option>
                        <option value="INR">INR (WazirX)</option>
                    </select>

                    <select v-model="symbol">
                        <option v-for="p in PAIRS[currency]" :key="p.value" :value="p.value">
                        {{ p.label }}
                        </option>
                    </select>

                    <select v-model="interval">
                        <option value="15">15m</option>
                        <option value="30">30m</option>
                        <option value="60">1h</option>
                        <option value="240">4h</option>
                        <option value="1D">1D</option>
                    </select>

                    <button @click="loadChart" class="px-4 py-2 rounded bg-blue-600 text-white">
                        Load Chart
                    </button>
                    </div>

                    <!-- Chart -->
                    <div ref="chartContainer" class="h-[500px] w-full rounded-lg border"></div>
                </div>
            </div>
            </div>
    </AppLayout>
</template>
