import { createApp } from 'vue';
import ElementPlus from 'element-plus';
import 'element-plus/dist/index.css';
import '../sass/_variables.scss';

import Admin from '@/admin/views/layout/Admin.vue';
import router from '@/admin/router.js';
import store from '@/admin/store/index.js';
// import { BalanceChart } from '@/admin/balance-chart';

// const xsrfToken = Object
//   .fromEntries(document.cookie.split(';')
//   .map((cookie) => ([cookie.split('=')[0].trim(), cookie.split('=')[1].trim()])))['XSRF-TOKEN'];
// console.log(xsrfToken);

const app = createApp(Admin);

app
  .use(ElementPlus)
  .use(router)
  .use(store)
  .mount('#app');
