<script setup>
import { reactive } from 'vue';
import { useRouter } from 'vue-router';
import api from '@/admin/api.js';

const router = useRouter();

const users = reactive([]);

const formatDate = (_row, _col, value) => `${new Date(value).toLocaleDateString()} ${new Date(
  value
).toLocaleTimeString()}`;

// created
api
  .get('admin/users')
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
    <el-table :data="users">
      <el-table-column prop="username" label="Username" />
      <el-table-column prop="name" label="Name" />
      <el-table-column prop="email" label="Email address" />
      <el-table-column
        prop="createdAt"
        :formatter="formatDate"
        label="Created"
      />
      <el-table-column fixed="right" label="Operations" width="120">
        <template #default="scope">
          <el-button
            link
            type="primary"
            size="small"
            @click="doOpenUser(scope.row.id)"
          >Detail</el-button
          >
        </template>
      </el-table-column>
    </el-table>
  </article>
</template>
