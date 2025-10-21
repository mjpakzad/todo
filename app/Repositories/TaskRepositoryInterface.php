<?php

namespace App\Repositories;

use App\Models\Task;
use Illuminate\Database\Eloquent\Collection;

interface TaskRepositoryInterface
{
    public function getAllTasks(): Collection;

    public function create(array $params): Task;

    public function markAsSeen(Task $task): Task;

    public function update(Task $task, array $params): Task;

    public function delete(Task $task): void;

    public function deleteExpired(int $days = 7);
}
