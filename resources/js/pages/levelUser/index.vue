<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { User, type BreadcrumbItem } from '@/types';
import { Head, router, usePage } from '@inertiajs/vue3';
import { ref, onMounted, onBeforeMount  } from 'vue';
import api from '../../services/api';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Investers',
        href: '/levelUser',
    },
];

const page = usePage();
const user = page.props.auth.user as User;

const levels = ref<any[]>([]);
const loading = ref(true);
const error = ref<string | null>(null);

async function fetchLevels() {
  loading.value = true;
  try {
    const response = await fetch(`/api/levelUser?user_id=${user.id}`);
    if (!response.ok) throw new Error("Failed to fetch level User");

    const result = await response.json();
    levels.value = result.data;
    console.log(levels.value)
  } catch (err: any) {
    error.value = err.message;
  } finally {
    loading.value = false;
  }
}

onMounted(() => {
    fetchLevels()
});

onBeforeMount(() => {
  if (!user) {
        router.visit('/login') // ✅ redirect using inertia
        return
    }
});
</script>

<template>
    <Head title="Investers" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-6">
            <div class="flex items-center justify-between mb-4">
              <h1 class="text-2xl font-bold">Layer Investers</h1>
            </div>

            <div v-if="loading" class="text-gray-500">Loading...</div>
            <div v-else-if="error" class="text-red-500">{{ error }}</div>

            <div v-else class="overflow-x-auto">
                <table class="min-w-full border border-gray-300 rounded-lg">
                  <thead>
                    <tr class="bg-gray-100 dark:bg-gray-800">
                      <th class="px-4 py-2 border">ID</th>
                      <th class="px-4 py-2 border">Layer</th>
                      <th class="px-4 py-2 border">Email</th>
                      <th class="px-4 py-2 border">User Name</th>
                      <th class="px-4 py-2 border">Fund</th>
                      <th class="px-4 py-2 border">Created At</th>
                    </tr>
                  </thead>
                  <tbody>
                    <!-- Loop through levels -->
                    <template v-for="(users, levelName) in levels" :key="levelName">
                      <tr v-for="user in users" :key="user.id" class="hover:bg-gray-50 dark:hover:bg-gray-700">
                        <td class="px-4 py-2 border">{{ user.id }}</td>
                        <td class="px-4 py-2 border">{{ levelName }}</td>
                        <td class="px-4 py-2 border">{{ user.email }}</td>
                        <td class="px-4 py-2 border">{{ user.username }}</td>
                        <td class="px-4 py-2 border">{{ user.total_investment ?? 0 }}$</td>
                        <td class="px-4 py-2 border">{{ user.created_at }}</td>
                      </tr>
                    </template>
                  </tbody>
                </table>

                <p v-if="!levels" class="mt-4 text-gray-500">No levels found.</p>
            </div>
        </div>
    </AppLayout>
</template>
