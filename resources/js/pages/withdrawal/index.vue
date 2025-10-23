<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem, User } from '@/types';
import { Head, usePage, Form, router} from '@inertiajs/vue3';
import { ref, onMounted, onBeforeMount  } from 'vue';
import Swal from 'sweetalert2'
import axios from 'axios';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Withdrawal',
        href: '/withdrawal',
    },
];
const showAddForm = ref(false);
const showWithrowalForm = ref(false);
const withdrawalId = ref(0);
const walletaddress = ref("");
const network = ref("");
const page = usePage();
const user = page.props.auth.user as User;
const withdrawals = ref<any[]>([]);
const loading = ref(true);
const error = ref<string | null>(null);

const currentPage = ref(1);
const perPage  = ref(10); // Show 5 rows per page
const totalPages = ref(1);
const availableCurrencies = ref();
const currency = ref("");
const csrfToken = ref("");

const wallet = user.wallet;
const walletamount = ref(0);

async function fetchWithdrawal(page = 1) {
  loading.value = true;
  try {
    const response = await fetch(`/api/withdrawal?user_id=${user.id}&page=${page}&per_page=${perPage.value}`);
    if (!response.ok) throw new Error("Failed to fetch withdrawal");

    const result = await response.json();
    withdrawals.value = result.data;
    currentPage.value = result.current_page;
    totalPages.value = result.last_page;
  } catch (err: any) {
    error.value = err.message;
  } finally {
    loading.value = false;
  }
  fetchCurrencies()
  csrfToken.value = document
    .querySelector('meta[name="csrf-token"]')
    ?.getAttribute('content');
}

async function fetchCurrencies() {
  try {
    const res = await axios.get("/api/getwalletlist");
    availableCurrencies.value = res.data;
  } catch (error) {
    console.error("Error fetching currencies:", error.response?.data || error);
    alert("Error fetching supported currencies!");
  }
};

function changePage(page: number) {
  if (page >= 1 && page <= totalPages.value) {
    fetchWithdrawal(page);
  }
}

onMounted(() => fetchWithdrawal(currentPage.value));
onBeforeMount(() => {
  if (!user) {
        router.visit('/login') // ✅ redirect using inertia
        return
    }
});
</script>

