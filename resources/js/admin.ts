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
import store from '@/admin/store/index.js';

const app = createApp(Admin);

app.directive('styleclass', StyleClass);

app
  .use(PrimeVue, {
    theme: {
      preset: Aura
    }
  })
  .use(ToastService)
  .use(ConfirmationService)
  .use(router)
  .use(store);

// Initialize auth state from localStorage and cookies
store.dispatch('auth/init');

app.mount('#app');
