# Grupo Almerco - Sistema de Gestión

Aplicación web desarrollada con **Laravel** para la gestión de usuarios, ubicaciones geográficas y comunicaciones por correo electrónico.

## Descripción del Proyecto

Este proyecto es una aplicación Laravel moderna que gestiona:
- **Usuarios** con roles y administración
- **Ubicaciones geográficas** (países, estados y ciudades)
- **Sistema de correos electrónicos** con envío asíncrono mediante jobs
- **Panel de administración** con vistas en Blade
- **Integración con DataTables** para visualización de datos

## Requisitos Previos

- PHP 8.1 o superior
- Composer
- Node.js y npm (para assets frontend)
- Servidor de base de datos (MySQL, PostgreSQL, SQLite, etc.)
- Laravel 11.x

## Instalación

### 1. Clonar el repositorio
```bash
git clone <repository-url>
cd grupo-almerco
```

### 2. Instalar dependencias
```bash
composer install
npm install
```

### 3. Configurar el archivo .env
```bash
cp .env.example .env
php artisan key:generate
```

Configura las variables de base de datos y correo en `.env`:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=grupo_almerco
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Ejecutar migraciones y seeders
```bash
php artisan migrate
php artisan db:seed
```

### 5. Compilar assets
```bash
npm run dev
```

Para producción:
```bash
npm run build
```

### 6. Iniciar el servidor
```bash
php artisan serve
```

La aplicación estará disponible en `http://localhost:8000`

## Estructura del Proyecto

```
├── app/
│   ├── Models/              # Modelos Eloquent (User, Country, State, City, Email)
│   ├── Http/Controllers/    # Controladores
│   ├── Jobs/                # Trabajos en cola (SendEmailJob)
│   ├── Mail/                # Clases de correo (GenericEmail)
│   └── Providers/           # Proveedores de servicios
├── database/
│   ├── migrations/          # Migraciones de BD
│   ├── seeders/             # Sembradores de datos
│   └── factories/           # Factories para testing
├── resources/
│   ├── views/               # Vistas Blade
│   ├── css/                 # Estilos CSS
│   └── js/                  # JavaScript
├── routes/
│   ├── web.php              # Rutas web
│   └── console.php          # Comandos de consola
└── config/                  # Archivos de configuración
```

## Modelos Principales

### User
- Sistema de autenticación
- Relación con ubicaciones

### Country, State, City
- Jerarquía geográfica completa
- Gestión de ubicaciones

### Email
- Registro de correos electrónicos enviados
- Auditoría de comunicaciones

## Features

- ✅ Autenticación de usuarios
- ✅ Sistema de roles y permisos
- ✅ Gestión de ubicaciones geográficas
- ✅ Envío de correos asíncrono con jobs
- ✅ DataTables integrados
- ✅ Panel de administración
- ✅ Migraciones automáticas
- ✅ Seeders para datos iniciales

## Jobs y Colas

### SendEmailJob
Trabaja en cola para enviar correos de forma asíncrona:

```php
SendEmailJob::dispatch($email, $user);
```

## Testing

Ejecutar tests unitarios:
```bash
php artisan test
```

Ejecutar con cobertura:
```bash
php artisan test --coverage
```

## Configuración de Correos

Edita `.env` con tu servicio de correo:
```
MAIL_DRIVER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
```

## Artisan Commands

Comandos disponibles:
```bash
php artisan migrate          # Ejecutar migraciones
php artisan db:seed         # Sembrar datos
php artisan queue:work      # Procesar trabajos en cola
php artisan tinker          # Consola interactiva
```

## Desarrollo

### Cambiar el frontend en desarrollo
```bash
npm run watch
```

### Limpieza de caché
```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
```

## Contribuciones

Las contribuciones son bienvenidas. Por favor:
1. Fork el proyecto
2. Crea una rama para tu feature (`git checkout -b feature/AmazingFeature`)
3. Realiza tus cambios
4. Commit (`git commit -m 'Add some AmazingFeature'`)
5. Push (`git push origin feature/AmazingFeature`)
6. Abre un Pull Request

## Licencia

Este proyecto está bajo la licencia MIT. Ver el archivo [LICENSE](LICENSE) para más detalles.

## Soporte

Para reportar bugs o solicitar features, abre un issue en el repositorio.

## Contacto

Para más información sobre el proyecto, contacta al equipo de desarrollo.