<template>
    <Head title="Withdrawal" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-6">
            <div class="flex items-center justify-between mb-4">
              <h1 class="text-2xl font-bold">Withdrawal</h1>
              <button
                @click="showAddForm = true"
                class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600"
              >
                + Withdrawal Request
              </button>
            </div>

            <div v-if="loading" class="text-gray-500">Loading...</div>
            <div v-else-if="error" class="text-red-500">{{ error }}</div>

            <div v-else class="overflow-x-auto">
                <table class="min-w-full border border-gray-300 rounded-lg">
                    <thead>
                        <tr class="bg-gray-100 dark:bg-gray-800">
                            <th class="px-4 py-2 border">ID</th>
                            <th class="px-4 py-2 border">User Name</th>
                            <th class="px-4 py-2 border">Investment Id</th>
                            <th class="px-4 py-2 border">Fund</th>
                            <th class="px-4 py-2 border">Status</th>
                            <th class="px-4 py-2 border">Note</th>
                            <th class="px-4 py-2 border">Created At</th>
                            <th v-if="user.role=='admin'" class="px-4 py-2 border">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                      <tr v-for="withdrawal in withdrawals" :key="withdrawal.id" class="hover:bg-gray-50 dark:hover:bg-gray-700" :class="withdrawal.status === 'Success' ? 'bg-green-100 text-green-700' : withdrawal.status==='Pending' ? 'bg-gray-100 text-gray-700' : 'bg-red-100 text-red-700' ">
                            <td class="px-4 py-2 border">{{ withdrawal.id }}</td>
                            <td class="px-4 py-2 border">{{ withdrawal.user.name }}</td>
                            <td class="px-4 py-2 border">{{ withdrawal.investment_id }}</td>
                            <td class="px-4 py-2 border">{{ withdrawal.amount }}$</td>
                            <td class="px-4 py-2 border">{{ withdrawal.status }}</td>
                            <td class="px-4 py-2 border">{{ withdrawal.note }}</td>
                            <td class="px-4 py-2 border">{{ withdrawal.created_at }}</td>
                            <td v-if="user.role=='admin'" class="px-4 py-2 border">
                              <button
                                v-if="user.role=='admin' && withdrawal.status=='Pending'"
                                @click="showWithrowalForm = true,withdrawalId=withdrawal.id,walletaddress=withdrawal.wallet_id,network=withdrawal.network"
                                class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600"
                              >
                                + Action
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
                <p v-if="!withdrawals.length" class="mt-4 text-gray-500">No Transaction found.</p>
            </div>
        </div>

        <!-- Add Investment Modal -->
      <div
        v-if="showAddForm"
        class="fixed inset-0 bg-black/50 flex justify-center items-center z-50"
      >
        <div class="bg-white dark:bg-gray-800 p-6 rounded shadow w-96">
          <h2 class="text-lg font-semibold mb-4">Add New withdrawal Request</h2>

          <Form method="put" :action="route('withdrawal.store',user.id)" class="space-y-6" v-slot="{ errors, processing, recentlySuccessful }"
          @success="() => { 
          showAddForm = false;  // close modal
          Swal.fire({
            toast: true,
            position: 'top-end',   // top-right corner
            icon: 'success',
            title: 'New Withdrawal request added successfully',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true
          })
          fetchWithdrawal(currentPage);   // refresh list
          Form.reset();              // clear the form
          user.wallet = user.wallet - walletamount;
          }">

            <input type="hidden" name="_token" :value="csrfToken" />
            <!-- Amount -->
            <div>
              <label class="block text-xl font-medium mb-2">Select Network</label>
              <select name="network" class="border rounded p-3 w-full text-orange-600 text-lg" required>
                <option disabled value="">-- Select Network --</option>
                <option v-for="c in availableCurrencies" :key="c" :value="c.network">
                  {{ c.network }}
                </option>
              </select>
            </div>

            <!-- Amount -->
            <div>
              <label class="block text-sm mb-1">Enter Network Address:</label>
              <Input
                  id="wallet_id"
                  type="string"
                  class="mt-1 block w-full"
                  name="wallet_id"
                  required
                  placeholder="Enter Network Address"
              />
              <InputError class="mt-2" :message="errors.amount" />
            </div>

            <!-- Amount -->
            <div>
              <label class="block text-sm mb-1">Amount (Wallet Balance: <span style="font-size: 16px;font-weight: bold;color: green;">{{ user.wallet }}$</span> )</label>
              <Input
                  v-model="walletamount"
                  id="amount"
                  type="number"
                  class="mt-1 block w-full"
                  name="amount"
                  :max="user.wallet"
                  min="10"
                  required
                  placeholder="Enter withdrawal amount"
              />
              <InputError class="mt-2" :message="errors.amount" />
            </div>

            <!-- Actions -->
            <div class="flex justify-end gap-2">
              <button
                type="button"
                @click="() => { showAddForm = false; Form.reset() }"
                class="px-3 py-1 rounded border"
              >
                Cancel
              </button>

              <Button :disabled="processing">Save</Button>
              <Transition
                    enter-active-class="transition ease-in-out"
                    enter-from-class="opacity-0"
                    leave-active-class="transition ease-in-out"
                    leave-to-class="opacity-0"
                >
                    <p v-show="recentlySuccessful" class="text-sm text-neutral-600">Saved.</p>
                </Transition>
            </div>
          </Form>
        </div>
      </div>

      <!-- Withrawal action -->
      <div
        v-if="showWithrowalForm"
        class="fixed inset-0 bg-black/50 flex justify-center items-center z-50"
      >
        <div class="bg-white dark:bg-gray-800 p-6 rounded shadow w-96">
          <h2 class="text-lg font-semibold mb-4">Withdrawal Action</h2>

          <Form method="put" id="withdrawal" :action="route('withdrawal.update',withdrawalId)" class="space-y-6" v-slot="{ errors, processing, recentlySuccessful }"
          @success="() => { 
          showWithrowalForm = false;  // close modal
          Swal.fire({
            toast: true,
            position: 'top-end',   // top-right corner
            icon: 'success',
            title: 'Withdrawal request updated successfully',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true
          })
          fetchWithdrawal(currentPage);   // refresh list
          Form.reset();              // clear the form
          }">
            <!-- Amount -->
             <Input
                  id="withdrawalId"
                  type="hidden"
                  class="mt-1 block w-full"
                  name="id"
                  :value="withdrawalId"
              />
            <input type="hidden" name="_token" :value="csrfToken" />
            
            <div class="bg-gray-100 p-4 rounded mt-3 text-lg">
              <p class="text-gray-700 mb-1">Deposit Netwok:</p>
              <code class="text-blue-700 break-words">{{ network }}</code>
            </div>

            <div class="bg-gray-100 p-4 rounded mt-3 text-lg">
              <p class="text-gray-700 mb-1">Deposit Address:</p>
              <code class="text-blue-700 break-words">{{ walletaddress }}</code>
            </div>
            <div>
              <label class="block text-sm mb-1">Status</label>
              <select id="status"
                  class="mt-1 block w-full"
                  name="status"
                  required>
                  <option>Select Option</option>
                  <option value="Success">Completed</option>
                  <option value="Rejected">Rejected</option>
                </select>
              <InputError class="mt-2" :message="errors.status" />
            </div>
            <Input
                  id="note"
                  type="string"
                  class="mt-1 block w-full"
                  name="note"
                  required
                  placeholder="Enter note"
              />
              <InputError class="mt-2" :message="errors.note" />

            <!-- Actions -->
            <div class="flex justify-end gap-2">
              <button
                type="button"
                @click="() => { showWithrowalForm = false; Form.reset() }"
                class="px-3 py-1 rounded border"
              >
                Cancel
              </button>

              <Button :disabled="processing">Save</Button>
              <Transition
                    enter-active-class="transition ease-in-out"
                    enter-from-class="opacity-0"
                    leave-active-class="transition ease-in-out"
                    leave-to-class="opacity-0"
                >
                    <p v-show="recentlySuccessful" class="text-sm text-neutral-600">Saved.</p>
                </Transition>
            </div>
          </Form>
        </div>
      </div>
    </AppLayout>
</template>
