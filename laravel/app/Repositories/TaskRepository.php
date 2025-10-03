<?php

namespace App\Repositories;

use App\Models\Task;
use App\Repositories\Contracts\TaskRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class TaskRepository implements TaskRepositoryInterface
{
    /**
     * Find tasks by user with optional filters
     */
    public function findByUser(int $userId, ?string $search = null): Collection
    {
        $query = Task::query()->where('user_id', $userId);

        // Search by statement if provided
        if ($search) {
            $query->where('statement', 'like', '%' . $search . '%');
        }

        // Order by task_date and sort_order
        return $query->orderBy('task_date', 'asc')
            ->orderBy('sort_order', 'asc')
            ->get();
    }

    /**
     * Create a new task
     */
    public function create(array $data): Task
    {
        return Task::create($data);
    }

    /**
     * Update an existing task
     */
    public function update(Task $task, array $data): Task
    {
        $task->update($data);
        return $task->fresh();
    }

    /**
     * Delete a task
     */
    public function delete(Task $task): bool
    {
        return $task->delete();
    }

    /**
     * Check if a task belongs to user
     */
    public function belongsToUser(Task $task, int $userId): bool
    {
        return $task->user_id === $userId;
    }

    /**
     * Reorder tasks
     */
    public function reorder(int $userId, array $tasks): Collection
    {
        foreach ($tasks as $taskData) {
            Task::where('id', $taskData['id'])
                ->where('user_id', $userId)
                ->update(['sort_order' => $taskData['sort_order']]);
        }

        return $this->findByUser($userId);
    }
}
