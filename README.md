# 🎓 Clon de LinkedIn - Proyecto Final

## 📋 Descripción del Proyecto

Este proyecto es una aplicación web desarrollada como clon funcional de LinkedIn, implementada utilizando el framework **Laravel 12** y containerizada completamente con **Docker**. La aplicación incluye las funcionalidades principales de una red social profesional.

---

## 🛠️ Tecnologías Utilizadas

| Tecnología | Versión | Propósito |
|------------|---------|-----------|
| **PHP** | 8.2 | Lenguaje principal del backend |
| **Laravel** | 12.x | Framework PHP MVC |
| **PostgreSQL** | 16 | Base de datos relacional principal |
| **MongoDB** | 7 | Almacenamiento de medios (avatares) |
| **Nginx** | Stable | Servidor web |
| **Docker** | - | Containerización |
| **Twilio SDK** | 8.8 | Verificación de teléfono |
| **Laravel MongoDB** | 5.5 | ODM para MongoDB |

---

## 📦 Características Implementadas

### 🔐 Autenticación y Registro
- **Login** con email y contraseña
- **Registro multi-pasos**:
  - Paso 1: Email
  - Paso 2: Nombre y contraseña
  - Paso 3: Información como estudiante
  - Paso 4: Información profesional
  - Confirmación con código de verificación
- **Verificación de teléfono** mediante Twilio (SMS)
- Cierre de sesión seguro

### 👤 Gestión de Perfil
- **Perfil público** completo
- **Foto de perfil** (almacenada en MongoDB)
- **Foto de portada**
- **Acerca de** (descripción personal)
- **Información de contacto** (email, teléfono, dirección)
- **Idiomas** del perfil
- **Experiencia laboral** (agregar/eliminar)
- **Educación** (agregar/eliminar)
- **Habilidades/Skills** (agregar/eliminar)

### 📝 Publicaciones (Posts)
- **Crear publicaciones** con texto
- **Comentarios** en publicaciones (con soporte para respuestas anidadas)
- **Reacciones** a publicaciones (like, me gusta, etc.)
- **Eliminar** publicaciones y comentarios

### 🌐 Red de Contactos
- **Mi Red**: Vista principal de conexiones
- **Buscar usuarios** en la plataforma
- **Enviar invitaciones** de conexión
- **Aceptar/Ignorar** invitaciones recibidas
- **Retirar** invitaciones enviadas
- **Gestionar invitaciones** (recibidas/enviadas)
- **Lista de conexiones**

### 📬 Otras Funcionalidades
- **Mensajería (Inbox)**
- **Notificaciones**
- **Grupos**
- **Newsletters** (artículos/publicaciones extendidas)
- **Elementos guardados**
- **Configuración de cuenta**

### 👑 Panel de Administración
- **Gestión de usuarios** desde el panel admin
- **Edición** de usuarios
- **Cambio de estado** (activo/inactivo)
- **Eliminación** de usuarios

---

## 📁 Estructura del Proyecto

