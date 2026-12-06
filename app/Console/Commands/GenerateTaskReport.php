<?php

namespace App\Console\Commands;

use App\Models\Task;
use Illuminate\Console\Command;

class GenerateTaskReport extends Command
{
    protected $signature = 'tasks:report {--project_id=}';

    protected $description = 'Генерація консольного звіту за завданнями з опціональною фільтрацією за проєктом';

    public function handle(): int
    {
        $projectId = $this->option('project_id');

        $query = Task::query();

        if ($projectId !== null && $projectId !== '') {
            $query->where('project_id', $projectId);
        }

        $tasks = $query->get(['id', 'title', 'status', 'due_date']);

        if ($tasks->isEmpty()) {
            $this->warn('Завдань за вказаними критеріями не знайдено.');
            return self::SUCCESS;
        }

        $this->info("Знайдено завдань: {$tasks->count()}");

        $rows = $tasks->map(function (Task $task) {
            return [
                $task->id,
                $task->title,
                $task->status,
                $task->due_date ?? 'Без дедлайну',
            ];
        })->toArray();

        $this->table(
            ['ID', 'Назва', 'Статус', 'Дедлайн'],
            $rows
        );

        return self::SUCCESS;
    }
}