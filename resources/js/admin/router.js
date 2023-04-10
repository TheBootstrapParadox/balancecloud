import { createRouter, createWebHashHistory } from 'vue-router';
import store from '@/admin/store/index.js';

import Dashboard from '@/admin/views/Dashboard.vue';
import SignIn from '@/admin/views/SignIn.vue';
import SignOut from '@/admin/views/SignOut.vue';
import NotFound from '@/admin/views/NotFound.vue';
import UsersList from '@/admin/views/users/List.vue';
import UserDetails from '@/admin/views/users/Details.vue';

const router = createRouter({
  routes: [
    {
      path: '/',
      component: Dashboard
    },
    {
      path: '/users',
      component: UsersList
    },
    {
      path: '/users/:userId',
      component: UserDetails
    },
    {
      path: '/signin',
      component: SignIn
    },
    {
      path: '/signout',
      component: SignOut
    },
    {
      path: '/:pathMatch(.*)',
      component: NotFound
    }
  ],
  history: createWebHashHistory()
});

router.beforeEach((to) => {
  const { getters } = store;
  if (!getters['auth/isAuthenticated']) {
    if (!['/signin', '/signout'].includes(to.path)) {
      return {
        path: '/signin'
      };
    }
  }
  return null;
});

export default router;
