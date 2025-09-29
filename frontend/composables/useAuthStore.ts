import { defineStore } from 'pinia';
import { useApi } from './useApi';

export const useAuthStore = defineStore('auth', () => {
  const token = ref(null);
  const user = ref(null);

  // Try to load token from localStorage on initialization
  if (process.client) {
    const storedToken = localStorage.getItem('token');
    if (storedToken) {
      token.value = storedToken;
    }
  }

  const isAuthenticated = computed(() => !!token.value);

  async function login(credentials) {
    const api = useApi();
    try {
      const response = await api.post('/auth/login', credentials);
      const newToken = response.data.token;
      token.value = newToken;
      if (process.client) {
        localStorage.setItem('token', newToken);
      }
      return true;
    } catch (error) {
      console.error("Login failed:", error);
      return false;
    }
  }

  function logout() {
    token.value = null;
    user.value = null;
    if (process.client) {
      localStorage.removeItem('token');
    }
  }

  return { token, user, isAuthenticated, login, logout };
});
