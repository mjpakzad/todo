<?php

namespace App\Repositories;

use App\Models\Task;
use Illuminate\Database\Eloquent\Collection;

class TaskRepository implements TaskRepositoryInterface
{
    public function getAllTasks(): Collection
    {
        return Task::query()->latest()->get();
    }

    public function create(array $params): Task
    {
        return Task::query()->create($params);
    }

    public function markAsSeen(Task $task): Task
    {
        $task->update(['seen_at' => now()]);
        return $task->refresh();
    }

    public function update(Task $task, array $params): Task
    {
        $task->update($params);
        return $task->refresh();
    }

    public function delete(Task $task): void
    {
        $task->delete();
    }

    public function deleteExpired(int $days = 7): void
    {
        $time = now()->subDays($days);
        Task::query()->where('created_at', '>=', $time)->seen()->delete();
    }
}
