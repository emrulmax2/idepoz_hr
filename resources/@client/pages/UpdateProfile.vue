<script setup lang="ts">
import _ from "lodash";
import { ref, reactive, computed, onMounted } from "vue";
import fakerData from "@/utils/faker";
import Button from "@/components/Base/Button";
import {
  FormInput,
  FormLabel,
  FormSelect,
  FormTextarea,
} from "@/components/Base/Form";
import Lucide from "@/components/Base/Lucide";
import Tippy from "@/components/Base/Tippy";
import TomSelect from "@/components/Base/TomSelect";
import { Menu } from "@/components/Base/Headless";
import { useAuthStore } from "@/stores/auth";

const select = ref("1");
const auth = useAuthStore();

const positions = ref<any[]>([]);

const loadPositions = async () => {
  try {
    await auth.initialize();
    const res = await auth.authenticatedFetch('/job-positions');
    if (!res.ok) throw new Error('Failed to load job positions');
    const data = await res.json();
    // API returns { data: [...] }
    positions.value = data.data || data;
    if (positions.value.length && !select.value) select.value = String(positions.value[0].id);
  } catch (err) {
    console.error(err);
  }
};

const profile = reactive({
  first_name: "",
  last_name: "",
  dob: "",
  address_line_1: "",
  address_line_2: "",
  postcode: "",
  city: "",
  state: "",
  country: "",
  id_type: "",
  id_number: "",
  email: "",
  phone: "",
  photo_url: "",
});

const photoFile = ref<File | null>(null);
const photoPreview = ref<string | null>(null);

const loadProfile = async () => {
  await auth.initialize();
  try {
    const res = await auth.authenticatedFetch("/profile");
    if (!res.ok) throw new Error("Failed to load profile");
    const data = await res.json();
    const d = data.detail || {};
    const u = data.user || {};
    profile.first_name = d.first_name || u.first_name || "";
    profile.last_name = d.last_name || u.last_name || "";
    profile.dob = d.dob || u.dob || "";
    profile.address_line_1 = d.address_line_1 || u.address_line_1 || "";
    profile.address_line_2 = d.address_line_2 || u.address_line_2 || "";
    profile.postcode = d.postcode || u.postcode || "";
    profile.city = d.city || u.city || "";
    profile.state = d.state || u.state || "";
    profile.country = d.country || u.country || "";
    profile.id_type = d.id_type || u.id_type || "";
    profile.id_number = d.id_number || u.id_number || "";
    profile.email = u.email || auth.user?.email || "";
    profile.phone = u.phone || auth.user?.phone || "";
    profile.photo_url = data.photo_url || (d.photo_path ? d.photo_path : null) || auth.user?.photo_url || "";
    photoPreview.value = profile.photo_url || null;
  } catch (err) {
    console.error(err);
  }
};

const requiredFields = [
  "first_name",
  "last_name",
  "dob",
  "address_line_1",
  "postcode",
  "city",
  "state",
  "country",
  "id_type",
  "id_number",
  "photo_url",
];

const completionPercent = computed(() => {
  const total = requiredFields.length;
  let filled = 0;
  for (const f of requiredFields) {
    const v = (profile as any)[f];
    if (v && String(v).trim() !== "") filled++;
  }
  return Math.round((filled / total) * 100);
});

const onPhotoChange = (e: Event) => {
  const input = e.target as HTMLInputElement;
  if (input.files && input.files[0]) {
    photoFile.value = input.files[0];
    photoPreview.value = URL.createObjectURL(photoFile.value);
  }
};

const saveProfile = async () => {
  try {
    let body: FormData | string;
    let options: any = { method: "POST" };

    if (photoFile.value) {
      const fd = new FormData();
      for (const k of Object.keys(profile)) {
        if (k === "photo_url" || k === "email" || k === "phone") continue;
        fd.append(k, (profile as any)[k] || "");
      }
      fd.append("photo", photoFile.value);
      body = fd;
      options.body = body;
    } else {
      const payload: Record<string, any> = {};
      for (const k of Object.keys(profile)) {
        if (k === "photo_url" || k === "email" || k === "phone") continue;
        payload[k] = (profile as any)[k] || null;
      }
      body = JSON.stringify(payload);
      options.body = body;
    }

    const res = await auth.authenticatedFetch("/profile", options);
    if (!res.ok) throw new Error("Failed to save profile");
    const data = await res.json();
    const u = data.user || {};
    const d = data.detail || {};
    profile.photo_url = data.photo_url || d.photo_path || u.photo_path || profile.photo_url;
    photoPreview.value = profile.photo_url || photoPreview.value;
    alert("Profile saved");
  } catch (err: any) {
    console.error(err);
    alert(err?.message || "Failed to save profile");
  }
};

