<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { User, type BreadcrumbItem } from '@/types';
import { Head, router, usePage,Link, Form } from '@inertiajs/vue3';
import { ref, onMounted, onBeforeMount  } from 'vue';
import Swal from 'sweetalert2'
import axios from 'axios';
import dayjs from "dayjs";
// import api from '../../services/api';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Fund',
        href: '/Investment',
    },
];

const page = usePage();
const user = page.props.auth.user as User;

const investment = ref<any[]>([]);
const payment: any[] = [];
const loading = ref(true);
const error = ref<string | null>(null);
const statusMessage = ref<string | null>(null);
const showAddForm = ref(false);
const showPaymentForm = ref(false);
const loadingimg = ref(false);
const currentPage = ref(1);
const perPage  = ref(10); // Show 5 rows per page
const totalPages = ref(1);
const showWithrowalForm = ref(false);
const investdetail = ref<any[]>([]);

async function fetchInvestment(page = 1) {
  loading.value = true;
  try {
    const response = await fetch(`/api/investment?user_id=${user.id}&page=${page}&per_page=${perPage.value}`);
    if (!response.ok) throw new Error("Failed to fetch investment");

    const result = await response.json();
    investment.value = result.data;
    currentPage.value = result.current_page;
    totalPages.value = result.last_page;
  } catch (err: any) {
    error.value = err.message;
  } finally {
    loading.value = false;
  }
  fetchCurrencies()
  getLockingPeriod()
}

function changePage(page: number) {
  if (page >= 1 && page <= totalPages.value) {
    fetchInvestment(page);
  }
}

// NOWpay Code
const amount = ref(0);
const currency = ref("");
const lockingPeriod = ref("");
const locking_period = ref(0);
const lockingPeriodRate = ref(0);
const availableCurrencies = ref();
const lockingPeriodList = ref();
const filteredPlanList = ref();
const startdate=ref("");
const enddate=ref("");

const lockingPlan = ref("");
const planList = ref<any[]>([]);
const selectedRange = ref("");   // first dropdown
const selectedPlan = ref<any | null>(null); // second dropdown

const currruntdate = dayjs().format("YYYY-MM-DD");
// const pollInterval = ref<any>(null);
// const usdtNetwork = ['USDTERC20','USDTTRC20','USDTBSC','USDTSOL'];
const walletToken = ref("");
const networkFees = ref(0);
const payAddress = ref("");
const txId = ref("");
const withrowalAmount = ref("");

const maxamount = ref(0);
const minamount = ref(0);

const steponedone = ref(false);
const steptwodone = ref(false);
const stepthreedone = ref(false);

async function fetchCurrencies() {
  try {
    const res = await axios.get("/api/getwalletlist");
    availableCurrencies.value = res.data;
  } catch (error) {
    console.error("Error fetching currencies:", error.response?.data || error);
    alert("Error fetching supported currencies!");
  }
};
function onCurrencyChange() {
  if (currency.value) {
    // assume your API returns fields like { id, currency, network, address }
    walletToken.value = currency.value.wallet_address; 
    payAddress.value = currency.value.wallet_qr; 
    networkFees.value = currency.value.network_fees;
  }
}

async function getLockingPeriod(){
  try{
    const lockingres = await axios.get("/api/getLockingPeriod");
    lockingPeriodList.value = lockingres.data;

    // console.log(lockingPeriodList.value.map((p: { amount_range: any; }) => p.amount_range));
    
  }catch(error){
    console.error("Error fetching currencies:", error.response?.data || error);
    alert("Error fetching supported currencies!");
  }
}

function onLockingPeriodChange()
{
  startdate.value = dayjs().format("YYYY-MM-DD");
  enddate.value = dayjs().add(lockingPeriod.value.duration, "month").format("YYYY-MM-DD");
  locking_period.value = lockingPeriod.value.duration;
  lockingPeriodRate.value = lockingPeriod.value.rate;
}

function onPlanChange()
{
  const filtered = lockingPeriodList.value.filter(
    (p: any) => p.amount_range === lockingPlan.value
  );
  filteredPlanList.value = filtered;
  if(lockingPlan.value=='Starter Plan'){
    minamount.value = 100; 
    maxamount.value = 499;
  }
  if(lockingPlan.value=='Premium Plan'){
    minamount.value = 500; 
    maxamount.value = 999;
  }
  if(lockingPlan.value=='Elite Plan'){
    minamount.value = 1000; 
    maxamount.value = 1000000;
  }
}

