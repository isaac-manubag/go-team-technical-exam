<?php

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
});

test('unauthenticated user cannot access tasks', function () {
    $response = $this->getJson('/api/tasks');
    $response->assertStatus(401);
});

test('authenticated user can list all tasks', function () {
    Task::factory()->count(3)->create(['user_id' => $this->user->id]);

    $response = $this->actingAs($this->user)
        ->getJson('/api/tasks');

    $response->assertStatus(200)
        ->assertJsonCount(3, 'data');
});

test('authenticated user can create a task', function () {
    $taskData = [
        'statement' => 'Test task statement',
        'task_date' => '2025-10-02',
        'is_completed' => false,
        'sort_order' => 0,
    ];

    $response = $this->actingAs($this->user)
        ->postJson('/api/tasks', $taskData);

    $response->assertStatus(201)
        ->assertJsonFragment(['statement' => 'Test task statement']);

    $this->assertDatabaseHas('tasks', [
        'statement' => 'Test task statement',
        'user_id' => $this->user->id,
    ]);
});

test('authenticated user can view a specific task', function () {
    $task = Task::factory()->create(['user_id' => $this->user->id]);

    $response = $this->actingAs($this->user)
        ->getJson("/api/tasks/{$task->id}");

    $response->assertStatus(200)
        ->assertJsonFragment(['id' => $task->id]);
});

test('authenticated user can update a task', function () {
    $task = Task::factory()->create([
        'user_id' => $this->user->id,
        'statement' => 'Original statement',
    ]);

    $response = $this->actingAs($this->user)
        ->putJson("/api/tasks/{$task->id}", [
            'statement' => 'Updated statement',
            'task_date' => $task->task_date->format('Y-m-d'),
        ]);

    $response->assertStatus(200)
        ->assertJsonFragment(['statement' => 'Updated statement']);

    $this->assertDatabaseHas('tasks', [
        'id' => $task->id,
        'statement' => 'Updated statement',
    ]);
});

test('authenticated user can mark task as completed', function () {
    $task = Task::factory()->create([
        'user_id' => $this->user->id,
        'is_completed' => false,
    ]);

    $response = $this->actingAs($this->user)
        ->putJson("/api/tasks/{$task->id}", [
            'statement' => $task->statement,
            'task_date' => $task->task_date->format('Y-m-d'),
            'is_completed' => true,
        ]);

    $response->assertStatus(200);

    $this->assertDatabaseHas('tasks', [
        'id' => $task->id,
        'is_completed' => true,
    ]);
});

test('authenticated user can delete a task', function () {
    $task = Task::factory()->create(['user_id' => $this->user->id]);

    $response = $this->actingAs($this->user)
        ->deleteJson("/api/tasks/{$task->id}");

    $response->assertStatus(204);

    $this->assertSoftDeleted('tasks', ['id' => $task->id]);
});

test('authenticated user can search tasks by statement', function () {
    Task::factory()->create([
        'user_id' => $this->user->id,
        'statement' => 'Buy groceries',
    ]);
    Task::factory()->create([
        'user_id' => $this->user->id,
        'statement' => 'Meeting with team',
    ]);

    $response = $this->actingAs($this->user)
        ->getJson('/api/tasks?search=groceries');

    $response->assertStatus(200)
        ->assertJsonCount(1, 'data')
        ->assertJsonFragment(['statement' => 'Buy groceries']);
});

test('authenticated user can filter tasks by date', function () {
    Task::factory()->create([
        'user_id' => $this->user->id,
        'task_date' => '2025-10-02',
    ]);
    Task::factory()->create([
        'user_id' => $this->user->id,
        'task_date' => '2025-10-03',
    ]);

    $response = $this->actingAs($this->user)
        ->getJson('/api/tasks?date=2025-10-02');

    $response->assertStatus(200)
        ->assertJsonCount(1, 'data');
});

test('authenticated user can view tasks ordered by sort_order', function () {
    Task::factory()->create([
        'user_id' => $this->user->id,
        'task_date' => '2025-10-02',
        'sort_order' => 2,
        'statement' => 'Third task',
    ]);
    Task::factory()->create([
        'user_id' => $this->user->id,
        'task_date' => '2025-10-02',
        'sort_order' => 1,
        'statement' => 'Second task',
    ]);
    Task::factory()->create([
        'user_id' => $this->user->id,
        'task_date' => '2025-10-02',
        'sort_order' => 0,
        'statement' => 'First task',
    ]);

    $response = $this->actingAs($this->user)
        ->getJson('/api/tasks?date=2025-10-02');

    $response->assertStatus(200);

    $tasks = $response->json('data');
    expect($tasks[0]['statement'])->toBe('First task')
        ->and($tasks[1]['statement'])->toBe('Second task')
        ->and($tasks[2]['statement'])->toBe('Third task');
});

