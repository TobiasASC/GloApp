# MEMORY.md — GloApp

Memoria del proyecto entre sesiones. Máximo \~50 líneas: resume o elimina lo que ya no aporte.

## Estado actual

* Pasos 1 y 2 del MVP completos: Laravel 13, PostgreSQL 16 (Docker), Tailwind v4, Alpine.js, Vite 8, Pest 5, Pint y CI verde.
* Migraciones y seeders cargados en Postgres (`categories`: 20 — incluye `TopicCategoriesSeeder` con 9 categorías temáticas nuevas para Temas, `words`: 173 — incluye `UkWordsSeeder` con 20 británicas, `HumanBodyWordsSeeder` con 50 de Cuerpo humano y `EmotionsWordsSeeder` con 50 de Emociones A1–C2, usuario demo `demo@gloapp.test`).
* Sección **Inicio** implementada (`HomeController`, `HomeFeedController`, `WordFavoriteController`, vistas en `resources/views/`, tema cremita con `public/images/bg-cream.jpg`, `EB Garamond` en palabras en inglés, tarjeta minimalista sin badges ni contador, scroll-snap vertical infinito sin corte, barra inferior de 4 pestañas, Web Speech API, modo estudio, compartir y Modo Invitado).
* Sección **Temas** (solo frontend + seeders de categorías, Cuerpo humano y Emociones): vista `resources/views/topics/index.blade.php` con tarjetas de **Nivel CEFR** (A1–C2) y sección **General** (12 temas). 25 tests pasando.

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

1. Revisar visualmente **Inicio** en `http://gloapp.test` (ancho 360 px y escritorio).
2. Paso 3 del MVP: conectar la lógica backend de **Temas** (rutas/controlador para filtrar flashcards por nivel CEFR A1–C2 y categorías generales/temáticas).
3. Paso 4 del MVP: construir la sección **Mundo** (dialectos 🇺🇸🇬🇧🇦🇺🇮🇪🇨🇦 + mazo de países y gentilicios).
