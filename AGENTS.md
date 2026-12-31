# AGENTS.md — GloApp

Aplicación web (instalable como PWA) estilo *Vocabulary* y *WordBit* para aprender y repasar palabras en inglés mediante flashcards con scroll vertical, audio de pronunciación y significado configurable (en el idioma original o en español/idioma preferido). Cuenta con cuatro secciones principales: **Inicio**, **Temas**, **Mundo** (dialectos/slang por país + países y gentilicios) y **Perfil**.

**Estado actual:** proyecto sin código. Actualizar este archivo cuando cambien la estructura o los comandos.

## Alcance y orden de trabajo

### MVP (v1)

1. Base del proyecto (Laravel + PostgreSQL + Tailwind CSS + Alpine.js + Docker), migraciones y seeders iniciales.
2. Sección **Inicio**: scroll vertical de palabras aleatorias, audio (*Web Speech API*), significado, info extra, compartir y **Modo Invitado** (explorar sin registrarse).
3. Sección **Temas**: categorías temáticas y filtros por nivel (principiante, intermedio, avanzado / CEFR).
4. Sección **Mundo**: inglés por país (🇺🇸, 🇬🇧, 🇦🇺, 🇮🇪, 🇨🇦 — slang y expresiones) y mazo de países, gentilicios y pronunciación.
5. Cuentas de usuario (Laravel Breeze) y **Favoritos**.
6. PWA (`vite-plugin-pwa`) y **Notificaciones Web Push** programables (`laravel-notification-channels/webpush`) respetando la zona horaria del usuario.

### Fase 2 (v2 — futuro, no empezar sin pedido)

7. Colecciones/mazos personalizados, rachas de aprendizaje e historial de palabras vistas.
8. Personalización de Perfil: wallpapers en Inicio y temas visuales.
9. Integración de IA bajo demanda (explicaciones de contexto cacheadas en PostgreSQL y ejercicios con palabras guardadas).

## Stack y estructura

* **Backend:** Laravel 11/12 (PHP 8.3+), Blade, Task Scheduler y Queues (driver `database` en el MVP).
* **Base de datos:** PostgreSQL (aprovechando columnas `JSON`/`JSONB` para metadatos de palabras).
* **Frontend:** Tailwind CSS (mobile-first), Alpine.js y Vite.
* **PWA y Push:** `vite-plugin-pwa` y `laravel-notification-channels/webpush` (llaves VAPID).
* **Contenedorización:** `docker-compose.yml` para levantar la app y PostgreSQL.

## Comandos

Valen una vez creada la base del proyecto. La primera tarea es dejarlos funcionando.

```bash
# Todo (desde la raíz)
docker compose up --build

# Backend / Laravel
composer install
php artisan migrate
php artisan db:seed
php artisan migrate:fresh --seed   # SOLO local: borra los datos y reaplica migraciones + seeders
php artisan test
./vendor/bin/pint --test           # Verificar formato de código PHP (PSR-12 / Laravel)
php artisan queue:work             # Procesar colas (notificaciones)
php artisan schedule:work          # Ejecutar tareas programadas en local

# Frontend / Vite
npm ci
npm run dev
npm run build
```

## Convenciones

* Identificadores, nombres de tablas, rutas y código en inglés. Comentarios, traducciones y textos de la interfaz en español neutro.
* Seguir el estilo estándar de Laravel (validado con Laravel Pint).
* Diseño **mobile-first** (prioridad ancho de celular 360 px), barra de navegación inferior de 4 pestañas (`Inicio`, `Temas`, `Mundo`, `Perfil`) y scroll vertical a pantalla completa con `CSS Scroll Snap` (`snap-y snap-mandatory`).
* Para acciones rápidas en tarjetas (favorito, audio, info), usar Alpine.js + `fetch()` hacia endpoints JSON internos para mantener una experiencia fluida sin recargar la página.

## Reglas de dominio y trampas conocidas

