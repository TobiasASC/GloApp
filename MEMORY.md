# MEMORY.md — GloApp

Memoria del proyecto entre sesiones. Máximo \~50 líneas: resume o elimina lo que ya no aporte.

## Estado actual

* Base inicial lista en `main`: Laravel 13 (`^13.17`, PHP 8.4), PostgreSQL 16 (Docker), Tailwind CSS v4, Alpine.js (`^3.17.6`), Vite 8, Pest 5, Pint y Laravel Boost.
* Esquema MVP listo para migrar (`categories`, `words`, `user_word_interactions` y preferencias de notificación en `users`) con modelos, relaciones, factories y tests (`DatabaseSchemaTest`).
* Pendiente correr `php artisan migrate` en Postgres, armar seeders iniciales e instalar paquetes posteriores (Breeze, `vite-plugin-pwa`, WebPush).

## Decisiones (y por qué)

* **PWA en lugar de app nativa:** Cero fricción para el portfolio (se prueba con un link), soporta Web Push y evita aprender un stack mobile aparte. Se descartan widgets nativos por limitación de PWA.
* **Stack monolítico (Laravel + PostgreSQL + Tailwind + Alpine.js):** Evita mantener dos repositorios, incluye Scheduler y Queues de serie, y Alpine + CSS Scroll Snap dan fluidez mobile sin peso extra.
* **Sección `Mundo` aparte (4 pestañas en barra inferior):** Destaca el diferencial geográfico (dialectos/slang por país + países y gentilicios) desde la pantalla principal.
* **Tabla `words` unificada con columna `JSON` (`metadata`):** Permite soportar palabras comunes, slang por país y gentilicios en una misma estructura sin columnas `NULL` innecesarias.
* **Alcance dividido en MVP (v1) y Fase 2 (v2):** Prioriza terminar un producto funcional y desplegable antes de sumar colecciones, wallpapers e IA bajo demanda.
* **Desarrollo híbrido (Herd + Postgres en Docker):** En Windows es mucho más rápido correr Laravel/Vite nativo en Herd y solo PostgreSQL 16 en Docker; el `Dockerfile` completo de la app se arma al cerrar el MVP/deploy.

## Aprendizajes y errores a evitar

* `AGENTS.md` traía el stub de bootstrap de Laravel Boost, pero Boost ya está instalado y generó sus guías en `CLAUDE.md`.
* PHP y Node/npm corren vía Laravel Herd (`~/.config/herd/bin`).
* PostgreSQL `JSONB` no preserva el orden de claves (ordena por longitud y alfabéticamente): en tests sobre `metadata`, usar `toEqual()` en lugar de `toBe()`.

## Próximos pasos

1. Ejecutar `php artisan migrate` contra PostgreSQL y verificar tablas en DBeaver.
2. Armar los seeders iniciales con un lote de palabras, categorías temáticas y mazos de países/dialectos (`Mundo`).
3. Construir la sección **Inicio** (scroll vertical con CSS Scroll Snap, audio Web Speech API y Modo Invitado).
