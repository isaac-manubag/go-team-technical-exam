<template>
  <aside
    class="w-64 bg-white p-6 overflow-y-auto fixed md:static inset-y-0 left-0 z-40 transform transition-transform duration-300 ease-in-out"
    :class="isOpen ? 'translate-x-0' : '-translate-x-full md:translate-x-0'"
  >
    <!-- Mobile Close Button -->
    <button
      @click="$emit('close')"
      class="md:hidden absolute top-4 right-4 w-8 h-8 flex items-center justify-center hover:bg-gray-100 rounded-lg transition-colors"
    >
      <X :size="20" class="text-gray-700" />
    </button>
    <!-- This Week -->
    <div v-if="groupedDates.thisWeek.length > 0" class="mb-4">
      <div class="space-y-1">
        <DateButton
          v-for="dateGroup in groupedDates.thisWeek"
          :key="dateGroup.date"
          :label="dateGroup.displayLabel"
          :date="dateGroup.date"
          :is-selected="tasksStore.selectedDate === dateGroup.date"
        />
      </div>
    </div>

    <!-- Last Week Section -->
    <div v-if="groupedDates.lastWeek.length > 0" class="mb-4">
      <p class="text-xs text-gray-400 px-4 mb-2">Last week</p>
      <div class="space-y-1">
        <DateButton
          v-for="dateGroup in groupedDates.lastWeek"
          :key="dateGroup.date"
          :label="dateGroup.displayLabel"
          :date="dateGroup.date"
          :is-selected="tasksStore.selectedDate === dateGroup.date"
        />
      </div>
    </div>

    <!-- Previous Weeks Section -->
    <div v-if="groupedDates.previousWeeks.length > 0" class="mb-4">
      <p class="text-xs text-gray-400 px-4 mb-2">Previous Weeks</p>
      <div class="space-y-1">
        <DateButton
          v-for="dateGroup in groupedDates.previousWeeks"
          :key="dateGroup.date"
          :label="dateGroup.displayLabel"
          :date="dateGroup.date"
          :is-selected="tasksStore.selectedDate === dateGroup.date"
        />
      </div>
    </div>
  </aside>
</template>

<script setup lang="ts">
import { useTasksStore } from "~/stores/tasks";
import { useDateGroups } from "~/composables/useDateGroups";
import { X } from "lucide-vue-next";
import DateButton from "./DateButton.vue";

interface Props {
  isOpen?: boolean;
}

withDefaults(defineProps<Props>(), {
  isOpen: false,
});

defineEmits<{
  close: [];
}>();

const tasksStore = useTasksStore();
const { groupedDates } = useDateGroups();
</script>