```
linkedin-web/
├── app/
│   ├── Console/
│   ├── Exceptions/
│   ├── Http/
│   │   ├── Controllers/     # Controladores de la aplicación
│   │   │   ├── AdminUserController.php
│   │   │   ├── AutentificacionControler.php
│   │   │   ├── ConnectionController.php
│   │   │   ├── EducationController.php
│   │   │   ├── ExperienceController.php
│   │   │   ├── InvitationController.php
│   │   │   ├── MiRedController.php
│   │   │   ├── NewsletterController.php
│   │   │   ├── PostController.php
│   │   │   ├── ProfileAvatarController.php
│   │   │   ├── ProfileController.php
│   │   │   ├── RegisterStepsController.php
│   │   │   ├── SkillController.php
│   │   │   └── UsuarioController.php
│   │   └── Middleware/
│   ├── Models/              # Modelos Eloquent
│   │   ├── User.php
│   │   ├── Profile.php
│   │   ├── Post.php
│   │   ├── Comment.php
│   │   ├── PostReaction.php
│   │   ├── Invitation.php
│   │   ├── Connection.php
│   │   ├── Newsletter.php
│   │   ├── Education.php
│   │   ├── Experience.php
│   │   ├── Skill.php
│   │   └── Mongo/           # Modelos MongoDB
│   ├── Providers/
│   └── Services/
│       └── MongoAvatarService.php
├── database/
│   ├── migrations/          # Migraciones de base de datos
│   └── seeders/             # Seeders (datos iniciales)
├── resources/
│   └── views/               # Vistas Blade
├── routes/
│   └── web.php              # Rutas de la aplicación
├── public/
│   ├── css/                 # Archivos CSS
│   └── img/                 # Imágenes públicas
├── storage/
│   ├── app/public/          # Almacenamiento público
├── docker/
│   ├── nginx/
│   │   └── default.conf     # Configuración Nginx
├── config/                  # Configuraciones de Laravel
├── docker-compose.prod.yml  # Docker Compose producción
├── Dockerfile.prod          # Dockerfile producción
└── docker-compose.yml       # Docker Compose desarrollo
```

---

## 🚀 Instalación y Ejecución

### Prerequisites
- Docker y Docker Compose instalados
- Puerto 8080 disponible

### Pasos de Instalación

```bash
# 1. Clonar el repositorio (si aplica)
git clone <url-del-repositorio>
cd linkedin-web

# 2. Levantar los contenedores
docker compose -f docker-compose.prod.yml up -d --build

# 3. Generar clave de aplicación
docker exec -it laravel_app php artisan key:generate

# 4. Ejecutar migraciones y seeders
docker exec -it laravel_app php artisan migrate --seed

# 5. Crear enlace simbólico para almacenamiento
docker exec -it laravel_app php artisan storage:link
```

### 📍 Acceso a la Aplicación

Una vez ejecutados los pasos anteriores, accede a:

```
http://localhost:8080
```

---

## 👤 Cuentas de Prueba

### Administrador
| Campo | Valor |
|-------|-------|
| **Email** | admin@linkedin.test |
| **Contraseña** | password |

---

## 🗃️ Base de Datos

### PostgreSQL (Datos Principales)
- **Host**: postgres
- **Puerto**: 5432
- **Database**: linkedin
- **Usuario**: admin
- **Contraseña**: 123

### MongoDB (Medios)
- **Host**: mongodb
- **Puerto**: 27017
- **Database**: linkedin_media
- **Usuario**: root
- **Contraseña**: secret

---

## 📡 Endpoints Principales

### Rutas Públicas
| Método | Ruta | Descripción |
|--------|------|-------------|
| GET | `/` | Pantalla de inicio |
| GET | `/login` | Formulario de login |
| POST | `/login` | Procesar login |
| GET | `/register` | Registro paso 1 |
| GET | `/index` | Pantalla de inicio |

### Rutas Protegidas (requieren autenticación)
| Método | Ruta | Descripción |
|--------|------|-------------|
| GET | `/home` | Feed principal |
| GET | `/perfil` | Ver perfil propio |
| PUT | `/profile/about` | Actualizar descripción |
| POST | `/profile/avatar` | Subir avatar |
| POST | `/profile/experience` | Agregar experiencia |
| POST | `/profile/education` | Agregar educación |
| POST | `/profile/skills` | Agregar habilidad |
| GET | `/mired` | Mi red |
| POST | `/invitar/{id}` | Enviar invitación |
| POST | `/aceptar/{id}` | Aceptar invitación |
| GET | `/posts` | Ver publicaciones |
| POST | `/posts` | Crear publicación |
| POST | `/posts/{id}/comments` | Comentar publicación |
| POST | `/posts/{id}/react` | Reaccionar a publicación |
| GET | `/newsletters` | Ver newsletters |
| GET | `/admin` | Panel de administración |

---

## 🔧 Configuración de Producción

