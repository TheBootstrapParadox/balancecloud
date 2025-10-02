<script setup>
import { ref, onMounted } from "vue";
import { useRoute, useRouter } from "vue-router";
import { useToast } from "primevue/usetoast";
import Card from "primevue/card";
import Button from "primevue/button";
import InputText from "primevue/inputtext";
import Toast from "primevue/toast";
import { Form } from "@primevue/forms";
import api from "@/admin/api.js";

const route = useRoute();
const router = useRouter();
const toast = useToast();

const loading = ref(true);
const saving = ref(false);
const transactionName = ref(null);

const form = ref({
  name: '',
});

const formatDate = (value) => {
  if (!value) return "";
  const date = new Date(value);
  return `${date.toLocaleDateString()} ${date.toLocaleTimeString()}`;
};

const loadTransactionName = async () => {
  try {
    loading.value = true;
    // TODO: Implement API call to fetch transaction name
    // const { data } = await api.get(`transaction-names/${route.params.id}`);
    // transactionName.value = data;

    // For now, mock data to show structure
    transactionName.value = {
      id: route.params.id,
      name: "Juniper Auto",
      user_id: "some-user-id",
    };

    // Populate form with current data
    form.value.name = transactionName.value.name;
  } catch (error) {
    console.error("Error loading transaction name:", error);
    toast.add({
      severity: "error",
      summary: "Error",
      detail: "Failed to load transaction name",
      life: 3000,
    });
  } finally {
    loading.value = false;
  }
};

const saveTransactionName = async () => {
  try {
    saving.value = true;

    // TODO: Implement API call to update transaction name
    // const { data } = await api.put(`transaction-names/${route.params.id}`, {
    //   name: form.value.name
    // });

    toast.add({
      severity: "success",
      summary: "Success",
      detail: "Transaction name updated successfully",
      life: 3000,
    });

    // Navigate back to details view
    router.push(`/transaction-names/${route.params.id}`);
  } catch (error) {
    console.error("Error saving transaction name:", error);
    toast.add({
      severity: "error",
      summary: "Error",
      detail: "Failed to save transaction name",
      life: 3000,
    });
  } finally {
    saving.value = false;
  }
};

const cancelEdit = () => {
  router.push(`/transaction-names/${route.params.id}`);
};

onMounted(() => {
  loadTransactionName();
});
</script>

<template>
  <article class="transaction-name-edit p-4">
    <!-- Header with navigation -->
    <div class="mb-6 flex items-center justify-between">
      <div class="flex items-center gap-4">
        <Button
          icon="pi pi-arrow-left"
          text
          @click="cancelEdit"
          class="text-gray-600 hover:text-gray-800"
          title="Back to Details"
        />
        <h1 class="text-3xl font-bold text-gray-800">Edit Transaction Name</h1>
      </div>
    </div>

    <!-- Loading state -->
    <div v-if="loading" class="flex h-64 items-center justify-center">
      <i class="pi pi-spin pi-spinner text-4xl text-blue-500"></i>
    </div>

    <!-- Edit Form -->
    <div v-else-if="transactionName" class="max-w-2xl">
      <Card>
        <template #title>
          <div class="flex items-center gap-3">
            <i class="pi pi-pencil text-2xl text-orange-500"></i>
            <span>Edit Transaction Name</span>
          </div>
        </template>
        <template #content>
          <Form @submit="saveTransactionName">
            <div class="space-y-6">
              <!-- Transaction Name ID (read-only) -->
              <div class="grid grid-cols-1 gap-2">
                <label class="text-sm font-medium text-gray-600">
                  Transaction Name ID
                </label>
                <div class="font-mono text-gray-800 p-3 bg-gray-50 rounded border">
                  {{ transactionName.id }}
                </div>
                <small class="text-gray-500">This field cannot be edited</small>
              </div>

              <!-- Transaction Name -->
              <div class="grid grid-cols-1 gap-2">
                <label for="name" class="text-sm font-medium text-gray-600">
                  Name <span class="text-red-500">*</span>
                </label>
                <InputText
                  id="name"
                  v-model="form.name"
                  placeholder="Enter transaction name"
                  required
                  fluid
                  :invalid="!form.name || form.name.trim() === ''"
                />
                <small class="text-gray-500">
                  This name will be used to categorize transactions
                </small>
              </div>

              <!-- TODO: Add more editable fields as needed -->
              <!-- For example, if transaction names have categories, descriptions, etc. -->

              <!-- Action Buttons -->
              <div class="flex gap-3 pt-4">
                <Button
                  type="submit"
                  label="Save Changes"
                  :loading="saving"
                  :disabled="!form.name || form.name.trim() === ''"
                  class="flex-1"
                />
                <Button
                  type="button"
                  label="Cancel"
                  severity="secondary"
                  @click="cancelEdit"
                  :disabled="saving"
                  outlined
                />
              </div>
            </div>
          </Form>
        </template>
      </Card>

      <!-- Additional Information Card -->
      <Card class="mt-6">
        <template #title>
          <div class="flex items-center gap-3">
            <i class="pi pi-info-circle text-2xl text-blue-500"></i>
            <span>Additional Information</span>
          </div>
        </template>
        <template #content>
          <div class="space-y-4 text-sm text-gray-600">
            <div>
              <strong>Transaction Name ID:</strong> {{ transactionName.id }}
            </div>
            <!-- TODO: Add more read-only information fields -->
            <!--
            <div v-if="transactionName.created_at">
              <strong>Created:</strong> {{ formatDate(transactionName.created_at) }}
            </div>
            <div v-if="transactionName.updated_at">
              <strong>Last Updated:</strong> {{ formatDate(transactionName.updated_at) }}
            </div>
            <div v-if="transactionName.transactions_count">
              <strong>Number of Transactions:</strong> {{ transactionName.transactions_count }}
            </div>
            -->

            <div class="p-3 bg-yellow-50 border border-yellow-200 rounded">
              <div class="flex items-start gap-2">
                <i class="pi pi-exclamation-triangle text-yellow-600 mt-0.5"></i>
                <div>
                  <strong class="text-yellow-800">Note:</strong>
                  <span class="text-yellow-700">
                    Changing this transaction name will affect how it appears in all related transactions.
                  </span>
                </div>
              </div>
            </div>
          </div>
        </template>
      </Card>
    </div>

    <!-- Error state -->
    <div v-else class="py-8 text-center">
      <i class="pi pi-exclamation-triangle mb-4 text-4xl text-red-500"></i>
      <p class="text-gray-600">Failed to load transaction name.</p>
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
  </article>
</template>
