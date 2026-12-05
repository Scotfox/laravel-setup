<?php

namespace App\Observers;

use App\Models\Task;
use Illuminate\Support\Facades\Log;

class TaskObserver
{
    public function created(Task $task): void
    {
        Log::info("TaskObserver: Создана новая задача [ID: {$task->id}, Название: {$task->title}]");
    }

    public function updated(Task $task): void
    {
        if ($task->wasChanged('status')) {
            $oldStatus = $task->getOriginal('status');
            $newStatus = $task->status;
            Log::info("TaskObserver: Статус задачи [ID: {$task->id}] изменён с '{$oldStatus}' на '{$newStatus}'");
        }
    }

    public function deleted(Task $task): void
    {
        Log::info("TaskObserver: Задача удалена [ID: {$task->id}, Название: {$task->title}]");
    }
}