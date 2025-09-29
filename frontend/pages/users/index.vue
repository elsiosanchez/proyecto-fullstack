<template>
  <div>
    <div class="flex justify-between items-center mb-6">
      <h1 class="text-3xl font-bold">Users</h1>
      <UButton>Add User</UButton>
    </div>

    <UCard>
      <UTable :rows="users" :columns="columns" :loading="loading" />
      <div class="flex justify-end px-3 py-3.5 border-t border-gray-200 dark:border-gray-700">
        <UPagination v-model="page" :page-count="pageCount" :total="total" />
      </div>
    </UCard>
  </div>
</template>

<script setup>
import { useApi } from '~/composables/useApi';
definePageMeta({ layout: 'default' });

const api = useApi();
const users = ref([]);
const loading = ref(true);

const columns = [
  { key: 'id', label: 'ID' },
  { key: 'nombre', label: 'Name' },
  { key: 'email', label: 'Email' },
  { key: 'rol', label: 'Role' },
  { key: 'created_at', label: 'Registered' },
];

// Pagination
const page = ref(1);
const pageCount = ref(10);
const total = ref(0);

async function fetchUsers() {
  loading.value = true;
  try {
    const response = await api.get('/users', {
      params: { page: page.value, limit: pageCount.value },
    });
    users.value = response.data.data;
    total.value = response.data.meta.total;
  } catch (error) {
    console.error("Failed to fetch users:", error);
  } finally {
    loading.value = false;
  }
}

watch(page, fetchUsers, { immediate: true });
</script>
