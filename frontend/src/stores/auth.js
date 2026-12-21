import { computed, ref } from "vue";
import { defineStore } from "pinia";
import authService from "../services/authService";
import { usePermissionStore } from "./permission";

function getPayload(response) {
  return response.data?.data ?? response.data;
}

export const useAuthStore = defineStore("auth", () => {
  const token = ref(
    localStorage.getItem("careerbridge_token") ||
      sessionStorage.getItem("careerbridge_token"),
  );
  const user = ref(null);
  const loading = ref(false);

  const isAuthenticated = computed(() => Boolean(token.value));

  function saveSession(payload, rememberMe = true) {
    if (payload.token) {
      localStorage.removeItem("careerbridge_token");
      sessionStorage.removeItem("careerbridge_token");

      token.value = payload.token;

      const storage = rememberMe ? localStorage : sessionStorage;
      storage.setItem("careerbridge_token", payload.token);
    }

    if (payload.user) {
      user.value = payload.user;
    }
  }

  function clearSession() {
    token.value = null;
    user.value = null;

    localStorage.removeItem("careerbridge_token");
    sessionStorage.removeItem("careerbridge_token");

    usePermissionStore().clear();
  }

  async function login(credentials) {
    loading.value = true;

    try {
      const response = await authService.login({
        email: credentials.email,
        password: credentials.password,
      });

      const payload = getPayload(response);

      saveSession(payload, credentials.rememberMe);

      await fetchCurrentUser();

      return user.value;
    } catch (error) {
      clearSession();
      throw error;
    } finally {
      loading.value = false;
    }
  }

  async function register(data) {
    loading.value = true;

    try {
      const response = await authService.register(data);
      const payload = getPayload(response);

      saveSession(payload);

      if (token.value) {
        await fetchCurrentUser();
      }

      return payload;
    } catch (error) {
      if (!token.value) {
        clearSession();
      }
      throw error;
    } finally {
      loading.value = false;
    }
  }

  async function registerRecruiter(data) {
    loading.value = true;

    try {
      const response = await authService.registerRecruiter(data);
      const payload = getPayload(response);

      saveSession(payload);

      if (token.value) {
        await fetchCurrentUser();
      }

      return payload;
    } catch (error) {
      if (!token.value) {
        clearSession();
      }
      throw error;
    } finally {
      loading.value = false;
    }
  }

  async function fetchCurrentUser() {
    const response = await authService.currentUser();
    const payload = getPayload(response);

    user.value = payload.user ?? payload;

    usePermissionStore().loadFromUser(user.value);

    return user.value;
  }

  async function logout() {
    try {
      if (token.value) {
        await authService.logout();
      }
    } finally {
      clearSession();
    }
  }

  function forgotPassword(data) {
    return authService.forgotPassword(data);
  }

  function resetPassword(data) {
    return authService.resetPassword(data);
  }

  function changePassword(data) {
    return authService.changePassword(data);
  }

  function initialize() {
    if (!token.value) {
      return Promise.resolve(null);
    }

    return fetchCurrentUser().catch((error) => {
      clearSession();
      throw error;
    });
  }

  return {
    token,
    user,
    loading,
    isAuthenticated,
    login,
    register,
    registerRecruiter,
    fetchCurrentUser,
    logout,
    forgotPassword,
    resetPassword,
    changePassword,
    initialize,
  };
});
