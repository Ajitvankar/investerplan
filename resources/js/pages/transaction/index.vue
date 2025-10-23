<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem, User } from '@/types';
import { Head, router, usePage} from '@inertiajs/vue3';
import { ref, onMounted, onBeforeMount  } from 'vue';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Transactions',
        href: '/transaction',
    },
];

const page = usePage();
const user = page.props.auth.user as User;
const transactions = ref<any[]>([]);
const loading = ref(true);
const error = ref<string | null>(null);

const currentPage = ref(1);
const perPage  = ref(10); // Show 5 rows per page
const totalPages = ref(1);

async function fetchTransactions(page = 1) {  
  loading.value = true;
  try {
    const response = await fetch(`/api/transaction?user_id=${user.id}&page=${page}&per_page=${perPage.value}`);
    if (!response.ok) throw new Error("Failed to fetch transactions");

    const result = await response.json();
    transactions.value = result.data;
    currentPage.value = result.current_page;
    totalPages.value = result.last_page;
  } catch (err: any) {
    error.value = err.message;
  } finally {
    loading.value = false;
  }
}

function changePage(page: number) {
  if (page >= 1 && page <= totalPages.value) {
    fetchTransactions(page);
  }
}

onMounted(() => fetchTransactions(currentPage.value));
onBeforeMount(() => {
  if (!user) {
        router.visit('/login') // ✅ redirect using inertia
        return
    }
});
</script>

<template>
    <Head title="Transaction" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-6">
            <div class="flex items-center justify-between mb-4">
              <h1 class="text-2xl font-bold">Transactions</h1>
            </div>

            <div v-if="loading" class="text-gray-500">Loading...</div>
            <div v-else-if="error" class="text-red-500">{{ error }}</div>

            <div v-else class="overflow-x-auto">
                <table class="min-w-full border border-gray-300 rounded-lg">
                    <thead>
                        <tr class="bg-gray-100 dark:bg-gray-800">
                            <th class="px-4 py-2 border">ID</th>
                            <th class="px-4 py-2 border">User Name</th>
                            <th class="px-4 py-2 border">Fund</th>
                            <th class="px-4 py-2 border">Status</th>
                            <th class="px-4 py-2 border">Type</th>
                            <th class="px-4 py-2 border">Level User</th>
                            <th class="px-4 py-2 border">Created At</th>
                        </tr>
                    </thead>
                    <tbody>
                      <tr v-for="transaction in transactions" :key="transaction.id" class="hover:bg-gray-50 dark:hover:bg-gray-700" :class="transaction.status === 'credited' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'">
                            <td class="px-4 py-2 border">{{ transaction.id }}</td>
                            <td class="px-4 py-2 border">{{ transaction.user.name }}</td>
                            <td class="px-4 py-2 border">{{ transaction.amount }}$</td>
                            <td class="px-4 py-2 border">{{ transaction.status }}</td>
                            <td class="px-4 py-2 border">{{ transaction.type }}</td>
                            <td class="px-4 py-2 border">{{ transaction.leveluser ? transaction.leveluser.name : '' }}</td>
                            <td class="px-4 py-2 border">{{ transaction.created_at }}</td>
                        </tr>
                    </tbody>
                </table>
                <div class="flex justify-between items-center mt-4">
                      <button
                        @click="changePage(currentPage - 1)"
                        :disabled="currentPage === 1"
                        class="px-3 py-1 border rounded disabled:opacity-50"
                      >
                        Prev
                      </button>

                      <span>Page {{ currentPage }} of {{ totalPages }}</span>

                      <button
                        @click="changePage(currentPage + 1)"
                        :disabled="currentPage === totalPages"
                        class="px-3 py-1 border rounded disabled:opacity-50"
                      >
                        Next
                      </button>
                    </div>
                <p v-if="!transactions.length" class="mt-4 text-gray-500">No Transaction found.</p>
            </div>
        </div>
    </AppLayout>
</template>
