/* eslint-disable import/no-extraneous-dependencies */
import { decodeJwt } from 'jose';
// Helper function to get cookie value by name
const getCookie = (name) => {
  const value = `; ${document.cookie}`;
  const parts = value.split(`; ${name}=`);
  console.log('getCookie debug:', {
    name,
    documentCookie: document.cookie,
    parts: parts.length,
    found: parts.length === 2
  });
  if (parts.length === 2) return parts.pop().split(';').shift();
};

// Helper function to check if JWT cookie exists and is valid
const getJwtFromCookie = () => {
  const jwtCookie = getCookie('jwt_token');
  console.log('getJwtFromCookie:', { jwtCookie: jwtCookie ? 'exists' : 'missing' });

  if (!jwtCookie) return null;

  try {
    const decoded = decodeJwt(jwtCookie);
    const now = Math.floor(Date.now() / 1000);
    console.log('JWT decoded:', { exp: decoded.exp, now, isValid: decoded.exp && decoded.exp > now });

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
      console.log('Auth init:', {
        hasStoredUser: !!user,
        hasCookieToken: !!cookieToken,
        allCookies: document.cookie
      });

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
  },
  getters: {
    isAuthenticated: (state) => {
      // Check if we have a valid JWT token in cookie
      const cookieToken = getJwtFromCookie();
      console.log('isAuthenticated check:', {
        hasCookieToken: !!cookieToken,
        stateUser: !!state.user,
        stateToken: !!state.token,
        cookies: document.cookie
      });

      if (cookieToken) return true;

      // Fallback: check state (for backwards compatibility)
      return !!(state.user && state.token);
    },
    user: ({ user }) => user,
    token: ({ token }) => token || getJwtFromCookie()
  }
};
