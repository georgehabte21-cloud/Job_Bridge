import { ref } from "vue";
import { defineStore } from "pinia";

export const useAppStore = defineStore("app", () => {
  const sidebarOpen = ref(true);
  const theme = ref(localStorage.getItem("careerbridge_theme") ?? "light");
  const language = ref(localStorage.getItem("careerbridge_language") ?? "en");

  function toggleSidebar() {
    sidebarOpen.value = !sidebarOpen.value;
  }

  function setTheme(value) {
    theme.value = value;
    localStorage.setItem("careerbridge_theme", value);
  }

  function setLanguage(value) {
    language.value = value;
    localStorage.setItem("careerbridge_language", value);
  }

  return {
    sidebarOpen,
    theme,
    language,
    toggleSidebar,
    setTheme,
    setLanguage,
  };
});
