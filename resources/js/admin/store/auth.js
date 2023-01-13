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
      console.debug('setting token');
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
    setToken({ commit }, token) {
      console.debug('setting token');
      commit('SetToken', token);
    }
  },
  getters: {
    isAuthenticated: (state) => (!!state.user),
    user: ({ user }) => user,
    token: ({ token }) => token
  }
};
