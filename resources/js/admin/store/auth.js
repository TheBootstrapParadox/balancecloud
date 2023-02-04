/* eslint-disable import/no-extraneous-dependencies */
import { decodeJwt } from 'jose';
import api from '@/admin/api.js';

const REFRESH_TOKEN_THRESHOLD = 90;
const REFRESH_TOKEN_TIMEOUT = 30;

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
      localStorage.setItem('user', JSON.stringify(user));
      state.user = user;
    },
    SetToken(state, token) {
      localStorage.setItem('token', JSON.stringify(token));
      state.token = token;
    }
  },
  actions: {
    init({ dispatch }) {
      const user = localStorage.getItem('user');
      const token = localStorage.getItem('token');

      if (user) dispatch('setUser', JSON.parse(user));
      if (token) dispatch('setToken', JSON.parse(token));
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
        const { accessToken, refreshToken } = getters.token;
        const token = decodeJwt(accessToken);
        const expiry = new Date(token.exp * 1000).valueOf();
        const now = new Date().valueOf();
        if (now > expiry - (REFRESH_TOKEN_THRESHOLD * 1000)) {
          console.debug('MUST REFRESH');
          api.getToken('refresh_token', {
            refresh_token: refreshToken
          }).then(({ data }) => {
            if (!data) {
              throw new Error('could not refresh tokin');
            }
            dispatch('setToken', data);
          })
            .catch((error) => {
              console.error(error);
              dispatch('setToken', null);
              dispatch('setUser', null);
              window.location.href = window.location.href
                .substring(0, window.location.href.indexOf('#'));
            });
        } else {
          dispatch('checkTokenExpiry', delay);
        }
      };

      if (timeout) setTimeout(check, delay);
      else check();
    }
  },
  getters: {
    isAuthenticated: (state) => (!!state.user),
    user: ({ user }) => user,
    token: ({ token }) => token
  }
};