test('authenticated user can update task sort order', function () {
    $task = Task::factory()->create([
        'user_id' => $this->user->id,
        'sort_order' => 0,
    ]);

    $response = $this->actingAs($this->user)
        ->putJson("/api/tasks/{$task->id}", [
            'statement' => $task->statement,
            'task_date' => $task->task_date->format('Y-m-d'),
            'sort_order' => 5,
        ]);

    $response->assertStatus(200);

    $this->assertDatabaseHas('tasks', [
        'id' => $task->id,
        'sort_order' => 5,
    ]);
});

// Authorization & Security Tests
test('user cannot view another users task', function () {
    $otherUser = User::factory()->create();
    $task = Task::factory()->create(['user_id' => $otherUser->id]);

    $response = $this->actingAs($this->user)
        ->getJson("/api/tasks/{$task->id}");

    $response->assertStatus(403);
});

test('user cannot update another users task', function () {
    $otherUser = User::factory()->create();
    $task = Task::factory()->create(['user_id' => $otherUser->id]);

    $response = $this->actingAs($this->user)
        ->putJson("/api/tasks/{$task->id}", [
            'statement' => 'Updated statement',
            'task_date' => $task->task_date->format('Y-m-d'),
        ]);

    $response->assertStatus(403);
});

test('user cannot delete another users task', function () {
    $otherUser = User::factory()->create();
    $task = Task::factory()->create(['user_id' => $otherUser->id]);

    $response = $this->actingAs($this->user)
        ->deleteJson("/api/tasks/{$task->id}");

    $response->assertStatus(403);
});

test('user cannot create task with another users user_id', function () {
    $otherUser = User::factory()->create();

    $response = $this->actingAs($this->user)
        ->postJson('/api/tasks', [
            'user_id' => $otherUser->id,
            'statement' => 'Test task',
            'task_date' => '2025-10-02',
        ]);

    $response->assertStatus(201);

    $this->assertDatabaseHas('tasks', [
        'statement' => 'Test task',
        'user_id' => $this->user->id,
    ]);

    $this->assertDatabaseMissing('tasks', [
        'statement' => 'Test task',
        'user_id' => $otherUser->id,
    ]);
});

// Validation Tests
test('task creation fails without required statement field', function () {
    $response = $this->actingAs($this->user)
        ->postJson('/api/tasks', [
            'task_date' => '2025-10-02',
        ]);

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['statement']);
});

test('task update fails with invalid data', function () {
    $task = Task::factory()->create(['user_id' => $this->user->id]);

    $response = $this->actingAs($this->user)
        ->putJson("/api/tasks/{$task->id}", [
            'statement' => '', // Empty statement
            'task_date' => 'invalid-date',
        ]);

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['statement', 'task_date']);
});

// Edge Cases Tests
test('creating task without optional is_completed defaults to false', function () {
    $response = $this->actingAs($this->user)
        ->postJson('/api/tasks', [
            'statement' => 'Test task',
            'task_date' => '2025-10-02',
        ]);

    $response->assertStatus(201);

    $this->assertDatabaseHas('tasks', [
        'statement' => 'Test task',
        'is_completed' => false,
    ]);
});

test('creating task without optional sort_order defaults to null', function () {
    $response = $this->actingAs($this->user)
        ->postJson('/api/tasks', [
            'statement' => 'Test task',
            'task_date' => '2025-10-02',
        ]);

    $response->assertStatus(201);

    $this->assertDatabaseHas('tasks', [
        'statement' => 'Test task',
        'sort_order' => null,
    ]);
});

test('soft deleted tasks are excluded from listing', function () {
    $activeTask = Task::factory()->create(['user_id' => $this->user->id]);
    $deletedTask = Task::factory()->create(['user_id' => $this->user->id]);
    $deletedTask->delete();

    $response = $this->actingAs($this->user)
        ->getJson('/api/tasks');

    $response->assertStatus(200)
        ->assertJsonCount(1, 'data')
        ->assertJsonFragment(['id' => $activeTask->id])
        ->assertJsonMissing(['id' => $deletedTask->id]);
});

test('soft deleted tasks cannot be viewed', function () {
    $task = Task::factory()->create(['user_id' => $this->user->id]);
    $task->delete();

    $response = $this->actingAs($this->user)
        ->getJson("/api/tasks/{$task->id}");

    $response->assertStatus(404);
});

