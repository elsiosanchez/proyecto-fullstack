<template>
  <div class="flex items-center justify-center h-screen bg-gray-100 dark:bg-gray-900">
    <UCard class="w-96">
      <template #header>
        <h2 class="text-2xl font-bold text-center">Login</h2>
      </template>

      <UForm :state="state" @submit="handleLogin">
        <UFormGroup label="Email" name="email" class="mb-4">
          <UInput v-model="state.email" placeholder="admin@test.com" />
        </UFormGroup>

        <UFormGroup label="Password" name="password">
          <UInput v-model="state.password" type="password" placeholder="admin123" />
        </UFormGroup>

        <UButton type="submit" class="mt-6" block :loading="loading">
          Login
        </UButton>
      </UForm>

      <UNotifications />
    </UCard>
  </div>
</template>

<script setup>
import { useAuthStore } from '~/composables/useAuthStore';

definePageMeta({ layout: false });

const auth = useAuthStore();
const router = useRouter();
const toast = useToast();

const state = ref({
  email: 'admin@test.com',
  password: 'admin123',
});
const loading = ref(false);

async function handleLogin() {
  loading.value = true;
  const success = await auth.login(state.value);
  loading.value = false;

  if (success) {
    router.push('/dashboard');
  } else {
    toast.add({ title: 'Error', description: 'Invalid credentials', color: 'red' });
  }
}
</script>
