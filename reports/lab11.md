# Лабораторна робота №11
**Тема:** Laravel. HTTP-клієнт та інтеграція зовнішніх API

## Мета роботи
Навчитися виконувати HTTP-запити до сторонніх сервісів у Laravel за допомогою фасаду `Http`, ізолювати логіку інтеграції в сервісному класі, обробляти статуси відповідей і мережеві помилки та інтегрувати зовнішній REST API у проєкт Task Tracker.

## Виконані завдання
1. **Сервіс інтеграції (`app/Services/ExternalTaskService.php`):**
   * Реалізовано методи `getExternalTasks()`, `getExternalTaskById(int $id)` та `sendTaskData(array $data)` для взаємодії з `https://jsonplaceholder.typicode.com/todos`.
   * Налаштовано таймаут очікування `Http::timeout(5)`, перевірку статусів через `$response->successful()` та `$response->failed()`, перехоплення винятків (`try-catch`) та перетворення відповідей через `$response->json()`.
   * Додано логування успішних запитів (`Log::info`) та помилок (`Log::error`) із фіксацією HTTP-статусів.
2. **Контролер та маршрути (`app/Http/Controllers/ExternalApiController.php`, `routes/api.php`):**
   * Впроваджено `ExternalTaskService` через Dependency Injection.
   * Зареєстровано маршрути `GET /api/external-tasks`, `GET /api/external-tasks/{id}` та `POST /api/external-tasks`.

## Перевірка роботи
Протестовано всі ендпоінти (отримання списку з 200 завдань, отримання запису за ID, експорт нового завдання з поверненням `id: 201` та обробка помилки `404` для ID `99999`) і перевірено відповідні записи у `storage/logs/laravel.log`.
