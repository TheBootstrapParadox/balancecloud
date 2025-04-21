import axios from 'axios';
import { ElMessageBox } from 'element-plus';
import store from '@/admin/store/index.js';

const request = axios.create({
  baseURL: '/api/v1'
});

request.interceptors.request.use((config) => {
  const token = store.getters['auth/token'];
  if (token?.accessToken) {
    config.headers.Authorization = `Bearer ${token.accessToken}`;
  }
  config.headers.Accept = 'application/json';
  config.headers['Content-Type'] = 'application/json';
  return config;
}, (error) => {
  console.error(error);
  Promise.reject(error);
});

request.interceptors.response.use(
  (response) => response,
  (error) => {
    window.latestApiError = error;
    if (!error.response) {
      console.error(error);
      throw error;
    }
    if (error.message.startsWith('timeout')) {
      ElMessageBox.alert(
        'An unexpected network error has occurred.',
        'Uh oh!'
      );
      throw new Error('An unexpected network error has occurred.');
    } else if (error.response.status === 503) {
      ElMessageBox.alert(
        'The BalanceCloud server is unavailable right now.',
        'Uh oh!'
      );
      throw new Error('Uh oh. The BalanceCloud server is unavailable right now.');
    } else if (error.response.status === 401) {
      // TODO
    } else {
      throw error;
    }
  }
);

const api = {
  get: (url) => request.get(url),
  post: (url, body) => request.post(url, body),
  put: (url, body) => request.put(url, body),
  patch: (url, body) => request.patch(url, body),
  delete: (url) => request.delete(url),

  getToken: (grantType, parameters) => {
    const { protocol, host } = window.location;
    return request.post(
      `${protocol}//${host}/oauth/token`,
      Object.assign(parameters, {
        client_id: Number(import.meta.env.VITE_DASHBOARD_CLIENT),
        client_secret: import.meta.env.VITE_DASHBOARD_SECRET,
        grant_type: grantType,
        scope: ['dashboard']
      })
    );
  },

  removeToken: (token) => request.delete(
    `${window.location.protocol}//${window.location.host}/oauth/tokens/${token}`
  )
};

export default api;