function checkamountrange(){
  if (!amount.value || !currency.value) {
    Swal.fire({
        icon: "error",
        title: "Payment failed",
        text: "Please enter amount $100 + $"+networkFees.value+" (Network fees) or above, !",
        timer: 4000,
        showConfirmButton: false
      });
    return;
  }
  if (amount.value < minamount.value || amount.value > maxamount.value) {
    Swal.fire({
        icon: "error",
        title: "Payment failed",
        text: "Please enter amount Min " +minamount.value+ " Max "+maxamount.value,
        timer: 4000,
        showConfirmButton: false
      });
    return;
  }
  steptwodone.value = false; stepthreedone.value = true
}
async function createPayment() {
  
      if (!amount.value || !currency.value) {
        Swal.fire({
            icon: "error",
            title: "Payment failed",
            text: "Please enter amount $100 + $"+networkFees.value+" (Network fees) or above, !",
            timer: 4000,
            showConfirmButton: false
          });
        return;
      }
      if(!txId.value){
        Swal.fire({
            icon: "error",
            title: "Payment failed",
            text: "Please enter Transaction Id",
            timer: 4000,
            showConfirmButton: false
          });
        return;
      }
      if (amount.value < minamount.value || amount.value > maxamount.value) {
        Swal.fire({
            icon: "error",
            title: "Payment failed",
            text: "Please enter amount Min " +minamount.value+ " Max "+maxamount.value,
            timer: 4000,
            showConfirmButton: false
          });
        return;
      }

      Swal.fire({
        title: 'Are you sure?',
        text: "This action cannot be undone!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, procced it!',
        cancelButtonText: 'Cancel'
      }).then(async (result) => {
        if (result.isConfirmed) {
          try {
            loadingimg.value=true;
            const res = await axios.post("/investment", {
              amount: amount.value,
              network_fees:networkFees.value,
              currency: currency.value,
              transaction_id: txId.value,
              locking_period:locking_period.value,
              start_date:startdate.value,
              end_date:enddate.value,
              intrest_rate:lockingPeriodRate.value
            });
            if(res.data.status == 'failed'){
              loadingimg.value=false;
              Swal.fire({
                icon: "error",
                title: "Payment failed",
                text: "Dublicate transaction id!",
                timer: 4000,
                showConfirmButton: false
              });
            }
            if(res.data.status=="Pending"){
              // Wait 2 seconds then show the form
              startPolling();          
            }
          } catch (e) {
            console.error(e);
          }
        }
      });
    }

  function withrowalrequest(invest: any)
  {
    showWithrowalForm.value = true,
    investdetail.value=invest;
    withrowalAmount.value = invest.amount;
  }

async function startPolling() {
  if (!txId.value) return;

  const response = await fetch(`/api/payment/checkDepositStatus/${txId.value}`);
  const data = await response.json();
  statusMessage.value = `Current Status: ${data.payment_status}`;
  loadingimg.value=false;
  showPaymentForm.value = false;
  showAddForm.value = false;
  txId.value = '';
  payment.length = 0;
  if(data.success==true){    
    Swal.fire({
      icon: "success",
      title: "Payment Successful 🎉",
      text: "Your fund has been created successfully!",
      timer: 4000,
      showConfirmButton: false
    });
  }else{
    Swal.fire({
      icon: "error",
      title: "Fund Under Proccess",
      text: "Fund transaction Under Proccess!",
      timer: 4000,
      showConfirmButton: false
    });
  }
  fetchInvestment(currentPage.value);
}

function confirmAndSubmit(submit) {
  Swal.fire({
    title: 'Confirm Transfer?',
    text: `Your wallet will be credited with ${withrowalAmount.value}$.`,
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Yes, transfer it!',
    cancelButtonText: 'Cancel'
  }).then(result => {
    if (result.isConfirmed && typeof submit === 'function') {
      submit() // Call Inertia’s built-in submit only after confirmation
    }
  })
}

onMounted(() => fetchInvestment(currentPage.value));
onBeforeMount(() => {
  if (!user) {
        router.visit('/login') // ✅ redirect using inertia
        return
    }
});
</script>

