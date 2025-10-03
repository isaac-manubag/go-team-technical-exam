<template>
  <header
    class="flex items-center justify-between bg-white border-b border-gray-200 px-4 md:px-6 py-4"
  >
    <!-- Mobile Menu Button -->
    <button
      @click="$emit('toggle-sidebar')"
      class="md:hidden w-10 h-10 flex items-center justify-center hover:bg-gray-100 rounded-lg transition-colors mr-2"
    >
      <Menu :size="24" class="text-gray-700" />
    </button>

    <div class="flex items-center">
      <img src="~/assets/logo.png" alt="Logo" class="w-8 h-8 md:w-10 md:h-10" />
    </div>

    <SearchBar />

    <div class="flex items-center relative">
      <button
        @click="toggleDropdown"
        class="w-10 h-10 bg-black rounded-full flex items-center justify-center hover:bg-gray-800 transition-colors"
      >
        <User :size="20" class="text-white" />
      </button>

      <!-- Dropdown Menu -->
      <div
        v-if="isDropdownOpen"
        class="absolute right-0 top-12 w-48 bg-white border border-gray-200 rounded-lg shadow-lg py-2 z-10"
      >
        <button
          @click="handleLogout"
          class="w-full text-left px-4 py-2 hover:bg-gray-100 transition-colors text-red-600"
        >
          Logout
        </button>
      </div>
    </div>
  </header>
</template>

<script setup lang="ts">
import { useTasksStore } from "~/stores/tasks";
import SearchBar from "./SearchBar.vue";
import { Menu, User } from "lucide-vue-next";

const { logout } = useAuth();
const tasksStore = useTasksStore();

const isDropdownOpen = ref(false);

defineEmits<{
  "toggle-sidebar": [];
}>();

const toggleDropdown = () => {
  isDropdownOpen.value = !isDropdownOpen.value;
};

const handleLogout = async () => {
  isDropdownOpen.value = false;
  await logout();
  tasksStore.setTasks([]); // Clear tasks on logout
};


if (process.client) {
  onMounted(() => {
    // Close dropdown when clicking outside
    // i think this can be handled better using proper component libraries, for now this will do
    document.addEventListener("click", (e) => {
      if (!e.target.closest(".relative")) {
        isDropdownOpen.value = false;
      }
    });
  });
}
</script>
