import { createRouter, createWebHashHistory } from 'vue-router';
import store from '@/admin/store/index.js';

import Dashboard from '@/admin/views/Dashboard.vue';
import SignIn from '@/admin/views/SignIn.vue';
import SignOut from '@/admin/views/SignOut.vue';
import NotFound from '@/admin/views/NotFound.vue';
import UsersList from '@/admin/views/users/List.vue';
import UserDetails from '@/admin/views/users/Details.vue';
import UserEdit from '@/admin/views/users/Edit.vue';
import AccountsList from '@/admin/views/accounts/List.vue';
import AccountDetails from '@/admin/views/accounts/Details.vue';
import TransactionsList from '@/admin/views/transactions/List.vue';
import TransactionDetails from '@/admin/views/transactions/Details.vue';
import TransactionNameDetails from '@/admin/views/transaction-names/Details.vue';
import TransactionNameEdit from '@/admin/views/transaction-names/Edit.vue';
import ContactsList from '@/admin/views/contacts/List.vue';
import ContactDetails from '@/admin/views/contacts/Details.vue';
import WhatsNew from '@/admin/views/WhatsNew.vue';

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
      path: '/users/:id',
      component: UserDetails
    },
    {
      path: '/users/:id/edit',
      component: UserEdit
    },
    {
      path: '/accounts',
      component: AccountsList
    },
    {
      path: '/accounts/:id',
      component: AccountDetails
    },
    {
      path: '/transactions',
      component: TransactionsList
    },
    {
      path: '/transactions/:id',
      component: TransactionDetails
    },
    {
      path: '/transaction-names/:id',
      component: TransactionNameDetails
    },
    {
      path: '/transaction-names/:id/edit',
      component: TransactionNameEdit
    },
    {
      path: '/contacts',
      component: ContactsList
    },
    {
      path: '/contacts/:id',
      component: ContactDetails
    },
    {
      path: '/whatsnew',
      component: WhatsNew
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
  console.log('Routing to', to.path, 'while authenticated is ', getters['auth/isAuthenticated']);
  if (to.path == '/signin') {
    if (getters['auth/isAuthenticated']) {
      console.log('Already authenticated, redirecting to dashboard');
      return {
        path: '/'
      };
    }
    console.log('...')
  }
  if (!getters['auth/isAuthenticated']) {
    console.log('....')
    if (!['/signin', '/signout'].includes(to.path)) {
      return {
        path: '/signin'
      };
    }
    console.log('.....')
  }
  return null;
});

export default router;
