<template>
  <div />
</template>

<script>
import { ElLoading } from 'element-plus';
import api from '@/admin/api.js';

export default {
  data() {
    return {
      loading: ElLoading.service({
        lock: true,
        text: 'Loading',
        background: 'rgba(0, 0, 0, 0.7)'
      })
    };
  },
  created() {
    this.revokeToken()
      .then(this.signIn);
  },
  methods: {
    async revokeToken() {
      const token = this.$store.getters['auth/token'];
      const { protocol, host } = window.location;
      try {
        await api.delete(`${protocol}//${host}/oauth/tokens/${token.accessToken}`);
        this.$store.dispatch('auth/setToken', null);
        this.$store.dispatch('auth/setUser', null);
      } catch (error) {
        console.error(error);
      }
      this.loading.close();
    },

    signIn() {
      this.$router.replace('/signin');
    }
  }
};

</script>
