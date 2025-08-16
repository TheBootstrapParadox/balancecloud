<script setup>
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import DataTable from 'primevue/datatable';
import Column from 'primevue/column';
import Button from 'primevue/button';
import api from '@/admin/api.js';

const router = useRouter();

const users = ref([]);
const loading = ref(true);

const formatDate = (value) => {
  if (!value) return '';
  const date = new Date(value);
  return `${date.toLocaleDateString()} ${date.toLocaleTimeString()}`;
};

const loadUsers = async () => {
  try {
    loading.value = true;
    const { data } = await api.get('admin/users');
    users.value = data;
  } catch (error) {
    console.error('Error loading users:', error);
  } finally {
    loading.value = false;
  }
};

const doOpenUser = (userId) => {
  router.push(`/users/${userId}`);
};

onMounted(() => {
  loadUsers();
});
</script>

<template>
  <article class="users p-4">
    <DataTable
      :value="users"
      :loading="loading"
      paginator
      :rows="10"
      :rowsPerPageOptions="[5, 10, 20, 50]"
      tableStyle="min-width: 50rem"
      :globalFilterFields="['username', 'name', 'email']"
      :sortable="true"
    >
      <Column field="username" header="Username" sortable></Column>
      <Column field="name" header="Name" sortable></Column>
      <Column field="email" header="Email address" sortable></Column>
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
            @click="doOpenUser(slotProps.data.id)"
            v-tooltip.top="'View Details'"
          />
        </template>
      </Column>
    </DataTable>
  </article>
</template>
