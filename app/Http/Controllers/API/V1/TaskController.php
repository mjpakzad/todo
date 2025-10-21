<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;
use App\Repositories\TaskRepositoryInterface;
use Illuminate\Http\JsonResponse;

class TaskController extends Controller
{
    public function __construct(public TaskRepositoryInterface $taskRepository)
    {
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $tasks = $this->taskRepository->getAllTasks();
        return response()->json($tasks);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateTaskRequest $request): JsonResponse
    {
        $task = $this->taskRepository->create($request->validated());
        return response()->json($task, 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  Task  $task
     * @return JsonResponse
     */
    public function show(Task $task)
    {
        $task = $this->taskRepository->markAsSeen($task);
        return response()->json($task);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  UpdateTaskRequest  $request
     * @param  Task  $task
     * @return  JsonResponse
     */
    public function update(UpdateTaskRequest $request, Task $task)
    {
        $task = $this->taskRepository->update($task, $request->validated());
        return response()->json($task);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  Task  $task
     * @return JsonResponse
     */
    public function destroy(Task $task): JsonResponse
    {
        $this->taskRepository->delete($task);
        return response()->json(['message' => 'The task has been deleted successfully.'], 200);
    }
}
