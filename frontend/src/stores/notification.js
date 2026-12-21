import { computed, ref } from "vue";
import { defineStore } from "pinia";
import notificationService from "../services/notificationService";

function getPayload(response) {
  return response.data?.data ?? response.data;
}

export const useNotificationStore = defineStore("notification", () => {
  const notifications = ref([]);
  const unreadCount = ref(0);

  const loading = ref(false);
  const error = ref(null);
  const totalCount = ref(0);
  const currentPage = ref(1);
  const lastPage = ref(1);
  const perPage = ref(15);

  const status = ref("all");
  const sort = ref("latest");

  const hasNotifications = computed(() => notifications.value.length > 0);

  const hasUnreadNotifications = computed(() => unreadCount.value > 0);

  // Load notifications
  async function fetchNotifications(page = 1) {
    loading.value = true;
    error.value = null;

    try {
      const response = await notificationService.getNotifications({
        page,
        per_page: perPage.value,
        status: status.value,
        sort: sort.value,
      });

      const result = response.data;

      notifications.value = result.data ?? [];
      currentPage.value = result.meta?.current_page ?? page;
      lastPage.value = result.meta?.last_page ?? 1;
      totalCount.value = result.meta?.total ?? 0;

      return notifications.value;
    } catch (err) {
      error.value =
        err.response?.data?.message || "Failed to load notifications.";

      throw err;
    } finally {
      loading.value = false;
    }
  }

  // Load unread count
  async function fetchUnreadCount() {
    try {
      const response = await notificationService.getUnreadCount();
      const result = getPayload(response);

      unreadCount.value = Number(
        result.unread_count ?? result.count ?? result ?? 0,
      );

      return unreadCount.value;
    } catch (err) {
      console.error("Failed to load unread count:", err);
      throw err;
    }
  }

  // Mark one notification as read
  async function markAsRead(id) {
    const notification = notifications.value.find((item) => item.id === id);

    if (!notification || notification.is_read) return;

    await notificationService.markAsRead(id);

    notification.is_read = true;

    if (unreadCount.value > 0) {
      unreadCount.value--;
    }
  }

  // Mark all notifications as read
  async function markAllAsRead() {
    await notificationService.markAllAsRead();

    notifications.value = notifications.value.map((item) => ({
      ...item,
      is_read: true,
      read_at: item.read_at ?? new Date().toISOString(),
    }));

    unreadCount.value = 0;
  }

  // Delete notification
  async function deleteNotification(id) {
    await notificationService.deleteNotification(id);

    const notification = notifications.value.find((item) => item.id === id);

    if (notification && !notification.is_read && unreadCount.value > 0) {
      unreadCount.value--;
    }

    notifications.value = notifications.value.filter((item) => item.id !== id);
  }

  // Change filter
  async function setStatus(value) {
    status.value = value;
    currentPage.value = 1;

    return fetchNotifications(1);
  }

  // Change sorting
  async function setSort(value) {
    sort.value = value;
    currentPage.value = 1;

    return fetchNotifications(1);
  }

  // Change page
  async function changePage(page) {
    if (page < 1 || page > lastPage.value) return;

    return fetchNotifications(page);
  }

  // Clear notification state on logout
  function reset() {
    notifications.value = [];
    unreadCount.value = 0;
    loading.value = false;
    error.value = null;
    currentPage.value = 1;
    lastPage.value = 1;
    status.value = "all";
    sort.value = "latest";
    totalCount.value = 0;
  }

  return {
    notifications,
    unreadCount,
    totalCount,
    loading,
    error,
    currentPage,
    lastPage,
    perPage,
    status,
    sort,
    hasNotifications,
    hasUnreadNotifications,
    fetchNotifications,
    fetchUnreadCount,
    markAsRead,
    markAllAsRead,
    deleteNotification,
    setStatus,
    setSort,
    changePage,
    reset,
  };
});
