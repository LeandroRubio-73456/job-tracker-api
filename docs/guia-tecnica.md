# Guía técnica

## Arquitectura

Rumbo separa la interfaz y la API en repositorios distintos. React hace solicitudes HTTP; Laravel valida y autoriza cada solicitud antes de leer o guardar en MySQL.

<pre>
Navegador (React/Vite)
     │ JSON + Bearer token
     ▼
API Laravel REST
     │ consultas Eloquent
     ▼
MySQL
</pre>

En desarrollo local, la web está en http://localhost:5174 y la API en http://localhost:8000. Como son orígenes diferentes, la API permite los puertos locales de Vite mediante CORS. En Docker, el contenedor Laravel alcanza MySQL por el nombre de servicio mysql.

## Rutas

Todas las rutas están bajo el prefijo /api.

| Método | Ruta | Requiere token | Acción |
|---|---|---:|---|
| POST | /register | No | Crear cuenta y token |
| POST | /login | No | Validar credenciales y crear token |
| GET | /me | Sí | Devolver el perfil actual |
| POST | /logout | Sí | Revocar el token actual |
| GET | /job-applications | Sí | Listar postulaciones propias |
| POST | /job-applications | Sí | Crear postulación |
| GET | /job-applications/{id} | Sí | Consultar una postulación propia |
| PATCH | /job-applications/{id} | Sí | Actualizar algunos campos |
| DELETE | /job-applications/{id} | Sí | Eliminar postulación propia |

## Recorrido de una solicitud autenticada

1. El cliente envía JSON y un encabezado Authorization: Bearer.
2. El middleware auth:sanctum valida el token y coloca el usuario autenticado en la solicitud.
3. El Form Request valida el formato y los campos permitidos.
4. El controlador coordina la acción y llama a la Policy.
5. La Policy verifica que el registro pertenezca al usuario.
6. El modelo Eloquent consulta o modifica la base de datos.
7. El Resource define la estructura JSON de la respuesta.

El listado parte de la relación user->jobApplications(), por lo que la consulta ya queda limitada al dueño. Las rutas de detalle también aplican la Policy.

## Datos de una postulación

La tabla job_applications guarda:

- user_id: usuario dueño; la clave foránea elimina sus postulaciones si se elimina la cuenta.
- company y position: empresa y puesto.
- source_url: enlace original opcional, limitado a HTTP/HTTPS.
- status: applied, in_review, interview, offer, accepted, rejected o withdrawn.
- applied_at, deadline_at, interview_at y responded_at: fechas.
- interview_time: hora local de entrevista en formato HH:MM.
- notes: notas opcionales.

Las fechas se transfieren como YYYY-MM-DD. La hora se transfiere como HH:MM y la interfaz de calendario la interpreta en la zona horaria de Ecuador continental (UTC-05:00).

## Contrato de errores

Las validaciones responden con HTTP 422 y errores agrupados por campo. Una solicitud sin token devuelve HTTP 401; una solicitud autenticada que intenta acceder al registro de otro usuario devuelve HTTP 403.

## Seguridad y límites actuales

- La contraseña nunca se devuelve en el Resource del usuario y se guarda con hash de Laravel.
- Login y registro tienen limitación de solicitudes.
- Los tokens se revocan al cerrar sesión.
- La web guarda el token en localStorage en esta versión; para un despliegue público hay que revisar el almacenamiento y proteger toda la comunicación con HTTPS.
- La integración de calendario actual descarga un archivo .ics. OAuth y la sincronización directa todavía no están implementados.
