import { createApp } from 'vue';
import jQuery from 'jquery';
import ElementPlus from 'element-plus'
import 'element-plus/dist/index.css'

import Admin from './admin/views/Admin.vue';
import { BalanceChart } from './admin/balance-chart';

window.$ = jQuery;
window.BalanceChart = BalanceChart;

const xsrfToken = Object.fromEntries(document.cookie.split(';').map((cookie)=>(c=cookie.split('='),[c[0].trim(),c[1].trim()])))['XSRF-TOKEN'];

const app = createApp(Admin);

app
  .use(ElementPlus)
  .mount('#app');