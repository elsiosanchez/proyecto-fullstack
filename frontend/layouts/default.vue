<template>
  <div class="flex h-screen bg-gray-100 dark:bg-gray-900">
    <!-- Sidebar -->
    <div class="w-64 bg-white dark:bg-gray-800 border-r dark:border-gray-700 flex-shrink-0">
      <div class="p-4">
        <h1 class="text-2xl font-bold">FullStack App</h1>
      </div>
      <nav class="mt-6">
        <NuxtLink to="/dashboard" class="nav-link">Dashboard</NuxtLink>
        <NuxtLink to="/users" class="nav-link">Users</NuxtLink>
        <NuxtLink to="/publicaciones" class="nav-link">Publicaciones</NuxtLink>
        <NuxtLink to="/tickets" class="nav-link">Tickets</NuxtLink>
      </nav>
      <div class="p-4 absolute bottom-0 w-64">
        <UButton @click="logout" block color="red">Logout</UButton>
      </div>
    </div>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col overflow-hidden">
      <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100 dark:bg-gray-900">
        <div class="container mx-auto px-6 py-8">
          <slot />
        </div>
      </main>
    </div>
  </div>
</template>

<script setup>
import { useAuthStore } from '~/composables/useAuthStore';
const auth = useAuthStore();
const router = useRouter();

const logout = () => {
  auth.logout();
  router.push('/login');
};
</script>

<style scoped>
.nav-link {
  @apply block px-4 py-2 mt-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-200 dark:hover:bg-gray-700 rounded-lg;
}
.router-link-active {
  @apply bg-primary-500 dark:bg-primary-400 text-white dark:text-gray-900;
}
</style>
