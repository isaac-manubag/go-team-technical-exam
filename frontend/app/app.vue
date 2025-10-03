<template>
  <div>
    <!-- Loading State -->
    <div
      v-if="isLoading"
      class="min-h-screen flex items-center justify-center bg-gray-50"
    >
      <div class="flex flex-col items-center">
        <LoadingSpinner size="lg" />
        <p class="mt-4 text-gray-600">Loading...</p>
      </div>
    </div>

    <!-- Login Form -->
    <LoginForm v-else-if="!isAuthenticated" />
    <!-- Authenticated Content -->
    <div v-else class="h-screen flex flex-col">
      <AppHeader @toggle-sidebar="toggleSidebar" />
      <div class="flex flex-1 overflow-hidden relative">
        <!-- Mobile Overlay -->
        <div
          v-if="isSidebarOpen"
          @click="closeSidebar"
          class="md:hidden fixed inset-0 bg-black bg-opacity-50 z-30"
        ></div>

        <DateSidebar :is-open="isSidebarOpen" @close="closeSidebar" />
        <TaskContent />
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import AppHeader from "~/components/AppHeader.vue";
import DateSidebar from "~/components/DateSidebar.vue";
import TaskContent from "~/components/TaskContent.vue";
import LoginForm from "~/components/LoginForm.vue";
import LoadingSpinner from "~/components/LoadingSpinner.vue";

const { isAuthenticated, loadToken } = useAuth();

const isLoading = ref(true);
const isSidebarOpen = ref(false);

onMounted(async () => {
  loadToken();
  isLoading.value = false;
});

const toggleSidebar = () => {
  isSidebarOpen.value = !isSidebarOpen.value;
};

const closeSidebar = () => {
  isSidebarOpen.value = false;
};
</script>
