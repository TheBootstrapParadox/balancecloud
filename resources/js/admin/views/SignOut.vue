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
const failed = ref(false);

// The local session is cleared only when the server has answered. If the request fails, the
// jwt_token cookie may still be valid, so the page says so and offers a retry (BAL-44).
const signOut = async () => {
  isLoading.value = true;
  failed.value = false;
  try {
    await api.removeToken();
    authStore.clearSession();
    toast.add({ severity: 'success', summary: 'Signed Out', detail: 'You have been successfully signed out.', life: 3000 });
    setTimeout(() => router.replace('/signin'), 1000);
  } catch (error) {
    if (error.response?.status === 401) {
      // The cookie's token was already invalid. The server has expired the cookie, so the session is over.
      authStore.clearSession();
      toast.add({ severity: 'info', summary: 'Signed Out', detail: 'Your session had already ended.', life: 3000 });
      setTimeout(() => router.replace('/signin'), 1000);
      return;
    }
    console.error('Error during sign out:', error);
    failed.value = true;
  } finally {
    isLoading.value = false;
  }
};

onMounted(() => {
  signOut();
});
</script>

<template>
  <div v-if="isLoading" class="fixed inset-0 bg-black bg-opacity-70 flex items-center justify-center z-50">
    <div class="bg-white p-6 rounded-lg shadow-lg flex flex-col items-center gap-4">
      <ProgressSpinner style="width: 50px; height: 50px" stroke-width="4" />
      <p class="text-lg font-medium">Signing out...</p>
    </div>
  </div>
  <div v-else-if="failed" class="fixed inset-0 bg-black bg-opacity-70 flex items-center justify-center z-50">
    <div class="bg-white p-6 rounded-lg shadow-lg flex flex-col items-center gap-4 max-w-md text-center">
      <p class="text-lg font-medium">Sign-out did not finish.</p>
      <p>Your session may still be active on this browser. Try again.</p>
      <button type="button" class="px-4 py-2 rounded bg-slate-800 text-white" @click="signOut">Try again</button>
    </div>
  </div>
</template>