### Docker Compose (docker-compose.prod.yml)
- **laravel_app**: Contenedor PHP-FPM
- **nginx**: Servidor web
- **postgres**: Base de datos relacional
- **mongodb**: Base de datos para medios

### Dockerfile (Dockerfile.prod)
- PHP 8.2-FPM
- Extensiones: PDO, PostgreSQL, MongoDB, GD, mbstring, etc.
- Composer instalado
- Permisos configurados para www-data

### Nginx Configuration
- Servido desde `/var/www/html/public`
- Configuración especial para `/storage/`
- Archivos estáticos con cache de 30 días

---

## 📊 Migraciones Incluidas

| Archivo | Descripción |
|---------|-------------|
| `2025_10_04_045124_crear_tabla_usuarios.php` | Tabla de usuarios |
| `2025_10_12_082604_add_role_and_status_to_users_table.php` | Roles y estados |
| `2025_10_16_022400_add_phone_and_verification_to_users.php` | Teléfono y verificación |
| `2025_10_20_044343_create_profiles_table.php` | Perfiles |
| `2025_10_20_044344_create_experiences_table.php` | Experiencias laborales |
| `2025_10_20_044344_create_posts_table.php` | Publicaciones |
| `2025_10_20_044345_create_post_media_table.php` | Media de posts |
| `2025_11_10_013929_create_newsletters_table.php` | Newsletters |
| `2025_11_19_022507_create_connections_table.php` | Conexiones |
| `2025_11_19_031902_create_invitations_table.php` | Invitaciones |
| `2026_01_15_000724_create_comments_table.php` | Comentarios |
| `2026_01_15_003051_create_post_reactions_table.php` | Reacciones |
| `2026_01_16_010132_add_avatar_path_to_users.php` | Avatar de usuario |
| `2026_01_16_070133_create_skills_table.php` | Habilidades |
| `2026_01_16_073033_create_educations_table.php` | Educación |

---

## 🧪 Seeders Incluidos

| Seeder | Descripción |
|--------|-------------|
| `AdminUserSeeder.php` | Crea el usuario administrador por defecto |

---

## 🔒 Seguridad Implementada

- **Autenticación** mediante Laravel Sanctum
- **Contraseñas hasheadas** con bcrypt
- **Verificación de teléfono** con Twilio
- **Middleware de autenticación** para rutas protegidas
- **Protección CSRF** en formularios
- **Validación** de datos en controladores

---

## 📱 Verificación de Teléfono

La aplicación utiliza **Twilio** para la verificación de teléfono:
- Envío de códigos SMS
- Verificación de código de 6 dígitos
- Opción de reenvío
- Opción de omitir verificación

**Credenciales de Twilio** (configurar en `.env`):
```
TWILIO_ACCOUNT_SID=your_account_sid
TWILIO_AUTH_TOKEN=your_auth_token
TWILIO_PHONE_NUMBER=your_twilio_number
```

---

## 🎨 Estilos y Frontend

La aplicación utiliza **Blade Templates** con CSS personalizado:
- Estilos específicos para cada sección
- Font Awesome para iconos
- Diseño responsive
- Interfaz intuitiva

---

## 📄 Licencia

Este proyecto es desarrollado con fines educativos como parte de un trabajo académico.

---

## 👨‍💻 Autor

Proyecto desarrollado como trabajo final de la materia.

---

## 📞 Soporte

Para dudas o problemas con la ejecución, revisar:
1. Los logs de Docker: `docker logs laravel_app`
2. Verificar que los contenedores estén corriendo: `docker ps`
3. Asegurar que los puertos 8080, 5432 y 27017 estén disponibles

---

## ✅ Checklist de Entrega

- [x] Rama `main` limpia y funcional
- [x] Docker de entrega probado desde cero
- [x] Base de datos + seeders funcionando
- [x] Imágenes cargando desde `/storage`
- [x] Sin `.env` real ni secretos
- [x] README claro con instrucciones
- [x] Push realizado antes del vencimiento

---

**🎉 ¡Misión cumplida!**

