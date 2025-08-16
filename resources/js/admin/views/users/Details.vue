<script setup>
import { ref } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import api from '@/admin/api.js';

const route = useRoute();
const router = useRouter();

const user = ref(null);

// created
api.get(`users/${route.params.id}?with=accounts,transactions`)
  .then(({ data }) => {
    user.value = data;
  })
  .catch((error) => {
    console.error(error);
  });
</script>

<template>
  <article class="users">
    User Details
    <pre>{{ user }}</pre>
  </article>
</template>
