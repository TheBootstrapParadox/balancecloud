<script setup>
import { ref, computed, onMounted } from 'vue';
import Card from 'primevue/card';
import Skeleton from 'primevue/skeleton';
import api from '@/admin/api.js';
import Chart from '@/admin/components/Chart.vue';

const counts = ref(null);
const chartData = ref({});

const userRoleCounts = computed(() => {
  if (!counts.value) return [];
  return Object.entries(counts.value.users.byRole);
});

const accountTypeCounts = computed(() => {
  if (!counts.value) return [];
  return Object.entries(counts.value.accounts.byType);
});

const transactionTypeCounts = computed(() => {
  if (!counts.value) return [];
  return Object.entries(counts.value.transactions.byType);
});

const fetchUserCounts = async () => {
  const { data } = await api.get('/dashboard/counts');
  counts.value = data;
};

const fetchNewUsersByMonth = async () => {
  const { data } = await api.get('/dashboard/newusersbymonth');
  chartData.value.newUsersByMonth = {
    title: 'New Users by Month (12 Months)',
    type: 'line',
    data: formatDataForLineGraph(data, 'Month', '#fca9'),
    options: {
      scales: {
        y: {
          ticks: {
            stepSize: 1,
            callback: function(value) {
              if (Number.isInteger(value)) {
                return value;
              }
            }
          }
        }
      }
    }
  };
};

const fetchTransctionsByMonth = async () => {
  const { data } = await api.get('/dashboard/transactionsbymonth');
  chartData.value.transactionsByMonth = {
    title: 'Transactions by Month (12 Months)',
    type: 'line',
    data: formatDataForLineGraph(data, 'Month', '#acf9')
  };
};

const fetchTransctionsPerDay = async () => {
  const { data } = await api.get('/dashboard/transactionsbyday');
  chartData.value.transactionsByDay = {
    title: 'Transactions Per Day (30 Days)',
    type: 'line',
    data: formatDataForLineGraph(data, 'Day', '#aac9')
  };
};

const fetchDailyUsers = async () => {
  const { data } = await api.get('/dashboard/dailyusers');
  chartData.value.dailyUsers = {
    title: 'Daily Users (30 Days)',
    type: 'line',
    data: formatDataForLineGraph(data, 'Day', '#aca9'),
    options: {
      scales: {
        y: {
          ticks: {
            stepSize: 1,
            callback: function(value) {
              if (Number.isInteger(value)) {
                return value;
              }
            }
          }
        }
      }
    }
  };
};

