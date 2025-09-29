<template>
  <div>
    <div class="flex justify-between items-center mb-6">
      <h1 class="text-3xl font-bold">Publicaciones</h1>
      <UButton>Add Publicación</UButton>
    </div>

    <div v-if="loading" class="text-center">Loading...</div>
    <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <UCard v-for="post in posts" :key="post.id">
        <template #header>
          <h3 class="font-bold">{{ post.titulo }}</h3>
          <small>by {{ post.autor_nombre }}</small>
        </template>
        <p class="line-clamp-3">{{ post.contenido }}</p>
        <template #footer>
          <div class="flex justify-between">
            <UBadge :color="post.estado === 'publicado' ? 'green' : 'orange'" variant="subtle">{{ post.estado }}</UBadge>
            <time class="text-xs text-gray-500">{{ new Date(post.created_at).toLocaleDateString() }}</time>
          </div>
        </template>
      </UCard>
    </div>
  </div>
</template>

<script setup>
import { useApi } from '~/composables/useApi';
definePageMeta({ layout: 'default' });

const api = useApi();
const posts = ref([]);
const loading = ref(true);

async function fetchPosts() {
  loading.value = true;
  try {
    const response = await api.get('/publicaciones');
    posts.value = response.data;
  } catch (error) {
    console.error("Failed to fetch posts:", error);
  } finally {
    loading.value = false;
  }
}

onMounted(fetchPosts);
</script>
