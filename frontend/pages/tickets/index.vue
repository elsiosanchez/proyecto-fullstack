<template>
  <div>
    <div class="flex justify-between items-center mb-6">
      <h1 class="text-3xl font-bold">Tickets</h1>
      <UButton>Add Ticket</UButton>
    </div>

    <UCard>
      <UTable :rows="tickets" :columns="columns" :loading="loading">
        <template #prioridad-data="{ row }">
          <UBadge :color="priorityColors[row.prioridad] || 'gray'" variant="subtle">{{ row.prioridad }}</UBadge>
        </template>
        <template #estado-data="{ row }">
          <UBadge :color="statusColors[row.estado] || 'gray'" variant="subtle">{{ row.estado }}</UBadge>
        </template>
      </UTable>
    </UCard>
  </div>
</template>

<script setup>
import { useApi } from '~/composables/useApi';
definePageMeta({ layout: 'default' });

const api = useApi();
const tickets = ref([]);
const loading = ref(true);

const columns = [
  { key: 'id', label: 'ID' },
  { key: 'titulo', label: 'Title' },
  { key: 'usuario_nombre', label: 'User' },
  { key: 'prioridad', label: 'Priority' },
  { key: 'estado', label: 'Status' },
  { key: 'categoria', label: 'Category' },
];

const priorityColors = {
  baja: 'green',
  media: 'yellow',
  alta: 'red',
};

const statusColors = {
  abierto: 'blue',
  en_proceso: 'orange',
  cerrado: 'gray',
};

async function fetchTickets() {
  loading.value = true;
  try {
    const response = await api.get('/tickets');
    tickets.value = response.data;
  } catch (error) {
    console.error("Failed to fetch tickets:", error);
  } finally {
    loading.value = false;
  }
}

onMounted(fetchTickets);
</script>