const fetchAccountsPerUser = async () => {
  const { data } = await api.get('/dashboard/accountsperuser');
  chartData.value.accountsPerUser = {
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
};

const fetchTransactionsByType = async () => {
  const { data } = await api.get('/dashboard/transactionsbytype');
  chartData.value.transactionsByType = {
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
};

const formatDataForLineGraph = (data, label, backgroundColor) => {
  return Object.entries(data).reduce((carry, [group, count]) => {
    carry.labels.push(group);
    carry.datasets[0].data.push(count);
    return carry;
  }, {
    labels: [],
    datasets: [{
      data: [],
      label,
      backgroundColor,
      // Chart.js 2 filled and curved lines by default.
      fill: true,
      tension: 0.4
    }]
  });
};

const init = () => {
  fetchUserCounts();
  fetchNewUsersByMonth();
  fetchTransctionsByMonth();
  fetchTransctionsPerDay();
  fetchDailyUsers();
  fetchAccountsPerUser();
  fetchTransactionsByType();
};

onMounted(() => {
  init();
});
</script>

<template>
  <main class="m-5">
    <Card class="mb-3">
      <template #header>
        <div class="p-4">
          <h1 class="text-blue-600 text-2xl font-bold">At a glance</h1>
        </div>
      </template>
      <template #content>
        <div v-if="counts" class="grid grid-cols-1 md:grid-cols-3 gap-6">
          <!-- Users Column -->
          <div class="space-y-4">
            <h2 class="text-lg font-semibold">Users</h2>
            <div class="space-y-3">
              <div class="flex justify-between items-center py-2 border-b border-gray-200">
                <strong>Total</strong>
                <span>{{ counts.users.total }}</span>
              </div>
              <div
                v-for="[type, count] in userRoleCounts"
                :key="type"
                class="flex justify-between items-center py-2 border-b border-gray-200"
              >
                <strong>{{ type }}</strong>
                <span>{{ count }}</span>
              </div>
            </div>
          </div>

          <!-- Accounts Column -->
          <div class="space-y-4">
            <h2 class="text-lg font-semibold">Accounts</h2>
            <div class="space-y-3">
              <div class="flex justify-between items-center py-2 border-b border-gray-200">
                <strong>Total</strong>
                <span>{{ counts.accounts.total }}</span>
              </div>
              <div
                v-for="[type, count] in accountTypeCounts"
                :key="type"
                class="flex justify-between items-center py-2 border-b border-gray-200"
              >
                <strong># {{ type }}</strong>
                <span>{{ count }}</span>
              </div>
            </div>
          </div>

          <!-- Transactions Column -->
          <div class="space-y-4">
            <h2 class="text-lg font-semibold">Transactions</h2>
            <div class="space-y-3">
              <div class="flex justify-between items-center py-2 border-b border-gray-200">
                <strong>Total</strong>
                <span>{{ counts.transactions.total }}</span>
              </div>
              <div
                v-for="[type, count] in transactionTypeCounts"
                :key="type"
                class="flex justify-between items-center py-2 border-b border-gray-200"
              >
                <strong># {{ type }}</strong>
                <span>{{ count }}</span>
              </div>
              <div class="flex justify-between items-center py-2 border-b border-gray-200">
                <strong>Average # transactions Per User</strong>
                <span>{{ (counts.transactions.total / counts.users.total).toFixed(2) }}</span>
              </div>
              <div
                v-for="[type, count] in transactionTypeCounts"
                :key="`avg-${type}`"
                class="flex justify-between items-center py-2 border-b border-gray-200"
              >
                <strong>Average # {{ type }} Per User</strong>
                <span>{{ (count / counts.users.total).toFixed(2) }}</span>
              </div>
            </div>
          </div>
        </div>
      </template>
    </Card>

    <Card>
      <template #header>
        <div class="p-4">
          <h1 class="text-blue-600 text-2xl font-bold">Charts</h1>
        </div>
      </template>
      <template #content>
        <!-- Charts Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-6 mb-4">
          <div class="chart-container">
            <chart
              v-if="chartData.newUsersByMonth"
              v-bind="chartData.newUsersByMonth"
              height="320px"
            />
            <Skeleton v-else height="320px" />
          </div>
          <div class="chart-container">
            <chart
              v-if="chartData.transactionsByMonth"
              v-bind="chartData.transactionsByMonth"
              height="320px"
            />
            <Skeleton v-else height="320px" />
          </div>
          <div class="chart-container">
            <chart
              v-if="chartData.transactionsByDay"
              v-bind="chartData.transactionsByDay"
              height="320px"
            />
            <Skeleton v-else height="320px" />
          </div>
          <div class="chart-container">
            <chart
              v-if="chartData.dailyUsers"
              v-bind="chartData.dailyUsers"
              height="320px"
            />
            <Skeleton v-else height="320px" />
          </div>
          <div class="chart-container">
            <chart
              v-if="chartData.accountsPerUser"
              v-bind="chartData.accountsPerUser"
              height="320px"
            />
            <Skeleton v-else height="320px" />
          </div>
          <div class="chart-container">
            <chart
              v-if="chartData.transactionsByType"
              v-bind="chartData.transactionsByType"
              height="320px"
            />
            <Skeleton v-else height="320px" />
          </div>
        </div>
      </template>
    </Card>
  </main>
</template>

<style lang="scss">
.chart-container {
  min-height: 320px;
}
</style>
