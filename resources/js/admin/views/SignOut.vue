<script setup>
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
  if (!token) return;
  store.dispatch('auth/setToken', null);
  store.dispatch('auth/setUser', null);
  await api.removeToken(token.accessToken);
  loading.close();
};

revokeToken().finally(router.replace('/signin'));
</script>

<template>
  <div />
</template>
