<script setup>
import Card from 'primevue/card';
</script>

<template>
  <Card class="mx-5 my-5">
    <template #header>
      <div class="p-4">
        <h1 class="text-red-600 text-2xl font-bold">404 Error</h1>
      </div>
    </template>
    <template #content>
      <div class="flex items-center gap-4">
        <i class="pi pi-exclamation-triangle text-red-500 text-xl"></i>
        <p class="text-lg">Page does not exist</p>
      </div>
    </template>
  </Card>
</template>
