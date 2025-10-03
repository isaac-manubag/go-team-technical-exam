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
      // If searching, show all search results
      if (state.isSearching) {
        return state.tasks;
      }

      // Otherwise filter by selected date
      if (!state.selectedDate) {
        return state.tasks;
      }
      return state.tasks.filter((task) => task.task_date === state.selectedDate);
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

    toggleTask(id: number) {
      const task = this.tasks.find((t) => t.id === id);
      if (task) {
        task.is_completed = !task.is_completed;
      }
    },

    setLoading(loading: boolean) {
      this.isLoading = loading;
    },

    setSelectedDate(date: string | null) {
      this.selectedDate = date;
      // Clear search state when manually selecting a date
      if (date) {
        this.isSearching = false;
        this.searchQuery = "";
      }
    },

    setSearching(isSearching: boolean, query: string = "") {
      this.isSearching = isSearching;
      this.searchQuery = query;
      // Clear selected date when searching
      if (isSearching) {
        this.selectedDate = null;
      }
    },
  },
});
