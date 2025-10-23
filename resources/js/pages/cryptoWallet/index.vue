<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { User, type BreadcrumbItem } from '@/types';
import { Head, router, usePage } from '@inertiajs/vue3';
import { ref, onMounted, onBeforeMount  } from 'vue';
import api from '../../services/api';
import Swal from 'sweetalert2';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Crypto Wallet',
        href: '/crypto-wallet',
    },
];

const page = usePage();
const user = page.props.auth.user as User;

const baseURL = "https://globaltradeu.com"; //
const CryptoWallet = ref<any[]>([]);
const loading = ref(true);
const error = ref<string | null>(null);
const editingCryptoWallet = ref<any | null>(null);
const formCryptoName = ref("");
const formCoin = ref("");
const formNetwork = ref("");
const formNetworkfees = ref("");
const formWalletAddress = ref("");
const selectedFile = ref(null);

const onFileChange = (e) => {
  selectedFile.value = e.target.files[0];
};

const showAddForm = ref(false);
const newCryptoWallet = ref({ company_name: formCryptoName, coin:formCoin ,network: formNetwork,network_fees:formNetworkfees, wallet_address:formWalletAddress, wallet_qr:selectedFile.value });

const addnewCryptoWallet = async () => {
  if (!selectedFile.value) {
    alert("Please select a file");
    return;
  }

  // Use FormData for files
  const formData = new FormData();
  formData.append("company_name", formCryptoName.value);
  formData.append("coin", formCoin.value);
  formData.append("network", formNetwork.value);
  formData.append("network_fees", formNetworkfees.value);
  formData.append("wallet_address", formWalletAddress.value);
  formData.append("wallet_qr", selectedFile.value); // file goes here

  try {
    const res = await api.post('/crypto-wallet', formData, {
      headers: {
        "Content-Type": "multipart/form-data",
      },
    });

    CryptoWallet.value.push(res.data);
    
    Swal.fire({
      toast: true,
      position: 'top-end', // right top corner
      icon: 'success',
      title: 'Crypto Wallet Added successful!',
      showConfirmButton: false,
      timer: 3000,
      timerProgressBar: true,
    })

    // Reset form
    formCryptoName.value = "";
    formCoin.value = "";
    formNetwork.value = "";
    formNetworkfees.value = "";
    formWalletAddress.value = "";
    selectedFile.value = null;

    showAddForm.value = false;
  } catch (err) {
    console.error(err);
  }
};



// Handle Edit
function startEdit(wallet: any) {
    editingCryptoWallet.value = wallet;
    formCryptoName.value = wallet.company_name;
    formCoin.value = wallet.coin;
    formNetwork.value = wallet.network;
    formNetworkfees.value = wallet.network_fees;    
    formWalletAddress.value = wallet.wallet_address;
}

async function saveEdit() {
    if (!editingCryptoWallet.value) return;

    try {
        const formData = new FormData();
        formData.append("company_name", formCryptoName.value);
        formData.append("coin", formCoin.value);
        formData.append("network", formNetwork.value);
        formData.append("network_fees", formNetworkfees.value);
        formData.append("wallet_address", formWalletAddress.value);

        // Only send file if user selected new one
        if (selectedFile.value) {
            formData.append("wallet_qr", selectedFile.value);
        }

        const response = await fetch(`/api/crypto-wallet/${editingCryptoWallet.value.id}`, {
            method: "POST", // 👈 use POST + method override
            body: formData,
            headers: {
                // ❌ Don't set Content-Type manually, browser will set boundary
                "X-HTTP-Method-Override": "PUT", // Laravel will treat as PUT
            },
        });

        if (!response.ok) throw new Error("Failed to update");

        Swal.fire({
          toast: true,
          position: 'top-end', // right top corner
          icon: 'success',
          title: 'Crypto Wallet Updated successful!',
          showConfirmButton: false,
          timer: 3000,
          timerProgressBar: true,
        })

        editingCryptoWallet.value = null;
        formCryptoName.value = "";
        formNetwork.value = "";
        formCoin.value = "";
        formWalletAddress.value = "";
        selectedFile.value = null;

        await fetchCryptoWallet();
    } catch (err) {
        alert(err.message);
    }
}

