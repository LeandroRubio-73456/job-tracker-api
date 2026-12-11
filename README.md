# Rumbo API

API REST de Rumbo: registra postulaciones, autentica cuentas y mantiene los datos separados por usuario.

[Probar Rumbo](https://job-tracker-web-gamma-six.vercel.app) · [Estado de la API](https://job-tracker-api-production-050afef4.up.railway.app/up) · [Portafolio](https://leandrorubio-73456.github.io/portafolio/proyectos/rumbo.html)

## Qué resuelve

La API recibe las acciones de la interfaz web y aplica validación y autorización antes de guardar cada postulación. Una cuenta solo puede consultar y modificar sus propios registros.

## Endpoints

| Método | Ruta | Acceso | Uso |
| --- | --- | --- | --- |
| POST | `/api/register` | Público | Crear cuenta |
| POST | `/api/login` | Público | Iniciar sesión |
| GET | `/api/me` | Token | Consultar la cuenta actual |
| GET, POST | `/api/job-applications` | Token | Listar y crear postulaciones |
| GET, PUT, DELETE | `/api/job-applications/{id}` | Token | Consultar, editar y eliminar una postulación |
| POST | `/api/logout` | Token | Revocar el token actual |

## Tecnologías

Laravel 13 · PHP 8.4 · Sanctum · MySQL · Pest · Docker con Laravel Sail.

## Desarrollo local

Requiere Docker Desktop con integración WSL. Para levantar la API:

```bash
cp .env.example .env
./vendor/bin/sail up -d
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan migrate --seed
```

La API queda en `http://localhost:8000`. La interfaz está en el repositorio [job-tracker-web](https://github.com/LeandroRubio-73456/job-tracker-web); sigue su README para ejecutarla.

Para ejecutar las pruebas de la API:

```bash
./vendor/bin/sail test
```

## Despliegue

La API pública está alojada en Railway. La guía de despliegue y sus variables están en [docs/despliegue.md](docs/despliegue.md).
