import { createRouter, createWebHashHistory } from 'vue-router';
import Dashboard from './views/Dashboard.vue'

const router = createRouter({
  routes: [
    {
      path: '/',
      component: Dashboard
    }
  ],
  history: createWebHashHistory(),
});