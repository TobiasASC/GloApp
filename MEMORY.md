# MEMORY.md — GloApp

Memoria del proyecto entre sesiones. Máximo \~50 líneas: resume o elimina lo que ya no aporte.

## Estado actual

* Base inicial creada en el repo: Laravel 13 (`^13.17`, PHP 8.3+), Tailwind CSS v4, Vite 8, Pest 5, Laravel Pint y Laravel Boost (`CLAUDE.md` + `.claude/skills`).
* Configurados `docker-compose.yml` (servicio `postgres:16-alpine`), `.github/workflows/ci.yml` (PHP 8.4 + Postgres 16), `AGENTS.md` y `MEMORY.md` en la raíz.
* Pendiente instalar paquetes del MVP (Alpine.js, Breeze, `vite-plugin-pwa`, WebPush) y definir migraciones/modelos/seeders.

## Decisiones (y por qué)

* **PWA en lugar de app nativa:** Cero fricción para el portfolio (se prueba con un link), soporta Web Push y evita aprender un stack mobile aparte. Se descartan widgets nativos por limitación de PWA.
* **Stack monolítico (Laravel + PostgreSQL + Tailwind + Alpine.js):** Evita mantener dos repositorios, incluye Scheduler y Queues de serie, y Alpine + CSS Scroll Snap dan fluidez mobile sin peso extra.
* **Sección `Mundo` aparte (4 pestañas en barra inferior):** Destaca el diferencial geográfico (dialectos/slang por país + países y gentilicios) desde la pantalla principal.
* **Tabla `words` unificada con columna `JSON` (`metadata`):** Permite soportar palabras comunes, slang por país y gentilicios en una misma estructura sin columnas `NULL` innecesarias.
* **Alcance dividido en MVP (v1) y Fase 2 (v2):** Prioriza terminar un producto funcional y desplegable antes de sumar colecciones, wallpapers e IA bajo demanda.

## Aprendizajes y errores a evitar

* `AGENTS.md` traía el stub de bootstrap de Laravel Boost, pero Boost ya está instalado y generó sus guías en `CLAUDE.md`.
* La rama local es `master` mientras `.github/workflows/ci.yml` apunta a `main` (alinear antes del primer push).

## Próximos pasos

1. Verificar conexión con PostgreSQL (`docker compose up -d`) y entorno local (`.env` / `.env.example`), y evaluar si agregar Alpine.js.
2. Diseñar y crear las migraciones y modelos del MVP (`words`, `categories`, `favorites`, preferencias de usuario y `push_subscriptions`).
3. Armar los seeders iniciales con un lote de palabras, temas y mazos de países/dialectos.
