/* eslint-disable import/no-extraneous-dependencies */
import { decodeJwt } from 'jose';
import { defineStore } from 'pinia';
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
    console.warn('Stored sign-in session could not be read.');
  }

  return null;
};

export const useAuthStore = defineStore('auth', {
  state: () => ({
    token: null,
    user: null
  }),
  getters: {
    isAuthenticated: (state) => {
      // Check if we have a valid JWT token in cookie
      const cookieToken = getJwtFromCookie();

      if (cookieToken) return true;

      // Fallback: check state (for backwards compatibility)
      return !!(state.user && state.token);
    },
    currentUser: (state) => state.user,
    currentToken: (state) => state.token || getJwtFromCookie()
  },
  actions: {
    init() {
      const user = localStorage.getItem('user');
      const cookieToken = getJwtFromCookie();

      if (user) this.setUser(JSON.parse(user));
      if (cookieToken) this.setToken(cookieToken);
    },
    setUser(user) {
      if (user) {
        localStorage.setItem('user', JSON.stringify(user));
      } else {
        localStorage.removeItem('user');
      }
      this.user = user;
    },
    setToken(token) {
      // We no longer store tokens in localStorage since they're in cookies
      // But we still track the token state for reactivity
      this.token = token;
    }
  }
});
