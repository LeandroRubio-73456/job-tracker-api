# Rumbo API

API REST para registrar y seguir oportunidades laborales. Sirve los datos y protege la información de cada cuenta; la interfaz React vive en el repositorio hermano job-tracker-web.

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 13">
  <img src="https://img.shields.io/badge/PHP-8.4-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.4">
  <img src="https://img.shields.io/badge/MySQL-8.4-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL 8.4">
  <img src="https://img.shields.io/badge/Docker-Sail-2496ED?style=for-the-badge&logo=docker&logoColor=white" alt="Docker y Sail">
</p>

<p align="center">
  Demo pública: pendiente de despliegue · <a href="docs/despliegue.md">Guía de despliegue</a> · <a href="docs/">Documentación</a>
</p>

## Contexto

Las ofertas, fechas y conversaciones de una búsqueda laboral pueden quedar repartidas entre portales, correos y notas. Rumbo ofrece una API para reunir ese seguimiento por cuenta y dar una base segura a una interfaz web.

El proyecto es una aplicación de portafolio; no representa a un cliente externo ni envía postulaciones a portales.

## Capturas

La API no tiene una interfaz visual propia. La interfaz de usuario y sus capturas corresponden al repositorio job-tracker-web.

## Funciones principales

- Registro e inicio de sesión con tokens de Laravel Sanctum.
- Consulta de perfil y cierre de sesión con revocación del token.
- CRUD de postulaciones con empresa, puesto, enlace, estado, fechas, hora de entrevista y notas.
- Validación de datos y respuestas JSON consistentes.
- Acceso limitado a los registros pertenecientes al usuario autenticado.
- Límite de solicitudes para registro e inicio de sesión.
- Migraciones para esquema y relaciones de la base de datos.

## Stack tecnológico

- Laravel 13 y PHP 8.4.
- Laravel Sanctum para tokens de API.
- MySQL 8.4 en el entorno Docker y SQLite disponible para pruebas ligeras.
- Docker Compose mediante Laravel Sail.
- Pest para pruebas Feature y Pint para formato.
- GitHub Actions para CI.

## Decisiones técnicas

- **API y web en repositorios separados:** cada aplicación puede compilarse y desplegarse según su propio entorno; la comunicación queda explícita mediante HTTP y JSON.
- **Los registros se consultan desde la relación del usuario:** evita devolver postulaciones ajenas en el listado, además de proteger lectura, edición y borrado con una Policy.
- **Form Requests, Policies y Resources separados:** validación, autorización y formato de respuesta tienen responsabilidades distintas y pueden evolucionar sin concentrar todo en el controlador.
- **Tokens Sanctum para el cliente SPA independiente:** permite autenticar solicitudes con el encabezado Bearer sin acoplar la API a las vistas Blade del backend.
- **MySQL local mediante Sail:** el equipo usa el mismo motor en desarrollo y CI, con configuración reproducible sin instalar PHP en Ubuntu.

## Instalación

Requisitos: Docker Desktop con integración WSL habilitada.

<pre>
cd ~/proyectos/job-tracker-api
cp .env.example .env
./vendor/bin/sail up -d
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan migrate --seed
</pre>

La API queda en http://localhost:8000. Las credenciales del seeder son solo para desarrollo local:

<pre>
Correo: demo@example.com
Contraseña: password
</pre>

El frontend se inicia desde ~/proyectos/job-tracker-web. Consulta sus instrucciones en ese repositorio.

## Pruebas

<pre>
./vendor/bin/sail test
./vendor/bin/sail pint --test
</pre>

## Estructura del proyecto

<pre>
app/Http/Controllers/     Acciones de autenticación y postulaciones
app/Http/Requests/        Validación de entradas
app/Http/Resources/       Contratos JSON de salida
app/Models/               Usuario y postulación
app/Policies/             Permisos de cada usuario
database/migrations/      Esquema relacional
routes/api.php            Endpoints REST
tests/Feature/            Flujos de API
</pre>

## Autor

Desarrollado por **Leandro Rubio**.

[Portafolio](https://leandrorubio-73456.github.io/portafolio/) · [LinkedIn](https://www.linkedin.com/in/leandro-rubio-369651367/) · leandrorubio456@gmail.com

## Licencia

Este proyecto está bajo la licencia [MIT](LICENSE).
