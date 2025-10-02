<script setup>
import { ref, onMounted, computed } from "vue";
import { useRoute, useRouter } from "vue-router";
import { useToast } from "primevue/usetoast";
import { useConfirm } from "primevue/useconfirm";
import Card from "primevue/card";
import Button from "primevue/button";
import DataTable from "primevue/datatable";
import Column from "primevue/column";
import Tag from "primevue/tag";
import Toast from "primevue/toast";
import ConfirmDialog from "primevue/confirmdialog";
import InputText from "primevue/inputtext";
import api from "@/admin/api.js";

const route = useRoute();
const router = useRouter();
const toast = useToast();
const confirm = useConfirm();

const user = ref(null);
const loading = ref(true);
const transactionNamesFilter = ref('');

const formatDate = (value) => {
  if (!value) return "";
  const date = new Date(value);
  return `${date.toLocaleDateString()} ${date.toLocaleTimeString()}`;
};

const formatCurrency = (value) => {
  if (!value && value !== 0) return "$0.00";
  return new Intl.NumberFormat("en-US", {
    style: "currency",
    currency: "USD",
  }).format(value);
};

const getAccountTypeColor = (type) => {
  const colors = {
    checking: "success",
    savings: "info",
    credit: "warning",
    investment: "secondary",
  };
  return colors[type?.toLowerCase()] || "secondary";
};

const filteredTransactionNames = computed(() => {
  if (!user.value?.transactionNames) return [];

  if (!transactionNamesFilter.value) {
    return user.value.transactionNames;
  }

  const filter = transactionNamesFilter.value.toLowerCase();
  return user.value.transactionNames.filter(transactionName =>
    transactionName.name.toLowerCase().includes(filter) ||
    transactionName.id.toLowerCase().includes(filter)
  );
});

const loadUser = async () => {
  try {
    loading.value = true;
    const { data } = await api.get(
      `users/${route.params.id}?with=accounts.balance,transactionNames`,
    );
    user.value = data;
  } catch (error) {
    console.error("Error loading user:", error);
    toast.add({
      severity: "error",
      summary: "Error",
      detail: "Failed to load user details",
      life: 3000,
    });
  } finally {
    loading.value = false;
  }
};

const doEditUser = () => {
  router.push(`/users/${user.value.id}/edit`);
};

const doDeleteUser = () => {
  confirm.require({
    message: `Are you sure you want to delete user "${user.value.name}" (${user.value.username})? This action cannot be undone and will also delete all associated accounts and transactions.`,
    header: "Confirm User Deletion",
    icon: "pi pi-exclamation-triangle",
    rejectClass: "p-button-secondary p-button-outlined",
    rejectLabel: "Cancel",
    acceptLabel: "Delete User",
    acceptClass: "p-button-danger",
    accept: async () => {
      try {
        await api.delete(`users/${user.value.id}`);

        toast.add({
          severity: "success",
          summary: "Deleted",
          detail: `User "${user.value.name}" has been deleted successfully`,
          life: 3000,
        });

        // Navigate back to users list
        router.push("/users");
      } catch (error) {
        console.error("Error deleting user:", error);
        toast.add({
          severity: "error",
          summary: "Error",
          detail: "Failed to delete user",
          life: 3000,
        });
      }
    },
  });
};

const viewAccount = (accountId) => {
  router.push(`/accounts/${accountId}`);
};

const viewTransactionName = (transactionNameId) => {
  router.push(`/transaction-names/${transactionNameId}`);
};

const editTransactionName = (transactionNameId) => {
  router.push(`/transaction-names/${transactionNameId}/edit`);
};

onMounted(() => {
  loadUser();
});
</script>