<template>
    <Head title="Investment" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-6">
            <div class="flex items-center justify-between mb-4">
              <h1 class="text-2xl font-bold">Funding Detail</h1>
              <button
                v-if="user.kyc==1"
                @click="showAddForm = true, steponedone = true"
                class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600"
              >
                + Add Fund
              </button>
              <Link
                v-if="user.kyc==0||user.kyc==2"
                :href="route('kyc')"
                  class="px-6 py-3 rounded-xl bg-red-600 hover:bg-red-700 transition shadow-lg font-semibold"
              >
                  KYC Pending
              </Link>
            </div>

            <div v-if="loading" class="text-gray-500">Loading...</div>
            <div v-else-if="error" class="text-red-500">{{ error }}</div>

            <div v-else class="overflow-x-auto">
              <table class="min-w-full border border-gray-300 rounded-lg table-fixed">
                <thead>
                  <tr class="bg-gray-100 dark:bg-gray-800">
                    <th class="px-4 py-2 border w-16">ID</th>
                    <th class="px-4 py-2 border w-40">User</th>
                    <th class="px-4 py-2 border w-32">Fund</th>
                    <th class="px-4 py-2 border w-32">Network fees</th>
                    <th class="px-4 py-2 border w-32">Status</th>
                    <th class="px-4 py-2 border w-40">Locking Period</th>
                    <th class="px-4 py-2 border w-56">Start Date</th>
                    <th class="px-4 py-2 border w-56">End Date</th>
                    <th class="px-4 py-2 border w-56">Intrest Rate</th>
                    <th class="px-4 py-2 border w-56">Intrest Earn</th>
                    <th class="px-4 py-2 border w-56">Created At</th>
                    <th class="px-4 py-2 border w-56">Action</th>
                    <th class="px-4 py-2 border w-64">Transaction Id</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="invest in investment" :key="invest.id" class="hover:bg-gray-50 dark:hover:bg-gray-700">
                    <td class="px-4 py-2 border">{{ invest.id }}</td>
                    <td class="px-4 py-2 border truncate">{{ invest.user.name }}</td>
                    <td class="px-4 py-2 border">{{ invest.amount }}$</td>
                    <td class="px-4 py-2 border">{{ invest.network_fees }}$</td>
                    <td class="px-4 py-2 border">{{ invest.status }}</td>
                    <td class="px-4 py-2 border">{{ invest.locking_period }} Month</td>
                    <td class="px-4 py-2 border">{{ invest.start_date }}</td>
                    <td class="px-4 py-2 border">{{ invest.end_date }}</td>
                    <td class="px-4 py-2 border">{{ invest.intrest_rate }}%</td>
                    <td class="px-4 py-2 border">{{ invest.intrest_earn }}$</td>
                    <td class="px-4 py-2 border">{{ invest.created_at }}</td>
                    <td class="px-4 py-2 border">
                      <button
                        v-if="invest.status=='Success' && invest.end_date <= currruntdate"
                        @click="withrowalrequest(invest)"
                        class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600"
                      >
                      Transfer To Wallet
                      </button>
                    </td>
                    <td class="px-4 py-2 border truncate">{{ invest.transaction_id }}</td>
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
                <p v-if="!investment.length" class="mt-4 text-gray-500">No levels found.</p>
            </div>
        </div>

        <!-- Add Level Modal -->
        <!-- Add Investment Modal -->
<div
  v-if="showAddForm"
  class="fixed inset-0 bg-black/50 flex items-start md:items-center justify-center p-4 z-50"
