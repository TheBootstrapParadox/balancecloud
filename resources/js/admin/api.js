import axios from 'axios';
import { useAuthStore } from '@/admin/store/auth.js';

// Toast instance will be created per component usage
let toastInstance = null;

// Function to set toast instance from components
const setToastInstance = (toast) => {
  toastInstance = toast;
};

const showErrorToast = (summary, detail) => {
  if (toastInstance) {
    toastInstance.add({
      severity: 'error',
      summary,
      detail,
      life: 5000
    });
  } else {
    // Fallback to console error if toast not available
    console.error(`${summary}: ${detail}`);
  }
};

const request = axios.create({
  baseURL: '/api/admin/v1',
  withCredentials: true  // Include cookies in requests
});

request.interceptors.request.use((config) => {
  // No Authorization header needed - cookies handle authentication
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
      showErrorToast(
        'Network Error',
        'An unexpected network error has occurred.'
      );
      throw new Error('An unexpected network error has occurred.');
    } else if (error.response.status === 503) {
      showErrorToast(
        'Service Unavailable',
        'The BalanceCloud server is unavailable right now.'
      );
      throw new Error('Uh oh. The BalanceCloud server is unavailable right now.');
    } else if (error.response.status === 401) {
      // Handle token expiration/unauthorized access
      console.warn('Authentication failed - token may be expired');

      // TODO: Undo changes that keep JWT_ TOKEN
      // Clear authentication state
      const authStore = useAuthStore();
      authStore.setToken(null);
      authStore.setUser(null);

      // Clear JWT cookie by setting it to expire
      document.cookie = 'jwt_token=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/; SameSite=Strict';

      // Show error message
      showErrorToast(
        'Authentication Required',
        'Your session has expired. Please sign in again.'
      );

      // Redirect to sign in page after a short delay
      setTimeout(() => {
        window.location.href = window.location.href.substring(0, window.location.href.indexOf('#')) + '#/signin';
      }, 1000);

      throw new Error('Authentication required');
    } else {
      throw error;
    }
  }
);

const api = {
  setToastInstance,
  get: (url) => request.get(url),
  post: (url, body) => request.post(url, body),
  put: (url, body) => request.put(url, body),
  patch: (url, body) => request.patch(url, body),
  delete: (url) => request.delete(url),

  getToken: (grantType, parameters) => {
    const { protocol, host } = window.location;
    return request.post(
      `${protocol}//${host}/auth/login`,
      Object.assign(parameters, {
        client_id: Number(import.meta.env.VITE_DASHBOARD_CLIENT),
        client_secret: import.meta.env.VITE_DASHBOARD_SECRET,
        grant_type: grantType,
        scope: ['dashboard']
      })
    );
  },

  removeToken: (token) => request.delete(
    `${window.location.protocol}//${window.location.host}/auth/tokens/${token}`
  )
};

export default api;
