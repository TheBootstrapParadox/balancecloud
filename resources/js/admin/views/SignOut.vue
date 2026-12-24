<script setup>
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import { useAuthStore } from '@/admin/store/auth.js';
import { useToast } from 'primevue/usetoast';
import ProgressSpinner from 'primevue/progressspinner';

import api from '@/admin/api.js';

const router = useRouter();
const authStore = useAuthStore();
const toast = useToast();
const isLoading = ref(true);

const revokeToken = async () => {
  try {
    // Clear the local session first. The server revokes the cookie's token and clears the cookie.
    authStore.clearSession();
    await api.removeToken();

    toast.add({
      severity: 'success',
      summary: 'Signed Out',
      detail: 'You have been successfully signed out.',
      life: 3000
    });
  } catch (error) {
    console.error('Error during sign out:', error);
    toast.add({
      severity: 'warn',
      summary: 'Sign Out Complete',
      detail: 'Signed out locally (server error occurred).',
      life: 3000
    });
  } finally {
    isLoading.value = false;
  }
};

onMounted(() => {
  revokeToken().finally(() => {
    setTimeout(() => router.replace('/signin'), 1000);
  });
});
</script>

<template>
  <div v-if="isLoading" class="fixed inset-0 bg-black bg-opacity-70 flex items-center justify-center z-50">
    <div class="bg-white p-6 rounded-lg shadow-lg flex flex-col items-center gap-4">
      <ProgressSpinner style="width: 50px; height: 50px" stroke-width="4" />
      <p class="text-lg font-medium">Signing out...</p>
    </div>
  </div>
</template>
