<script setup>
import { ref, onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import Card from 'primevue/card';
import Badge from 'primevue/badge';
import Button from 'primevue/button';
import DataTable from 'primevue/datatable';
import Column from 'primevue/column';
import api from '@/admin/api.js';

const route = useRoute();
const router = useRouter();

const account = ref(null);
const transactions = ref([]);
const loading = ref(true);
const transactionsLoading = ref(true);

const formatDate = (value) => {
  if (!value) return '';
  const date = new Date(value);
  return `${date.toLocaleDateString()} ${date.toLocaleTimeString()}`;
};

const formatCurrency = (value) => {
  if (value == null) return '$0.00';
  return new Intl.NumberFormat('en-US', {
    style: 'currency',
    currency: 'USD'
  }).format(value);
};

const getStatusSeverity = (status) => {
  switch (status?.toLowerCase()) {
    case 'active': return 'success';
    case 'inactive': return 'danger';
    case 'pending': return 'warning';
    default: return 'info';
  }
};

const getTransactionSeverity = (type) => {
  switch (type?.toLowerCase()) {
    case 'deposit': return 'success';
    case 'withdrawal': return 'danger';
    case 'transfer': return 'info';
    default: return 'secondary';
  }
};

const loadAccount = async () => {
  try {
    loading.value = true;
    const { data } = await api.get(`admin/accounts/${route.params.id}`);
    account.value = data;
  } catch (error) {
    console.error('Error loading account:', error);
    router.push('/accounts');
  } finally {
    loading.value = false;
  }
};

const loadTransactions = async () => {
  try {
    transactionsLoading.value = true;
    const { data } = await api.get(`admin/accounts/${route.params.id}/transactions`);
    transactions.value = data;
  } catch (error) {
    console.error('Error loading transactions:', error);
  } finally {
    transactionsLoading.value = false;
  }
};

const goBack = () => {
  router.push('/accounts');
};

onMounted(() => {
  loadAccount();
  loadTransactions();
});
</script>

<template>
  <article class="account-details p-4">
    <div class="mb-4">
      <Button
        icon="pi pi-arrow-left"
        label="Back to Accounts"
        text
        @click="goBack"
      />
    </div>

    <Card v-if="account" class="mb-6">
      <template #header>
        <div class="p-4">
          <h1 class="text-2xl font-bold">{{ account.name }}</h1>
        </div>
      </template>
      <template #content>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div>
            <h3 class="text-lg font-semibold mb-3">Account Information</h3>
            <div class="space-y-3">
              <div class="flex justify-between">
                <span class="font-medium">Type:</span>
                <Badge :value="account.type" :severity="account.type === 'savings' ? 'success' : 'info'" />
              </div>
              <div class="flex justify-between">
                <span class="font-medium">Status:</span>
                <Badge :value="account.status" :severity="getStatusSeverity(account.status)" />
              </div>
              <div class="flex justify-between">
                <span class="font-medium">Balance:</span>
                <span :class="account.balance >= 0 ? 'text-green-600 font-bold' : 'text-red-600 font-bold'">
                  {{ formatCurrency(account.balance) }}
                </span>
              </div>
              <div class="flex justify-between">
                <span class="font-medium">Created:</span>
                <span>{{ formatDate(account.createdAt) }}</span>
              </div>
            </div>
          </div>

          <div v-if="account.user">
            <h3 class="text-lg font-semibold mb-3">Account Owner</h3>
            <div class="space-y-3">
              <div class="flex justify-between">
                <span class="font-medium">Name:</span>
                <span>{{ account.user.name }}</span>
              </div>
              <div class="flex justify-between">
                <span class="font-medium">Username:</span>
                <span>{{ account.user.username }}</span>
              </div>
              <div class="flex justify-between">
                <span class="font-medium">Email:</span>
                <span>{{ account.user.email }}</span>
              </div>
            </div>
          </div>
        </div>
      </template>
    </Card>

    <Card>
      <template #header>
        <div class="p-4">
          <h2 class="text-xl font-bold">Recent Transactions</h2>
        </div>
      </template>
      <template #content>
        <DataTable
          :value="transactions"
          :loading="transactionsLoading"
          paginator
          :rows="10"
          :rowsPerPageOptions="[5, 10, 20]"
          tableStyle="min-width: 40rem"
        >
          <Column field="type" header="Type" sortable>
            <template #body="slotProps">
              <Badge :value="slotProps.data.type" :severity="getTransactionSeverity(slotProps.data.type)" />
            </template>
          </Column>
          <Column field="amount" header="Amount" sortable>
            <template #body="slotProps">
              <span :class="slotProps.data.type === 'deposit' ? 'text-green-600' : 'text-red-600'">
                {{ slotProps.data.type === 'deposit' ? '+' : '-' }}{{ formatCurrency(Math.abs(slotProps.data.amount)) }}
              </span>
            </template>
          </Column>
          <Column field="description" header="Description" sortable></Column>
          <Column field="createdAt" header="Date" sortable>
            <template #body="slotProps">
              {{ formatDate(slotProps.data.createdAt) }}
            </template>
          </Column>
        </DataTable>
      </template>
    </Card>
  </article>
</template>