>
  <!-- Modal box -->
  <div
    class="relative w-full max-w-lg md:max-w-2xl bg-white dark:bg-gray-800 rounded-2xl shadow-lg max-h-[90vh] overflow-y-auto"
  >
    <!-- Header -->
    <div
      class="sticky top-0 z-10 bg-white/90 dark:bg-gray-800/90 backdrop-blur px-6 py-4 border-b"
    >
      <div class="flex items-center justify-between">
        <h2 class="text-2xl font-bold">Add New Fund</h2>
        <button
          @click="showAddForm = false; steponedone=true; steptwodone=false; stepthreedone=false"
          class="text-gray-500 hover:text-gray-800 dark:hover:text-gray-200 text-xl"
          aria-label="Close"
        >
          ✕
        </button>
      </div>
    </div>

    <!-- Content -->
    <div class="px-6 py-4">
      <div class="grid grid-cols-1 gap-6">
        <!-- Step One -->
        <div v-if="steponedone" class="space-y-6">
          <div>
            <label class="block text-xl font-medium mb-2">Select Crypto</label>
            <select
              class="border rounded p-3 w-full text-orange-600 text-lg"
            >
              <option disabled value="">-- Select Currency --</option>
              <option value="usd">USDT</option>
            </select>
          </div>

          <div>
            <label class="block text-xl font-medium mb-2">Select Network</label>
            <select
              v-model="currency"
              @change="onCurrencyChange"
              class="border rounded p-3 w-full text-orange-600 text-lg"
            >
              <option disabled value="">-- Select Network --</option>
              <option v-for="c in availableCurrencies" :key="c" :value="c">
                {{ c.network }}
              </option>
            </select>
          </div>

          <div class="flex flex-col sm:flex-row gap-2 mt-6">
            <button
              v-if="currency"
              @click="steponedone = false; steptwodone = true"
              class="bg-green-500 text-white px-5 py-3 rounded-lg hover:bg-green-600 w-full sm:w-auto text-lg font-semibold"
            >
              Next
            </button>
            <button
              type="button"
              @click="showAddForm = false; steponedone=true; steptwodone=false; stepthreedone=false"
              class="px-5 py-3 rounded-lg border w-full sm:w-auto text-lg font-semibold"
            >
              Cancel
            </button>
          </div>
        </div>

        <!-- Step Two -->
        <div v-if="steptwodone" class="space-y-6">
          <div v-if="payAddress">
            <label class="block text-xl font-medium mb-2">Select Plan</label>
            <select
              v-model="lockingPlan"
              @change="onPlanChange"
              class="border rounded p-3 w-full text-orange-600 text-lg"
            >
              <option disabled value="">-- Select Plan --</option>
              <option>Starter Plan</option>
              <option>Premium Plan</option>
              <option>Elite Plan</option>
            </select>
          </div>

          <div v-if="payAddress">
            <label class="block text-xl font-medium mb-2">Select Locking Period</label>
            <select
              v-model="lockingPeriod"
              @change="onLockingPeriodChange"
              class="border rounded p-3 w-full text-orange-600 text-lg"
            >
              <option disabled value="">-- Select Locking Period --</option>
              <option v-for="c in filteredPlanList" :key="c" :value="c">
                {{ c.title }}
              </option>
            </select>
          </div>

          <div
            v-if="payAddress && lockingPeriod"
            class="bg-yellow-50 border border-yellow-300 rounded-lg p-5 mt-2 text-lg"
          >
            <h3 class="font-bold text-yellow-800 mb-4 text-xl">Payment Summary</h3>
            <div class="mb-3">
              <label class="block text-yellow-800 text-lg mb-2"
                >Enter Amount (Between ${{ minamount }} To ${{ maxamount }})</label
              >
              <input
                v-model.number="amount"
                type="number"
                :min="minamount"
                :max="maxamount"
                placeholder="Enter amount in USD"
                class="border text-yellow-800 p-3 rounded w-full text-lg"
              />
            </div>
            <p class="flex justify-between text-yellow-800 text-lg mb-2">
              <span>Network Fees:</span>
              <span class="font-semibold">${{ networkFees }}</span>
            </p>
            <p class="flex justify-between font-bold text-2xl text-yellow-900">
              <span>Total Payable:</span>
              <span>${{ (amount || 0) + networkFees }}</span>
            </p>
          </div>

          <div v-if="lockingPeriod" class="bg-yellow-50 p-4 rounded text-lg">
            <p class="font-medium text-yellow-800">
              Start Date: <span class="font-semibold">{{ startdate }}</span>
            </p>
            <p class="font-medium text-yellow-800">
              End Date: <span class="font-semibold">{{ enddate }}</span>
            </p>
            <p class="font-medium text-yellow-800">
              Locking Period Rate: <span class="font-semibold">{{ lockingPeriodRate }}</span>
            </p>
          </div>

          <div class="flex flex-col sm:flex-row gap-2 mt-6">
            <button
              @click="steponedone = true; steptwodone = false"
              class="bg-red-500 text-white px-5 py-3 rounded-lg hover:bg-red-600 w-full sm:w-auto text-lg font-semibold"
            >
              Back
            </button>
            <button
              v-if="lockingPlan && lockingPeriod && amount"
              @click="checkamountrange"
              class="bg-green-500 text-white px-5 py-3 rounded-lg hover:bg-green-600 w-full sm:w-auto text-lg font-semibold"
            >
              Next
            </button>
            <button
              type="button"
              @click="showAddForm = false; steponedone=true; steptwodone=false; stepthreedone=false"
              class="px-5 py-3 rounded-lg border w-full sm:w-auto text-lg font-semibold"
            >
              Cancel
            </button>
          </div>
        </div>

        <!-- Step Three -->
        <div v-if="stepthreedone" class="space-y-6">
          <div class="flex justify-center mb-4">
            <h3 class="bg-gradient-to-r from-yellow-400 via-yellow-500 to-yellow-600 bg-clip-text text-transparent font-extrabold text-4xl text-center">
              Total Payable Amount: ${{ (amount || 0) + networkFees }}
            </h3>

          </div>

          <div v-if="payAddress" class="flex justify-center">
            <img
              :src="payAddress"
              alt="QR Code"
              class="rounded-lg border max-w-[220px]"
            />
          </div>

          <div v-if="walletToken" class="bg-gray-100 p-4 rounded mt-3 text-lg">
            <p class="text-gray-700 mb-1">Send To Address:</p>
            <code class="text-blue-700 break-words">{{ walletToken }}</code>
          </div>

          <div v-if="payAddress" class="mt-3">
            <label class="block text-lg mb-2">Transaction Id (txId)</label>
            <input
              v-model="txId"
              type="text"
              placeholder="Enter Transaction Id"
              class="border p-3 rounded w-full text-lg"
            />
          </div>

          <div class="flex flex-col sm:flex-row gap-2 mt-6">
            <button
              @click="steptwodone = true; stepthreedone = false"
              class="bg-red-500 text-white px-5 py-3 rounded-lg hover:bg-red-600 w-full sm:w-auto text-lg font-semibold"
            >
              Back
            </button>
            <button
              v-if="amount && txId"
              @click="createPayment"
              class="bg-green-500 text-white px-5 py-3 rounded-lg hover:bg-green-600 w-full sm:w-auto text-lg font-semibold"
            >
              Create Fund
            </button>
            <button
              type="button"
              @click="showAddForm = false; steponedone=true; steptwodone=false; stepthreedone=false"
              class="px-5 py-3 rounded-lg border w-full sm:w-auto text-lg font-semibold"
            >
              Cancel
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Loader -->
    <div
      v-if="loadingimg"
      class="absolute inset-0 bg-black/30 flex items-center justify-center rounded-2xl"
    >
      <svg
        class="animate-spin h-10 w-10 text-blue-600"
        xmlns="http://www.w3.org/2000/svg"
        fill="none"
        viewBox="0 0 24 24"
      >
        <circle
          class="opacity-25"
          cx="12"
          cy="12"
          r="10"
          stroke="currentColor"
          stroke-width="4"
        ></circle>
        <path
          class="opacity-75"
          fill="currentColor"
          d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"
        ></path>
      </svg>
    </div>
  </div>
