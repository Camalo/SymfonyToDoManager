# Используем официальный образ MySQL
FROM mysql:latest

# Копируем SQL-скрипты в папку инициализации
COPY scripts /docker-entrypoint-initdb.d

# Открываем порт MySQL
EXPOSE 3306