<script setup>
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import DataTable from 'primevue/datatable';
import Column from 'primevue/column';
import Button from 'primevue/button';
import Badge from 'primevue/badge';
import InputText from 'primevue/inputtext';
import Dropdown from 'primevue/dropdown';
import api from '@/admin/api.js';

const router = useRouter();

const contacts = ref([]);
const loading = ref(true);
const globalFilter = ref('');
const statusFilter = ref(null);

const statusOptions = [
  { label: 'All', value: null },
  { label: 'New', value: 'new' },
  { label: 'In Progress', value: 'in_progress' },
  { label: 'Resolved', value: 'resolved' },
  { label: 'Closed', value: 'closed' }
];

const formatDate = (value) => {
  if (!value) return '';
  const date = new Date(value);
  return `${date.toLocaleDateString()} ${date.toLocaleTimeString()}`;
};

const getStatusSeverity = (status) => {
  switch (status?.toLowerCase()) {
    case 'new': return 'info';
    case 'in_progress': return 'warning';
    case 'resolved': return 'success';
    case 'closed': return 'secondary';
    default: return 'info';
  }
};

const getPrioritySeverity = (priority) => {
  switch (priority?.toLowerCase()) {
    case 'high': return 'danger';
    case 'medium': return 'warning';
    case 'low': return 'success';
    default: return 'info';
  }
};

const loadContacts = async () => {
  try {
    loading.value = true;
    const { data } = await api.get('admin/contacts');
    contacts.value = data;
  } catch (error) {
    console.error('Error loading contact requests:', error);
  } finally {
    loading.value = false;
  }
};

const doOpenContact = (contactId) => {
  router.push(`/contacts/${contactId}`);
};

const filteredContacts = ref([]);

const applyFilters = () => {
  let filtered = [...contacts.value];

  if (statusFilter.value) {
    filtered = filtered.filter(contact => contact.status === statusFilter.value);
  }

  filteredContacts.value = filtered;
};

onMounted(() => {
  loadContacts();
});
</script>

<template>
  <article class="contacts p-4">
    <div class="mb-4">
      <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">Contact Requests</h1>
        <div class="flex gap-3">
          <div class="p-input-icon-left">
            <i class="pi pi-search" />
            <InputText v-model="globalFilter" placeholder="Search contacts..." />
          </div>
          <Dropdown
            v-model="statusFilter"
            :options="statusOptions"
            optionLabel="label"
            optionValue="value"
            placeholder="Filter by Status"
            @change="applyFilters"
          />
        </div>
      </div>
    </div>

    <DataTable
      :value="contacts"
      :loading="loading"
      :globalFilter="globalFilter"
      paginator
      :rows="15"
      :rowsPerPageOptions="[10, 15, 25, 50]"
      tableStyle="min-width: 50rem"
      :globalFilterFields="['name', 'email', 'subject', 'status', 'priority']"
      :sortable="true"
    >
      <Column field="name" header="Name" sortable></Column>
      <Column field="email" header="Email" sortable></Column>
      <Column field="subject" header="Subject" sortable>
        <template #body="slotProps">
          <span class="max-w-xs truncate block">{{ slotProps.data.subject }}</span>
        </template>
      </Column>
      <Column field="priority" header="Priority" sortable>
        <template #body="slotProps">
          <Badge :value="slotProps.data.priority" :severity="getPrioritySeverity(slotProps.data.priority)" />
        </template>
      </Column>
      <Column field="status" header="Status" sortable>
        <template #body="slotProps">
          <Badge :value="slotProps.data.status?.replace('_', ' ')" :severity="getStatusSeverity(slotProps.data.status)" />
        </template>
      </Column>
      <Column field="createdAt" header="Received" sortable>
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
            @click="doOpenContact(slotProps.data.id)"
            v-tooltip.top="'View Details'"
          />
        </template>
      </Column>
    </DataTable>
  </article>
</template>
