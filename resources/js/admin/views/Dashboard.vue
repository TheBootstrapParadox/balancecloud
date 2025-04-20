<script>
import api from '@/admin/api.js';
import Chart from '@/admin/components/Chart.vue';

export default {
  components: {
    Chart
  },
  data() {
    return {
      counts: null,
      chartData: {}
    };
  },
  computed: {
    topCounts() {
      return {
        xs: 24,
        md: 8
      };
    },
    chartCounts() {
      return {
        xs: 24,
        lg: 12,
        xl: 8
      };
    },
    userRoleCounts() {
      if (!this.counts) return [];
      return Object.entries(this.counts.users.byRole);
    },
    accountTypeCounts() {
      if (!this.counts) return [];
      return Object.entries(this.counts.accounts.byType);
    },
    transactionTypeCounts() {
      if (!this.counts) return [];
      return Object.entries(this.counts.transactions.byType);
    }
  },
  mounted() {
    this.init();
  },
  methods: {
    init() {
      this.fetchUserCounts();
      this.fetchNewUsersByMonth();
      this.fetchTransctionsByMonth();
      this.fetchTransctionsPerDay();
      this.fetchDailyUsers();
      this.fetchAccountsPerUser();
      this.fetchTransactionsByType();
    },

    async fetchUserCounts() {
      const { data } = await api.get('admin/dashboard/counts');
      this.counts = data;
    },

    async fetchNewUsersByMonth() {
      const { data } = await api.get('admin/dashboard/newusersbymonth');
      this.chartData.newUsersByMonth = {
        title: 'New Users by Month (12 Months)',
        type: 'line',
        data: this.formatDataForLineGraph(data, 'Month', '#fca9')
      };
    },

    async fetchTransctionsByMonth() {
      const { data } = await api.get('admin/dashboard/transactionsbymonth');
      this.chartData.transactionsByMonth = {
        title: 'Transactions by Month (12 Months)',
        type: 'line',
        data: this.formatDataForLineGraph(data, 'Month', '#acf9')
      };
    },

    async fetchTransctionsPerDay() {
      const { data } = await api.get('admin/dashboard/transactionsbyday');
      this.chartData.transactionsByDay = {
        title: 'Transactions Per Day (30 Days)',
        type: 'line',
        data: this.formatDataForLineGraph(data, 'Day', '#aac9')
      };
    },

    async fetchDailyUsers() {
      const { data } = await api.get('admin/dashboard/dailyusers');
      this.chartData.dailyUsers = {
        title: 'Daily Users (30 Days)',
        type: 'line',
        data: this.formatDataForLineGraph(data, 'Day', '#aca9')
      };
    },

    async fetchAccountsPerUser() {
      const { data } = await api.get('admin/dashboard/accountsperuser');
      this.chartData.accountsPerUser = {
        title: '# Accounts Per User',
        type: 'pie',
        data: Object.entries(data).reduce((carry, [group, count]) => {
          const iGroup = Number(group);
          if (iGroup !== 0 && iGroup < 4) {
            carry.datasets[0].data[iGroup - 1] = count;
          } else {
            carry.datasets[0].data[3] += count;
          }
          return carry;
        }, {
          labels: ['1', '2', '3', '4 or more'],
          datasets: [{
            label: '# Users',
            data: [0, 0, 0, 0],
            backgroundColor: [
              '#99a',
              '#d36',
              '#661',
              '#393'
            ]
          }]
        })
      };
    },

    async fetchTransactionsByType() {
      const { data } = await api.get('admin/dashboard/transactionsbytype');
      this.chartData.transactionsByType = {
        title: 'Transactions by Type',
        type: 'bar',
        data: Object.entries(data).reduce((carry, [group, count]) => {
          carry.labels.push(group);
          if (!carry.datasets.length) {
            carry.datasets.push({
              label: 'Deposits',
              data: [count.deposit],
              backgroundColor: '#3cc'
            });
            carry.datasets.push({
              label: 'Withdrawals',
              data: [count.withdrawal],
              backgroundColor: '#93c'
            });
          } else {
            carry.datasets.find((item) => item.label === 'Deposits').data.push(count.deposit);
            carry.datasets.find((item) => item.label === 'Withdrawals').data.push(count.withdrawal);
          }
          return carry;
        }, {
          labels: [],
          datasets: []
        })
      };
    },

    formatDataForLineGraph(data, label, backgroundColor) {
      return Object.entries(data).reduce((carry, [group, count]) => {
        carry.labels.push(group);
        carry.datasets[0].data.push(count);
        return carry;
      }, {
        labels: [],
        datasets: [{
          data: [],
          label,
          backgroundColor
        }]
      });
    }
  }
};
</script>

