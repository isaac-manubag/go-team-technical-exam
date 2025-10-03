<template>
  <main class="flex-1 flex flex-col bg-gray-50 overflow-y-auto relative">
    <div
      v-if="tasksStore.isLoading"
      class="flex items-center justify-center h-full"
    >
      <div class="flex flex-col items-center">
        <LoadingSpinner size="lg"/>
        <p class="mt-2 text-gray-600">Loading tasks...</p>
      </div>
    </div>

    <EmptyState
      v-else-if="tasksStore.filteredTasks.length === 0 && !tasksStore.isSearching"
    />

    <div
      v-else-if="tasksStore.filteredTasks.length === 0 && tasksStore.isSearching"
      class="flex items-center justify-center h-full p-8"
    >
      <div class="text-center">
        <Search
          :size="64"
          class="text-gray-300 mx-auto mb-4"
        />
        <h3 class="text-xl font-semibold text-gray-700 mb-2">No results found</h3>
        <p class="text-gray-500">
          No tasks match your search for "{{ tasksStore.searchQuery }}"
        </p>
      </div>
    </div>

    <!-- Tasks View - List with Floating Form -->
    <div v-else class="flex-1 p-4 md:p-8 pb-32">
      <div class="w-full max-w-3xl mx-auto">
        <!-- search results header -->
        <div v-if="tasksStore.isSearching" class="mb-4">
          <p class="text-sm text-gray-600">
            Showing {{ tasksStore.filteredTasks.length }} result{{
              tasksStore.filteredTasks.length !== 1 ? "s" : ""
            }}
            for "{{ tasksStore.searchQuery }}"
          </p>
        </div>

        <Draggable
          v-model="draggableTasks"
          tag="ul"
          class="space-y-3"
          item-key="id"
          :disabled="tasksStore.isSearching"
          @end="handleDragEnd"
          handle=".drag-handle"
        >
          <template #item="{ element }">
            <TaskItem :task="element" />
          </template>
        </Draggable>
      </div>

      <!-- Floating Form at Bottom - Only show when not searching -->
      <div
        v-if="!tasksStore.isSearching"
        class="fixed bottom-4 md:bottom-8 left-0 md:left-64 right-0 px-4 md:px-8"
      >
        <div class="w-full max-w-3xl mx-auto">
          <TaskForm
            placeholder="What else do you need to do?"
            :rows="2"
            size="sm"
          />
        </div>
      </div>
    </div>
  </main>
</template>

<script setup lang="ts">
import { useTasksStore } from "~/stores/tasks";
import { useTasks } from "~/composables/useTasks";
import { format } from "date-fns";
import { Search } from "lucide-vue-next";
import LoadingSpinner from "./LoadingSpinner.vue";
import TaskForm from "./TaskForm.vue";
import TaskItem from "./TaskItem.vue";
import EmptyState from "./EmptyState.vue";
import Draggable from "vuedraggable";
import type { Task } from "~/stores/tasks";

const tasksStore = useTasksStore();
const { fetchTasks, reorderTasks } = useTasks();

const draggableTasks = computed({
  get: () => tasksStore.filteredTasks,
  set: (value: Task[]) => {
    tasksStore.reorderFilteredTasks(value);
  },
});

const handleDragEnd = async () => {
  // Update sort_order for all filtered tasks
  const tasksToUpdate = draggableTasks.value.map((task, index) => ({
    id: task.id,
    sort_order: index,
  }));

  const result = await reorderTasks(tasksToUpdate);
  if (result.success && result.data) {
    tasksStore.setTasks(result.data);
  }
};

onMounted(async () => {
  // Set today as the default selected date
  const todayStr = format(new Date(), "yyyy-MM-dd");
  tasksStore.setSelectedDate(todayStr);
  tasksStore.setLoading(true);

  const result = await fetchTasks();
  if (result.success && result.data) {
    tasksStore.setTasks(result.data);
  }

  tasksStore.setLoading(false);
});
</script>
