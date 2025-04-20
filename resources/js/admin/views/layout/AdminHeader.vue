<script setup>
import { ref, watch } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import store from '@/admin/store/index.js';

const route = useRoute();
const router = useRouter();

const isAuthenticated = ref(store.getters['auth/isAuthenticated']);
const activeTab = ref(isAuthenticated.value ? route.path : 'signin');

watch(() => route.path, (path) => {
  activeTab.value = path;
}, {
  immediate: true
});

watch(isAuthenticated, (val) => {
  console.debug('isAuthenticated11', val);
}, {
  immediate: true
});

const doChangeView = (key) => {
  router.push(key);
};
</script>

<template>
  <el-header>
    <el-row align="middle">
      <el-col :span="6">
        <h2>Admin</h2>
      </el-col>
      <el-col :span="18">
        <el-menu :default-active="activeTab" mode="horizontal" @select="doChangeView">
          <el-menu-item v-if="isAuthenticated" index="/">Dashboard</el-menu-item>
          <el-menu-item v-if="isAuthenticated" index="/users">Users</el-menu-item>
          <el-menu-item v-if="isAuthenticated" index="/accounts">Accounts</el-menu-item>
          <el-menu-item v-if="isAuthenticated" index="/transactions">Transactions</el-menu-item>
          <el-menu-item v-if="isAuthenticated" index="/contacts">Contact Requests</el-menu-item>
          <el-menu-item v-if="isAuthenticated" index="/whatsnew">What's New</el-menu-item>
          <div class="flex-grow" />
          <el-menu-item v-if="!isAuthenticated" index="/signin">Sign In</el-menu-item>
          <el-menu-item v-if="isAuthenticated" index="/signout">Sign out</el-menu-item>
        </el-menu>
      </el-col>
    </el-row>
  </el-header>
</template>

<style scoped lang="scss">
:root {
  --el-menu-text-color: $
}
.flex-grow {
  flex-grow: 1
}
</style>
