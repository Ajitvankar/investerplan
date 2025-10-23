<script setup lang="ts">
import { Head, router, usePage } from '@inertiajs/vue3';

import AppearanceTabs from '@/components/AppearanceTabs.vue';
import HeadingSmall from '@/components/HeadingSmall.vue';
import { User, type BreadcrumbItem } from '@/types';

import AppLayout from '@/layouts/AppLayout.vue';
import SettingsLayout from '@/layouts/settings/Layout.vue';
import { onMounted, ref } from 'vue';
import Swal from 'sweetalert2';
import api from '@/services/api';

const page = usePage();
const user = page.props.auth.user as User;
const countryName = ref("");

const breadcrumbItems: BreadcrumbItem[] = [
    {
        title: 'Appearance settings',
        href: '/settings/kyc',
    },
];

const form = ref({
  country: "",
  docType: "",
  docNumber: "",
  frontImage: null,
  backImage: null,
});

const previewFront = ref(null);
const previewBack = ref(null);

const handleFileUpload = (event, type) => {
  const file = event.target.files[0];
  if (!file) return;

  const reader = new FileReader();
  reader.onload = (e) => {
    if (type === "front") {
      form.value.frontImage = file;
      previewFront.value = e.target.result;
    } else if (type === "back") {
      form.value.backImage = file;
      previewBack.value = e.target.result;
    }
  };
  reader.readAsDataURL(file);
};

const submitForm = async () => {
  if (!form.value.docType || !form.value.docNumber || !form.value.frontImage || !form.value.backImage) {
    alert("Please fill all fields and upload both images.");
    return;
  }

  // Prepare FormData for backend
  const formData = new FormData();
  formData.append("country", form.value.country);
  formData.append("document_type", form.value.docType);
  formData.append("document_number", form.value.docNumber);
  formData.append("front_photo", form.value.frontImage);
  formData.append("back_photo", form.value.backImage);
  formData.append("user_id", user.id);

  try {
    const res = await api.post('/updateKyc', formData, {
      headers: {
        "Content-Type": "multipart/form-data",
      },
    });

    Swal.fire({
      toast: true,
      position: 'top-end', // right top corner
      icon: 'success',
      title: 'KYC detail submited successful!',
      showConfirmButton: false,
      timer: 3000,
      timerProgressBar: true,
    })

    router.visit(route('dashboard'))

  } catch (err) {
    console.error(err);
  }
};

async function getCountry() {
  const res = await fetch('https://ipapi.co/json/');
  const data = await res.json();
  // console.log(data.country_name, data.country_code);
  countryName.value = data.country_name;
}

onMounted(() => getCountry());


const countryDocuments = {
        Australia: ["Passport", "Driver’s License", "Medicare Card", "Proof of Age Card"],
        "Papua New Guinea": ["Passport", "National ID Card", "Driver’s License"],
        Indonesia: ["Passport", "KTP (National ID)", "SIM (Driver’s License)"],
        "Solomon Islands": ["Passport", "National ID", "Driver’s License"],
        China: ["Passport", "Resident Identity Card", "Driver’s License"],
        Japan: ["Passport", "Residence Card", "Driver’s License", "My Number Card"],
        "South Korea": ["Passport", "Resident Registration Card", "Driver’s License"],
        "United States": ["Passport", "Driver’s License", "State ID", "Social Security Card"],
        India: ["Aadhaar Card", "Passport", "Voter ID", "PAN Card", "Driver’s License"],
        "United Kingdom": ["Passport", "Driver’s License", "National Identity Card"],
        "South Africa": ["Passport", "National ID", "Driver’s License"],
        Canada: ["Passport", "Driver’s License", "Health Card", "Permanent Resident Card"],
        Singapore: ["Passport", "NRIC", "Driver’s License"],
      };
const selectedCountry = ref('');
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbItems">
        <Head title="Appearance settings" />

        <SettingsLayout>
            <div v-if="user.kyc==0 || user.kyc==2" class="space-y-6">
                <HeadingSmall v-if="!user.front_photo" title="KYC Verification" description="Update your KYC detail for start your investment" />
                <HeadingSmall v-if="user.kyc==2" title="KYC Verification failed" description="Update your KYC detail for start your investment" />
                <div v-if="!user.front_photo || user.kyc==2" class="max-w-xl mx-auto bg-white dark:bg-gray-800 shadow-lg rounded-xl p-6">
                    <h2 class="text-xl font-bold mb-4 text-gray-800 dark:text-white">Update Your KYC Detail</h2>

                    <!-- Document Type -->
                    <div class="mb-4">
                    <label class="block text-gray-700 dark:text-gray-200 mb-2">Country:</label>
                    <select v-model="form.country" class="w-full border rounded p-2">
                        <option disabled value="">Select Country</option>
                        <option v-for="(docs, country) in countryDocuments" :key="country">
                          {{ country }}
                        </option>
                      </select>
                    </div>

                    <!-- Document Type -->
                    <div class="mb-4">
                    <label class="block text-gray-700 dark:text-gray-200 mb-2">Select Document for {{ form.country }}:</label>
                    <select v-model="form.docType" class="w-full border rounded-lg p-2">
                        <option value="">-- Select Document --</option>
                        <option v-for="doc in countryDocuments[form.country]"  :key="doc">
                          {{ doc }}
                        </option>
                    </select>
                    </div>

                    <!-- Document Number -->
                    <div class="mb-4">
                    <label class="block text-gray-700 dark:text-gray-200 mb-2">Document Number</label>
                    <input
                        v-model="form.docNumber"
                        type="text"
                        placeholder="Enter document number"
                        class="w-full border rounded-lg p-2"
                    />
                    </div>

                    <!-- Front Image -->
                    <div class="mb-4">
                    <label class="block text-gray-700 dark:text-gray-200 mb-2">Upload Front Image</label>
                    <input type="file" @change="handleFileUpload($event, 'front')" class="w-full border rounded-lg p-2" />
                    <div v-if="form.frontImage" class="mt-2">
                        <img :src="previewFront" alt="Front Preview" class="w-32 rounded-lg shadow" />
                    </div>
                    </div>

                    <!-- Back Image -->
                    <div class="mb-4">
                    <label class="block text-gray-700 dark:text-gray-200 mb-2">Upload Back Image</label>
                    <input type="file" @change="handleFileUpload($event, 'back')" class="w-full border rounded-lg p-2" />
                    <div v-if="form.backImage" class="mt-2">
                        <img :src="previewBack" alt="Back Preview" class="w-32 rounded-lg shadow" />
                    </div>
                    </div>

                    <!-- Submit Button -->
                    <button
                    @click="submitForm"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-lg"
                    >
                    Submit KYC
                    </button>
                </div>

                <div v-if="user.front_photo && user.kyc==0">
                    <h2 class="text-xl font-bold mb-4 text-gray-800 dark:text-white">Your KYC detail is under review.</h2>
                </div>
            </div>

            <div v-if="user.kyc==1" class="space-y-6">
                <header>
                    <h3 class="mb-0.5 text-base font-medium">KYC Verification success <span style="color: green; font-size: 20px;">✔</span></h3>
                    <p class="text-sm text-muted-foreground">
                        Congratulation your KYC detail verified successfully. You can now start earning by investment.
                    </p>
                </header>               
            </div>
        </SettingsLayout>
    </AppLayout>
</template>
