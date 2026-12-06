# Лабораторна робота №12
**Тема:** Laravel. Асинхронні черги (Queues)

## Мета роботи
Навчитися налаштовувати драйвер черг у Laravel, створювати фонові завдання (`Jobs`) та реалізовувати асинхронне надсилання сповіщень у Telegram-канал через Telegram Bot API та фасад `Http` без затримки основної відповіді API.

## Виконані завдання
1. **Налаштування середовища та Telegram Bot API:**
   * Створено бота через `@BotFather` та додано адміністратором у Telegram-канал.
   * У `.env` налаштовано `QUEUE_CONNECTION=database`, `TELEGRAM_BOT_TOKEN` та `TELEGRAM_CHAT_ID`, а у `config/services.php` винесено конфігурацію `services.telegram`.
   * Перевірено наявність таблиці черг `jobs` у PostgreSQL та роботу фонового контейнера `queue-worker` у `docker-compose.yaml`.
2. **Фонове завдання (`app/Jobs/SendTelegramNotification.php`):**
   * Реалізовано клас із інтерфейсом `ShouldQueue`, що приймає модель `Task`.
   * У методі `handle()` налаштовано надсилання HTML-повідомлення (назва, статус, виконавець, дедлайн) на `https://api.telegram.org/bot{token}/sendMessage` через `Http::timeout(5)` із логуванням результату (`Log::info` / `Log::error`).
3. **Інтеграція у ланцюжок подій (`app/Listeners/NotifyAssignee.php`):**
   * Збережено попереднє синхронне логування в `storage/logs/laravel.log` та додано постановку завдання у чергу викликом `SendTelegramNotification::dispatch($task)`.

## Перевірка роботи
Під час створення нового завдання через `POST /api/tasks` API миттєво повернуло відповідь `201 Created`, контейнер `queue-worker` обробив завдання у фоні (`DONE`), у Telegram-канал надійшло відформатоване сповіщення, а в `storage/logs/laravel.log` зафіксовано повний ланцюжок подій (`TaskObserver`, `NotifyAssignee`, `SendTelegramNotification`).
