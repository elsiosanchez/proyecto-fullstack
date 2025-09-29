<template>
  <div>Redirecting...</div>
</template>

<script setup>
// This page just redirects to the main dashboard.
onMounted(() => {
  navigateTo('/dashboard');
});
</script>
