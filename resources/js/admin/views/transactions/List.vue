<script setup>
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import DataTable from 'primevue/datatable';
import Column from 'primevue/column';
import Button from 'primevue/button';
import Badge from 'primevue/badge';
import InputText from 'primevue/inputtext';
import api from '@/admin/api.js';

const router = useRouter();

const transactions = ref([]);
const loading = ref(true);
const globalFilter = ref('');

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

const loadTransactions = async () => {
  try {
    loading.value = true;
    const { data } = await api.get('admin/transactions');
    transactions.value = data;
  } catch (error) {
    console.error('Error loading transactions:', error);
  } finally {
    loading.value = false;
  }
};

const doOpenTransaction = (transactionId) => {
  router.push(`/transactions/${transactionId}`);
};

onMounted(() => {
  loadTransactions();
});
</script>

<template>
  <article class="transactions p-4">
    <div class="mb-4">
      <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold">Transactions</h1>
        <div class="p-input-icon-left">
          <i class="pi pi-search" />
          <InputText v-model="globalFilter" placeholder="Search transactions..." />
        </div>
      </div>
    </div>

    <DataTable
      :value="transactions"
      :loading="loading"
      :globalFilter="globalFilter"
      paginator
      :rows="15"
      :rowsPerPageOptions="[10, 15, 25, 50]"
      tableStyle="min-width: 50rem"
      :globalFilterFields="['type', 'description', 'account.name', 'user.name', 'status']"
      :sortable="true"
    >
      <Column field="type" header="Type" sortable>
        <template #body="slotProps">
          <Badge :value="slotProps.data.type" :severity="getTransactionSeverity(slotProps.data.type)" />
        </template>
      </Column>
      <Column field="amount" header="Amount" sortable>
        <template #body="slotProps">
          <span :class="slotProps.data.type === 'deposit' ? 'text-green-600 font-bold' : 'text-red-600 font-bold'">
            {{ slotProps.data.type === 'deposit' ? '+' : '-' }}{{ formatCurrency(Math.abs(slotProps.data.amount)) }}
          </span>
        </template>
      </Column>
      <Column field="description" header="Description" sortable>
        <template #body="slotProps">
          <span class="max-w-xs truncate block">{{ slotProps.data.description }}</span>
        </template>
      </Column>
      <Column field="account.name" header="Account" sortable></Column>
      <Column field="user.name" header="User" sortable></Column>
      <Column field="status" header="Status" sortable>
        <template #body="slotProps">
          <Badge :value="slotProps.data.status" :severity="getStatusSeverity(slotProps.data.status)" />
        </template>
      </Column>
      <Column field="createdAt" header="Date" sortable>
        <template #body="slotProps">
          {{ formatDate(slotProps.data.createdAt) }}
        </template>
      </Column>
      <Column header="Operations" :exportable="false" style="min-width: 120px">
        <template #body="slotProps">
          <Button
            icon="pi pi-eye"
            text
            rounded
            severity="info"
            @click="doOpenTransaction(slotProps.data.id)"
            v-tooltip.top="'View Details'"
          />
        </template>
      </Column>
    </DataTable>
  </article>
</template>
