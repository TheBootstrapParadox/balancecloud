<script setup>
import { ref, onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import Card from 'primevue/card';
import Badge from 'primevue/badge';
import Button from 'primevue/button';
import Dropdown from 'primevue/dropdown';
import Textarea from 'primevue/textarea';
import Divider from 'primevue/divider';
import { useToast } from 'primevue/usetoast';
import api from '@/admin/api.js';

const route = useRoute();
const router = useRouter();
const toast = useToast();

const contact = ref(null);
const loading = ref(true);
const updating = ref(false);

const statusOptions = [
  { label: 'New', value: 'new' },
  { label: 'In Progress', value: 'in_progress' },
  { label: 'Resolved', value: 'resolved' },
  { label: 'Closed', value: 'closed' }
];

const priorityOptions = [
  { label: 'Low', value: 'low' },
  { label: 'Medium', value: 'medium' },
  { label: 'High', value: 'high' }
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

const loadContact = async () => {
  try {
    loading.value = true;
    const { data } = await api.get(`admin/contacts/${route.params.id}`);
    contact.value = data;
  } catch (error) {
    console.error('Error loading contact request:', error);
    router.push('/contacts');
  } finally {
    loading.value = false;
  }
};

const updateContactStatus = async () => {
  try {
    updating.value = true;
    await api.patch(`admin/contacts/${contact.value.id}`, {
      status: contact.value.status,
      priority: contact.value.priority
    });

    toast.add({
      severity: 'success',
      summary: 'Updated',
      detail: 'Contact request updated successfully',
      life: 3000
    });
  } catch (error) {
    console.error('Error updating contact:', error);
    toast.add({
      severity: 'error',
      summary: 'Error',
      detail: 'Failed to update contact request',
      life: 3000
    });
  } finally {
    updating.value = false;
  }
};

const goBack = () => {
  router.push('/contacts');
};

onMounted(() => {
  loadContact();
});
</script>

<template>
  <article class="contact-details p-4">
    <div class="mb-4">
      <Button
        icon="pi pi-arrow-left"
        label="Back to Contact Requests"
        text
        @click="goBack"
      />
    </div>

    <div v-if="contact" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
      <!-- Contact Information -->
      <div class="lg:col-span-2">
        <Card class="mb-6">
          <template #header>
            <div class="p-4">
              <div class="flex justify-between items-start">
                <div>
                  <h1 class="text-2xl font-bold mb-2">{{ contact.subject }}</h1>
                  <p class="text-gray-600">From: {{ contact.name }} ({{ contact.email }})</p>
                </div>
                <div class="flex gap-2">
                  <Badge :value="contact.priority" :severity="getPrioritySeverity(contact.priority)" />
                  <Badge :value="contact.status?.replace('_', ' ')" :severity="getStatusSeverity(contact.status)" />
                </div>
              </div>
            </div>
          </template>
          <template #content>
            <div class="space-y-4">
              <div>
                <h3 class="font-semibold mb-2">Message:</h3>
                <div class="bg-gray-50 p-4 rounded-lg">
                  <p class="whitespace-pre-wrap">{{ contact.message }}</p>
                </div>
              </div>

              <div class="grid grid-cols-2 gap-4 text-sm">
                <div>
                  <span class="font-medium">Received:</span>
                  <p>{{ formatDate(contact.createdAt) }}</p>
                </div>
                <div v-if="contact.phone">
                  <span class="font-medium">Phone:</span>
                  <p>{{ contact.phone }}</p>
                </div>
              </div>

              <div v-if="contact.company">
                <span class="font-medium">Company:</span>
                <p>{{ contact.company }}</p>
              </div>
            </div>
          </template>
        </Card>

        <!-- Response/Notes Section -->
        <Card v-if="contact.response || contact.notes">
          <template #header>
            <div class="p-4">
              <h2 class="text-xl font-bold">Admin Response & Notes</h2>
            </div>
          </template>
          <template #content>
            <div class="space-y-4">
              <div v-if="contact.response">
                <h3 class="font-semibold mb-2">Response:</h3>
                <div class="bg-blue-50 p-4 rounded-lg">
                  <p class="whitespace-pre-wrap">{{ contact.response }}</p>
                </div>
              </div>

              <div v-if="contact.notes">
                <h3 class="font-semibold mb-2">Internal Notes:</h3>
                <div class="bg-yellow-50 p-4 rounded-lg">
                  <p class="whitespace-pre-wrap">{{ contact.notes }}</p>
                </div>
              </div>
            </div>
          </template>
        </Card>
      </div>

      <!-- Actions Panel -->
      <div>
        <Card>
          <template #header>
            <div class="p-4">
              <h2 class="text-xl font-bold">Actions</h2>
            </div>
          </template>
          <template #content>
            <div class="space-y-4">
              <div>
                <label class="block font-medium mb-2">Status:</label>
                <Dropdown
                  v-model="contact.status"
                  :options="statusOptions"
                  optionLabel="label"
                  optionValue="value"
                  class="w-full"
                />
              </div>

              <div>
                <label class="block font-medium mb-2">Priority:</label>
                <Dropdown
                  v-model="contact.priority"
                  :options="priorityOptions"
                  optionLabel="label"
                  optionValue="value"
                  class="w-full"
                />
              </div>

              <Button
                label="Update Status"
                icon="pi pi-save"
                :loading="updating"
                @click="updateContactStatus"
                class="w-full"
              />

              <Divider />

              <div class="space-y-2">
                <Button
                  label="Reply via Email"
                  icon="pi pi-envelope"
                  severity="info"
                  outlined
                  class="w-full"
                  @click="() => window.location.href = `mailto:${contact.email}?subject=Re: ${contact.subject}`"
                />

                <Button
                  label="Mark as Resolved"
                  icon="pi pi-check"
                  severity="success"
                  outlined
                  class="w-full"
                  @click="() => { contact.status = 'resolved'; updateContactStatus(); }"
                  :disabled="contact.status === 'resolved'"
                />

                <Button
                  label="Close Request"
                  icon="pi pi-times"
                  severity="secondary"
                  outlined
                  class="w-full"
                  @click="() => { contact.status = 'closed'; updateContactStatus(); }"
                  :disabled="contact.status === 'closed'"
                />
              </div>
            </div>
          </template>
        </Card>

        <!-- Contact History -->
        <Card v-if="contact.history" class="mt-4">
          <template #header>
            <div class="p-4">
              <h3 class="text-lg font-bold">History</h3>
            </div>
          </template>
          <template #content>
            <div class="space-y-3">
              <div
                v-for="(entry, index) in contact.history"
                :key="index"
                class="text-sm border-l-2 border-gray-200 pl-3"
              >
                <div class="font-medium">{{ entry.action }}</div>
                <div class="text-gray-600">{{ formatDate(entry.timestamp) }}</div>
                <div v-if="entry.user" class="text-gray-500">by {{ entry.user }}</div>
              </div>
            </div>
          </template>
        </Card>
      </div>
    </div>
  </article>
</template>
