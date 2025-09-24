# Symfony ToDo Manager

REST-API для управления задачами — с аутентификацией/
авторизацией, кешированием и интерфейсом для интеграции


### Установка

Ниже приведен минимальный набор команд 
``` bash
git clone git@github.com:Camalo/SymfonyToDoManager.git
cd SymfonyToDoManager
cp .env.example .env
docker-compose up -d --build
composer install
php bin/console doctrine:migrations:migrate
```

### Основные команды

Запуск тестов:

``` bash
php vendor/bin/phpunit tests/
```

Очистка кэша:

``` bash
php bin/console cache:clear
```

### API эндпоинты

##### Авторизация

``` plain text
POST /api/auth/login
```

Запрос:

``` json
{
    "email": "email",
    "password": "пароль"
}
```

Ответ со статусом `200 OK`:

``` json
{
    "access_token": "токен",
    "refresh_token": "токен",
    "token_type": "Bearer"
}
```

Ответ со статусами `400 Bad Request`, `401 Unauthorized` в случае возникновения ошибки:

``` json
{
    "error": "сообщение об ошибке"
}
```

##### Регистрация

``` plain text
POST /api/auth/register
```

Запрос:

``` json
{
    "email": "email",
    "password": "пароль", 
    "firstName": "имя",
    "middleName": "отчество",
    "lastName": "фамилия"
}
```

Ответ со статусом `200 OK`:

``` json
{
    "message": "Регистрация успешна"
}
```

Ответ со статусами `400 Bad Request`, `409 Conflict` (возникает если email уже зарегистрован в системе) в случае возникновения ошибки:

``` json
{
    "error": "сообщение об ошибке"
}
```

##### Создание задачи


``` plain text
POST /api/tasks
```

Запрос:

``` json
{
    "title": "Задача 7",
    "description": "Описание задачи 7",
    "dueDate": "2025-09-23",
    "priorityCode": "low"
}
```
Ответ со статусом `201 Created`:

``` json
{
    "message": "Задача с id 1 успешно создана"
}
```

Ответ со статусами `400 Bad Request`, `403 Forbidden` в случае возникновения ошибки:

``` json
{
    "error": "сообщение об ошибке"
}
```

##### Обновление задачи

``` plain text
PUT /api/tasks/{id}
```

Запрос:

``` json
{
    "title": "Задача 5",
    "description": "Описание 5-й задачи",
    "dueDate": null,
    "priorityCode": "high"
}
```

Ответ со статусом `200 OK`:

``` json
{
    "message": "Задача с 2 была успешно обновлена"
}
```

Ответ со статусами `400 Bad Request`, `403 Forbidden` в случае возникновения ошибки:

``` json
{
    "error": "сообщение об ошибке"
}
```

##### Обновление статуса задачи

``` plain text
PATCH /api/tasks/{id}/status
```

Запрос:

``` json
{
    "statusCode": "start"
}
```

Допустимые значения: "start", "complete", "cancel".

Ответ со статусом `200 OK`:

``` json
{
    "message": "Статус задачи с id 2 обновлен на inProgress"
}
```

Ответ со статусами `403 Forbidden`, `404 Not Found`, `409 Conflict` (при передаче некорретного статуса) в случае возникновения ошибки:

``` json
{
    "error": "сообщение об ошибке"
}
```

##### Удаление задачи

``` plain text
DELETE /api/tasks/{id}
```

Ответ со статусом `204 OK`.

Ответ со статусами `403 Forbidden`, `404 Not Found` в случае возникновения ошибки:

``` json
{
    "error": "сообщение об ошибке"
}
```

##### Получение списка задач

``` plain text
GET /api/tasks

GET /api/tasks?page=2&perPage=2&sortBy=dueDate&sort=asc
```

Ответ со статусом `200 OK`:

``` json
{
    "items": [
        {
            "id": 3,
            "title": "Задача 9",
            "dueDate": "2025-09-28",
            "status": "open",
            "priority": "Низкий",
            "ownerId": 2,
            "ownerName": "Kamalova Alsu"
        },
        {
            "id": 2,
            "title": "Задача 7",
            "dueDate": "2025-09-29",
            "status": "open",
            "priority": "Низкий",
            "ownerId": 2,
            "ownerName": "Kamalova Alsu"
        }
    ],
    "total": 2,
    "page": 1,
    "perPage": 2,
    "pagesTotal": 1
}
```

Ответ со статусами `403 Forbidden`, `404 Not Found` в случае возникновения ошибки:

``` json
{
    "error": "сообщение об ошибке"
}
```

##### Получение детальной задачи

``` plain text
GET /api/tasks/{id}
```

Ответ со статусом `200 OK`:

``` json
{
    "id": 3,
    "title": "Задача 9",
    "description": "Описание задачи 7",
    "dueDate": "2025-09-28",
    "status": "open",
    "priority": "Низкий",
    "ownerId": 2,
    "ownerName": "Kamalova Alsu",
    "createdAt": "2025-09-24T21:50:51+00:00",
    "updatedAt": "2025-09-24T21:50:51+00:00"
}
```

Ответ со статусами `403 Forbidden`, `404 Not Found` в случае возникновения ошибки:

``` json
{
    "error": "сообщение об ошибке"
}
```

##### Технологии

- Symfony 7 (API layer)
- Doctrine ORM (Postgres)
- JWT Authentication
- PHPUnit