<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class ExternalTaskService
{
    private string $baseUrl = 'https://jsonplaceholder.typicode.com';

    public function getExternalTasks(): array
    {
        try {
            $response = Http::timeout(5)->get("{$this->baseUrl}/todos");

            if ($response->successful()) {
                Log::info('ExternalTaskService: Успішно отримано список зовнішніх завдань', [
                    'status' => $response->status(),
                ]);

                return [
                    'success' => true,
                    'status' => $response->status(),
                    'data' => $response->json(),
                ];
            }

            if ($response->failed()) {
                Log::error('ExternalTaskService: Помилка отримання списку зовнішніх завдань', [
                    'status' => $response->status(),
                ]);
            }

            return [
                'success' => false,
                'status' => $response->status(),
                'message' => 'Не вдалося отримати список завдань із зовнішнього API.',
            ];
        } catch (Throwable $e) {
            Log::error('ExternalTaskService: Виняткова ситуація під час GET /todos', [
                'error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'status' => 503,
                'message' => 'Зовнішній сервіс тимчасово недоступний: ' . $e->getMessage(),
            ];
        }
    }

    public function getExternalTaskById(int $id): array
    {
        try {
            $response = Http::timeout(5)->get("{$this->baseUrl}/todos/{$id}");

            if ($response->successful()) {
                Log::info("ExternalTaskService: Успішно отримано зовнішнє завдання [ID: {$id}]", [
                    'status' => $response->status(),
                ]);

                return [
                    'success' => true,
                    'status' => $response->status(),
                    'data' => $response->json(),
                ];
            }

            if ($response->failed()) {
                Log::error("ExternalTaskService: Не вдалося отримати зовнішнє завдання [ID: {$id}]", [
                    'status' => $response->status(),
                ]);
            }

            return [
                'success' => false,
                'status' => $response->status(),
                'message' => "Завдання з ID {$id} не знайдено на зовнішньому сервері.",
            ];
        } catch (Throwable $e) {
            Log::error("ExternalTaskService: Виняткова ситуація під час GET /todos/{$id}", [
                'error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'status' => 503,
                'message' => 'Зовнішній сервіс тимчасово недоступний: ' . $e->getMessage(),
            ];
        }
    }

    public function sendTaskData(array $data): array
    {
        $payload = [
            'title' => $data['title'],
            'completed' => (bool) ($data['completed'] ?? false),
            'userId' => (int) ($data['userId'] ?? 1),
        ];

        try {
            $response = Http::timeout(5)->post("{$this->baseUrl}/todos", $payload);

            if ($response->successful()) {
                Log::info('ExternalTaskService: Завдання успішно експортовано на зовнішній сервер', [
                    'status' => $response->status(),
                    'payload' => $payload,
                ]);

                return [
                    'success' => true,
                    'status' => $response->status(),
                    'data' => $response->json(),
                ];
            }

            if ($response->failed()) {
                Log::error('ExternalTaskService: Помилка експорту завдання на зовнішній сервер', [
                    'status' => $response->status(),
                    'payload' => $payload,
                ]);
            }

            return [
                'success' => false,
                'status' => $response->status(),
                'message' => 'Помилка під час відправлення даних на зовнішній сервер.',
            ];
        } catch (Throwable $e) {
            Log::error('ExternalTaskService: Виняткова ситуація під час POST /todos', [
                'error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'status' => 503,
                'message' => 'Зовнішній сервіс тимчасово недоступний: ' . $e->getMessage(),
            ];
        }
    }
}