* **Modelo unificado de palabras (`words`):** Usar una sola tabla principal con `country_code` (ISO 2 letras), `accent_code` (ej. `en-US`, `en-GB`, `en-AU`) y `metadata` (`JSON`) para guardar gentilicios, equivalentes de dialecto o curiosidades sin llenar la tabla de columnas `NULL`.
* **Pronunciación:** Usar la *Web Speech API* del navegador respetando el `accent_code` de cada palabra. No depender de servicios pagos de TTS.
* **Favorito vs. Guardar:** Mantener clara la diferencia: **Favorito** es acceso rápido; **Guardar** asigna la palabra a una colección/mazo del Perfil (Fase 2).
* **Modo Invitado:** `Inicio`, `Temas` y `Mundo` deben poder recorrerse sin iniciar sesión. Pedir registro (o acceso con usuario demo) solo al marcar favoritos, guardar en colecciones o activar notificaciones.
* **Notificaciones Push:** Respetar siempre la zona horaria (`timezone`) del usuario y garantizar idempotencia para no enviar notificaciones duplicadas si el *scheduler* se ejecuta dos veces.
* **Sin widgets nativos:** Al ser una PWA, no se implementan widgets en la pantalla de inicio del teléfono.
* **Wallpapers (Fase 2):** Ofrecer galería predefinida liviana (`.webp`/degradados CSS) o guardar fotos del usuario localmente en `IndexedDB`/`LocalStorage`. No subir imágenes pesadas de usuarios al servidor.
* **IA (Fase 2):** Solo bajo demanda y cacheando la respuesta en PostgreSQL. Nunca llamar a una API de IA para renderizar el scroll principal.

## Límites

### Datos y seguridad

* Cada usuario solo puede leer y modificar sus propios favoritos, colecciones, historial y suscripciones push (validar autorización con Policies o scoping por `auth()->id()`).
* Secretos y llaves VAPID en `.env` (fuera de Git). Mantener `.env.example` actualizado sin valores reales.
* Pedir solo los datos personales necesarios y no escribirlos en los logs.
* **Siempre:** actualizar `MEMORY.md` al terminar cada tarea.

## Forma de trabajar

* Planificar antes si el cambio toca más de 3 archivos, la base de datos o la autenticación.
* Cambios chicos: una función o arreglo por vez.
* Al terminar, explicar qué cambió, cómo se probó y qué quedó pendiente.

✅ **Siempre:** leer el código relacionado, seguir las convenciones, agregar pruebas para la lógica nueva y ejecutar las verificaciones.

⚠️ **Preguntar antes:** paquetes nuevos (Composer o npm), archivos fuera de la estructura estándar de Laravel, cambios de esquema o formato de `metadata`, cambios en autenticación o servicios pagos.

🚫 **Nunca:** subir secretos, borrar o resetear datos que no sean locales, editar migraciones ya aplicadas en producción, desactivar pruebas para que algo pase, hacer push o desplegar sin permiso.

## Verificación

* Backend: `./vendor/bin/pint --test && php artisan test`.
* Frontend: `npm run build`.
* Las pruebas de notificaciones y servicios externos deben simularse (`Notification::fake()`, `Http::fake()`); no dependen de internet.
* Cambios visuales: revisar en ancho de celular (360 px) y de escritorio.
* Cambios de permisos/usuario: probar con dos usuarios distintos que ninguno acceda a favoritos o configuraciones del otro.
* Si algo no se pudo verificar, decirlo. No darlo por terminado.

## Memoria

* Al empezar, leer `MEMORY.md` para conocer el estado del proyecto y las decisiones tomadas.
* Al terminar una tarea, actualizarlo: estado actual, decisiones importantes (con su porqué) y errores a evitar.
* Mantenerlo breve (máximo \~50 líneas): resumir o eliminar lo que ya no aporte.
* Si algo se convierte en una regla permanente, proponer moverlo a `AGENTS.md` en lugar de dejarlo en la memoria.
* No guardar nunca datos sensibles (claves, tokens, datos personales).
