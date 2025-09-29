import axios from 'axios';
import { useAuthStore } from './useAuthStore';

export const useApi = () => {
  const config = useRuntimeConfig();
  const auth = useAuthStore();

  const api = axios.create({
    baseURL: config.public.apiBase,
  });

  api.interceptors.request.use((config) => {
    if (auth.token) {
      config.headers.Authorization = `Bearer ${auth.token}`;
    }
    return config;
  });

  api.interceptors.response.use(
    (response) => response,
    (error) => {
      if (error.response && error.response.status === 401) {
        auth.logout();
        window.location.href = '/login';
      }
      return Promise.reject(error);
    }
  );

  return api;
};
