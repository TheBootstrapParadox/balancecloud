<script setup lang="ts">
import { useStore } from 'vuex';
import AppLayout from '@/lib/sakai-vue/AppLayout.vue';
const store = useStore();
store.dispatch('auth/init');
</script>

<template>
  <AppLayout />
</template>
