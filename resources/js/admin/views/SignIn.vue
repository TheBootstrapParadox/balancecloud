<template>
  <el-card shadow="never">
    <template #header>
      Sign-in Required
    </template>
    <el-row :gutter="40">
      <el-col
        :xs="{ span: 24, offset: 0 }"
        :sm="{ span: 18, offset: 3 }"
        :md="{ span: 12, offset: 6 }"
        :lg="{ span: 6, offset: 9 }"
      >
        <el-form @onsubmit.prevent="doSignIn">
          <el-form-item>
            <el-input
              v-model="form.username"
              name="username"
              placeholder="Username"
              type="text"
              @keyup.enter="doSignIn"
            />
          </el-form-item>
          <el-form-item>
            <el-input
              v-model="form.password"
              name="password"
              placeholder="Password"
              type="password"
              @keyup.enter="doSignIn"
            />
          </el-form-item>
          <el-form-item>
            <el-button class="sign-in-button" type="primary" @click="doSignIn">
              <span>Sign In</span>
              <i class="fa-solid fa-angle-right" />
            </el-button>
          </el-form-item>
        </el-form>
      </el-col>
    </el-row>
  </el-card>
</template>

<script>
import api from '@/admin/api.js';

export default {
  data() {
    return {
      form: {
        username: null,
        password: null,
        rememberme: true
      }
    };
  },
  created() {
    if (this.$store.getters['auth/token']) {
      this.getMeAndGoToDashboard();
    }
  },
  methods: {
    async getMeAndGoToDashboard() {
      const { data } = await api.get('me');
      if (!data.roles.find((role) => role.name === 'admin' && role.isActive)) {
        this.$alert('An error has occurred!', 'Uh oh!', {
          type: 'error'
        });
        this.$router.replace('/signout');
        return;
      }
      this.$store.dispatch('auth/setUser', data);
      this.$router.replace('/');
    },
    doSignIn() {
      const { protocol, host } = window.location;
      api.post(`${protocol}//${host}/oauth/token`, {
        client_id: process.env.MIX_DASHBOARD_CLIENT,
        client_secret: process.env.MIX_DASHBOARD_SECRET,
        grant_type: 'password',
        username: this.form.username,
        password: this.form.password,
        scope: '*'
      })
        .then((response) => {
          const token = response.data;
          this.$store.dispatch('auth/setToken', token);
          this.getMeAndGoToDashboard();
        })
        .catch((error) => {
          console.error(error);
          this.$alert('An error has occurred!', 'Uh oh!', {
            type: 'error'
          });
        });
    }
  }
};

</script>

<style lang="scss">
.sign-in-button {
  display: flex;
  align-items: center;

  background-color: var(--primary-color);
}
</style>
