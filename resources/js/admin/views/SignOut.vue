<script setup>
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import { useStore } from 'vuex';
import { useToast } from 'primevue/usetoast';
import ProgressSpinner from 'primevue/progressspinner';

import api from '@/admin/api.js';

const router = useRouter();
const store = useStore();
const toast = useToast();
const isLoading = ref(true);

const revokeToken = async () => {
  try {
    const token = store.getters['auth/token'];

    // Clear auth state first
    store.dispatch('auth/setToken', null);
    store.dispatch('auth/setUser', null);

    // Clear JWT cookie
    document.cookie = 'jwt_token=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/; SameSite=Strict';

    // Try to revoke token on server if we have one
    if (token?.accessToken) {
      await api.removeToken(token.accessToken);
    }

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