test('soft deleted tasks cannot be updated', function () {
    $task = Task::factory()->create(['user_id' => $this->user->id]);
    $task->delete();

    $response = $this->actingAs($this->user)
        ->putJson("/api/tasks/{$task->id}", [
            'statement' => 'Updated statement',
            'task_date' => $task->task_date->format('Y-m-d'),
        ]);

    $response->assertStatus(404);
});

// Search & Filter Tests
test('search is case insensitive', function () {
    Task::factory()->create([
        'user_id' => $this->user->id,
        'statement' => 'Buy GROCERIES',
    ]);

    $response = $this->actingAs($this->user)
        ->getJson('/api/tasks?search=groceries');

    $response->assertStatus(200)
        ->assertJsonCount(1, 'data')
        ->assertJsonFragment(['statement' => 'Buy GROCERIES']);
});

test('search with partial match returns results', function () {
    Task::factory()->create([
        'user_id' => $this->user->id,
        'statement' => 'Buy groceries from store',
    ]);

    $response = $this->actingAs($this->user)
        ->getJson('/api/tasks?search=groc');

    $response->assertStatus(200)
        ->assertJsonCount(1, 'data')
        ->assertJsonFragment(['statement' => 'Buy groceries from store']);
});

test('search with no matches returns empty array', function () {
    Task::factory()->create([
        'user_id' => $this->user->id,
        'statement' => 'Buy groceries',
    ]);

    $response = $this->actingAs($this->user)
        ->getJson('/api/tasks?search=nonexistent');

    $response->assertStatus(200)
        ->assertJsonCount(0, 'data');
});

test('search only returns current users tasks', function () {
    $otherUser = User::factory()->create();

    Task::factory()->create([
        'user_id' => $this->user->id,
        'statement' => 'My groceries task',
    ]);

    Task::factory()->create([
        'user_id' => $otherUser->id,
        'statement' => 'Other user groceries task',
    ]);

    $response = $this->actingAs($this->user)
        ->getJson('/api/tasks?search=groceries');

    $response->assertStatus(200)
        ->assertJsonCount(1, 'data')
        ->assertJsonFragment(['statement' => 'My groceries task']);
});

// Sort Order Tests
test('multiple tasks with same sort_order are handled correctly', function () {
    Task::factory()->create([
        'user_id' => $this->user->id,
        'task_date' => '2025-10-02',
        'sort_order' => 1,
        'statement' => 'First task with order 1',
        'created_at' => now()->subMinutes(2),
    ]);

    Task::factory()->create([
        'user_id' => $this->user->id,
        'task_date' => '2025-10-02',
        'sort_order' => 1,
        'statement' => 'Second task with order 1',
        'created_at' => now()->subMinutes(1),
    ]);

    $response = $this->actingAs($this->user)
        ->getJson('/api/tasks?date=2025-10-02');

    $response->assertStatus(200)
        ->assertJsonCount(2, 'data');

    // Both tasks should be returned
    $tasks = $response->json('data');
    expect($tasks)->toHaveCount(2);
});

test('tasks with null sort_order are handled correctly', function () {
    Task::factory()->create([
        'user_id' => $this->user->id,
        'task_date' => '2025-10-02',
        'sort_order' => 0,
        'statement' => 'Ordered task',
    ]);

    Task::factory()->create([
        'user_id' => $this->user->id,
        'task_date' => '2025-10-02',
        'sort_order' => null,
        'statement' => 'Unordered task',
    ]);

    $response = $this->actingAs($this->user)
        ->getJson('/api/tasks?date=2025-10-02');

    $response->assertStatus(200)
        ->assertJsonCount(2, 'data');
});

test('updating sort_order does not affect other tasks', function () {
    $task1 = Task::factory()->create([
        'user_id' => $this->user->id,
        'sort_order' => 1,
    ]);

    $task2 = Task::factory()->create([
        'user_id' => $this->user->id,
        'sort_order' => 2,
    ]);

    $response = $this->actingAs($this->user)
        ->putJson("/api/tasks/{$task1->id}", [
            'statement' => $task1->statement,
            'task_date' => $task1->task_date->format('Y-m-d'),
            'sort_order' => 5,
        ]);

    $response->assertStatus(200);

    $this->assertDatabaseHas('tasks', [
        'id' => $task1->id,
        'sort_order' => 5,
    ]);

    $this->assertDatabaseHas('tasks', [
        'id' => $task2->id,
        'sort_order' => 2, // Unchanged
    ]);
});
