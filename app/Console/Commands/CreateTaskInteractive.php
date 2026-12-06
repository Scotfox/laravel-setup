<?php

namespace App\Console\Commands;

use App\Events\TaskCreated;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Console\Command;

class CreateTaskInteractive extends Command
{
    protected $signature = 'tasks:create-interactive';

    protected $description = 'Інтерактивне створення нового завдання через CLI';

    public function handle(): int
    {
        $title = $this->ask('Введіть назву завдання');
        $description = $this->ask('Введіть опис завдання (можна залишити порожнім)');
        $projectId = $this->ask('Введіть ID проєкту', '1');
        $dueDate = $this->ask('Введіть дедлайн у форматі YYYY-MM-DD HH:MM:SS (або натисніть Enter, щоб пропустити)');
        $assignedTo = $this->ask('Введіть ID виконавця (або натисніть Enter, щоб пропустити)');

        $status = $this->choice(
            'Оберіть статус завдання',
            ['new', 'in_progress', 'done'],
            0
        );

        if (!$this->confirm('Зберегти це завдання в базу даних?', true)) {
            $this->warn('Створення завдання скасовано користувачем.');
            return self::SUCCESS;
        }

        if (!Project::whereKey($projectId)->exists()) {
            $this->error("Проєкт з ID {$projectId} не існує.");
            return self::FAILURE;
        }

        if ($assignedTo !== null && $assignedTo !== '' && !User::whereKey($assignedTo)->exists()) {
            $this->error("Користувач (виконавець) з ID {$assignedTo} не існує.");
            return self::FAILURE;
        }

        $authorId = User::first()?->id ?? 1;

        $task = Task::create([
            'title' => $title,
            'description' => $description ?: null,
            'status' => $status,
            'project_id' => (int) $projectId,
            'author_id' => $authorId,
            'assigned_to' => ($assignedTo !== null && $assignedTo !== '') ? (int) $assignedTo : null,
            'due_date' => ($dueDate !== null && $dueDate !== '') ? $dueDate : null,
        ]);

        TaskCreated::dispatch($task);

        $this->info("Завдання успішно створено! ID сутності: {$task->id}");

        return self::SUCCESS;
    }
}