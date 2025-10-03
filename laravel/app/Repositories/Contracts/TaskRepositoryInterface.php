<?php

namespace App\Repositories\Contracts;

use App\Models\Task;
use Illuminate\Database\Eloquent\Collection;

interface TaskRepositoryInterface
{
    /**
     * Find tasks by user with optional filters
     */
    public function findByUser(int $userId, ?string $search = null): Collection;

    /**
     * Create a new task
     */
    public function create(array $data): Task;

    /**
     * Update an existing task
     */
    public function update(Task $task, array $data): Task;

    /**
     * Delete a task
     */
    public function delete(Task $task): bool;

    /**
     * Check if a task belongs to user
     */
    public function belongsToUser(Task $task, int $userId): bool;

    /**
     * Reorder tasks
     */
    public function reorder(int $userId, array $tasks): Collection;
}
