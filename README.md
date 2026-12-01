# Préstamos y Cobranzas

**Sistema web de gestión crediticia para empresas prestamistas de Perú**, publicado como contribución a la comunidad bajo licencia MIT.

Administra el ciclo completo del crédito —clientes, originación, aprobación, desembolso, cronogramas, pagos, morosidad, caja, cobradores y reportes— con cálculos financieros en centavos exactos y un entorno **DEMO** seguro para aprender, probar y adaptar.

![PHP](https://img.shields.io/badge/PHP-8.4-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel&logoColor=white)
![Livewire](https://img.shields.io/badge/Livewire-4-4E56A6)
![MariaDB](https://img.shields.io/badge/MariaDB-11.8-003545?logo=mariadb&logoColor=white)
![Tests](https://img.shields.io/badge/tests-194%20passing-brightgreen)
![License](https://img.shields.io/badge/license-MIT-blue)

> **Aviso:** es un sistema de referencia y uso interno. No procesa dinero real por defecto, no reemplaza asesoría legal/contable y no debe usarse con datos personales reales en desarrollo.

---

## ¿Por qué este proyecto?

La mayoría de sistemas de préstamos son cerrados, costosos o difíciles de auditar. Este proyecto nace como una **implementación abierta y documentada** de las operaciones típicas de una prestamista peruana:

- Cálculo financiero transparente (TEA, amortización francesa y capital constante).
- Trazabilidad de cada decisión y movimiento de dinero.
- Separación estricta de roles y permisos.
- Reglas de integridad: nada de editar saldos a mano ni alterar historial.
- Documentación funcional y técnica en español.

Puedes usarlo para aprender, como base para tu propia implementación o para proponer mejoras a la comunidad.

---

## ¿Qué puedes hacer con el sistema?

| Módulo | Capacidades principales |
|---|---|
| **Dashboard financiero** | Capital desembolsado, pendiente y vencido; recaudación; intereses cobrados; créditos activos y en mora; custodia pendiente; alertas de desembolsos sin caja. Filtro por fechas. |
| **Clientes** | Alta y edición de personas naturales/jurídicas, DNI/CE/Pasaporte/RUC, contacto, dirección, ocupación, estado; expediente documental privado; historial de préstamos y pagos. |
| **Productos crediticios** | Productos con código único; versiones con frecuencia diaria/semanal/mensual, amortización francesa o capital constante, TEA, montos y cuotas mínimas/máximas, calendario; publicación e historial de versiones. |
| **Simulador** | Selección de producto y versión publicada; monto, cuotas y fecha; cronograma completo con interés, capital, cuota y saldo; totales. No persiste datos. |
| **Solicitudes** | Registro, edición de borradores, presentación, evaluación (ingresos, egresos, obligaciones, capacidad de pago y recomendación), aprobación con monto/cuotas, rechazo y cancelación; trazabilidad de decisiones. |
| **Préstamos** | Formalización desde solicitud aprobada, cronograma versionado, recálculo por fecha real, desembolso DEMO con medio/referencia/evidencia y vínculo opcional a caja, eventos e historial. |
| **Pagos** | Pago programado, anticipo a capital y cancelación total; imputación automática a interés y capital; comprobante interno; idempotencia; reversión auditada con contramovimientos. |
| **Morosidad** | Cuotas vencidas por crédito, días de atraso, capital e interés exigible y clasificación (atraso inicial, mora temprana, intermedia y prolongada). |
| **Caja y tesorería** | Cajas, apertura/cierre de sesiones, saldo esperado, arqueo con diferencia justificada, movimientos y vista global de tesorería. |
| **Cobradores** | Asignación de cartera, panel del cobrador, cartera asignada, gestiones (visita, contacto, sin contacto, compromiso, otro) y promesas de pago. |
| **Rendiciones** | Custodia por cobrador, rendición de recibos, monto esperado/entregado/diferencia, aceptación con ingreso a caja y rechazo con reversión; prohibido autoaprobar. |
| **Reportes** | Exportación CSV de cartera y de caja/tesorería con BOM UTF-8, delimitador `;` y protección contra inyección de fórmulas. |
| **Usuarios y roles** | Alta/edición de usuarios, contraseñas, búsqueda y asignación de uno de los 6 roles; permisos validados en el servidor. |

**Roles disponibles:** `superadmin`, `gerente`, `analista`, `cajero`, `cobrador` y `auditor`.

La documentación completa de cada pantalla, campo, regla y flujo está en **[docs/GUIA_FUNCIONAL.md](docs/GUIA_FUNCIONAL.md)**.

---

## Stack tecnológico

- **Backend:** PHP 8.4, Laravel 12, Livewire 4, Fortify, Spatie Permission.
- **Frontend:** Blade, Tailwind CSS 4, Vite.
- **Base de datos:** MariaDB 11.8 / MySQL 8 (probado en MariaDB 11.8, puerto 3308). SQLite disponible para pruebas locales.
- **Calidad:** PHPUnit 11, Laravel Pint, 194 pruebas automatizadas.

---

## Requisitos

- PHP **8.4** con extensiones `bcmath`, `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `curl`, `xml`, `intl` y `zip`.
- Composer 2.x.
- Node.js 20+ y npm.
- MariaDB 11.8+ o MySQL 8+ (o SQLite para desarrollo).
- Git.

---

## Instalación rápida

```bash
git clone https://github.com/Redix123/prestamos-y-cobranzas-.git
cd prestamos-cobranzas

composer install
cp .env.example .env          # Windows PowerShell: Copy-Item .env.example .env
php artisan key:generate
```

Configura la base de datos en `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3308
DB_DATABASE=prestamos_cobranzas_dev
DB_USERNAME=prestamos_dev
DB_PASSWORD=
```

Crea una base **vacía** y ejecuta:

```bash
php artisan migrate
php artisan db:seed --class=RoleAndPermissionSeeder
php artisan app:make-superadmin
npm install
npm run build
php artisan serve
```

Abre `http://127.0.0.1:8000/login` e ingresa con el superadministrador que acabas de crear.

> **Importante:** nunca ejecutes `migrate:fresh`, `migrate:refresh` o `db:wipe` sobre una base con información real. El proyecto está pensado para bases nuevas o de desarrollo.

### Windows (entorno de referencia)

```powershell
C:\php84\php.exe artisan migrate
C:\php84\php.exe artisan app:make-superadmin
C:\php84\php.exe artisan serve --port=8001
```

---

## Pruebas

```bash
php artisan test
# o
composer test
```

- Usa una base **independiente** (`prestamos_cobranzas_test`) configurada en `phpunit.xml` / `.env.testing`.
- Cubre motor financiero, originación, pagos, reversiones, caja, rendiciones, reportes, permisos y cabeceras de seguridad.
- Estado actual: **194 pruebas, 444 aserciones**.

---

## Estructura del proyecto

```text
app/
  Http/Controllers/       Controladores (reportes, documentos, usuarios)
  Http/Middleware/        Cabeceras de seguridad
  Livewire/               Componentes de interfaz por módulo
  Models/                 Modelos Eloquent
  Services/               Reglas de negocio y motor financiero
  Services/Finance/       Cálculos, cronogramas y simulaciones
docs/                     Documentación funcional y técnica
resources/views/          Vistas Blade
routes/web.php            Rutas de la aplicación
tests/                    Pruebas unitarias y de integración
database/migrations/      Esquema de base de datos
database/seeders/         Roles, permisos y datos iniciales
```

---

## Documentación

| Documento | Contenido |
|---|---|
| [docs/GUIA_FUNCIONAL.md](docs/GUIA_FUNCIONAL.md) | **Todo lo que hace el sistema**, módulo por módulo, roles, flujos, permisos y limitaciones. |
| [docs/ALCANCE_FUNCIONAL.md](docs/ALCANCE_FUNCIONAL.md) | Alcance, objetivos y módulos. |
| [docs/REGLAS_NEGOCIO.md](docs/REGLAS_NEGOCIO.md) | Reglas de negocio implementadas y pendientes de validación. |
| [docs/MOTOR_FINANCIERO.md](docs/MOTOR_FINANCIERO.md) | Fórmulas, métodos de amortización, redondeo e invariantes. |
| [docs/FLUJO_CREDITICIO.md](docs/FLUJO_CREDITICIO.md) | Estados y flujo de solicitudes, aprobación y desembolso. |
| [docs/PAGOS_Y_MOROSIDAD.md](docs/PAGOS_Y_MOROSIDAD.md) | Imputación, saldos, reversiones y morosidad. |
| [docs/CAJA_TESORERIA.md](docs/CAJA_TESORERIA.md) | Cajas, sesiones, arqueo y tesorería. |
| [docs/GESTION_COBRADORES.md](docs/GESTION_COBRADORES.md) | Cartera, gestiones, custodia y rendiciones. |
| [docs/REPORTES_FINANCIEROS.md](docs/REPORTES_FINANCIEROS.md) | KPIs y exportaciones. |
| [docs/SEGURIDAD_Y_DESPLIEGUE.md](docs/SEGURIDAD_Y_DESPLIEGUE.md) | Hardening, 419, despliegue y checklist de producción. |
| [docs/ROADMAP.md](docs/ROADMAP.md) | Fases 0-11 completadas y trabajo futuro. |
| [CONTRIBUTING.md](CONTRIBUTING.md) | Cómo contribuir, estándares y checklist de PR. |
| [SECURITY.md](SECURITY.md) | Reporte responsable de vulnerabilidades. |
| [CHANGELOG.md](CHANGELOG.md) | Historial de versiones y fases. |

---

## Estado actual y limitaciones conocidas

**Completado:** fases 0 a 11 (autenticación y RBAC, clientes, productos versionados, motor financiero, originación y desembolsos DEMO, pagos y morosidad DEMO, caja y tesorería DEMO, cobradores y rendiciones DEMO, dashboard y reportes CSV, hardening y pruebas integrales, publicación y documentación comunitaria).

**Limitaciones actuales (documentadas, no ocultas):**

- Todo el dinero es **DEMO**; los pagos y desembolsos reales están deshabilitados en producción por defecto.
- Solo existen exportaciones CSV de **cartera** y **caja/tesorería**. Los reportes de recaudación, morosidad, desembolsos, cobradores y auditoría están definidos pero aún no tienen pantalla/exportación.
- La **gestión de pagos en campo** existe en servicios y permisos, pero todavía no tiene formulario web para el cobrador.
- Los pagos de oficina no ofrecen selector de sesión de caja; el vínculo automático a caja está disponible en desembolsos y rendiciones.
- No hay PWA, modo offline, GPS, notificaciones, multi-sucursal, contabilidad, facturación electrónica ni integración SUNAT.
- Las pruebas de concurrencia real (dos conexiones simultáneas) están documentadas como pendientes; sí existen bloqueos transaccionales y pruebas de integración.
- La pantalla **Configuración** es un placeholder.

El detalle de cada limitación y las ideas para contribuir están en la guía funcional y en el [ROADMAP](docs/ROADMAP.md).

---

## Contribuir

Este proyecto se publica para que la comunidad lo use, lo critique y lo mejore. Toda contribución es bienvenida:

1. Lee [CONTRIBUTING.md](CONTRIBUTING.md).
2. Respeta el [Código de Conducta](CODE_OF_CONDUCT.md).
3. Para vulnerabilidades, sigue [SECURITY.md](SECURITY.md) (no abras un issue público).
4. Abre un issue describiendo el problema o la mejora antes de cambios grandes.
5. Envía un pull request pequeño, con pruebas y documentación.

Ideas de contribución: reportes faltantes, pagos en campo, PWA, pruebas de concurrencia, Docker, i18n, gráficos del dashboard y validación legal de tasas/mora.

---

## Licencia

Distribuido bajo licencia **MIT**. Consulta [LICENSE](LICENSE).

Puedes usar, modificar y distribuir el código libremente, manteniendo el aviso de copyright. El software se entrega **sin garantías**.

---

## Aviso legal y de datos

- Este sistema **no constituye asesoría financiera, legal ni contable**.
- Antes de usarlo con clientes reales, valida tasas (TEA), cronogramas, interés moratorio, contratos y tratamientos de datos con profesionales competentes y la normativa peruana aplicable (SBS/BCRP y protección de datos personales).
- No almacenes datos personales reales en entornos de desarrollo o pruebas.
- No publiques credenciales, archivos `.env` ni bases de datos con información de clientes.
