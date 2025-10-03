<template>
  <button
    :class="[
      'w-full text-left px-4 py-2 rounded-2xl transition-colors',
      isSelected ? 'bg-black text-white' : 'hover:bg-black hover:text-white',
    ]"
    @click="handleClick"
  >
    {{ label }}
  </button>
</template>

<script setup lang="ts">
import { useTasksStore } from "~/stores/tasks";

interface Props {
  label: string;
  date: string;
  isSelected: boolean;
}

const props = defineProps<Props>();

const tasksStore = useTasksStore();

const handleClick = () => {
  tasksStore.setSelectedDate(props.date);
};
</script>
