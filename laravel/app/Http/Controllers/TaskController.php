<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReorderTasksRequest;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Resources\TaskCollection;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use App\Repositories\Contracts\TaskRepositoryInterface;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class TaskController extends Controller
{
    use AuthorizesRequests;

    public function __construct(private readonly TaskRepositoryInterface $taskRepository)
    {
    }

    /**
     * Display a listing of the resource.
     * @throws AuthorizationException
     */
    public function index(Request $request): TaskCollection
    {
        $this->authorize('viewAny', Task::class);

        $tasks = $this->taskRepository->findByUser(
            $request->user()->id,
            $request->search
        );

        return new TaskCollection($tasks);
    }

    /**
     * Store a newly created resource in storage.
     * @throws AuthorizationException
     */
    public function store(StoreTaskRequest $request): JsonResponse
    {
        $this->authorize('create', Task::class);

        $validated = $request->validated();

        $task = $this->taskRepository->create([
            'user_id' => $request->user()->id,
            'statement' => $validated['statement'],
            'task_date' => $validated['task_date'],
            'is_completed' => $validated['is_completed'] ?? false,
            'sort_order' => $validated['sort_order'] ?? null,
        ]);

        return (new TaskResource($task))->response()->setStatusCode(201);
    }

    /**
     * Display the specified resource.
     * @throws AuthorizationException
     */
    public function show(Task $task): TaskResource
    {
        $this->authorize('view', $task);

        return new TaskResource($task);
    }

    /**
     * Update the specified resource in storage.
     * @throws AuthorizationException
     */
    public function update(UpdateTaskRequest $request, Task $task): TaskResource
    {
        $this->authorize('update', $task);

        $validated = $request->validated();

        $task = $this->taskRepository->update($task, $validated);

        return new TaskResource($task);
    }

    /**
     * Remove the specified resource from storage.
     * @throws AuthorizationException
     */
    public function destroy(Task $task): Response|JsonResponse
    {
        $this->authorize('delete', $task);

        $this->taskRepository->delete($task);

        return response()->noContent();
    }

    /**
     * Reorder tasks
     * @throws AuthorizationException
     */
    public function reorder(ReorderTasksRequest $request): TaskCollection
    {
        $this->authorize('viewAny', Task::class);

        $validated = $request->validated();

        $tasks = $this->taskRepository->reorder(
            $request->user()->id,
            $validated['tasks']
        );

        return new TaskCollection($tasks);
    }
}
