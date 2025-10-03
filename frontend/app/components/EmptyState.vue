<template>
  <div class="flex items-center justify-center h-full p-8">
    <div class="w-full max-w-3xl">
      <h1 class="text-4xl font-bold text-center mb-8">
        {{ title }}
      </h1>

      <TaskForm :placeholder="placeholder" :rows="6" size="lg" />
    </div>
  </div>
</template>

<script setup lang="ts">
import TaskForm from "./TaskForm.vue";

interface Props {
  title?: string;
  placeholder?: string;
}

withDefaults(defineProps<Props>(), {
  title: "What do you have in mind?",
  placeholder: "Write the task you plan to do today here...",
});
</script>
