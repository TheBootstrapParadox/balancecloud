<script setup>
import { ref, onMounted, watch } from 'vue';
import { useRouter } from 'vue-router';
import { useToast } from 'primevue/usetoast';
import { useConfirm } from 'primevue/useconfirm';
import DataTable from 'primevue/datatable';
import Column from 'primevue/column';
import Button from 'primevue/button';
import InputText from 'primevue/inputtext';
import Card from 'primevue/card';
import Dropdown from 'primevue/dropdown';
import Toast from 'primevue/toast';
import ConfirmDialog from 'primevue/confirmdialog';
import api from '@/admin/api.js';

const router = useRouter();
const toast = useToast();
const confirm = useConfirm();

const users = ref([]);
const loading = ref(true);
const globalFilterValue = ref('');
const searchMode = ref('client'); // 'client' or 'server'
const totalRecords = ref(0);
const lazyParams = ref({});

const searchModeOptions = [
  { label: 'Client-side Search', value: 'client' },
  { label: 'Server-side Search', value: 'server' }
];

const formatDate = (value) => {
  if (!value) return '';
  const date = new Date(value);
  return `${date.toLocaleDateString()} ${date.toLocaleTimeString()}`;
};

const loadUsers = async (params = {}) => {
  try {
    loading.value = true;

    let endpoint = 'admin/users';
    const queryParams = new URLSearchParams();

    if (searchMode.value === 'server') {
      // Server-side search and pagination
      if (params.search) queryParams.append('search', params.search);
      if (params.page) queryParams.append('page', params.page);
      if (params.size) queryParams.append('size', params.size);
      if (params.sortField) queryParams.append('sort', params.sortField);
      if (params.sortOrder) queryParams.append('order', params.sortOrder === 1 ? 'asc' : 'desc');

      if (queryParams.toString()) {
        endpoint += '?' + queryParams.toString();
      }
    }

    const { data } = await api.get(endpoint);

    if (searchMode.value === 'server' && data.data) {
      // Server returns paginated response
      users.value = data.data;
      totalRecords.value = data.total || data.data.length;
    } else {
      // Client-side filtering
      users.value = data;
      totalRecords.value = data.length;
    }
  } catch (error) {
    console.error('Error loading users:', error);
    toast.add({
      severity: 'error',
      summary: 'Error',
      detail: 'Failed to load users',
      life: 3000
    });
  } finally {
    loading.value = false;
  }
};

// Server-side search with debounce
const searchUsers = async () => {
  if (searchMode.value === 'server') {
    await loadUsers({
      search: globalFilterValue.value,
      page: 1,
      size: lazyParams.value.rows || 10
    });
  }
};

// Handle lazy loading for server-side operations
const onLazyLoad = async (event) => {
  lazyParams.value = event;

  if (searchMode.value === 'server') {
    await loadUsers({
      search: globalFilterValue.value,
      page: Math.floor(event.first / event.rows) + 1,
      size: event.rows,
      sortField: event.sortField,
      sortOrder: event.sortOrder
    });
  }
};

// Watch for search mode changes
watch(searchMode, async () => {
  globalFilterValue.value = ''; // Clear search when switching modes
  await loadUsers();
});

// Watch for search input changes (with debounce for server mode)
let searchTimeout;
watch(globalFilterValue, () => {
  if (searchMode.value === 'server') {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(searchUsers, 500); // 500ms debounce
  }
});

const doOpenUser = (userId) => {
  router.push(`/users/${userId}`);
};

const doEditUser = (userId) => {
  router.push(`/users/${userId}/edit`);
};

const doDeleteUser = (user) => {
  confirm.require({
    message: `Are you sure you want to delete user "${user.name}" (${user.username})? This action cannot be undone.`,
    header: 'Confirm Deletion',
    icon: 'pi pi-exclamation-triangle',
    rejectClass: 'p-button-secondary p-button-outlined',
    rejectLabel: 'Cancel',
    acceptLabel: 'Delete',
    acceptClass: 'p-button-danger',
    accept: async () => {
      try {
        await api.delete(`admin/users/${user.id}`);

        // Remove user from local array
        const index = users.value.findIndex(u => u.id === user.id);
        if (index > -1) {
          users.value.splice(index, 1);
        }

        toast.add({
          severity: 'success',
          summary: 'Deleted',
          detail: `User "${user.name}" has been deleted successfully`,
          life: 3000
        });
      } catch (error) {
        console.error('Error deleting user:', error);
        toast.add({
          severity: 'error',
          summary: 'Error',
          detail: 'Failed to delete user',
          life: 3000
        });
      }
    },
    reject: () => {
      // User cancelled - no action needed
    }
  });
};

onMounted(() => {
  loadUsers();
});
</script>

<template>
  <article class="users p-4">
    <Card class="mb-4">
      <template #title>
        <div class="flex justify-between items-center">
          <h2 class="text-2xl font-semibold text-gray-800">Users Management</h2>
          <div class="flex items-center gap-4">
            <div class="flex items-center gap-2">
              <span class="text-sm text-gray-600">Mode:</span>
              <Dropdown
                v-model="searchMode"
                :options="searchModeOptions"
                optionLabel="label"
                optionValue="value"
                class="w-44"
              />
            </div>
            <div class="flex items-center gap-2">
              <span class="text-sm text-gray-600">Search:</span>
              <InputText
                v-model="globalFilterValue"
                placeholder="Search users..."
                class="w-64"
              />
            </div>
          </div>
        </div>
      </template>
      <template #content>
        <DataTable
          :value="users"
          :loading="loading"
          :globalFilterValue="searchMode === 'client' ? globalFilterValue : null"
          :lazy="searchMode === 'server'"
          :totalRecords="totalRecords"
          @lazy-load="onLazyLoad"
          paginator
          :rows="10"
          :rowsPerPageOptions="[5, 10, 20, 50]"
          tableStyle="min-width: 50rem"
          :globalFilterFields="['username', 'name', 'email']"
          :sortable="true"
          stripedRows
          :showGridlines="false"
        >
      <Column field="username" header="Username" sortable></Column>
      <Column field="name" header="Name" sortable></Column>
      <Column field="email" header="Email address" sortable></Column>
      <Column field="createdAt" header="Created" sortable>
        <template #body="slotProps">
          {{ formatDate(slotProps.data.createdAt) }}
        </template>
      </Column>
      <Column header="Operations" :exportable="false" style="min-width: 150px">
        <template #body="slotProps">
          <div class="flex gap-2 justify-center">
            <Button
              icon="pi pi-eye"
              label="View"
              text
              size="small"
              @click="doOpenUser(slotProps.data.id)"
              title="View Details"
              class="text-blue-600 hover:bg-blue-50"
            />
            <Button
              icon="pi pi-trash"
              label="Delete"
              text
              size="small"
              @click="doDeleteUser(slotProps.data)"
              title="Delete User"
              class="text-red-600 hover:bg-red-50"
            />
          </div>
        </template>
      </Column>
        </DataTable>
      </template>
    </Card>

    <Toast />
    <ConfirmDialog />
  </article>
</template>
