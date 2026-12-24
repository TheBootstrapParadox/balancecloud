<script setup lang="ts">
import { onMounted } from 'vue';
import { useAuthStore } from '@/admin/store/auth.js';
import { useToast } from 'primevue/usetoast';
import AdminHeader from './AdminHeader.vue';
import Toast from 'primevue/toast';
import api from '@/admin/api.js';

const authStore = useAuthStore();
const toast = useToast();

onMounted(() => {
  authStore.init();
  // Set toast instance for API error handling
  api.setToastInstance(toast);
});
</script>

<template>
  <AdminHeader />
  <div class="container mx-auto">
    <router-view />
  </div>
  <Toast />
</template>
