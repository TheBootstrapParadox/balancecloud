<script setup lang="ts">
import { ref, watch } from 'vue';
import { useRoute, useRouter } from 'vue-router';

import store from '@/admin/store/index.js';

import Menubar from 'primevue/menubar';

const route = useRoute();
const router = useRouter();

const isAuthenticated = ref(store.getters['auth/isAuthenticated']);
const activeTab = ref(isAuthenticated.value ? route.path : 'signin');

const menuItems = ref([
  {
    label: 'Dashboard',
    icon: 'pi pi-home',
    command: () => router.push( '/' )
  },
  {
    label: 'Users',
    icon: 'pi pi-users',
    command: () => router.push( '/users' )
  },
  {
    label: 'Accounts',
    icon: 'pi pi-money-bill',
    command: () => router.push( '/accounts' )
  },
  {
    label: 'Transactions',
    icon: 'pi pi-exchange',
    command: () => router.push( '/transactions' )
  },
  {
    label: 'Contact Requests',
    icon: 'pi pi-envelope',
    command: () => router.push( '/contacts' )
  },
  {
    label: "What's New",
    icon: 'pi pi-info',
    command: () => router.push( '/whatsnew' )
  }
]);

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
console.log(key);
  //router.push(key);
};
</script>

<template>
  <Menubar :model="menuItems" @select="doChangeView">
    <template #item="{ item }">
        <router-link v-if="item.to" v-slot="{ href, navigate }" :to="item.to" custom class="cursor-pointer">
            <a :href="href" @click="navigate" class="cursor-pointer">
                <span :class="item.icon" class="mr-2" />
                <span>{{ item.label }}</span>
            </a>
        </router-link>
        <a v-else :href="item.url" :target="item.target" class="cursor-pointer">
            <span :class="item.icon" class="mr-2" />
            <span>{{ item.label }}</span>
        </a>
      </template>
    <template #end>
      <Button
      />
    </template>
  </Menubar>
</template>
