<script setup>
import { ref } from 'vue';
import store from '@/admin/store/index.js';

const isAuthenticated = ref(store.getters['auth/isAuthenticated']);
</script>

<template>
  <el-header>
    <el-row align="middle">
      <el-col :span="6">
        <h2>Admin</h2>
      </el-col>
      <el-col :span="18">
        <el-menu v-if="isAuthenticated" mode="horizontal">
          <el-menu-item>Dashboard</el-menu-item>
          <el-menu-item>Users</el-menu-item>
          <el-menu-item>Accounts</el-menu-item>
          <el-menu-item>Transactions</el-menu-item>
          <el-menu-item>Contact Requests</el-menu-item>
          <el-menu-item>What's New</el-menu-item>
        </el-menu>
      </el-col>
    </el-row>
  </el-header>
</template>
