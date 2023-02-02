<template>
  <main>
    <el-row v-if="counts">
      <el-col :xs="24" :md="8">
        <h2>Users</h2>
        <el-row>
          <el-col :span="12">
            <strong>Total</strong>
          </el-col>
          <el-col :span="12">
            {{ counts.users.total }}
          </el-col>
        </el-row>
        <el-row
          v-for="[type, count] in userRoleCounts"
          :key="type"
        >
          <el-col :span="12">
            <strong>{{ type }}</strong>
          </el-col>
          <el-col :span="12">
            {{ count }}
          </el-col>
        </el-row>
      </el-col>

      <el-col :xs="24" :md="8">
        <h2>Accounts</h2>
        <el-row>
          <el-col :span="12">
            <strong>Total</strong>
          </el-col>
          <el-col :span="12">
            {{ counts.accounts.total }}
          </el-col>
        </el-row>
        <el-row
          v-for="[type, count] in accountTypeCounts"
          :key="type"
        >
          <el-col :span="12">
            <strong>{{ type }}</strong>
          </el-col>
          <el-col :span="12">
            {{ count }}
          </el-col>
        </el-row>
      </el-col>
    </el-row>

    <chart v-if="false"/>
  </main>
</template>

<script>
import api from '@/admin/api.js';
import Chart from '@/admin/components/Chart.vue';

export default {
  components: {
    Chart
  },
  data() {
    return {
      counts: null
    };
  },
  computed: {
    userRoleCounts() {
      if (!this.counts) return [];
      return Object.entries(this.counts.users.byRole);
    },
    accountTypeCounts() {
      if (!this.counts) return [];
      return Object.entries(this.counts.accounts.byType);
    }
  },
  mounted() {
    this.init();
  },
  methods: {
    init() {
      this.fetchUserCounts();
    },

    async fetchUserCounts() {
      const { data } = await api.get('admin/dashboard/counts');
      this.counts = data;
    }
  }
};
</script>
