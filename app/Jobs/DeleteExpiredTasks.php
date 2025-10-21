<?php

namespace App\Jobs;

use App\Repositories\TaskRepositoryInterface;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class DeleteExpiredTasks implements ShouldQueue
{
    use Queueable;

    protected int $days = 7;

    /**
     * Create a new job instance.
     */
    public function __construct(public TaskRepositoryInterface $taskRepository)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $this->taskRepository->deleteExpired($this->days);
    }
}