<template>
  <article class="user-details p-4">
    <!-- Header with navigation and actions -->
    <div class="mb-6 flex items-center justify-between">
      <div class="flex items-center gap-4">
        <Button
          icon="pi pi-arrow-left"
          text
          @click="router.push('/users')"
          class="text-gray-600 hover:text-gray-800"
          title="Back to Users"
        />
        <h1 class="text-3xl font-bold text-gray-800">User Details</h1>
      </div>
      <div class="flex-grow" />
      <div class="flex gap-2" v-if="user">
        <Button
          icon="pi pi-pencil"
          label="Edit"
          text
          size="small"
          @click="doEditUser"
          title="Edit User"
          class="text-orange-600 hover:bg-orange-50"
        />
        <Button
          icon="pi pi-trash"
          label="Delete"
          text
          size="small"
          @click="doDeleteUser"
          title="Delete User"
          class="text-red-600 hover:bg-red-50"
        />
      </div>
    </div>

    <!-- Loading state -->
    <div v-if="loading" class="flex h-64 items-center justify-center">
      <i class="pi pi-spin pi-spinner text-4xl text-blue-500"></i>
    </div>

    <!-- User Details -->
    <div v-else-if="user" class="space-y-6">
      <!-- User Information Card -->
      <Card>
        <template #title>
          <div class="flex items-center gap-3">
            <i class="pi pi-user text-2xl text-blue-500"></i>
            <span>User Information</span>
          </div>
        </template>
        <template #content>
          <div class="grid grid-cols-2 gap-6 ">
            <label class="mb-1 text-sm font-medium text-gray-600"
              >User ID</label
            >
            <div class="font-mono text-lg text-gray-800">{{ user.id }}</div>

            <label class="mb-1 text-sm font-medium text-gray-600"
              >Username</label
            >
            <div class="text-lg text-gray-800">{{ user.username }}</div>

            <label class="mb-1 text-sm font-medium text-gray-600"
              >Full Name</label
            >
            <div class="text-lg text-gray-800">
              {{ user.name || "Not provided" }}
            </div>

            <label class="mb-1 text-sm font-medium text-gray-600"
              >Email Address</label
            >
            <div class="text-lg text-gray-800">{{ user.email }}</div>
            <template v-if="user.created_at">
              <label class="mb-1 text-sm font-medium text-gray-600"
                >Member Since</label
              >
              <div class="text-lg text-gray-800">
                {{ formatDate(user.created_at) }}
              </div>
            </template>

            <template v-if="user.status">
              <label class="mb-1 text-sm font-medium text-gray-600"
                >Status</label
              >
              <Tag
                :value="user.status"
                :severity="user.status === 'active' ? 'success' : 'warning'"
                class="text-sm"
              />
            </template>
          </div>
        </template>
      </Card>

      <!-- Accounts Section -->
      <Card>
        <template #title>
          <div class="flex items-center gap-3">
            <i class="pi pi-wallet text-2xl text-green-500"></i>
            <span>User Accounts</span>
            <Tag
              :value="user.accounts?.length || 0"
              severity="info"
              class="ml-2"
            />
          </div>
        </template>
        <template #content>
          <div
            v-if="!user.accounts || user.accounts.length === 0"
            class="py-8 text-center"
          >
            <i class="pi pi-wallet mb-4 text-4xl text-gray-400"></i>
            <p class="text-gray-600">No accounts found for this user.</p>
          </div>

          <DataTable
            v-else
            :value="user.accounts"
            stripedRows
            :showGridlines="false"
            class="mt-4"
          >
            <Column field="id" header="Account ID" sortable>
              <template #body="slotProps">
                <span class="font-mono text-sm">{{ slotProps.data.id }}</span>
              </template>
            </Column>

            <Column field="name" header="Account Name" sortable>
              <template #body="slotProps">
                <div class="font-medium">{{ slotProps.data.name }}</div>
                <div
                  class="text-sm text-gray-600"
                  v-if="slotProps.data.description"
                >
                  {{ slotProps.data.description }}
                </div>
              </template>
            </Column>

            <Column field="type" header="Type" sortable>
              <template #body="slotProps">
                <Tag
                  :value="slotProps.data.type"
                  :severity="getAccountTypeColor(slotProps.data.type)"
                  class="text-sm"
                />
              </template>
            </Column>

            <Column field="balance" header="Balance" sortable>
              <template #body="slotProps">
                <div class="text-right font-mono">
                  <span
                    :class="
                      slotProps.data.balance >= 0
                        ? 'text-green-600'
                        : 'text-red-600'
                    "
                  >
                    {{ formatCurrency(slotProps.data.balance.amount) }}
                  </span>
                </div>
              </template>
            </Column>

            <Column field="created_at" header="Created" sortable>
              <template #body="slotProps">
                <span class="text-sm">{{
                  formatDate(slotProps.data.created_at)
                }}</span>
              </template>
            </Column>

            <Column
              header="Actions"
              :exportable="false"
              style="min-width: 100px"
            >
              <template #body="slotProps">
                <Button
                  icon="pi pi-eye"
                  label="View"
                  text
                  size="small"
                  @click="viewAccount(slotProps.data.id)"
                  title="View Account Details"
                  class="text-blue-600 hover:bg-blue-50"
                />
              </template>
            </Column>
          </DataTable>
        </template>
      </Card>

      <!-- Transaction Names Used Section -->
      <Card>
        <template #title>
          <div class="flex items-center gap-3">
            <i class="pi pi-tags text-2xl text-purple-500"></i>
            <span>Transaction Names Used</span>
            <Tag
              :value="user.transactionNames?.length || 0"
              severity="info"
              class="ml-2"
            />
          </div>
        </template>
        <template #content>
          <div
            v-if="!user.transactionNames || user.transactionNames.length === 0"
            class="py-8 text-center"
          >
            <i class="pi pi-tags mb-4 text-4xl text-gray-400"></i>
            <p class="text-gray-600">No transaction names found for this user.</p>
          </div>

          <div v-else>
            <!-- Search/Filter Input -->
            <div class="mb-4 flex items-center gap-2">
              <span class="text-sm text-gray-600">Filter:</span>
              <InputText
                v-model="transactionNamesFilter"
                placeholder="Search by name or ID..."
                class="w-64"
              />
              <span class="text-xs text-gray-500">
                Showing {{ filteredTransactionNames.length }} of {{ user.transactionNames.length }}
              </span>
            </div>

            <DataTable
              :value="filteredTransactionNames"
              stripedRows
              :showGridlines="false"
              paginator
              :rows="10"
              :rowsPerPageOptions="[5, 10, 20, 50]"
              class="mt-4"
              sortable
            >
              <Column field="id" header="Transaction Name ID" sortable>
                <template #body="slotProps">
                  <span class="font-mono text-sm">{{ slotProps.data.id }}</span>
                </template>
              </Column>

              <Column field="name" header="Name" sortable>
                <template #body="slotProps">
                  <div class="font-medium">{{ slotProps.data.name }}</div>
                </template>
              </Column>

              <Column
                header="Actions"
                :exportable="false"
                style="min-width: 150px"
              >
                <template #body="slotProps">
                  <div class="flex gap-2">
                    <Button
                      icon="pi pi-eye"
                      label="View"
                      text
                      size="small"
                      @click="viewTransactionName(slotProps.data.id)"
                      title="View Transaction Name Details"
                      class="text-blue-600 hover:bg-blue-50"
                    />
                    <Button
                      icon="pi pi-pencil"
                      label="Edit"
                      text
                      size="small"
                      @click="editTransactionName(slotProps.data.id)"
                      title="Edit Transaction Name"
                      class="text-orange-600 hover:bg-orange-50"
                    />
                  </div>
                </template>
              </Column>
            </DataTable>
          </div>
        </template>
      </Card>
    </div>

    <!-- Error state -->
    <div v-else class="py-8 text-center">
      <i class="pi pi-exclamation-triangle mb-4 text-4xl text-red-500"></i>
      <p class="text-gray-600">Failed to load user details.</p>
      <Button
        icon="pi pi-refresh"
        label="Retry"
        text
        size="small"
        @click="loadUser"
        title="Retry Loading"
        class="mt-4 text-blue-600 hover:bg-blue-50"
      />
    </div>

    <Toast />
    <ConfirmDialog />
  </article>
</template>