const deleteAccount = async () => {
  if (!confirm("Are you sure you want to delete your account? This cannot be undone.")) return;
  try {
    const res = await auth.authenticatedFetch("/profile", { method: "DELETE" });
    if (res.status === 204) {
      auth.clearSession();
      window.location.href = "/";
    } else {
      throw new Error("Failed to delete account");
    }
  } catch (err) {
    console.error(err);
    alert("Failed to delete account");
  }
};

onMounted(() => {
  loadProfile();
  loadPositions();
});
</script>

<template>
  <div class="flex items-center mt-8 intro-y">
    <h2 class="mr-auto text-lg font-medium">Update Profile</h2>
  </div>
  <div class="mt-3 mb-4">
    <div class="w-full bg-slate-100 h-3 rounded overflow-hidden">
      <div :style="{ width: completionPercent + '%' }" class="h-3 bg-primary"></div>
    </div>
    <div class="text-sm mt-1">Profile completion: {{ completionPercent }}%</div>
  </div>
  <div class="grid grid-cols-12 gap-6">
    <!-- BEGIN: Profile Menu -->
    <div
      class="flex flex-col-reverse col-span-12 lg:col-span-4 2xl:col-span-3 lg:block"
    >
      <div class="mt-5 intro-y box">
        <div class="relative flex items-center p-5">
          <div class="w-12 h-12 image-fit">
            <img
              alt="Profile"
              class="rounded-full"
              :src="photoPreview || profile.photo_url || fakerData[0].photos[0]"
            />
          </div>
          <div class="ml-4 mr-auto">
            <div class="text-base font-medium">{{ auth.user?.name || fakerData[0].users[0].name }}</div>
            <div class="text-slate-500">{{ fakerData[0].jobs[0] }}</div>
          </div>
          <Menu>
            <Menu.Button tag="a" class="block w-5 h-5" href="#">
              <Lucide icon="MoreHorizontal" class="w-5 h-5 text-slate-500" />
            </Menu.Button>
            <Menu.Items class="w-56">
              <Menu.Header> Export Options</Menu.Header>
              <Menu.Divider />
              <Menu.Item>
                <Lucide icon="Activity" class="w-4 h-4 mr-2" />
                English
              </Menu.Item>
              <Menu.Item>
                <Lucide icon="Box" class="w-4 h-4 mr-2" />
                Indonesia
                <div
                  class="px-1 ml-auto text-xs text-white rounded-full bg-danger"
                >
                  10
                </div>
              </Menu.Item>
              <Menu.Item>
                <Lucide icon="Layout" class="w-4 h-4 mr-2" />
                English
              </Menu.Item>
              <Menu.Item>
                <Lucide icon="Sidebar" class="w-4 h-4 mr-2" />
                Indonesia
              </Menu.Item>
              <Menu.Divider />
              <Menu.Footer>
                <Button variant="primary" type="button" class="px-2 py-1">
                  Settings
                </Button>
                <Button
                  variant="secondary"
                  type="button"
                  class="px-2 py-1 ml-auto"
                >
                  View Profile
                </Button>
              </Menu.Footer>
            </Menu.Items>
          </Menu>
        </div>
        <div class="p-5 border-t border-slate-200/60 dark:border-darkmode-400">
          <a class="flex items-center font-medium text-primary" href="#">
            <Lucide icon="Menu" class="w-4 h-4 mr-2" /> Menu
          </a>
          <a class="flex items-center mt-5" href="#">
            <Lucide icon="Activity" class="w-4 h-4 mr-2" /> Personal Information
          </a>
          <a class="flex items-center mt-5" href="#">
            <Lucide icon="Box" class="w-4 h-4 mr-2" /> Account Settings
          </a>
          <a class="flex items-center mt-5" href="#">
            <Lucide icon="Lock" class="w-4 h-4 mr-2" /> Change Password
          </a>
          <a class="flex items-center mt-5" href="#">
            <Lucide icon="CreditCard" class="w-4 h-4 mr-2" /> Saved Payments
          </a>
        </div>
        <div class="p-5 border-t border-slate-200/60 dark:border-darkmode-400">
          <a class="flex items-center" href="">
            <Lucide icon="Activity" class="w-4 h-4 mr-2" /> Email Settings
          </a>
          <a class="flex items-center mt-5" href="">
            <Lucide icon="Box" class="w-4 h-4 mr-2" /> Saved Credit Cards
          </a>
          <a class="flex items-center mt-5" href="">
            <Lucide icon="Lock" class="w-4 h-4 mr-2" /> Social Networks
          </a>
          <a class="flex items-center mt-5" href="">
            <Lucide icon="Settings" class="w-4 h-4 mr-2" /> Tax Information
          </a>
        </div>
        <div
          class="flex p-5 border-t border-slate-200/60 dark:border-darkmode-400"
        >
          <Button variant="primary" type="button" class="px-2 py-1">
            New Group
          </Button>
          <Button
            variant="outline-secondary"
            type="button"
            class="px-2 py-1 ml-auto"
          >
            New Quick Link
          </Button>
        </div>
      </div>
    </div>
    <!-- END: Profile Menu -->
    <div class="col-span-12 lg:col-span-8 2xl:col-span-9">
      <!-- BEGIN: Display Information -->
      <div class="intro-y box lg:mt-5">
        <div
          class="flex items-center p-5 border-b border-slate-200/60 dark:border-darkmode-400"
        >
          <h2 class="mr-auto text-base font-medium">Display Information</h2>
        </div>
        <div class="p-5">
          <div class="flex flex-col xl:flex-row">
            <div class="flex-1 mt-6 xl:mt-0">
              <div class="grid grid-cols-12 gap-x-5">
                <div class="col-span-12 2xl:col-span-6">
                  <div>
                    <FormLabel htmlFor="update-display-name">Display Name</FormLabel>
                    <FormInput id="update-display-name" type="text" placeholder="Display name" :value="auth.user?.name || ''" disabled />
                  </div>
                  <div class="mt-3">
                    <FormLabel htmlFor="update-email">Email</FormLabel>
                    <FormInput id="update-email" type="text" placeholder="Email" :value="profile.email" disabled />
                  </div>
                </div>
                <div class="col-span-12 2xl:col-span-6">
                  <div class="mt-3 2xl:mt-0">
                    <FormLabel htmlFor="job-position">
                      Position
                    </FormLabel>
                          <TomSelect id="job-position" v-model="select" class="w-full">
                            <option v-for="p in positions" :key="p.id" :value="String(p.id)">
                              {{ p.code ? (p.code + ' - ') : '' }}{{ p.title }}
                            </option>
                          </TomSelect>
                  </div>
                  <div class="mt-3">
                  <FormLabel htmlFor="update-phone-number">Phone Number</FormLabel>
                  <FormInput id="update-phone-number" type="text" :value="profile.phone" disabled />
                </div>
                </div>
                <div class="mt-3 col-span-6">
                  <FormLabel htmlFor="update-address-line-1">Address Line 1</FormLabel>
                  <FormInput id="update-address-line-1" v-model="profile.address_line_1" type="text" placeholder="Address line 1" />
                </div>
                <div class="mt-3 col-span-6">
                  <FormLabel htmlFor="update-address-line-2">Address Line 2</FormLabel>
                  <FormInput id="update-address-line-2" v-model="profile.address_line_2" type="text" placeholder="Address line 2" />
                </div>
                <div class="mt-3 col-span-3">
                  <FormLabel htmlFor="update-profile-form-city">City</FormLabel>
                  <FormInput id="update-profile-form-city" v-model="profile.city" type="text" placeholder="City" />
                </div>
                <div class="mt-3 col-span-3">
                  <FormLabel htmlFor="update-profile-form-state">State</FormLabel>
                  <FormInput id="update-profile-form-state" v-model="profile.state" type="text" placeholder="State" />
                </div>
                <div class="mt-3 col-span-3">
                  <FormLabel htmlFor="update-profile-form-postcode">Post Code</FormLabel>
                  <FormInput id="update-profile-form-postcode" v-model="profile.postcode" type="text" placeholder="Post code" />
                </div>
                <div class="mt-3 col-span-3">
                  <FormLabel htmlFor="update-profile-form-country">Country</FormLabel>
                  <FormInput id="update-profile-form-country" v-model="profile.country" type="text" placeholder="Country" />
                </div>
              </div>
              <Button variant="primary" type="button" class="w-20 mt-3" @click="saveProfile">Save</Button>
            </div>
            <div class="mx-auto w-52 xl:mr-0 xl:ml-6">
              <div
                class="p-5 border-2 border-dashed rounded-md shadow-sm border-slate-200/60 dark:border-darkmode-400"
              >
                <div class="relative h-40 mx-auto cursor-pointer image-fit zoom-in">
                  <img class="rounded-md" alt="Profile photo" :src="photoPreview || profile.photo_url || fakerData[0].photos[0]" />
                </div>
                <div class="relative mx-auto mt-5 cursor-pointer">
                  <Button variant="primary" type="button" class="w-full">Change Photo</Button>
                  <FormInput type="file" class="absolute top-0 left-0 w-full h-full opacity-0" @change="onPhotoChange" />
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- END: Display Information -->
      <!-- BEGIN: Personal Information -->
      <div class="mt-5 intro-y box">
        <div
          class="flex items-center p-5 border-b border-slate-200/60 dark:border-darkmode-400"
        >
          <h2 class="mr-auto text-base font-medium">Personal Information</h2>
        </div>
        <div class="p-5">
          <div class="grid grid-cols-12 gap-x-5">
            <div class="col-span-12 xl:col-span-6">
              <div>
                <FormLabel htmlFor="update-profile-form-6">Email</FormLabel>
                <FormInput id="update-profile-form-6" type="text" placeholder="Email" :value="profile.email" disabled />
              </div>
              <div class="mt-3">
                <FormLabel htmlFor="update-profile-form-7">First Name</FormLabel>
                <FormInput id="update-profile-form-7" v-model="profile.first_name" type="text" placeholder="First name" />
              </div>
              <div class="mt-3">
                <FormLabel htmlFor="update-profile-form-14">Last Name</FormLabel>
                <FormInput id="update-profile-form-14" v-model="profile.last_name" type="text" placeholder="Last name" />
              </div>
              <div class="mt-3">
                <FormLabel htmlFor="update-profile-form-8">ID Type</FormLabel>
                <TomSelect id="update-profile-form-8" class="w-full" v-model="profile.id_type">
                  <option value="">Select</option>
                  <option value="passport">Passport</option>
                  <option value="national_id">GOV ID</option>
                  <option value="driver_license">Driver License</option>
                </TomSelect>
              </div>
              <div class="mt-3">
                <FormLabel htmlFor="update-profile-form-9">ID Number</FormLabel>
                <FormInput id="update-profile-form-9" v-model="profile.id_number" type="text" placeholder="ID number" />
              </div>
            </div>
            <div class="col-span-12 xl:col-span-6">
              <div class="mt-3 xl:mt-0">
                <FormLabel htmlFor="update-profile-form-10">Phone Number</FormLabel>
                <FormInput id="update-profile-form-10" type="text" :value="profile.phone" disabled />
              </div>
            </div>
          </div>
          <div class="flex justify-end mt-4">
            <Button variant="primary" type="button" class="w-20 mr-3" @click="saveProfile">Save</Button>
            <a href="#" class="flex items-center text-danger" @click.prevent="deleteAccount">
              <Lucide icon="Trash2" class="w-4 h-4 mr-1" /> Delete Account
            </a>
          </div>
        </div>
      </div>
      <!-- END: Personal Information -->
    </div>
  </div>
</template>
