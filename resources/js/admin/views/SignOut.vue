<script setup>
import { onMounted } from 'vue';
import { useRouter } from 'vue-router';
import { useStore } from 'vuex';
import { ElLoading } from 'element-plus';

import api from '@/admin/api.js';

const router = useRouter();
const store = useStore();

const loading = ElLoading.service({
  lock: true,
  text: 'Loading',
  background: 'rgba(0, 0, 0, 0.7)'
});

const revokeToken = async () => {
  const token = store.getters['auth/token'];
  const { protocol, host } = window.location;
  try {
    await api.delete(`${protocol}//${host}/oauth/tokens/${token.accessToken}`);
    store.dispatch('auth/setToken', null);
    store.dispatch('auth/setUser', null);
  } catch (error) {
    console.error(error);
  }
  loading.close();
};

onMounted(() => {
  revokeToken().then(router.replace('/signin'));
});
</script>

<template>
  <div />
</template>