// Handle Delete
async function deleteCryptoWallet(id: number) {
    if (!confirm("Are you sure you want to delete this crypto wallet?")) return;
    try {
        const response = await fetch(`/api/crypto-wallet/${id}`, {
            method: "DELETE",
        });
        if (!response.ok) throw new Error("Failed to delete");

        Swal.fire({
          toast: true,
          position: 'top-end', // right top corner
          icon: 'success',
          title: 'Crypto Wallet Deleted successful!',
          showConfirmButton: false,
          timer: 3000,
          timerProgressBar: true,
        })

        await fetchCryptoWallet();
    } catch (err: any) {
        alert(err.message);
    }
}

const currentPage = ref(1);
const perPage  = ref(10); // Show 5 rows per page
const totalPages = ref(1);

async function fetchCryptoWallet(page = 1) {
  loading.value = true;
  try {
    const response = await fetch(`/api/crypto-wallet?page=${page}&per_page=${perPage.value}`);
    if (!response.ok) throw new Error("Failed to fetch crypto wallet");

    const result = await response.json();
    CryptoWallet.value = result.data;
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
    fetchCryptoWallet(page);
  }
}

onMounted(() => fetchCryptoWallet(currentPage.value));
onBeforeMount(() => {
  if (!user) {
        router.visit('/login') // ✅ redirect using inertia
        return
    }
});
</script>

