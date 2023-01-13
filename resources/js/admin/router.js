import { createRouter, createWebHashHistory } from 'vue-router';
import store from '@/admin/store/index.js';

import Dashboard from '@/admin/views/Dashboard.vue';
import SignIn from '@/admin/views/SignIn.vue';

const router = createRouter({
  routes: [
    {
      path: '/',
      redirect: '/dashboard'
    },
    {
      path: '/dashboard',
      component: Dashboard
    },
    {
      path: '/signin',
      component: SignIn
    }
  ],
  history: createWebHashHistory()
});

router.beforeEach((to) => {
  const { getters } = store;
  if (!getters['auth/isAuthenticated']) {
    if (to.path !== '/signin') {
      return {
        path: '/signin'
      };
    }
  }
  return null;
});

export default router;
