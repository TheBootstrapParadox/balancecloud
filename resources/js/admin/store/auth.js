import { defineStore } from 'pinia';

// The sign-in token lives only in the HttpOnly jwt_token cookie (BAL-44), so this
// script cannot read it. The store keeps the user and when the session ends, as a
// hint for the screens. The server still decides: a rejected request gets a 401.
const EXPIRES_KEY = 'sessionExpiresAt';

const nowInSeconds = () => Math.floor(Date.now() / 1000);

const readExpiry = () => {
  const value = Number(localStorage.getItem(EXPIRES_KEY));
  return Number.isFinite(value) && value > 0 ? value : null;
};

export const useAuthStore = defineStore('auth', {
  state: () => ({
    user: null,
    expiresAt: null
  }),
  getters: {
    isAuthenticated: (state) => {
      if (!state.user) return false;
      return !state.expiresAt || state.expiresAt > nowInSeconds();
    },
    currentUser: (state) => state.user
  },
  actions: {
    init() {
      const user = localStorage.getItem('user');
      if (user) this.setUser(JSON.parse(user));
      this.expiresAt = readExpiry();
    },
    setUser(user) {
      if (user) {
        localStorage.setItem('user', JSON.stringify(user));
      } else {
        localStorage.removeItem('user');
      }
      this.user = user;
    },
    // expiresIn is the number of seconds from the sign-in response.
    setSession(expiresIn) {
      this.expiresAt = nowInSeconds() + Number(expiresIn);
      localStorage.setItem(EXPIRES_KEY, String(this.expiresAt));
    },
    clearSession() {
      this.setUser(null);
      this.expiresAt = null;
      localStorage.removeItem(EXPIRES_KEY);
    }
  }
});