</div>

    <!-- Add Withrowal detail -->

    <div
        v-if="showWithrowalForm"
        class="fixed inset-0 bg-black/50 flex justify-center items-center z-50"
      >
        <div class="bg-white dark:bg-gray-800 p-6 rounded shadow w-96">
          <h2 class="text-lg font-semibold mb-4">Fund Transfer to Wallet</h2>

          <Form
            method="put"
            :action="route('investmentWithrawal.update', investdetail.id)"
            v-slot="{ errors, processing, recentlySuccessful, submit }"
            @success="() => {
              showWithrowalForm = false;
              Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: 'Wallet credited with ' + withrowalAmount + ' successfully',
                showConfirmButton: false,
                timer: 4000,
                timerProgressBar: true
              });
              fetchInvestment(currentPage);
              Form.reset();
            }"
            class="space-y-6"
          >
            <Input type="hidden" name="id" :value="investdetail.id" />

            <div class="mt-3">
              <label>Your wallet will be credited with {{ withrowalAmount }}$</label>
              <Input
                id="amount"
                type="number"
                name="amount"
                :value="withrowalAmount"
                readonly
                class="mt-1 block w-full"
              />
              <InputError class="mt-2" :message="errors.amount" />
            </div>

            <div class="flex justify-end gap-2">
              <!-- Intercept click instead of form submit -->
              <Button
                :disabled="processing"
                type="button"
                class="mt-6 bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600"
                @click="() => confirmAndSubmit(submit)"
              >
                Transfer to wallet
              </Button>

              <button
                type="button"
                @click="() => { showWithrowalForm = false; Form.reset() }"
                class="mt-6 bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600"
              >
                Cancel
              </button>
            </div>
          </Form>
        </div>
      </div>
    </AppLayout>
</template>
