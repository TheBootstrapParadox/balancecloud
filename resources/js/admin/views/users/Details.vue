<script setup>
import { reactive } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import api from '@/admin/api.js';

const route = useRoute();
const router = useRouter();

const userList = reactive([]);

// created
console.log(route.params);
api.get('users')
  .then(({ data }) => {
    users.push(...data);
  })
  .catch((error) => {
    console.error(error);
  });

const doOpenUser = (userId) => {
  router.push(`/users/${userId}`);
};

</script>

<template>
  <article class="users">
    User Details
  </article>
</template>
