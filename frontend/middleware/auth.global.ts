import { useAuthStore } from '~/composables/useAuthStore';

export default defineNuxtRouteMiddleware((to, from) => {
  const auth = useAuthStore();

  if (to.path !== '/login' && !auth.isAuthenticated) {
    return navigateTo('/login');
  }

  if (to.path === '/login' && auth.isAuthenticated) {
    return navigateTo('/dashboard');
  }
});
