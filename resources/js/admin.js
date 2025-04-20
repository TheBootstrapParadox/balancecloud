import { createApp } from 'vue';
import PrimeVue from 'primevue/config';
import Aura from '@primeuix/themes/aura';
import '../sass/_admin.scss';

import ElementPlus from 'element-plus';

import 'element-plus/dist/index.css';

import Admin from '@/admin/views/layout/Admin.vue';
import router from '@/admin/router.js';
import store from '@/admin/store/index.js';

const app = createApp(Admin);

app
  .use(PrimeVue, {
    theme: {
      preset: Aura
    }
  })
  .use(router)
  .use(store)
  .use(ElementPlus)
  .mount('#app');
