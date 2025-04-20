<script setup>
import store from '@/admin/store/index.js';

import AdminHeader from './AdminHeader.vue';

store.dispatch('auth/init');
</script>

<template>
  <el-container>
    <admin-header />
    <el-main>
      <router-view />
    </el-main>

    <el-footer>

    </el-footer>
  </el-container>
</template>
