<?php

namespace App\Jobs;

use App\Models\Task;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class SendTelegramNotification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Task $task
    ) {
    }

    public function handle(): void
    {
        $token = config('services.telegram.bot_token');
        $chatId = config('services.telegram.chat_id');

        if (!$token || !$chatId) {
            Log::error('SendTelegramNotification: Не налаштовано TELEGRAM_BOT_TOKEN або TELEGRAM_CHAT_ID у .env');
            return;
        }

        $this->task->loadMissing('assignee');
        $assigneeName = $this->task->assignee?->name ?? 'Не призначено';
        $deadline = $this->task->due_date ?? 'Без дедлайну';

        $text = "📌 <b>Нове завдання #{$this->task->id}</b>\n\n"
              . "<b>Назва:</b> {$this->task->title}\n"
              . "<b>Статус:</b> {$this->task->status}\n"
              . "<b>Виконавець:</b> {$assigneeName}\n"
              . "<b>Дедлайн:</b> {$deadline}";

        try {
            $response = Http::timeout(5)->post("https://api.telegram.org/bot{$token}/sendMessage", [
                'chat_id' => $chatId,
                'text' => $text,
                'parse_mode' => 'HTML',
            ]);

            if ($response->successful()) {
                Log::info("SendTelegramNotification: Сповіщення в Telegram успішно надіслано для завдання [ID: {$this->task->id}]");
            } else {
                Log::error("SendTelegramNotification: Помилка Telegram API для завдання [ID: {$this->task->id}]", [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
            }
        } catch (Throwable $e) {
            Log::error('SendTelegramNotification: Виняткова ситуація під час запиту до Telegram API', [
                'error' => $e->getMessage(),
            ]);
        }
    }
}