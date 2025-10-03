<template>
  <div class="flex-1 max-w-md mx-2 md:mx-8">
    <div class="relative">
      <Search
        :size="20"
        class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"
      />
      <input
        type="text"
        placeholder="Search"
        v-model="searchQuery"
        @input="handleSearch"
        class="w-full pl-10 pr-4 py-2 border border-gray-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-gray-300 focus:border-transparent"
      />
      <LoadingSpinner
        v-if="isSearching"
        size="sm"
        class="absolute right-3 top-1/2 transform -translate-y-1/2"
      />
    </div>
  </div>
</template>

<script setup lang="ts">
import { useTasksStore } from "~/stores/tasks";
import { useTasks } from "~/composables/useTasks";
import { format } from "date-fns";
import LoadingSpinner from "./LoadingSpinner.vue";
import { Search } from "lucide-vue-next";

const tasksStore = useTasksStore();
const { fetchTasks } = useTasks();

const searchQuery = ref(tasksStore.searchQuery || "");
const isSearching = ref(false);
let searchTimeout: any = null;

// Watch for external search query changes (e.g., when date is selected)
watch(
  () => tasksStore.searchQuery,
  (newQuery) => {
    if (newQuery !== searchQuery.value) {
      searchQuery.value = newQuery;
    }
  }
);

const handleSearch = async () => {
  // Clear existing timeout
  if (searchTimeout) {
    clearTimeout(searchTimeout);
  }

  const searchTerm = searchQuery.value.trim();

  // If search is cleared, reset to normal mode and today's date
  if (!searchTerm) {
    tasksStore.setSearching(false, "");
    tasksStore.setLoading(true);

    // Set today as the selected date
    const todayStr = format(new Date(), "yyyy-MM-dd");
    tasksStore.setSelectedDate(todayStr);

    const result = await fetchTasks();
    if (result.success && result.data) {
      tasksStore.setTasks(result.data);
    }

    tasksStore.setLoading(false);
    isSearching.value = false;
    return;
  }

  // Debounce search by 500ms
  searchTimeout = setTimeout(async () => {
    isSearching.value = true;
    tasksStore.setLoading(true);
    tasksStore.setSearching(true, searchTerm);

    const result = await fetchTasks(undefined, searchTerm);

    if (result.success && result.data) {
      tasksStore.setTasks(result.data);
    }

    tasksStore.setLoading(false);
    isSearching.value = false;
  }, 500);
};
</script>
