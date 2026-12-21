import api from "../api/axios";

const notificationService = {
  // Get paginated notifications
  getNotifications(params = {}) {
    return api.get("/notifications", { params });
  },

  // Get unread notification count
  getUnreadCount() {
    return api.get("/notifications/unread-count");
  },

  // Mark one notification as read
  markAsRead(id) {
    return api.patch(`/notifications/${id}/read`);
  },

  // Mark all notifications as read
  markAllAsRead() {
    return api.patch("/notifications/read-all");
  },

  // Delete one notification
  deleteNotification(id) {
    return api.delete(`/notifications/${id}`);
  },
};

export default notificationService;
