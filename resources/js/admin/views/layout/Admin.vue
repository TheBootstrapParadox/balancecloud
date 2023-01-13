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

<script setup>
import AdminHeader from '@/admin/views/layout/AdminHeader.vue';
import store from '@/admin/store/index.js';

store.dispatch('auth/init');
</script>
