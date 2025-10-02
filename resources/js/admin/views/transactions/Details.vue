<script setup>
import { ref, onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import Card from 'primevue/card';
import Badge from 'primevue/badge';
import Button from 'primevue/button';
import Divider from 'primevue/divider';
import api from '@/admin/api.js';

const route = useRoute();
const router = useRouter();

const transaction = ref(null);
const loading = ref(true);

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

const getTransactionSeverity = (type) => {
  switch (type?.toLowerCase()) {
    case 'deposit': return 'success';
    case 'withdrawal': return 'danger';
    case 'transfer': return 'info';
    default: return 'secondary';
  }
};

const getStatusSeverity = (status) => {
  switch (status?.toLowerCase()) {
    case 'completed': return 'success';
    case 'pending': return 'warning';
    case 'failed': return 'danger';
    case 'cancelled': return 'secondary';
    default: return 'info';
  }
};

const loadTransaction = async () => {
  try {
    loading.value = true;
    const { data } = await api.get(`admin/transactions/${route.params.id}`);
    transaction.value = data;
  } catch (error) {
    console.error('Error loading transaction:', error);
    router.push('/transactions');
  } finally {
    loading.value = false;
  }
};

const goBack = () => {
  router.push('/transactions');
};

const goToAccount = () => {
  if (transaction.value?.account?.id) {
    router.push(`/accounts/${transaction.value.account.id}`);
  }
};

const goToUser = () => {
  if (transaction.value?.user?.id) {
    router.push(`/users/${transaction.value.user.id}`);
  }
};

onMounted(() => {
  loadTransaction();
});
</script>

<template>
  <article class="transaction-details p-4">
    <div class="mb-4">
      <Button
        icon="pi pi-arrow-left"
        label="Back to Transactions"
        text
        @click="goBack"
      />
    </div>

    <Card v-if="transaction" class="mb-6">
      <template #header>
        <div class="p-4">
          <div class="flex justify-between items-center">
            <h1 class="text-2xl font-bold">Transaction Details</h1>
            <Badge :value="transaction.status" :severity="getStatusSeverity(transaction.status)" />
          </div>
        </div>
      </template>
      <template #content>
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
          <!-- Transaction Information -->
          <div>
            <h3 class="text-lg font-semibold mb-4">Transaction Information</h3>
            <div class="space-y-4">
              <div class="flex justify-between items-center">
                <span class="font-medium">Type:</span>
                <Badge :value="transaction.type" :severity="getTransactionSeverity(transaction.type)" />
              </div>

              <div class="flex justify-between items-center">
                <span class="font-medium">Amount:</span>
                <span :class="transaction.type === 'deposit' ? 'text-green-600 font-bold text-xl' : 'text-red-600 font-bold text-xl'">
                  {{ transaction.type === 'deposit' ? '+' : '-' }}{{ formatCurrency(Math.abs(transaction.amount)) }}
                </span>
              </div>

              <div class="flex justify-between items-start">
                <span class="font-medium">Description:</span>
                <span class="text-right max-w-xs">{{ transaction.description || 'No description' }}</span>
              </div>

              <div class="flex justify-between items-center">
                <span class="font-medium">Date:</span>
                <span>{{ formatDate(transaction.createdAt) }}</span>
              </div>

              <div class="flex justify-between items-center">
                <span class="font-medium">Transaction ID:</span>
                <span class="font-mono text-sm">{{ transaction.id }}</span>
              </div>
            </div>
          </div>

          <!-- Related Information -->
          <div>
            <h3 class="text-lg font-semibold mb-4">Related Information</h3>
            <div class="space-y-4">
              <div v-if="transaction.account">
                <div class="flex justify-between items-center mb-2">
                  <span class="font-medium">Account:</span>
                  <Button
                    :label="transaction.account.name"
                    text
                    severity="info"
                    @click="goToAccount"
                  />
                </div>
                <div class="text-sm text-gray-600 pl-4">
                  <div>Type: {{ transaction.account.type }}</div>
                  <div>Balance: {{ formatCurrency(transaction.account.balance) }}</div>
                </div>
              </div>

              <Divider />

              <div v-if="transaction.user">
                <div class="flex justify-between items-center mb-2">
                  <span class="font-medium">User:</span>
                  <Button
                    :label="transaction.user.name"
                    text
                    severity="info"
                    @click="goToUser"
                  />
                </div>
                <div class="text-sm text-gray-600 pl-4">
                  <div>Username: {{ transaction.user.username }}</div>
                  <div>Email: {{ transaction.user.email }}</div>
                </div>
              </div>

              <Divider />

              <div v-if="transaction.balanceAfter !== undefined">
                <div class="flex justify-between items-center">
                  <span class="font-medium">Balance After:</span>
                  <span :class="transaction.balanceAfter >= 0 ? 'text-green-600 font-bold' : 'text-red-600 font-bold'">
                    {{ formatCurrency(transaction.balanceAfter) }}
                  </span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div v-if="transaction.metadata || transaction.notes" class="mt-6">
          <Divider />
          <h3 class="text-lg font-semibold mb-4">Additional Information</h3>
          <div v-if="transaction.notes" class="mb-4">
            <span class="font-medium">Notes:</span>
            <p class="mt-2 text-gray-700">{{ transaction.notes }}</p>
          </div>
          <div v-if="transaction.metadata">
            <span class="font-medium">Metadata:</span>
            <pre class="mt-2 text-sm bg-gray-100 p-3 rounded">{{ JSON.stringify(transaction.metadata, null, 2) }}</pre>
          </div>
        </div>
      </template>
    </Card>
  </article>
</template>
