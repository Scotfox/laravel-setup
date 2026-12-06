<?php

namespace App\Listeners;

use App\Events\TaskCreated;
use App\Jobs\SendTelegramNotification;
use Illuminate\Support\Facades\Log;

class NotifyAssignee
{
    public function handle(TaskCreated $event): void
    {
        $task = $event->task;

        if ($task->assigned_to) {
            Log::info("NotifyAssignee: Пользователю [ID: {$task->assigned_to}] назначена новая задача [ID: {$task->id}, Название: {$task->title}]");
        }

        SendTelegramNotification::dispatch($task);
    }
}