<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem, User } from '@/types';
import { Head, router, usePage} from '@inertiajs/vue3';
import Swal from 'sweetalert2';
import { ref, onMounted, onBeforeMount  } from 'vue';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Users',
        href: '/users',
    },
];

const page = usePage();
const user = page.props.auth.user as User;
const usersList = ref<any[]>([]);
const loading = ref(true);
const error = ref<string | null>(null);
const showKycForm = ref(false);
const kycdetail = ref<any[]>([]);

const currentPage = ref(1);
const perPage  = ref(10); // Show 5 rows per page
const totalPages = ref(1);

async function fetchUsers(page = 1) {  
  loading.value = true;
  try {
    const response = await fetch(`/api/users?user_id=${user.id}&page=${page}&per_page=${perPage.value}`);
    if (!response.ok) throw new Error("Failed to fetch users");

    const result = await response.json();
    usersList.value = result.data;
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
    fetchUsers(page);
  }
}

async function updateKyc(userId:number, action:number){
  try {
    const response = await fetch(`/api/updateUserKyc?user_id=${userId}&action=${action}`);
    if (!response.ok) throw new Error("Failed to fetch users");
    showKycForm.value = false;
    Swal.fire({
      icon: "success",
      title: "KYC Successful 🎉",
      text: "KYC has been updated successfully!",
      timer: 4000,
      showConfirmButton: false
    });
    fetchUsers(currentPage.value)
  } catch (err: any) {
    error.value = err.message;
  } finally {
    loading.value = false;
  }
}

onMounted(() => fetchUsers(currentPage.value));
onBeforeMount(() => {
  if (!user) {
        router.visit('/login') // ✅ redirect using inertia
        return
    }
});
</script>

<template>
    <Head title="Users" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-6">
            <div class="flex items-center justify-between mb-4">
              <h1 class="text-2xl font-bold">Users</h1>
            </div>

            <div v-if="loading" class="text-gray-500">Loading...</div>
            <div v-else-if="error" class="text-red-500">{{ error }}</div>

            <div v-else class="overflow-x-auto">
                <table class="min-w-full border border-gray-300 rounded-lg">
                    <thead>
                        <tr class="bg-gray-100 dark:bg-gray-800">
                            <th class="px-4 py-2 border">ID</th>
                            <th class="px-4 py-2 border">User Name</th>
                            <th class="px-4 py-2 border">username</th>
                            <th class="px-4 py-2 border">email</th>
                            <th class="px-4 py-2 border">Kyc</th>
                            <th class="px-4 py-2 border">Wallet</th>
                            <th class="px-4 py-2 border">Created At</th>
                            <th class="px-4 py-2 border">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                      <tr v-for="user in usersList" :key="user.id" class="hover:bg-gray-50 dark:hover:bg-gray-700" :class="user.kyc === 1 ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'">
                            <td class="px-4 py-2 border">{{ user.id }}</td>
                            <td class="px-4 py-2 border">{{ user.name }}</td>
                            <td class="px-4 py-2 border">{{ user.username }}</td>
                            <td class="px-4 py-2 border">{{ user.email }}</td>
                            <td class="px-4 py-2 border">{{ user.kyc == 1 ? 'Complete' : 'Pending' }}</td>
                            <td class="px-4 py-2 border">{{ user.wallet }}</td>
                            <td class="px-4 py-2 border">{{ user.created_at }}</td>
                            <td class="px-4 py-2 border">
                              <button
                                v-if="user.kyc==0 && user.document_type"
                                @click="showKycForm = true,kycdetail=user"
                                class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600"
                              >
                                + Check KYC
                              </button>
                            </td>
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
                <p v-if="!user.length" class="mt-4 text-gray-500">No Transaction found.</p>
            </div>
        </div>
      

        <div
            v-if="showKycForm"
            class="fixed inset-0 bg-black/50 flex justify-center items-center z-50" style="overflow: scroll;">
            <div class="bg-white dark:bg-gray-800 p-6 rounded shadow w-96">
              <h2 class="text-lg font-semibold mb-4">Add New Investment</h2>
                <div>
                  <label><b>Document Type:</b> {{ kycdetail.document_type }}</label>
                </div>
                <div>
                  <label><b>Document Number:</b> {{ kycdetail.document_number }}</label>
                </div>
                <div>
                  <label><b>Document Front Photo:</b></label>
                  <img 
                  :src="kycdetail.front_photo"
                  height="100px"
                  width="200px"
                  />
                </div>
                <div>
                  <label><b>Document Back Photo:</b></label>
                  <img 
                    :src="kycdetail.back_photo"
                    height="100px"
                    width="200px"
                    />
                </div>
                <button
                    @click="updateKyc(kycdetail.id, 1)"
                    class="mt-6 bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600"
                  >
                    Approve KYC
                  </button>
                  &nbsp;
                  <button
                    @click="updateKyc(kycdetail.id, 2)"
                    class="mt-6 bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600"
                  >
                    Reject KYC
                  </button>
                      
                  <button
                    type="button"
                    @click="showKycForm = false"
                    class="px-3 py-1 rounded border"
                    >
                    Cancel
                  </button>
                  
            </div>
          </div>
         
    </AppLayout>
</template>
