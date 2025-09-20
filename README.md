# Mini Proyecto Dockerizado (PHP + MySQL): API de Tareas con JWT

Incluye:
- **PHP 8.2 + Apache** (con PDO MySQL, mod_rewrite).
- **MySQL 8**.
- **phpMyAdmin** (opcional, ya incluido en `docker-compose.yml`).
- **JWT** para autenticación.
- **CRUD** de tareas (por usuario).
- **Seed** automático (usuario inicial + dos tareas) en el primer arranque.

## Estructura
```
dockerized-tasks-php/
├─ docker-compose.yml
├─ .env / .env.example
└─ api/
   ├─ Dockerfile
   ├─ composer.json
   ├─ entrypoint.sh
   ├─ migrations/
   │  └─ init.sql
   ├─ public/
   │  ├─ .htaccess
   │  └─ index.php
   └─ src/
      ├─ Database.php
      ├─ JWT.php
      ├─ Middleware.php
      └─ Controllers/
         ├─ AuthController.php
         └─ TasksController.php
```

## Endpoints
- `GET /healthz`
- `POST /api/auth/register` → {email, password, name?}
- `POST /api/auth/login` → {email, password} → {token}
- `GET /api/tasks` (Bearer token)
- `POST /api/tasks` (title)
- `PUT /api/tasks/{id}` (title?, done?)
- `DELETE /api/tasks/{id}`

## Levantar
```bash
cp .env.example .env
docker compose up -d --build
# API: http://localhost:8080
# phpMyAdmin: http://localhost:8081 (host=db, user=root, pass=root)
```

## Probar rápido
```bash
# Salud
curl http://localhost:8080/healthz

# Login (seed inicial)
curl -X POST http://localhost:8080/api/auth/login   -H "Content-Type: application/json"   -d '{"email":"seed@example.com","password":"seed123"}'

# Con TOKEN=... (del login)
curl -H "Authorization: Bearer TOKEN" http://localhost:8080/api/tasks
```

## Notas
- El **seed** crea usuario `seed@example.com` / `seed123` y dos tareas.
- `.env` controla la conexión a MySQL y el secreto JWT.
- Para producción: usa secretos seguros, desactiva `APP_ENV=dev`, agrega logs/observabilidad/test.
