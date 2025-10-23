<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { User, type BreadcrumbItem } from '@/types';
import { Head, router, usePage } from '@inertiajs/vue3';
import { ref, onMounted, onBeforeMount  } from 'vue';
import api from '../../services/api';
import Swal from 'sweetalert2';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'locking-period',
        href: '/locking-period',
    },
];
const page = usePage();
const user = page.props.auth.user as User;

const lockingPeriod = ref<any[]>([]);
const loading = ref(true);
const error = ref<string | null>(null);
const editingLockingPeriod = ref<any | null>(null);
const formTitle = ref("");
const formDuration = ref("");
const formRate = ref("");
const formAmountRange = ref("");

const showAddForm = ref(false);
const newLockingPeriod = ref({ title: formTitle,amount_range:formAmountRange, duration:formDuration ,rate: formRate });

const addnewLockingPeriod = async () => {
  try {
    const res = await api.post('/locking-period', newLockingPeriod.value);
    lockingPeriod.value.push(res.data); // add new level in table
    newLockingPeriod.value = { title: '',amount_range: '', duration: '' ,rate: '' }
    showAddForm.value = false;

    Swal.fire({
      toast: true,
      position: 'top-end', // right top corner
      icon: 'success',
      title: 'Locking Period Added successful!',
      showConfirmButton: false,
      timer: 3000,
      timerProgressBar: true,
    })
  } catch (err) {
    console.error(err);
  }
};


// Handle Edit
function startEdit(period: any) {
    editingLockingPeriod.value = period;
    formTitle.value = period.title;
    formDuration.value = period.duration;
    formRate.value = period.rate;
    formAmountRange.value=period.amount_range;
}

async function saveEdit() {
    if (!editingLockingPeriod.value) return;
    try {
        const response = await fetch(`/api/locking-period/${editingLockingPeriod.value.id}`, {
            method: "PUT",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ title: formTitle.value,amount_range:formAmountRange.value, duration:formDuration.value ,rate: formRate.value }),
        });
        if (!response.ok) throw new Error("Failed to update");
        editingLockingPeriod.value = null;
        formTitle.value = "";
        formRate.value = "";
        formDuration.value = "";
        formAmountRange.value="";
        Swal.fire({
          toast: true,
          position: 'top-end', // right top corner
          icon: 'success',
          title: 'Locking Period Updated successful!',
          showConfirmButton: false,
          timer: 3000,
          timerProgressBar: true,
        })
        await fetchLockingPeriod();
    } catch (err: any) {
        alert(err.message);
    }
}

// Handle Delete
async function deleteLockingPeriod(id: number) {
    if (!confirm("Are you sure you want to delete this Locking Period?")) return;
    try {
        const response = await fetch(`/api/locking-period/${id}`, {
            method: "DELETE",
        });
        if (!response.ok) throw new Error("Failed to delete");

        Swal.fire({
          toast: true,
          position: 'top-end', // right top corner
          icon: 'success',
          title: 'Locking Period Deleted successful!',
          showConfirmButton: false,
          timer: 3000,
          timerProgressBar: true,
        })
        await fetchLockingPeriod();
    } catch (err: any) {
        alert(err.message);
    }
}

const currentPage = ref(1);
const perPage  = ref(10); // Show 5 rows per page
const totalPages = ref(1);

async function fetchLockingPeriod(page = 1) {
  loading.value = true;
  try {
    const response = await fetch(`/api/locking-period?page=${page}&per_page=${perPage.value}`);
    if (!response.ok) throw new Error("Failed to fetch Locking Period");

    const result = await response.json();
    lockingPeriod.value = result.data;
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
    fetchLockingPeriod(page);
  }
}

onMounted(() => fetchLockingPeriod(currentPage.value));
onBeforeMount(() => {
  if (!user) {
        router.visit('/login') // ✅ redirect using inertia
        return
    }
});
</script>

