import { createApp } from 'vue';
import PrimeVue from 'primevue/config';
import StyleClass from 'primevue/styleclass';
import ToastService from 'primevue/toastservice';
import ConfirmationService from 'primevue/confirmationservice';
import Aura from '@primeuix/themes/aura';
import 'primeicons/primeicons.css';
import '../css/admin.css';

import Admin from '@/admin/views/layout/Admin.vue';
import router from '@/admin/router.js';
import pinia from '@/admin/store/index.js';
import { useAuthStore } from '@/admin/store/auth.js';

const app = createApp(Admin);

app.directive('styleclass', StyleClass);

app
  .use(PrimeVue, {
    // A missing or invalid key shows a notice; production builds require it.
    license: import.meta.env.VITE_PRIMEUI_LICENSE,
    theme: {
      preset: Aura
    }
  })
  .use(ToastService)
  .use(ConfirmationService)
  // Pinia first: installing the router starts a navigation whose guard reads the auth store.
  .use(pinia)
  .use(router);

// Initialize auth state from localStorage and cookies
useAuthStore().init();

app.mount('#app');
