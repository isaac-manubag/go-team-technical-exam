<template>
  <div
    class="bg-white rounded-2xl border border-gray-200 relative"
    :class="[alignClass, shadowClass, paddingClass]"
  >
    <textarea
      v-model="taskText"
      :placeholder="placeholder"
      :rows="rows"
      class="w-full resize-none focus:outline-none text-gray-600 placeholder-gray-400"
      :class="textareaHeightClass"
    ></textarea>

    <div class="flex justify-end">
      <button
        @click="handleSubmit"
        :disabled="!taskText.trim() || isSubmitting"
        class="bg-black rounded-full flex items-center justify-center hover:bg-gray-800 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
        :class="buttonSizeClass"
      >
        <LoadingSpinner v-if="isSubmitting" :size="spinnerSize" />
        <ArrowUp
          v-else
          class="text-white"
          :class="iconSizeClass"
        />
      </button>
    </div>
  </div>
</template>

<script setup lang="ts">
import { useTasksStore } from "~/stores/tasks";
import { useTasks } from "~/composables/useTasks";
import LoadingSpinner from "./LoadingSpinner.vue";
import { ArrowUp } from "lucide-vue-next";

interface Props {
  placeholder?: string;
  rows?: number;
  size?: "lg" | "sm";
}

const props = withDefaults(defineProps<Props>(), {
  placeholder: "Write a task...",
  rows: 2,
  size: "sm",
});

const tasksStore = useTasksStore();
const { createTask } = useTasks();

const taskText = ref("");
const isSubmitting = ref(false);

const handleSubmit = async () => {
  if (!taskText.value.trim() || !tasksStore.selectedDate || isSubmitting.value) return;

  isSubmitting.value = true;
  const result = await createTask({
    statement: taskText.value.trim(),
    task_date: tasksStore.selectedDate,
    is_completed: false,
  });

  if (result.success && result.data) {
    tasksStore.addTask(result.data);
    taskText.value = "";
  }
  isSubmitting.value = false;
};

const alignClass = computed(() => (props.size === "lg" ? "" : "flex items-center gap-2"));
const shadowClass = computed(() => (props.size === "lg" ? "" : "shadow-lg"));
const paddingClass = computed(() => (props.size === "lg" ? "p-6" : "p-3 md:p-4"));
const textareaHeightClass = computed(() => (props.size === "sm" ? "h-[28px]" : ""));
const buttonSizeClass = computed(() =>
  props.size === "lg" ? "w-12 h-12" : "w-10 h-10 md:w-10 md:h-10"
);
const iconSizeClass = computed(() =>
  props.size === "lg" ? "w-6 h-6" : "w-5 h-5"
);
const spinnerSize = computed(() => (props.size === "lg" ? "md" : "sm"));
</script>
