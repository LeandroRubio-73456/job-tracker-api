# Despliegue de Rumbo API

Esta guía publica la API Laravel en Railway y la web React en Vercel. La API usa MySQL y se construye desde el Dockerfile de producción; `compose.yaml` y Sail siguen siendo para desarrollo local.

## 1. Publicar la API en Railway

1. Crea un proyecto en Railway.
2. Añade un servicio de base de datos **MySQL**.
3. Añade un servicio desde el repositorio GitHub `LeandroRubio-73456/job-tracker-api`, rama `main`. Railway detectará el `Dockerfile`.
4. En el servicio de la API, configura las variables siguientes. Para las variables MySQL usa referencias al servicio de base de datos desde el selector de variables de Railway.

| Variable | Valor |
| --- | --- |
| `APP_NAME` | `Rumbo` |
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `APP_KEY` | Genera una clave local con `./vendor/bin/sail artisan key:generate --show`; guarda su resultado como secreto en Railway |
| `APP_URL` | URL HTTPS pública de la API, después de generarla |
| `FRONTEND_URL` | URL HTTPS de Vercel; se configura después de publicar la web |
| `DB_CONNECTION` | `mysql` |
| `DB_HOST` | Referencia a `MYSQLHOST` del servicio MySQL |
| `DB_PORT` | Referencia a `MYSQLPORT` del servicio MySQL |
| `DB_DATABASE` | Referencia a `MYSQLDATABASE` del servicio MySQL |
| `DB_USERNAME` | Referencia a `MYSQLUSER` del servicio MySQL |
| `DB_PASSWORD` | Referencia a `MYSQLPASSWORD` del servicio MySQL |
| `SESSION_DRIVER` | `file` |
| `CACHE_STORE` | `file` |
| `QUEUE_CONNECTION` | `sync` |
| `LOG_LEVEL` | `warning` |

No pongas valores reales de producción en el repositorio. En Railway, abre el servicio de la API y configura `Settings → Deploy → Pre-deploy Command` con `php artisan migrate --force && php artisan db:seed --force`. Así se aplican migraciones y se crean los datos de ejemplo antes de desplegar. El seeder usa `firstOrCreate` y conserva los registros que ya existen. Si necesitas ejecutar una migración manual, conecta con `railway ssh` al servicio de la API y ejecuta `php artisan migrate --force`.

5. En **Settings → Networking**, genera un dominio público. El contenedor escucha HTTP en el puerto `8080`; usa ese puerto como destino si Railway lo solicita.
6. Copia la URL HTTPS generada y úsala como `APP_URL`.

## 2. Publicar la web en Vercel

1. Importa el repositorio GitHub `LeandroRubio-73456/job-tracker-web`.
2. Conserva el directorio raíz del proyecto. `vercel.json` define Vite, el comando de build y la salida `dist`.
3. Añade la variable de entorno de producción:

| Variable | Valor |
| --- | --- |
| `VITE_API_URL` | URL HTTPS de Railway, sin `/api` al final |

4. Despliega y copia el dominio HTTPS de Vercel.

## 3. Conectar y comprobar

1. En Railway, cambia `FRONTEND_URL` por el dominio HTTPS exacto de Vercel (sin barra final) y redepliega la API. CORS solo acepta ese origen.
2. Abre la web y registra una cuenta propia para comprobar el flujo completo.
3. La cuenta de demostración sembrada es `demo@example.com` / `password`. Es compartida y pública: usa únicamente los registros ficticios incluidos; cualquier visitante puede modificarlos o borrarlos. Nunca guardes información personal o postulaciones reales en esa cuenta.

La API responde en `/up` para el chequeo de salud. No uses `migrate:fresh` en producción: elimina las tablas y sus datos.

## Variables y cambios posteriores

- `VITE_API_URL` se incorpora al bundle durante el build. Si la API cambia de dominio, actualiza la variable en Vercel y crea un nuevo despliegue.
- Si cambia el dominio de Vercel, actualiza también `FRONTEND_URL` en Railway.
- `APP_KEY` debe mantenerse estable después de publicar; cambiarla invalida los tokens existentes.
- Esta demo no integra OAuth de calendario ni conectores con portales de empleo. El recordatorio se descarga como archivo `.ics`.
