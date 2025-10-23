<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { User, type BreadcrumbItem } from '@/types';
import { Head, router, usePage } from '@inertiajs/vue3';
import { ref, onMounted, onBeforeMount  } from 'vue';
import api from '../../services/api';
import Swal from 'sweetalert2';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Levels',
        href: '/levels',
    },
];

const page = usePage();
const user = page.props.auth.user as User;

const levels = ref<any[]>([]);
const loading = ref(true);
const error = ref<string | null>(null);
const editingLevel = ref<any | null>(null);
const formTitle = ref("");
const formRate = ref("");

const showAddForm = ref(false);
const newLevel = ref({ title: '', rate: 0 });

const addLevel = async () => {
  try {
    const res = await api.post('/levels', newLevel.value);
    levels.value.push(res.data); // add new level in table
    newLevel.value = { title: '', rate: 0};
    showAddForm.value = false;

    Swal.fire({
      toast: true,
      position: 'top-end', // right top corner
      icon: 'success',
      title: 'Layer Added successful!',
      showConfirmButton: false,
      timer: 3000,
      timerProgressBar: true,
    })

  } catch (err) {
    console.error(err);
  }
};


// Handle Edit
function startEdit(level: any) {
    editingLevel.value = level;
    formTitle.value = level.title;
    formRate.value = level.rate;
}

async function saveEdit() {
    if (!editingLevel.value) return;
    try {
        const response = await fetch(`/api/levels/${editingLevel.value.id}`, {
            method: "PUT",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ title: formTitle.value, rate: formRate.value }),
        });
        if (!response.ok) throw new Error("Failed to update");
        editingLevel.value = null;
        formTitle.value = "";
        formRate.value = "";
        Swal.fire({
            toast: true,
            position: 'top-end', // right top corner
            icon: 'success',
            title: 'Layer Updated successful!',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
          })

        await fetchLevels();
    } catch (err: any) {
        alert(err.message);
    }
}

// Handle Delete
async function deleteLevel(id: number) {
    if (!confirm("Are you sure you want to delete this Layer?")) return;
    try {
        const response = await fetch(`/api/levels/${id}`, {
            method: "DELETE",
        });
        if (!response.ok) throw new Error("Failed to delete");
        await fetchLevels();
        Swal.fire({
            toast: true,
            position: 'top-end', // right top corner
            icon: 'success',
            title: 'Layer Deleted successful!',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
          })
    } catch (err: any) {
        alert(err.message);
    }
}

const currentPage = ref(1);
const perPage  = ref(10); // Show 5 rows per page
const totalPages = ref(1);

async function fetchLevels(page = 1) {
  loading.value = true;
  try {
    const response = await fetch(`/api/levels?page=${page}&per_page=${perPage.value}`);
    if (!response.ok) throw new Error("Failed to fetch levels");

    const result = await response.json();
    levels.value = result.data;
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
    fetchLevels(page);
  }
}

onMounted(() => {
    fetchLevels(currentPage.value)
});

onBeforeMount(() => {
  if (!user) {
        router.visit('/login') // ✅ redirect using inertia
        return
    }
});
</script>

<template>
    <Head title="Levels" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-6">
            <div class="flex items-center justify-between mb-4">
              <h1 class="text-2xl font-bold">Levels</h1>
              <button
                @click="showAddForm = true"
                class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600"
              >
                + Add Level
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
                            <th class="px-4 py-2 border">Rate</th>
                            <th class="px-4 py-2 border">Created At</th>
                            <th class="px-4 py-2 border">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                      <tr v-for="level in levels" :key="level.id" class="hover:bg-gray-50 dark:hover:bg-gray-700">
                            <td class="px-4 py-2 border">{{ level.id }}</td>
                            <td class="px-4 py-2 border">
                                <!-- If editing this row -->
                                <div v-if="editingLevel && editingLevel.id === level.id">
                                    <input v-model="formTitle" class="border px-2 py-1 rounded w-full" />
                                </div>
                                <div v-else>
                                    {{ level.title }}
                                </div>
                            </td>
                            <td class="px-4 py-2 border">
                                <!-- If editing this row -->
                                <div v-if="editingLevel && editingLevel.id === level.id">
                                    <input v-model="formRate" class="border px-2 py-1 rounded w-full" />
                                </div>
                                <div v-else>
                                    {{ level.rate }}
                                </div>
                            </td>
                            <td class="px-4 py-2 border">{{ level.created_at }}</td>
                            <td class="px-4 py-2 border flex gap-2">
                                <template v-if="editingLevel && editingLevel.id === level.id">
                                    <button @click="saveEdit" class="px-2 py-1 bg-green-500 text-white rounded">Save</button>
                                    <button @click="editingLevel = null" class="px-2 py-1 bg-gray-400 text-white rounded">Cancel</button>
                                </template>
                                <template v-else>
                                    <button @click="startEdit(level)" class="px-2 py-1 bg-blue-500 text-white rounded">Edit</button>
                                    <button @click="deleteLevel(level.id)" class="px-2 py-1 bg-red-500 text-white rounded">Delete</button>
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
                <p v-if="!levels.length" class="mt-4 text-gray-500">No levels found.</p>
            </div>
        </div>

        <!-- Add Level Modal -->
  <div
    v-if="showAddForm"
    class="fixed inset-0 bg-black/50 flex justify-center items-center z-50"
  >
    <div class="bg-white dark:bg-gray-800 p-6 rounded shadow w-96">
      <h2 class="text-lg font-semibold mb-4">Add New Level</h2>

      <form @submit.prevent="addLevel">
        <div class="mb-3">
          <label class="block text-sm mb-1">Title</label>
          <input
            v-model="newLevel.title"
            type="text"
            class="w-full border rounded px-2 py-1"
            placeholder="Title"
            required
          />
        </div>

        <div class="mb-3">
          <label class="block text-sm mb-1">Rate</label>
          <input
            v-model="newLevel.rate"
            type="number"
            step="any"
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
