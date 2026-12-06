# Лабораторна робота №8
**Тема:** Laravel. Маршрутизація, Контролери, Form Requests та API Resources

## Мета роботи
Спроєктувати та реалізувати RESTful API для сутностей `Project`, `Task` та `Comment` із виносом валідації у класи Form Request та стандартизацією JSON-відповідей через API Resources.

## Виконані завдання
1. **Маршрутизація (`routes/api.php`):** зареєстровано ресурсні маршрути `projects`, `tasks` та вкладені shallow-маршрути `tasks.comments`.
2. **Валідація (`app/Http/Requests/`):** створено `StoreProjectRequest`, `UpdateProjectRequest`, `StoreTaskRequest`, `UpdateTaskRequest`, `StoreCommentRequest`.
3. **Ресурси (`app/Http/Resources/`):** створено `ProjectResource`, `TaskResource` та `CommentResource` з умовним завантаженням зв'язків (`whenLoaded`).
4. **Контролери (`app/Http/Controllers/`):** реалізовано CRUD-методи (`index`, `store`, `show`, `update`, `destroy`) у `ProjectController`, `TaskController` (з підтримкою `?include=comments`) та `CommentController`.

## Перевірка роботи
Протестовано ендпоінти `GET /api/tasks`, `GET /api/tasks/1?include=comments`, `POST /api/tasks`, `PATCH /api/tasks/{id}` та `DELETE /api/tasks/{id}` — усі запити повертають валідні JSON-відповіді та відповідні HTTP-статуси (`200`, `201`).
