<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## Instalacion y ejecucion local (Prestamos y Cobranzas)

### Requisitos
- PHP 8.2+
- Composer 2.x
- Node.js 20+ y npm
- MariaDB 10.4+ (servicio XAMPP)

### Instalacion
1. Clonar el repositorio.
2. Ejecutar `composer install`.
3. Copiar `.env.example` a `.env` y ajustar variables.
4. Ejecutar `php artisan key:generate`.
5. Configurar base de datos en `.env` (DB_CONNECTION, DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD).
6. Ejecutar `npm install` y `npm run build` (o `npm run dev` en desarrollo).

### Ejecucion
- Servidor de desarrollo: `php artisan serve`
- Cola de trabajos: `php artisan queue:work`
- Vite (assets): `npm run dev`

### Notas
- No ejecutar migraciones sobre bases existentes sin autorizacion.
- MariaDB del entorno XAMPP escucha en el puerto 3306 (verificar servicio activo).

## Préstamos y Cobranzas

Sistema web de préstamos y cobranzas para una empresa prestamista peruana. Modalidades de pago: diario, semanal y mensual.

### Stack tecnológico
- **Confirmado:** PHP 8.4.26 (C:\php84\php.exe), Laravel 12.72.0, Composer 2.10.2, Node.js 24.14.1, npm 11.11.0, Git.
- **Planificado:** Livewire, Tailwind CSS, PWA (fase posterior), MariaDB 11.8.9 (independiente, puerto 3308).

### Estado actual del desarrollo
- Fases 0–10 completadas: Autenticación y RBAC, Clientes y Expedientes, Productos Crediticios Versionados, Motor Financiero y Simulador, Originación y Desembolsos DEMO, Pagos y Morosidad DEMO, Caja y Tesorería DEMO, Cobradores y Rendiciones DEMO, Dashboard y Reportes CSV, y Hardening de Seguridad y Pruebas Integrales (192 pruebas automatizadas aprobadas).

### Estructura de documentación
- `docs/ALCANCE_FUNCIONAL.md` — alcance y módulos.
- `docs/REGLAS_NEGOCIO.md` — reglas funcionales propuestas e implementadas.
- `docs/ROADMAP.md` — fases de desarrollo (Fases 0–10 completadas).
- `docs/MOTOR_FINANCIERO.md` — fórmulas e invariantes del motor.
- `docs/FLUJO_CREDITICIO.md` — flujo de solicitudes, aprobación y desembolso.
- `docs/PAGOS_Y_MOROSIDAD.md` — imputación, reversiones y tramos de mora.
- `docs/CAJA_TESORERIA.md` — sesiones de caja, arqueo y tesorería.
- `docs/GESTION_COBRADORES.md` — cartera asignada, custodia y rendiciones.
- `docs/REPORTES_FINANCIEROS.md` — KPIs y exportación CSV.
- `docs/SEGURIDAD_Y_DESPLIEGUE.md` — hardening de seguridad y guía de puesta en producción.
- `AGENTS.md` — instrucciones para agentes de IA.

### Advertencia
Los datos financieros son sensibles. No usar datos reales en desarrollo ni pruebas. No publicar credenciales.

## Dashboard y reportes
Rutas: /dashboard, /reports. Exportación CSV.

## Cobradores y recuperación:
Rutas: /collector, /collection-assignments. Panel móvil.

## Caja y tesorería:
Rutas: /cash-boxes, /treasury. Entorno DEMO.

## Pagos y morosidad:
Rutas: /loan-payments, /delinquency. Comprobante interno DEMO.

## Simulador de préstamos:
Ruta: /loan-simulator (requiere permiso loan_simulations.view).
Pruebas financieras: `C:\php84\php.exe artisan test`

## Servidor local (usar --no-reload en este entorno)
```
C:\php84\php.exe artisan serve --port=8080 --no-reload
```

## Ejecución de la Fase 1

### PHP 8.4 (obligatorio para este proyecto)
El sistema tiene PHP 8.2 (XAMPP), 8.3 y 8.4. Usar siempre PHP 8.4:
```
C:\php84\php.exe -v
```
Composer:
```
C:\php84\php.exe C:\ProgramData\ComposerSetup\bin\composer.phar install
```
Artisan:
```
C:\php84\php.exe artisan serve
```
Pruebas:
```
C:\php84\php.exe artisan test
```
No usar `php` a secas (resolvería a PHP 8.2 de XAMPP).

### Instalar dependencias
```
C:\php84\php.exe C:\ProgramData\ComposerSetup\bin\composer.phar install
npm install
```

### Compilar frontend
```
npm run build
```

### Migrar base de datos (desarrollo)
```
php artisan migrate
php artisan db:seed --class=RoleAndPermissionSeeder
```

### Crear superadministrador
```
php artisan app:make-superadmin
```
(Solicita nombre, correo y contraseña de forma interactiva.)

### Iniciar sesión
- URL local: http://localhost:8000/login (con `php artisan serve`)
- Redirige al dashboard tras autenticarse.

### Ejecutar pruebas
```
php artisan test
```

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
