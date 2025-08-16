<script setup>
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import DataTable from 'primevue/datatable';
import Column from 'primevue/column';
import Button from 'primevue/button';
import Badge from 'primevue/badge';
import api from '@/admin/api.js';

const router = useRouter();

const accounts = ref([]);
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

const getStatusSeverity = (status) => {
  switch (status?.toLowerCase()) {
    case 'active': return 'success';
    case 'inactive': return 'danger';
    case 'pending': return 'warning';
    default: return 'info';
  }
};

const loadAccounts = async () => {
  try {
    loading.value = true;
    const { data } = await api.get('admin/accounts');
    accounts.value = data;
  } catch (error) {
    console.error('Error loading accounts:', error);
  } finally {
    loading.value = false;
  }
};

const doOpenAccount = (accountId) => {
  router.push(`/accounts/${accountId}`);
};

onMounted(() => {
  loadAccounts();
});
</script>

<template>
  <article class="accounts p-4">
    <DataTable
      :value="accounts"
      :loading="loading"
      paginator
      :rows="10"
      :rowsPerPageOptions="[5, 10, 20, 50]"
      tableStyle="min-width: 50rem"
      :globalFilterFields="['name', 'type', 'user.name', 'user.email']"
      :sortable="true"
    >
      <Column field="name" header="Account Name" sortable></Column>
      <Column field="type" header="Type" sortable>
        <template #body="slotProps">
          <Badge :value="slotProps.data.type" :severity="slotProps.data.type === 'savings' ? 'success' : 'info'" />
        </template>
      </Column>
      <Column field="user.name" header="Owner" sortable></Column>
      <Column field="user.email" header="Owner Email" sortable></Column>
      <Column field="balance" header="Balance" sortable>
        <template #body="slotProps">
          <span :class="slotProps.data.balance >= 0 ? 'text-green-600' : 'text-red-600'">
            {{ formatCurrency(slotProps.data.balance) }}
          </span>
        </template>
      </Column>
      <Column field="status" header="Status" sortable>
        <template #body="slotProps">
          <Badge :value="slotProps.data.status" :severity="getStatusSeverity(slotProps.data.status)" />
        </template>
      </Column>
      <Column field="createdAt" header="Created" sortable>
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
            @click="doOpenAccount(slotProps.data.id)"
            v-tooltip.top="'View Details'"
          />
        </template>
      </Column>
    </DataTable>
  </article>
</template>
