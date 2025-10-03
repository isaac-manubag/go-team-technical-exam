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
      // if you are actively searching then return all tasks
      if (state.isSearching) {
        return state.tasks;
      }

      // if there is no selected date, return all tasks
      if (!state.selectedDate) {
        return state.tasks;
      }

      // else return only tasks for the selected date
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
  },
});
