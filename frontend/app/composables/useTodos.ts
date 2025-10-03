export const useTodos = () => {
  const todosStore = useTodosStore();

  // Expose store state
  const tasks = computed(() => todosStore.tasks);
  const selectedDate = computed(() => todosStore.selectedDate);
  const searchQuery = computed(() => todosStore.searchQuery);
  const filteredTasks = computed(() => todosStore.getTasksBySelectedDate);

  // Expose store actions
  const addTask = (text: string) => {
    todosStore.addTask(text);
  };

  const toggleTask = (id: number) => {
    todosStore.toggleTask(id);
  };

  const deleteTask = (id: number) => {
    todosStore.deleteTask(id);
  };

  const setSelectedDate = (date: string) => {
    todosStore.setSelectedDate(date);
  };

  const setSearchQuery = (query: string) => {
    todosStore.setSearchQuery(query);
  };

  return {
    // State
    tasks,
    selectedDate,
    searchQuery,
    filteredTasks,

    // Actions
    addTask,
    toggleTask,
    deleteTask,
    setSelectedDate,
    setSearchQuery,
  };
};
