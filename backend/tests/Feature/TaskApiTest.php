<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_and_list_tasks(): void
    {
        $response = $this->postJson('/api/tasks', [
            'title' => '見積もりを作成する',
            'description' => 'API と画面の実装範囲を整理する',
            'priority' => 1,
            'category' => '設計',
            'deadline' => '2026-07-15',
        ]);

        $response->assertCreated()->assertJsonPath('data.title', '見積もりを作成する');

        $query = http_build_query([
            'search' => '見積もり',
            'sort_by' => 'deadline',
            'sort_direction' => 'asc',
        ]);

        $this->getJson("/api/tasks?{$query}")
            ->assertOk()
            ->assertJsonPath('data.0.category', '設計');
    }

    public function test_user_can_toggle_and_delete_task(): void
    {
        $task = Task::factory()->create(['completed' => false]);

        $this->patchJson("/api/tasks/{$task->id}/toggle")
            ->assertOk()
            ->assertJsonPath('data.completed', true);

        $this->deleteJson("/api/tasks/{$task->id}")->assertNoContent();
        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }

    public function test_validation_errors_are_returned_as_json(): void
    {
        $this->postJson('/api/tasks', [
            'title' => '',
            'priority' => 9,
            'category' => '',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['title', 'priority', 'category']);
    }
}
