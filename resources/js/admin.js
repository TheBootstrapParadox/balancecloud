import { createApp } from 'vue';
import PrimeVue from 'primevue/config';
import StyleClass from 'primevue/styleclass';
import Aura from '@primeuix/themes/aura';
import '../sass/_admin.scss';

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
  .use(router)
  .use(store)
  .mount('#app');