<template>
  <main class="my-5 mx-5">
    <el-card class="mb-3">
      <template #header>
        <h1 class="text-primary">At a glance</h1>
      </template>

      <el-row v-if="counts" class="top-counts">
        <!-- Users Column -->
        <el-col v-bind="topCounts">
          <h2>Users</h2>
          <el-row class="top-counts__table-row">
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
            class="top-counts__table-row"
          >
            <el-col :span="12">
              <strong>{{ type }}</strong>
            </el-col>
            <el-col :span="12">
              {{ count }}
            </el-col>
          </el-row>
        </el-col>

        <!-- Accounts Column -->
        <el-col v-bind="topCounts">
          <h2>Accounts</h2>
          <el-row class="top-counts__table-row">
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
            class="top-counts__table-row"
          >
            <el-col :span="12">
              <strong># {{ type }}</strong>
            </el-col>
            <el-col :span="12">
              {{ count }}
            </el-col>
          </el-row>
        </el-col>

        <!-- Transactions Column -->
        <el-col v-bind="topCounts">
          <h2>Transactions</h2>
          <el-row class="top-counts__table-row">
            <el-col :span="12">
              <strong>Total</strong>
            </el-col>
            <el-col :span="12">
              {{ counts.transactions.total }}
            </el-col>
          </el-row>
          <el-row
            v-for="[type, count] in transactionTypeCounts"
            :key="type"
            class="top-counts__table-row"
          >
            <el-col :span="12">
              <strong># {{ type }}</strong>
            </el-col>
            <el-col :span="12">
              {{ count }}
            </el-col>
          </el-row>
          <el-row class="top-counts__table-row">
            <el-col :span="12">
              <strong>Average # transactions Per User</strong>
            </el-col>
            <el-col :span="12">
              {{ (counts.transactions.total / counts.users.total).toFixed(2) }}
            </el-col>
          </el-row>
          <el-row
            v-for="[type, count] in transactionTypeCounts"
            :key="type"
            class="top-counts__table-row"
          >
            <el-col :span="12">
              <strong>Average # {{ type }} Per User</strong>
            </el-col>
            <el-col :span="12">
              {{ (count / counts.users.total).toFixed(2) }}
            </el-col>
          </el-row>
        </el-col>
      </el-row>
    </el-card>

    <el-card>
      <template #header>
        <h1 class="text-primary">Charts</h1>
      </template>

      <!-- Charts Row-->
      <el-row class="mb-2">
        <el-col v-bind="chartCounts">
          <chart
            v-if="chartData.newUsersByMonth"
            v-bind="chartData.newUsersByMonth"
            height="320px"
          />
          <el-skeleton v-else />
        </el-col>
        <el-col v-bind="chartCounts">
          <chart
            v-if="chartData.transactionsByMonth"
            v-bind="chartData.transactionsByMonth"
            height="320px"
          />
          <el-skeleton v-else />
        </el-col>
        <el-col v-bind="chartCounts">
          <chart
            v-if="chartData.transactionsByDay"
            v-bind="chartData.transactionsByDay"
            height="320px"
          />
          <el-skeleton v-else />
        </el-col>
        <el-col v-bind="chartCounts">
          <chart
            v-if="chartData.dailyUsers"
            v-bind="chartData.dailyUsers"
            height="320px"
          />
          <el-skeleton v-else />
        </el-col>
        <el-col v-bind="chartCounts">
          <chart
            v-if="chartData.accountsPerUser"
            v-bind="chartData.accountsPerUser"
            height="320px"
          />
          <el-skeleton v-else />
        </el-col>
        <el-col v-bind="chartCounts">
          <chart
            v-if="chartData.transactionsByType"
            v-bind="chartData.transactionsByType"
            height="320px"
          />
          <el-skeleton v-else />
        </el-col>
      </el-row>
    </el-card>
  </main>
</template>

<style lang="scss">
.top-counts {
  &__table-row {
    padding-top: 1rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid var(--info-color);

    &:fiorst-child {
      border-top: 1px solid var(--info-color);
    }
  }
}
</style>