<template>
    <Head title="Locking Period" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-6">
            <div class="flex items-center justify-between mb-4">
              <h1 class="text-2xl font-bold">Locking Period</h1>
              <button
                @click="showAddForm = true"
                class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600"
              >
                + Add Locking Period
              </button>
            </div>

            <div v-if="loading" class="text-gray-500">Loading...</div>
            <div v-else-if="error" class="text-red-500">{{ error }}</div>

            <div v-else class="overflow-x-auto">
                <table class="min-w-full border border-gray-300 rounded-lg">
                    <thead>
                        <tr class="bg-gray-100 dark:bg-gray-800">
                            <th class="px-4 py-2 border">ID</th>
                            <th class="px-4 py-2 border">Title</th>
                            <th class="px-4 py-2 border">Fund Range</th>
                            <th class="px-4 py-2 border">Duration</th>
                            <th class="px-4 py-2 border">Rate</th>
                            <th class="px-4 py-2 border">Created At</th>
                            <th class="px-4 py-2 border">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                      <tr v-for="period in lockingPeriod" :key="period.id" class="hover:bg-gray-50 dark:hover:bg-gray-700">
                            <td class="px-4 py-2 border">{{ period.id }}</td>
                            <td class="px-4 py-2 border">
                                <!-- If editing this row -->
                                <div v-if="editingLockingPeriod && editingLockingPeriod.id === period.id">
                                    <input v-model="formTitle" class="border px-2 py-1 rounded w-full" />
                                </div>
                                <div v-else>
                                    {{ period.title }}
                                </div>
                            </td>

                            <td class="px-4 py-2 border">
                                <!-- If editing this row -->
                                <div v-if="editingLockingPeriod && editingLockingPeriod.id === period.id">
                                    <select v-model="formAmountRange" class="border rounded p-2 w-full" style="color:darkorange">
                                      <option disabled value="">-- Plan Type --</option>
                                      <option value="Starter Plan">Starter Plan</option>
                                      <option value="Premium Plan">Premium Plan</option>
                                      <option value="Elite Plan">Elite Plan</option>
                                    </select>
                                </div>
                                <div v-else>
                                    {{ period.amount_range }}
                                </div>
                            </td>
                            
                            <td class="px-4 py-2 border">
                                <!-- If editing this row -->
                                <div v-if="editingLockingPeriod && editingLockingPeriod.id === period.id">
                                    <input v-model="formDuration" class="border px-2 py-1 rounded w-full" />
                                </div>
                                <div v-else>
                                    {{ period.duration }}
                                </div>
                            </td>
                            <td class="px-4 py-2 border">
                                <!-- If editing this row -->
                                <div v-if="editingLockingPeriod && editingLockingPeriod.id === period.id">
                                    <input v-model="formRate" class="border px-2 py-1 rounded w-full" />
                                </div>
                                <div v-else>
                                    {{ period.rate }}
                                </div>
                            </td>
                            <td class="px-4 py-2 border">{{ period.created_at }}</td>
                            <td class="px-4 py-2 border flex gap-2">
                                <template v-if="editingLockingPeriod && editingLockingPeriod.id === period.id">
                                    <button @click="saveEdit" class="px-2 py-1 bg-green-500 text-white rounded">Save</button>
                                    <button @click="editingLockingPeriod = null" class="px-2 py-1 bg-gray-400 text-white rounded">Cancel</button>
                                </template>
                                <template v-else>
                                    <button @click="startEdit(period)" class="px-2 py-1 bg-blue-500 text-white rounded">Edit</button>
                                    <button @click="deleteLockingPeriod(period.id)" class="px-2 py-1 bg-red-500 text-white rounded">Delete</button>
                                </template>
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
                <p v-if="!lockingPeriod.length" class="mt-4 text-gray-500">No locking period found.</p>
            </div>
        </div>

        <!-- Add Level Modal -->
  <div
    v-if="showAddForm"
    class="fixed inset-0 bg-black/50 flex justify-center items-center z-50"
  >
    <div class="bg-white dark:bg-gray-800 p-6 rounded shadow w-96">
      <h2 class="text-lg font-semibold mb-4">Add New Locking Period</h2>

      <form @submit.prevent="addnewLockingPeriod">
        <div class="mb-3">
          <label class="block text-sm mb-1">Title</label>
          <input
            v-model="newLockingPeriod.title"
            type="text"
            class="w-full border rounded px-2 py-1"
            placeholder="Title"
            required
          />
        </div>

        <div class="mb-4">
            <label class="block text-sm mb-1">Plan Type</label>
            <select v-model="newLockingPeriod.amount_range" class="border rounded p-2 w-full" style="color:darkorange" required>
              <option disabled value="">-- Plan Type --</option>
              <option value="Starter Plan">Starter Plan</option>
              <option value="Premium Plan">Premium Plan</option>
              <option value="Elite Plan">Elite Plan</option>
            </select>
          </div>

        <div class="mb-3">
          <label class="block text-sm mb-1">Duration</label>
          <input
            v-model="newLockingPeriod.duration"
            type="text"
            class="w-full border rounded px-2 py-1"
            placeholder="Duration"
            required
          />
        </div>

        <div class="mb-3">
          <label class="block text-sm mb-1">Rate</label>
          <input
            v-model="newLockingPeriod.rate"
            type="text"
            class="w-full border rounded px-2 py-1"
            placeholder="Rate"
            required
          />
        </div>

        <div class="flex justify-end gap-2">
          <button
            type="button"
            @click="showAddForm = false"
            class="px-3 py-1 rounded border"
          >
            Cancel
          </button>
          <button
            type="submit"
            class="bg-green-500 text-white px-3 py-1 rounded hover:bg-green-600"
          >
            Save
          </button>
        </div>
      </form>
    </div>
  </div>
    </AppLayout>
</template>
