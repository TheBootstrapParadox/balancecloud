<script setup lang="ts">
import { ref, watch, computed } from 'vue';
import { useRoute, useRouter } from 'vue-router';

import store from '@/admin/store/index.js';

import Menubar from 'primevue/menubar';
import Button from 'primevue/button';
import Menu from 'primevue/menu';
import Avatar from 'primevue/avatar';

const route = useRoute();
const router = useRouter();

const isAuthenticated = ref(store.getters['auth/isAuthenticated']);
const activeTab = ref(isAuthenticated.value ? route.path : 'signin');
const menu = ref();

// Get current user from store
const currentUser = computed(() => store.getters['auth/user']);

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

// User dropdown menu items
const userMenuItems = ref([
  {
    label: 'Profile',
    icon: 'pi pi-user',
    command: () => {
      // TODO: Navigate to profile page when implemented
      console.log('Navigate to profile');
    }
  },
  {
    label: 'Settings',
    icon: 'pi pi-cog',
    command: () => {
      // TODO: Navigate to settings page when implemented
      console.log('Navigate to settings');
    }
  },
  {
    separator: true
  },
  {
    label: 'Sign Out',
    icon: 'pi pi-sign-out',
    command: () => router.push('/signout')
  }
]);

const toggleUserMenu = (event) => {
  menu.value.toggle(event);
};

watch(() => route.path, (path) => {
  activeTab.value = path;
}, {
  immediate: true
});

watch(() => store.getters['auth/isAuthenticated'], (val) => {
  isAuthenticated.value = val;
  console.debug('isAuthenticated updated:', val);
}, {
  immediate: true
});

watch(() => store.getters['auth/user'], (user) => {
  console.debug('user updated:', user);
}, {
  immediate: true
});

const doChangeView = (key) => {
console.log(key);
  //router.push(key);
};
</script>

<template>
  <Menubar :model="menuItems" @select="doChangeView" class="admin-header">
    <template #item="{ item, props }">
        <router-link v-if="item.to" v-slot="{ href, navigate }" :to="item.to" custom>
            <a :href="href" @click="navigate" class="p-menuitem-link px-4 py-3 hover:bg-gray-100 transition-colors">
                <span :class="item.icon" class="mr-3" />
                <span class="font-medium">{{ item.label }}</span>
            </a>
        </router-link>
        <a v-else @click="(event) => item.command && item.command({ originalEvent: event, item })" class="p-menuitem-link px-4 py-3 hover:bg-gray-100 transition-colors cursor-pointer">
            <span :class="item.icon" class="mr-3" />
            <span class="font-medium">{{ item.label }}</span>
        </a>
    </template>

    <template #end>
      <div v-if="isAuthenticated" class="flex items-center gap-4">
        <!-- User info and dropdown -->
        <div class="flex items-center">
          <span class="text-sm text-gray-600 mr-3">
            Welcome, {{ currentUser?.name || currentUser?.username || 'User' }}
          </span>
          <Button
            @click="toggleUserMenu"
            class="p-button-text p-button-rounded"
            aria-haspopup="true"
            aria-controls="user-menu"
          >
            <Avatar
              :label="(currentUser?.name || currentUser?.username || 'U').charAt(0).toUpperCase()"
              class="mr-2"
              size="normal"
              shape="circle"
            />
            <i class="pi pi-angle-down ml-2"></i>
          </Button>

          <Menu
            ref="menu"
            id="user-menu"
            :model="userMenuItems"
            :popup="true"
            class="w-48"
          />
        </div>
      </div>

      <div v-else class="flex items-center">
        <Button
          @click="() => router.push('/signin')"
          class="p-button-outlined"
          label="Sign In"
          icon="pi pi-sign-in"
        />
      </div>
    </template>
  </Menubar>
</template>

<style scoped>
.admin-header :deep(.p-menubar) {
  border-radius: 0;
  border-left: none;
  border-right: none;
  border-top: none;
}

.admin-header :deep(.p-menubar-root-list > .p-menuitem) {
  margin-right: 0.5rem;
}

.admin-header :deep(.p-menubar-root-list > .p-menuitem:not(:last-child)) {
  border-right: 1px solid #e5e7eb;
  margin-right: 1rem;
  padding-right: 1rem;
}

.admin-header :deep(.p-menuitem-link) {
  border-radius: 0.375rem;
  transition: all 0.2s ease;
}

.admin-header :deep(.p-menuitem-link:hover) {
  background-color: #f3f4f6;
  transform: translateY(-1px);
}

.admin-header :deep(.p-menubar-end) {
  margin-left: auto;
}
</style>
