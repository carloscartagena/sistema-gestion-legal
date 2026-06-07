# Sistema de Gestión Legal

![Laravel](https://img.shields.io/badge/Laravel-10.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![Vue.js](https://img.shields.io/badge/Vue.js-3.x-4FC08D?style=for-the-badge&logo=vue.js&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white)
![TailwindCSS](https://img.shields.io/badge/TailwindCSS-3.x-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white)

## Descripción

**Sistema de Gestión Legal** es una plataforma LegalTech profesional diseñada para despachos de abogados y profesionales del derecho en Bolivia. Permite la gestión integral de casos legales, clientes, audiencias y documentos con una interfaz moderna e intuitiva.

Desarrollado con **Laravel 10** en el backend y **Vue.js 3** en el frontend, este sistema ofrece una experiencia fluida con autenticación segura mediante **Laravel Sanctum**, gestión de estado con **Pinia**, y una interfaz responsiva con **TailwindCSS**.

---

## Características Principales

### Gestión de Casos Legales
- CRUD completo de casos con número de caso auto-generado
- Clasificación por tipo: Civil, Penal, Laboral, Familiar, Comercial, Administrativo, Constitucional
- Estados de seguimiento: Abierto, En Progreso, Pendiente, Cerrado, Archivado
- Prioridades: Baja, Media, Alta, Urgente
- Asignación de abogado y cliente por caso
- Registro de juzgado y juez asignado

### Gestión de Clientes
- Registro de personas naturales y jurídicas
- Múltiples tipos de documento (CI, NIT, Pasaporte)
- Búsqueda avanzada por nombre, documento o empresa
- Protección contra eliminación con casos activos
- Vista de tarjetas con avatares e iniciales

### Gestión de Audiencias
- Programación con fecha, hora y ubicación
- Vista de calendario mensual interactiva
- Estados: Programada, Completada, Pospuesta, Cancelada
- Audiencias del día y próximas

### Dashboard Ejecutivo
- Tarjetas de estadísticas en tiempo real
- Casos recientes con estado y prioridad
- Distribución de casos por tipo
- Audiencias próximas

### Autenticación y Seguridad
- Autenticación basada en tokens (Laravel Sanctum)
- Roles de usuario: Administrador, Abogado, Asistente
- Rutas protegidas con guards de navegación
- Sesión persistente con localStorage

---

## Arquitectura del Sistema

```
sistema-gestion-legal/
├── app/
│   ├── Http/
│   │   ├── Controllers/       # Controladores REST API
│   │   └── Requests/          # Form Requests con validación
│   └── Models/                # Modelos Eloquent
├── database/
│   ├── migrations/            # Migraciones de BD
│   └── seeders/               # Datos de demostración
├── resources/
│   └── js/
│       ├── layouts/           # Layout principal (AppLayout)
│       ├── pages/             # Páginas Vue.js
│       │   ├── cases/         # CRUD de casos
│       │   ├── clients/       # CRUD de clientes
│       │   └── hearings/      # Audiencias + calendario
│       ├── router/            # Vue Router con guards
│       └── store/             # Pinia stores
├── routes/
│   └── api.php               # Rutas API REST
├── composer.json              # Dependencias PHP
└── package.json               # Dependencias Node.js
```

---

## Instalación

### Requisitos Previos
- PHP >= 8.2
- Composer
- Node.js >= 18
- MySQL >= 8.0
- NPM o Yarn

### Pasos de Instalación

```bash
# 1. Clonar el repositorio
git clone https://github.com/carloscartagena/sistema-gestion-legal.git
cd sistema-gestion-legal

# 2. Instalar dependencias PHP
composer install

# 3. Configurar variables de entorno
cp .env.example .env
php artisan key:generate

# 4. Configurar la base de datos en .env
# DB_DATABASE=gestion_legal
# DB_USERNAME=root
# DB_PASSWORD=

# 5. Ejecutar migraciones y seeders
php artisan migrate --seed

# 6. Instalar dependencias Node.js
npm install

# 7. Compilar assets para desarrollo
npm run dev

# 8. Iniciar el servidor
php artisan serve
```

La aplicación estará disponible en `http://localhost:8000`

---

## API Endpoints

### Autenticación

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| POST | `/api/auth/login` | Iniciar sesión |
| POST | `/api/auth/register` | Registrar usuario |
| POST | `/api/auth/logout` | Cerrar sesión |
| GET | `/api/auth/me` | Obtener usuario actual |

### Casos Legales

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET | `/api/cases` | Listar casos (paginado, filtros) |
| POST | `/api/cases` | Crear nuevo caso |
| GET | `/api/cases/{id}` | Obtener detalle del caso |
| PUT | `/api/cases/{id}` | Actualizar caso |
| DELETE | `/api/cases/{id}` | Eliminar caso |
| GET | `/api/dashboard/statistics` | Estadísticas del dashboard |

### Clientes

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET | `/api/clients` | Listar clientes |
| POST | `/api/clients` | Crear nuevo cliente |
| GET | `/api/clients/{id}` | Obtener detalle del cliente |
| PUT | `/api/clients/{id}` | Actualizar cliente |
| DELETE | `/api/clients/{id}` | Eliminar cliente |

### Audiencias

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET | `/api/hearings` | Listar audiencias |
| POST | `/api/hearings` | Crear nueva audiencia |
| GET | `/api/hearings/{id}` | Obtener detalle |
| PUT | `/api/hearings/{id}` | Actualizar audiencia |
| DELETE | `/api/hearings/{id}` | Eliminar audiencia |
| GET | `/api/hearings/upcoming` | Audiencias próximas |
| GET | `/api/hearings/today` | Audiencias de hoy |

---

## Credenciales de Demostración

| Rol | Email | Contraseña |
|-----|-------|------------|
| Administrador | admin@gestionlegal.com | password123 |
| Abogado | abogado@gestionlegal.com | password123 |
| Asistente | asistente@gestionlegal.com | password123 |

---

## Stack Tecnológico

### Backend
- **Laravel 10** - Framework PHP
- **Laravel Sanctum** - Autenticación API
- **Eloquent ORM** - Mapeo objeto-relacional
- **MySQL 8** - Base de datos relacional

### Frontend
- **Vue.js 3** - Framework JavaScript (Composition API)
- **Pinia** - Gestión de estado
- **Vue Router 4** - Enrutamiento SPA
- **TailwindCSS 3** - Framework de estilos
- **Axios** - Cliente HTTP
- **Vite** - Build tool

---

## Autor

**Carlos Cartagena Álvarez**

- Abogado — Universidad Mayor de San Andrés (UMSA)
- Ingeniero — Universitat Autònoma de Barcelona (UAB)

---

## Licencia

Este proyecto está bajo la Licencia MIT. Consulte el archivo [LICENSE](LICENSE) para más detalles.

---

*Desarrollado con dedicación para la comunidad legal boliviana.*
