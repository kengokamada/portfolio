<?php

namespace App\Services;

use App\Models\Task;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class TaskService
{
    /**
     * @param  array<string, mixed>  $filters
     * @return LengthAwarePaginator<int, Task>
     */
    public function list(array $filters): LengthAwarePaginator
    {
        $sortBy = $filters['sort_by'] ?? 'created_at';
        $sortDirection = $filters['sort_direction'] ?? 'desc';

        return Task::query()
            ->when($filters['search'] ?? null, function (Builder $query, string $search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query
                        ->where('title', 'like', "%{$search}%")
                        ->orWhere('category', 'like', "%{$search}%");
                });
            })
            ->when($filters['category'] ?? null, fn (Builder $query, string $category) => $query->where('category', $category))
            ->when(($filters['status'] ?? 'all') !== 'all', function (Builder $query) use ($filters): void {
                $query->where('completed', $filters['status'] === 'completed');
            })
            ->orderBy($sortBy, $sortDirection)
            ->paginate(20);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): Task
    {
        return Task::query()->create($this->withDefaults($data));
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Task $task, array $data): Task
    {
        $task->update($this->withDefaults($data, includeCompleted: false));

        return $task->refresh();
    }

    public function toggle(Task $task): Task
    {
        $task->update(['completed' => ! $task->completed]);

        return $task->refresh();
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function withDefaults(array $data, bool $includeCompleted = true): array
    {
        if ($includeCompleted) {
            $data['completed'] = $data['completed'] ?? false;
        }

        $data['description'] = $data['description'] ?? '';

        return $data;
    }
}
