<script setup>
import { ref, onMounted } from "vue";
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
import api from "@/admin/api.js";

const route = useRoute();
const router = useRouter();
const toast = useToast();
const confirm = useConfirm();

const transactionName = ref(null);
const loading = ref(true);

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

const loadTransactionName = async () => {
  try {
    loading.value = true;
    // TODO: Implement API call to fetch transaction name with related transactions
    // const { data } = await api.get(`transaction-names/${route.params.id}?with=transactions`);
    // transactionName.value = data;

    // For now, mock data to show structure
    transactionName.value = {
      id: route.params.id,
      name: "Juniper Auto",
      user_id: "some-user-id",
      transactions: [
        // TODO: These should come from the API response
        // Each transaction should include relevant transaction details
      ]
    };
  } catch (error) {
    console.error("Error loading transaction name:", error);
    toast.add({
      severity: "error",
      summary: "Error",
      detail: "Failed to load transaction name details",
      life: 3000,
    });
  } finally {
    loading.value = false;
  }
};

const doEditTransactionName = () => {
  router.push(`/transaction-names/${transactionName.value.id}/edit`);
};

const viewTransaction = (transactionId) => {
  router.push(`/transactions/${transactionId}`);
};

onMounted(() => {
  loadTransactionName();
});
</script>

<template>
  <article class="transaction-name-details p-4">
    <!-- Header with navigation and actions -->
    <div class="mb-6 flex items-center justify-between">
      <div class="flex items-center gap-4">
        <Button
          icon="pi pi-arrow-left"
          text
          @click="router.back()"
          class="text-gray-600 hover:text-gray-800"
          title="Back"
        />
        <h1 class="text-3xl font-bold text-gray-800">Transaction Name Details</h1>
      </div>
      <div class="flex-grow" />
      <div class="flex gap-2" v-if="transactionName">
        <Button
          icon="pi pi-pencil"
          label="Edit"
          text
          size="small"
          @click="doEditTransactionName"
          title="Edit Transaction Name"
          class="text-orange-600 hover:bg-orange-50"
        />
      </div>
    </div>

    <!-- Loading state -->
    <div v-if="loading" class="flex h-64 items-center justify-center">
      <i class="pi pi-spin pi-spinner text-4xl text-blue-500"></i>
    </div>

    <!-- Transaction Name Details -->
    <div v-else-if="transactionName" class="space-y-6">
      <!-- Transaction Name Information Card -->
      <Card>
        <template #title>
          <div class="flex items-center gap-3">
            <i class="pi pi-tag text-2xl text-purple-500"></i>
            <span>Transaction Name Information</span>
          </div>
        </template>
        <template #content>
          <div class="grid grid-cols-2 gap-6">
            <label class="mb-1 text-sm font-medium text-gray-600"
              >Transaction Name ID</label
            >
            <div class="font-mono text-lg text-gray-800">{{ transactionName.id }}</div>

            <label class="mb-1 text-sm font-medium text-gray-600"
              >Name</label
            >
            <div class="text-lg text-gray-800">{{ transactionName.name }}</div>

            <!-- TODO: Add more fields as available from the API -->
            <!--
            <template v-if="transactionName.created_at">
              <label class="mb-1 text-sm font-medium text-gray-600"
                >Created</label
              >
              <div class="text-lg text-gray-800">
                {{ formatDate(transactionName.created_at) }}
              </div>
            </template>
            -->
          </div>
        </template>
      </Card>

      <!-- Related Transactions Section -->
      <Card>
        <template #title>
          <div class="flex items-center gap-3">
            <i class="pi pi-list text-2xl text-green-500"></i>
            <span>Related Transactions</span>
            <Tag
              :value="transactionName.transactions?.length || 0"
              severity="info"
              class="ml-2"
            />
          </div>
        </template>
        <template #content>
          <div
            v-if="!transactionName.transactions || transactionName.transactions.length === 0"
            class="py-8 text-center"
          >
            <i class="pi pi-list mb-4 text-4xl text-gray-400"></i>
            <p class="text-gray-600">No transactions found using this transaction name.</p>
          </div>

          <!-- TODO: Implement transactions DataTable -->
          <!-- This should show all transactions that use this transaction name -->
          <DataTable
            v-else
            :value="transactionName.transactions"
            stripedRows
            :showGridlines="false"
            paginator
            :rows="10"
            :rowsPerPageOptions="[5, 10, 20, 50]"
            class="mt-4"
            sortable
          >
            <!-- TODO: Add appropriate columns based on Transaction model -->
            <!--
            <Column field="id" header="Transaction ID" sortable>
              <template #body="slotProps">
                <span class="font-mono text-sm">{{ slotProps.data.id }}</span>
              </template>
            </Column>

            <Column field="amount" header="Amount" sortable>
              <template #body="slotProps">
                <div class="text-right font-mono">
                  <span
                    :class="
                      slotProps.data.amount >= 0
                        ? 'text-green-600'
                        : 'text-red-600'
                    "
                  >
                    {{ formatCurrency(slotProps.data.amount) }}
                  </span>
                </div>
              </template>
            </Column>

            <Column field="date" header="Date" sortable>
              <template #body="slotProps">
                <span class="text-sm">{{
                  formatDate(slotProps.data.date)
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
                  @click="viewTransaction(slotProps.data.id)"
                  title="View Transaction Details"
                  class="text-blue-600 hover:bg-blue-50"
                />
              </template>
            </Column>
            -->
          </DataTable>
        </template>
      </Card>
    </div>

    <!-- Error state -->
    <div v-else class="py-8 text-center">
      <i class="pi pi-exclamation-triangle mb-4 text-4xl text-red-500"></i>
      <p class="text-gray-600">Failed to load transaction name details.</p>
      <Button
        icon="pi pi-refresh"
        label="Retry"
        text
        size="small"
        @click="loadTransactionName"
        title="Retry Loading"
        class="mt-4 text-blue-600 hover:bg-blue-50"
      />
    </div>

    <Toast />
    <ConfirmDialog />
  </article>
</template>
