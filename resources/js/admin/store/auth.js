/* eslint-disable import/no-extraneous-dependencies */
import { decodeJwt } from 'jose';
import api from '@/admin/api.js';

const REFRESH_TOKEN_THRESHOLD = 30;
const REFRESH_TOKEN_TIMEOUT = 10;

// Helper function to get cookie value by name
const getCookie = (name) => {
  const value = `; ${document.cookie}`;
  const parts = value.split(`; ${name}=`);
  if (parts.length === 2) return parts.pop().split(';').shift();
};

// Helper function to check if JWT cookie exists and is valid
const getJwtFromCookie = () => {
  const jwtCookie = getCookie('jwt_token');
  if (!jwtCookie) return null;

  try {
    const decoded = decodeJwt(jwtCookie);
    const now = Math.floor(Date.now() / 1000);

    // Check if token is not expired
    if (decoded.exp && decoded.exp > now) {
      return {
        accessToken: jwtCookie,
        expiresAt: decoded.exp
      };
    }
  } catch (error) {
    console.warn('Invalid JWT in cookie:', error);
  }

  return null;
};

export default {
  namespaced: true,
  state() {
    return {
      token: null,
      user: null
    };
  },
  mutations: {
    SetUser(state, user) {
      if (user) {
        localStorage.setItem('user', JSON.stringify(user));
      } else {
        localStorage.removeItem('user');
      }
      state.user = user;
    },
    SetToken(state, token) {
      // We no longer store tokens in localStorage since they're in cookies
      // But we still track the token state for reactivity
      state.token = token;
    }
  },
  actions: {
    init({ dispatch }) {
      const user = localStorage.getItem('user');
      const cookieToken = getJwtFromCookie();

      if (user) dispatch('setUser', JSON.parse(user));
      if (cookieToken) dispatch('setToken', cookieToken);
    },
    setUser({ commit }, user) {
      commit('SetUser', user);
    },
    setToken({ commit, dispatch }, token) {
      commit('SetToken', token);
      if (token) dispatch('checkTokenExpiry');
    },
    checkTokenExpiry({ getters, dispatch }, timeout) {
      const delay = (REFRESH_TOKEN_TIMEOUT * 1000);
      const check = () => {
        const cookieToken = getJwtFromCookie();

        if (!cookieToken) {
          // No valid token in cookie, clear auth state
          dispatch('setToken', null);
          dispatch('setUser', null);
          return;
        }

        const expiry = cookieToken.expiresAt * 1000;
        const now = Date.now();

        if (now > expiry - (REFRESH_TOKEN_THRESHOLD * 1000)) {
          console.debug('Token expiring soon, clearing auth state');
          // For cookie-based auth, we rely on the server to refresh
          // If token is expiring, clear state and let user re-authenticate
          dispatch('setToken', null);
          dispatch('setUser', null);
          window.location.href = window.location.href
            .substring(0, window.location.href.indexOf('#'));
        } else {
          // Update our local state with fresh cookie data
          dispatch('setToken', cookieToken);
          setTimeout(check, delay);
        }
      };

      if (timeout) setTimeout(check, delay);
      else check();
    }
  },
  getters: {
    isAuthenticated: (state) => {
      // Check both state and cookie for authentication
      if (state.user && state.token) return true;

      // Fallback check: if we have a valid JWT cookie, we're authenticated
      const cookieToken = getJwtFromCookie();
      return !!cookieToken;
    },
    user: ({ user }) => user,
    token: ({ token }) => token || getJwtFromCookie()
  }
};
