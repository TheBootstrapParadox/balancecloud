<script setup>
import { ref, onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { useToast } from 'primevue/usetoast';
import Card from 'primevue/card';
import Button from 'primevue/button';
import InputText from 'primevue/inputtext';
import FloatLabel from 'primevue/floatlabel';
import Toast from 'primevue/toast';
import api from '@/admin/api.js';

const route = useRoute();
const router = useRouter();
const toast = useToast();

const user = ref(null);
const loading = ref(true);
const saving = ref(false);

// Form data
const formData = ref({
  username: '',
  name: '',
  email: ''
});

const loadUser = async () => {
  try {
    loading.value = true;
    const { data } = await api.get(`admin/users/${route.params.id}`);
    user.value = data;

    // Populate form data
    formData.value = {
      username: data.username || '',
      name: data.name || '',
      email: data.email || ''
    };
  } catch (error) {
    console.error('Error loading user:', error);
    toast.add({
      severity: 'error',
      summary: 'Error',
      detail: 'Failed to load user details',
      life: 3000
    });
  } finally {
    loading.value = false;
  }
};

const saveUser = async () => {
  try {
    saving.value = true;

    // Validate required fields
    if (!formData.value.username.trim()) {
      toast.add({
        severity: 'error',
        summary: 'Validation Error',
        detail: 'Username is required',
        life: 3000
      });
      return;
    }

    if (!formData.value.email.trim()) {
      toast.add({
        severity: 'error',
        summary: 'Validation Error',
        detail: 'Email address is required',
        life: 3000
      });
      return;
    }

    // Basic email validation
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(formData.value.email)) {
      toast.add({
        severity: 'error',
        summary: 'Validation Error',
        detail: 'Please enter a valid email address',
        life: 3000
      });
      return;
    }

    await api.put(`admin/users/${route.params.id}`, formData.value);

    toast.add({
      severity: 'success',
      summary: 'Success',
      detail: 'User updated successfully',
      life: 3000
    });

    // Navigate back to user details
    router.push(`/users/${route.params.id}`);
  } catch (error) {
    console.error('Error saving user:', error);
    toast.add({
      severity: 'error',
      summary: 'Error',
      detail: error.response?.data?.message || 'Failed to update user',
      life: 3000
    });
  } finally {
    saving.value = false;
  }
};

const cancelEdit = () => {
  router.push(`/users/${route.params.id}`);
};

onMounted(() => {
  loadUser();
});
</script>

<template>
  <article class="user-edit p-4">
    <!-- Header with navigation -->
    <div class="flex justify-between items-center mb-6">
      <div class="flex items-center gap-4">
        <Button
          icon="pi pi-arrow-left"
          text
          @click="cancelEdit"
          class="text-gray-600 hover:text-gray-800"
          title="Back to User Details"
        />
        <h1 class="text-3xl font-bold text-gray-800">Edit User</h1>
      </div>
    </div>

    <!-- Loading state -->
    <div v-if="loading" class="flex justify-center items-center h-64">
      <i class="pi pi-spin pi-spinner text-4xl text-blue-500"></i>
    </div>

    <!-- Edit Form -->
    <div v-else-if="user" class="max-w-2xl">
      <Card>
        <template #title>
          <div class="flex items-center gap-3">
            <i class="pi pi-user text-2xl text-blue-500"></i>
            <span>User Information</span>
          </div>
        </template>
        <template #content>
          <form @submit.prevent="saveUser" class="space-y-6">
            <!-- User ID (read-only) -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">User ID</label>
              <InputText
                :value="user.id"
                readonly
                class="w-full font-mono bg-gray-50"
              />
              <small class="text-gray-500">User ID cannot be changed</small>
            </div>

            <!-- Username -->
            <FloatLabel>
              <InputText
                id="username"
                v-model="formData.username"
                class="w-full"
                :class="{ 'p-invalid': !formData.username.trim() }"
                required
              />
              <label for="username">Username *</label>
            </FloatLabel>

            <!-- Full Name -->
            <FloatLabel>
              <InputText
                id="name"
                v-model="formData.name"
                class="w-full"
              />
              <label for="name">Full Name</label>
            </FloatLabel>

            <!-- Email Address -->
            <FloatLabel>
              <InputText
                id="email"
                v-model="formData.email"
                type="email"
                class="w-full"
                :class="{ 'p-invalid': !formData.email.trim() }"
                required
              />
              <label for="email">Email Address *</label>
            </FloatLabel>

            <!-- Action Buttons -->
            <div class="flex gap-3 pt-4">
              <Button
                type="submit"
                label="Save Changes"
                icon="pi pi-check"
                :loading="saving"
                :disabled="saving"
                class="flex-1"
              />
              <Button
                type="button"
                label="Cancel"
                icon="pi pi-times"
                severity="secondary"
                @click="cancelEdit"
                :disabled="saving"
                class="flex-1"
              />
            </div>
          </form>
        </template>
      </Card>
    </div>

    <!-- Error state -->
    <div v-else class="text-center py-8">
      <i class="pi pi-exclamation-triangle text-4xl text-red-500 mb-4"></i>
      <p class="text-gray-600">Failed to load user details.</p>
      <Button
        icon="pi pi-refresh"
        label="Retry"
        text
        size="small"
        @click="loadUser"
        title="Retry Loading"
        class="mt-4 text-blue-600 hover:bg-blue-50"
      />
    </div>

    <Toast />
  </article>
</template>