<template>
    <Head title="Crypto Wallet" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-6">
            <div class="flex items-center justify-between mb-4">
              <h1 class="text-2xl font-bold">Crypto Wallet</h1>
              <button
                @click="showAddForm = true"
                class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600"
              >
                + Add Crypto Wallet
              </button>
            </div>

            <div v-if="loading" class="text-gray-500">Loading...</div>
            <div v-else-if="error" class="text-red-500">{{ error }}</div>

            <div v-else class="overflow-x-auto">
                <table class="min-w-full border border-gray-300 rounded-lg">
                    <thead>
                        <tr class="bg-gray-100 dark:bg-gray-800">
                            <th class="px-4 py-2 border">ID</th>
                            <th class="px-4 py-2 border">Comapny Name</th>
                            <th class="px-4 py-2 border">Coin</th>
                            <th class="px-4 py-2 border">Network</th>
                            <th class="px-4 py-2 border">network_fees</th>
                            <th class="px-4 py-2 border">Wallet Address</th>
                            <th class="px-4 py-2 border">Address QR</th>
                            <th class="px-4 py-2 border">Created At</th>
                            <th class="px-4 py-2 border">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                      <tr v-for="wallet in CryptoWallet" :key="wallet.id" class="hover:bg-gray-50 dark:hover:bg-gray-700">
                            <td class="px-4 py-2 border">{{ wallet.id }}</td>
                            <td class="px-4 py-2 border">
                                <!-- If editing this row -->
                                <div v-if="editingCryptoWallet && editingCryptoWallet.id === wallet.id">
                                    <input v-model="formCryptoName" class="border px-2 py-1 rounded w-full" />
                                </div>
                                <div v-else>
                                    {{ wallet.company_name }}
                                </div>
                            </td>
                            <td class="px-4 py-2 border">
                                <!-- If editing this row -->
                                <div v-if="editingCryptoWallet && editingCryptoWallet.id === wallet.id">
                                    <input v-model="formCoin" class="border px-2 py-1 rounded w-full" />
                                </div>
                                <div v-else>
                                    {{ wallet.coin }}
                                </div>
                            </td>
                            <td class="px-4 py-2 border">
                                <!-- If editing this row -->
                                <div v-if="editingCryptoWallet && editingCryptoWallet.id === wallet.id">
                                    <input v-model="formNetwork" class="border px-2 py-1 rounded w-full" />
                                </div>
                                <div v-else>
                                    {{ wallet.network }}
                                </div>
                            </td>
                            <td class="px-4 py-2 border">
                                <!-- If editing this row -->
                                <div v-if="editingCryptoWallet && editingCryptoWallet.id === wallet.id">
                                    <input v-model="formNetworkfees" class="border px-2 py-1 rounded w-full" />
                                </div>
                                <div v-else>
                                    {{ wallet.network_fees }}
                                </div>
                            </td>                            
                            <td class="px-4 py-2 border">
                                <!-- If editing this row -->
                                <div v-if="editingCryptoWallet && editingCryptoWallet.id === wallet.id">
                                    <input v-model="formWalletAddress" class="border px-2 py-1 rounded w-full" />
                                </div>
                                <div v-else>
                                    {{ wallet.wallet_address }}
                                </div>
                            </td>
                            <td class="border p-2">
                              <!-- If editing this row -->
                                <div v-if="editingCryptoWallet && editingCryptoWallet.id === wallet.id">
                                    <input type="file" @change="onFileChange" />
                                </div>
                                <div v-else>
                                    <img
                                      v-if="wallet.wallet_qr"
                                      :src="baseURL + wallet.wallet_qr"
                                      alt="Wallet QR"
                                      class="h-16 w-16 object-contain border"
                                    />
                                </div>
                          </td>
                            <td class="px-4 py-2 border">{{ wallet.created_at }}</td>
                            <td class="px-4 py-2 border flex gap-2">
                                <template v-if="editingCryptoWallet && editingCryptoWallet.id === wallet.id">
                                    <button @click="saveEdit" class="px-2 py-1 bg-green-500 text-white rounded">Save</button>
                                    <button @click="editingCryptoWallet = null" class="px-2 py-1 bg-gray-400 text-white rounded">Cancel</button>
                                </template>
                                <template v-else>
                                    <button @click="startEdit(wallet)" class="px-2 py-1 bg-blue-500 text-white rounded">Edit</button>
                                    <button @click="deleteCryptoWallet(wallet.id)" class="px-2 py-1 bg-red-500 text-white rounded">Delete</button>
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
                <p v-if="!CryptoWallet.length" class="mt-4 text-gray-500">No Crypto Wallet found.</p>
            </div>
        </div>

        <!-- Add Level Modal -->
  <div
    v-if="showAddForm"
    class="fixed inset-0 bg-black/50 flex justify-center items-center z-50"
  >
    <div class="bg-white dark:bg-gray-800 p-6 rounded shadow w-96">
      <h2 class="text-lg font-semibold mb-4">Add New Crypto Wallet</h2>

      <form @submit.prevent="addnewCryptoWallet">
        <div class="mb-3">
          <label class="block text-sm mb-1">Crypto Company Name</label>
          <input
            v-model="newCryptoWallet.company_name"
            type="text"
            class="w-full border rounded px-2 py-1"
            placeholder="Crypto Company Name"
            required
          />
        </div>

        <div class="mb-3">
          <label class="block text-sm mb-1">Coin Name</label>
          <input
            v-model="newCryptoWallet.coin"
            type="text"
            class="w-full border rounded px-2 py-1"
            placeholder="Enter Coin name"
            required
          />
        </div>

        <div class="mb-3">
          <label class="block text-sm mb-1">Network Name</label>
          <input
            v-model="newCryptoWallet.network"
            type="text"
            class="w-full border rounded px-2 py-1"
            placeholder="Enter Network Name"
            required
          />
        </div>

        <div class="mb-3">
          <label class="block text-sm mb-1">Network Fees</label>
          <input
            v-model="newCryptoWallet.network_fees"
            type="text"
            class="w-full border rounded px-2 py-1"
            placeholder="Enter Network fess"
            required
          />
        </div>

        <div class="mb-3">
          <label class="block text-sm mb-1">Wallet Address</label>
          <input
            v-model="newCryptoWallet.wallet_address"
            type="text"
            class="w-full border rounded px-2 py-1"
            placeholder="Enter Wallet Address"
            required
          />
        </div>

        <div class="mb-3">
          <label class="block text-sm mb-1">Select QR Code</label>
          <input type="file" @change="onFileChange" />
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
