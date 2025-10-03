import type { Task } from "~/stores/tasks";

export const useTasks = () => {
  const { token } = useAuth();
  const API_BASE = "http://localhost/api";

  const fetchTasks = async (search?: string) => {
    try {
      const params = new URLSearchParams();
      if (search) params.append("search", search);

      const queryString = params.toString() ? `?${params.toString()}` : "";

      const response: any = await $fetch(`${API_BASE}/tasks${queryString}`, {
        headers: {
          Authorization: `Bearer ${token.value}`,
        },
      });

      return {
        success: true,
        data: response.data as Task[],
      };
    } catch (error: any) {
      return {
        success: false,
        error: error?.data?.message || "Failed to fetch tasks",
      };
    }
  };

  const createTask = async (taskData: {
    statement: string;
    task_date: string;
    is_completed?: boolean;
    sort_order?: number;
  }) => {
    try {
      const response: any = await $fetch(`${API_BASE}/tasks`, {
        method: "POST",
        headers: {
          Authorization: `Bearer ${token.value}`,
        },
        body: taskData,
      });

      return {
        success: true,
        data: response.data as Task,
      };
    } catch (error: any) {
      return {
        success: false,
        error: error?.data?.message || "Failed to create task",
      };
    }
  };

  const updateTask = async (id: number, taskData: Partial<Task>) => {
    try {
      const response: any = await $fetch(`${API_BASE}/tasks/${id}`, {
        method: "PUT",
        headers: {
          Authorization: `Bearer ${token.value}`,
        },
        body: taskData,
      });

      return {
        success: true,
        data: response.data as Task,
      };
    } catch (error: any) {
      return {
        success: false,
        error: error?.data?.message || "Failed to update task",
      };
    }
  };

  const deleteTask = async (id: number) => {
    try {
      await $fetch(`${API_BASE}/tasks/${id}`, {
        method: "DELETE",
        headers: {
          Authorization: `Bearer ${token.value}`,
        },
      });

      return { success: true };
    } catch (error: any) {
      return {
        success: false,
        error: error?.data?.message || "Failed to delete task",
      };
    }
  };

  const reorderTasks = async (tasks: { id: number; sort_order: number }[]) => {
    try {
      const response: any = await $fetch(`${API_BASE}/tasks/reorder`, {
        method: "POST",
        headers: {
          Authorization: `Bearer ${token.value}`,
        },
        body: { tasks },
      });

      return {
        success: true,
        data: response.data as Task[],
      };
    } catch (error: any) {
      return {
        success: false,
        error: error?.data?.message || "Failed to reorder tasks",
      };
    }
  };

  return {
    fetchTasks,
    createTask,
    updateTask,
    deleteTask,
    reorderTasks,
  };
};
