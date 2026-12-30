# MEMORY.md — GloApp

Memoria del proyecto entre sesiones. Máximo \~50 líneas: resume o elimina lo que ya no aporte.

## Estado actual

* Paso 1 del MVP completo: Laravel 13 (`^13.17`, PHP 8.4), PostgreSQL 16 (Docker), Tailwind CSS v4, Alpine.js (`^3.17.6`), Vite 8, Pest 5, Pint, CI verde y Laravel Boost.
* Migraciones aplicadas y seeders poblados en PostgreSQL (`categories`: 11, `words`: 53, usuario demo `demo@gloapp.test`), con modelos, relaciones, factories y tests (`DatabaseSchemaTest`, `SeederTest`).
* Pendiente arrancar Paso 2 del MVP (**Inicio**) e instalar paquetes de etapas posteriores (Breeze, `vite-plugin-pwa`, WebPush).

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

1. Construir el layout mobile-first con barra inferior de 4 pestañas (`Inicio`, `Temas`, `Mundo`, `Perfil`) y la sección **Inicio** (flashcards verticales con CSS Scroll Snap, audio Web Speech API, info extra, compartir y Modo Invitado).
2. Construir la sección **Temas** (categorías `topic` y filtro por nivel CEFR).
3. Construir la sección **Mundo** (dialectos 🇺🇸🇬🇧🇦🇺🇮🇪🇨🇦 + mazo de países y gentilicios).
