<template>
  <li
    class="drag-handle flex items-center gap-3 p-4 bg-white rounded-2xl border border-gray-200 transition-all duration-200 hover:bg-gray-100 cursor-move"
    :class="{
      'opacity-60 pointer-events-none animate-pulse': isToggling || isDeleting,
    }"
  >
    <!-- Checkbox Button -->
    <button
      @click="handleToggle"
      :disabled="isToggling"
      class="mt-1 w-6 h-6 rounded-full border-2 border-gray-300 flex items-center justify-center hover:border-black transition-colors flex-shrink-0 disabled:cursor-not-allowed cursor-pointer"
      :class="task.is_completed && 'bg-black border-black'"
    >
      <LoadingSpinner v-if="isToggling" size="xs" />
      <Check
        v-if="task.is_completed && !isToggling"
        :size="16"
        class="text-white"
      />
    </button>

    <!-- Task Text -->
    <div class="flex-1">
      <p
        :class="[
          'text-gray-800 transition-all',
          task.is_completed && 'line-through text-gray-400',
        ]"
      >
        {{ task.statement }}
      </p>
    </div>

    <!-- Delete Button -->
    <button
      @click="handleDelete"
      :disabled="isToggling || isDeleting"
      class="text-gray-400 hover:text-red-500 transition-colors flex-shrink-0 disabled:cursor-not-allowed cursor-pointer"
    >
      <LoadingSpinner v-if="isDeleting" size="sm" />
      <Trash2
        v-else
        :size="20"
      />
    </button>

    <!-- Delete Confirmation Modal -->
    <ConfirmDialog
      :show="showDeleteConfirm"
      title="Delete Task"
      message="Are you sure you want to remove this task? This action cannot be undone."
      confirm-text="Delete"
      cancel-text="Cancel"
      variant="danger"
      :is-loading="isDeleting"
      @confirm="confirmDelete"
      @cancel="cancelDelete"
    />
  </li>
</template>

<script setup lang="ts">
import { useTasksStore } from "~/stores/tasks";
import { useTasks } from "~/composables/useTasks";
import LoadingSpinner from "./LoadingSpinner.vue";
import ConfirmDialog from "./ConfirmDialog.vue";
import { Check, Trash2 } from "lucide-vue-next";

interface Props {
  task: Task;
}

const props = defineProps<Props>();

const tasksStore = useTasksStore();
const { updateTask, deleteTask } = useTasks();

const isToggling = ref(false);
const isDeleting = ref(false);
const showDeleteConfirm = ref(false);

const handleToggle = async () => {
  if (isToggling.value) return;

  isToggling.value = true;

  const result = await updateTask(props.task.id, {
    is_completed: !props.task.is_completed,
  });

  if (result.success && result.data) {
    tasksStore.updateTask(props.task.id, result.data);
  }

  isToggling.value = false;
};

const handleDelete = () => {
  showDeleteConfirm.value = true;
};

const confirmDelete = async () => {
  isDeleting.value = true;

  const result = await deleteTask(props.task.id);

  if (result.success) {
    tasksStore.deleteTask(props.task.id);
  }

  isDeleting.value = false;
  showDeleteConfirm.value = false;
};

const cancelDelete = () => {
  showDeleteConfirm.value = false;
};
</script>
