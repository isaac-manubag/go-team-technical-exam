import { defineStore } from "pinia";

export interface Task {
  id: number;
  statement: string;
  is_completed: boolean;
  task_date: string;
  sort_order: number | null;
  created_at: string;
  updated_at: string;
}

export const useTasksStore = defineStore("tasks", {
  state: () => ({
    tasks: [] as Task[],
    isLoading: false,
    selectedDate: null as string | null,
    isSearching: false,
    searchQuery: "" as string,
  }),

  getters: {
    filteredTasks: (state): Task[] => {
      let filtered: Task[] = [];

      // if you are actively searching then return all tasks
      if (state.isSearching) {
        filtered = state.tasks;
      }
      // if there is no selected date, return all tasks
      else if (!state.selectedDate) {
        filtered = state.tasks;
      }
      // else return only tasks for the selected date
      else {
        filtered = state.tasks.filter((task) => task.task_date === state.selectedDate);
      }

      // Sort by sort_order (null values go to the end)
      return filtered.sort((a, b) => {
        if (a.sort_order === null && b.sort_order === null) return 0;
        if (a.sort_order === null) return 1;
        if (b.sort_order === null) return -1;
        return a.sort_order - b.sort_order;
      });
    },
  },

  actions: {
    setTasks(tasks: Task[]) {
      this.tasks = tasks;
    },

    addTask(task: Task) {
      this.tasks.push(task);
    },

    updateTask(id: number, updates: Partial<Task>) {
      const index = this.tasks.findIndex((t) => t.id === id);
      if (index !== -1) {
        this.tasks[index] = { ...this.tasks[index], ...updates } as Task;
      }
    },

    deleteTask(id: number) {
      const index = this.tasks.findIndex((t) => t.id === id);
      if (index !== -1) {
        this.tasks.splice(index, 1);
      }
    },

    setLoading(loading: boolean) {
      this.isLoading = loading;
    },

    setSelectedDate(date: string | null) {
      this.selectedDate = date;

      // clear search state when manually selecting a date
      if (date) {
        this.isSearching = false;
        this.searchQuery = "";
      }
    },

    setSearching(isSearching: boolean, query: string = "") {
      this.isSearching = isSearching;
      this.searchQuery = query;

      // clear selected date when searching
      if (isSearching) {
        this.selectedDate = null;
      }
    },

    reorderFilteredTasks(reorderedTasks: Task[]) {
      // Update the tasks array with the new order
      reorderedTasks.forEach((task, index) => {
        const taskIndex = this.tasks.findIndex((t) => t.id === task.id);
        if (taskIndex !== -1) {
          this.tasks[taskIndex] = { ...task, sort_order: index };
        }
      });
    },
  },
});
