<script setup lang="ts">
import { ref, watch, computed, onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';

import store from '@/admin/store/index.js';

import Menubar from 'primevue/menubar';
import Button from 'primevue/button';
import Menu from 'primevue/menu';
import Avatar from 'primevue/avatar';

const route = useRoute();
const router = useRouter();

// Use computed properties for reactive authentication state
const isAuthenticated = computed(() => store.getters['auth/isAuthenticated']);
const currentUser = computed(() => store.getters['auth/user']);
const currentToken = computed(() => store.getters['auth/token']);

const activeTab = ref(isAuthenticated.value ? route.path : 'signin');
const menu = ref();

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
    icon: 'pi pi-credit-card',
    command: () => router.push( '/transactions' )
  },
  {
    label: 'Contact Requests',
    icon: 'pi pi-envelope',
    command: () => router.push( '/contacts' )
  },
  {
    label: "What's New",
    icon: 'pi pi-info-circle',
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

// Method to check if user is still authenticated
const checkAuthenticationStatus = () => {
  const token = store.getters['auth/token'];
  const user = store.getters['auth/user'];

  // If we have no token or user, we're not authenticated
  if (!token || !user) {
    console.debug('No token or user found, clearing auth state');
    store.dispatch('auth/setToken', null);
    store.dispatch('auth/setUser', null);
    return false;
  }

  // Check if token is expired (basic check)
  try {
    if (token.accessToken) {
      const payload = JSON.parse(atob(token.accessToken.split('.')[1]));
      const currentTime = Date.now() / 1000;

      if (payload.exp && payload.exp < currentTime) {
        console.debug('Token is expired, clearing auth state');
        store.dispatch('auth/setToken', null);
        store.dispatch('auth/setUser', null);
        return false;
      }
    }
  } catch (error) {
    console.error('Error checking token expiration:', error);
    // If we can't parse the token, assume it's invalid
    store.dispatch('auth/setToken', null);
    store.dispatch('auth/setUser', null);
    return false;
  }

  return true;
};

watch(() => route.path, (path) => {
  activeTab.value = path;
}, {
  immediate: true
});

// Watch for authentication changes and redirect if needed
watch(() => store.getters['auth/isAuthenticated'], (isAuth) => {
  console.debug('Authentication state changed: is =', isAuth);
  if (!isAuth && !['/signin', '/signout'].includes(route.path)) {
    console.debug('User is not authenticated, redirecting to signin');
    router.push('/signin');
  }
}, {
  immediate: true
});

// Watch for token changes to detect expiration
watch(() => store.getters['auth/token'], (token) => {
  console.debug('Token changed:', token ? 'Present' : 'Null');
}, {
  immediate: true
});

// Check authentication status when component mounts
onMounted(() => {
  console.debug('AdminHeader mounted, checking authentication status');
  checkAuthenticationStatus();
});

const doChangeView = (key) => {
  console.log(key);
  //router.push(key);
};
</script>

<template>
  <div class="admin-header">
    <Menubar :model="menuItems" class="main-menu">
      <template #start>
        <span class="app-title">Balance Cloud Admin</span>
      </template>

      <template #end>
        <div v-if="isAuthenticated" class="user-menu-container">
          <div class="welcome-text">
            Welcome, {{ currentUser?.name || 'User' }}
          </div>
          <Button
            @click="toggleUserMenu"
            severity="secondary"
            text
            class="user-menu-button"
          >
            <Avatar
              :label="currentUser?.name?.charAt(0) || 'U'"
              class="mr-2"
              size="small"
              style="background-color: var(--primary-color); color: white;"
            />
            <i class="pi pi-chevron-down"></i>
          </Button>
          <Menu
            ref="menu"
            :model="userMenuItems"
            :popup="true"
            class="user-dropdown-menu"
          />
        </div>
        <div v-else class="signin-container">
          <Button
            label="Sign In"
            @click="router.push('/signin')"
            severity="primary"
          />
        </div>
      </template>
    </Menubar>
  </div>
</template>

<style scoped>
.admin-header {
  border-bottom: 1px solid var(--surface-border);
}

.main-menu {
  border: none;
  border-radius: 0;
}

.app-title {
  font-size: 1.2rem;
  font-weight: 600;
  color: var(--primary-color);
}

.user-menu-container {
  display: flex;
  align-items: center;
  gap: 1rem;
}

.welcome-text {
  font-size: 0.9rem;
  color: var(--text-color-secondary);
  white-space: nowrap;
}

.user-menu-button {
  display: flex;
  align-items: center;
  padding: 0.5rem 0.75rem;
  border-radius: var(--border-radius);
  transition: background-color 0.2s;
}

.user-menu-button:hover {
  background-color: var(--surface-hover);
}

.signin-container {
  display: flex;
  align-items: center;
}

.user-dropdown-menu {
  min-width: 12rem;
}

/* Ensure proper spacing between menu items */
:deep(.p-menubar-item) {
  margin-right: 0.5rem;
}

:deep(.p-menubar-item:last-child) {
  margin-right: 0;
}

/* Style the logo container */
:deep(.p-menubar-start) {
  display: flex;
  align-items: center;
}

/* Style the user menu container */
:deep(.p-menubar-end) {
  display: flex;
  align-items: center;
}
</style>
