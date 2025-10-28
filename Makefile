# Имя проекта Docker Compose (опционально, если вы хотите переопределить имя)
# PROJECT_NAME := my-laravel-app

# Имя файла docker-compose.yml (если используется другое имя)
COMPOSE_FILE := docker-compose.yml

# Путь до исполняемого файла docker-compose (если нужно указать явно)
COMPOSE_CMD := docker compose -f $(COMPOSE_FILE)

.PHONY: help up down logs ps build restart shell

# Вывод справки по командам
help: ## Показать это сообщение
	@echo "Доступные команды:"
	@echo
	@grep -E '^[a-zA-Z_0-9%-]+:.*?## .*$$' $(word 1,$(MAKEFILE_LIST)) | sort | awk 'BEGIN {FS = ":.*?## "}; {printf "%-30s %s\n", $$1, $$2}'

# Поднятие сервисов
up: ## Поднять все сервисы в фоне
	$(COMPOSE_CMD) up -d

# Остановка и удаление сервисов
down: ## Остановить и удалить все контейнеры, сети, тома и т.д.
	$(COMPOSE_CMD) down

# Остановка и удаление сервисов с очисткой volumes
down-v: ## Остановить и удалить все контейнеры, сети, ОЧИСТИТЬ ТОМЫ (осторожно!)
	$(COMPOSE_CMD) down -v

# Просмотр логов
logs: ## Показать логи всех сервисов (нажмите Ctrl+C для выхода)
	$(COMPOSE_CMD) logs -f

# Просмотр логов конкретного сервиса (например: make logs-service service=php)
logs-service: ## Показать логи указанного сервиса (например, make logs-service service=php)
	@if [ -z "$(service)" ]; then \
		echo "Ошибка: Укажите сервис, например: make logs-service service=php"; \
		exit 1; \
	fi
	$(COMPOSE_CMD) logs -f $(service)

# Просмотр состояния контейнеров
ps: ## Показать статус всех запущенных контейнеров
	$(COMPOSE_CMD) ps

# Пересборка сервисов
build: ## Пересобрать все или указанный сервис (например, make build service=php)
	@if [ -n "$(service)" ]; then \
		$(COMPOSE_CMD) build --no-cache $(service); \
	else \
		$(COMPOSE_CMD) build --no-cache; \
	fi

# Перезапуск сервисов
restart: ## Остановить и поднять все сервисы
	$(COMPOSE_CMD) down
	$(COMPOSE_CMD) up -d

# Подключение к контейнеру (по умолчанию к php)
shell: ## Зайти в оболочку контейнера (по умолчанию php, например: make shell service=postgres)
	@if [ -z "$(service)" ]; then \
		SERVICE_NAME := php; \
	else \
		SERVICE_NAME := $(service); \
	fi
	$(COMPOSE_CMD) exec $${SERVICE_NAME} sh

# Установка зависимостей Laravel и выполнение миграций
setup-app: ## Установить зависимости Laravel и выполнить миграции
	$(COMPOSE_CMD) exec php composer install
	$(COMPOSE_CMD) exec php php artisan migrate --force
	$(COMPOSE_CMD) exec php php artisan config:cache
	$(COMPOSE_CMD) exec php php artisan route:cache
	$(COMPOSE_CMD) exec php php artisan view:cache

# Очистка кэша Laravel
clear-cache: ## Очистить кэш Laravel
	$(COMPOSE_CMD) exec php php artisan cache:clear
	$(COMPOSE_CMD) exec php php artisan config:clear
	$(COMPOSE_CMD) exec php php artisan route:clear
	$(COMPOSE_CMD) exec php php artisan view:clear
	$(COMPOSE_CMD) exec php php artisan event:clear

# Запуск тестов Laravel (если они есть)
test: ## Запустить тесты Laravel
	$(COMPOSE_CMD) exec php php artisan test