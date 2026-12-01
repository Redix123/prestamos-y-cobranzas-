# Seguridad, Auditoría Integral y Despliegue — Préstamos y Cobranzas

## 1. Resumen de Auditoría y Hardening (Fase 10)
Durante la Fase 10 se realizó una auditoría integral de extremo a extremo sobre los módulos de las Fases 1 a 9:

### A. Autorización en Servidor (Livewire y Controladores)
- Todas las acciones mutadoras de componentes Livewire (`CustomerForm`, `CustomerShow`, `CreditProductForm`, `CreditProductShow`, `CreditProductVersionForm`, `LoanApplicationForm`, `LoanApplicationShow`, `LoanShow`, `LoanPaymentForm`, `LoanPaymentShow`, `CashBoxList`, `CashSessionShow`, `CollectionAssignmentList`, `CollectorSettlementReview`, `CollectorActions`, `CollectorSettlements`) validan permisos explícitamente en el servidor mediante `abort_unless(Auth::user()?->can(...), 403)`.
- Prevención de IDOR verificando pertenencia jerárquica (`$version->credit_product_id === $this->product->id`, `$disb->loan_id === $this->loan->id`, `$doc->customer_id === $this->customer->id`).

### B. Integridad Financiera y Correcciones Críticas
- **Custodia y Rendiciones (`CollectorCashService` / `CollectorSettlementService`):**
  - Corregida la doble resta del monto rendido tras aceptar una rendición.
  - El egreso de custodia registra exactamente el `delivered_amount` entregado, manteniendo en custodia cualquier saldo pendiente (`expected - delivered`).
  - Bloqueo contra la inclusión de un mismo recibo de cobrador en múltiples rendiciones activas/aceptadas (`CollectorSettlementItem`).
- **Cierre Automático y Reapertura por Reversión (`LoanPaymentService` / `PaymentReversalService`):**
  - Cuando el saldo total pendiente de un préstamo llega a `0.00`, su estado contractual pasa automáticamente a `closed`.
  - Si un pago es revertido, se valida que no pertenezca a una sesión de caja cerrada ni a una rendición de cobrador ya presentada/aceptada, se genera el contramovimiento en caja/custodia y, si el préstamo estaba `closed`, se restablece a `active`.
- **Arqueo de Caja (`CashSessionService` / `CashSessionShow`):**
  - Se exige motivo/observación obligatoria tanto en Livewire como en la capa de servicio cuando existe diferencia entre el efectivo esperado y el contado.
- **Exportación CSV Segura (`ReportController`):**
  - Sanitización contra inyección de fórmulas en Excel/CSV (`=`, `+`, `-`, `@`, `\t`, `\r` prefijados con `'`).
  - Cálculo real del capital pendiente por préstamo mediante `LoanBalanceService::capitalPending()`.

### C. Cabeceras HTTP de Seguridad (`SecurityHeadersMiddleware`)
- `X-Frame-Options: SAMEORIGIN`
- `X-Content-Type-Options: nosniff`
- `Referrer-Policy: strict-origin-when-cross-origin`
- `Permissions-Policy: geolocation=(), microphone=(), camera=()`

### D. Salvaguardas de Producción (Modo DEMO)
- Tanto `LoanDisbursementService::confirm()` como `LoanPaymentService::pay()` bloquean operaciones financieras en `APP_ENV=production` salvo habilitación explícita tras validación legal y de tesorería.
- La interfaz de confirmación de desembolso ya no envía la habilitación explícita, por lo que respeta el bloqueo.

### E. Dependencias
- `composer audit` sin avisos al cierre de la Fase 11 (Symfony 7.4.24/7.4.25, Serializer 8.1.13 y `web-auth/webauthn-lib` 5.3.17).
- Revisa periódicamente con `composer audit` y mantén las dependencias actualizadas.

---

## 2. Guía de Despliegue y Puesta en Producción

### Requisitos del Servidor
- PHP 8.4+ con extensiones: `bcmath`, `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `curl`, `xml`, `intl`, `zip`.
- MariaDB 11.8+ (charset `utf8mb4`, collation `utf8mb4_unicode_ci`).
- Node.js 20+ y npm para compilación de activos (`npm run build`).
- Servidor web (Nginx o Apache) apuntando a `public/`.

### Pasos de Despliegue
1. Configurar variables de entorno en `.env` a partir de `.env.example`:
   - `APP_ENV=production`
   - `APP_DEBUG=false`
   - `APP_TIMEZONE=America/Lima`
   - `APP_LOCALE=es`
   - Configurar `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` con credenciales exclusivas de mínimo privilegio.
2. Instalar dependencias de producción:
   ```bash
   C:\php84\php.exe C:\ProgramData\ComposerSetup\bin\composer.phar install --no-dev --optimize-autoloader
   npm ci && npm run build
   ```
3. Generar clave de aplicación (solo en primera instalación):
   ```bash
   C:\php84\php.exe artisan key:generate
   ```
4. Ejecutar migraciones no destructivas y seeder idempotente de roles/permisos:
   ```bash
   C:\php84\php.exe artisan migrate --force
   C:\php84\php.exe artisan db:seed --class=RoleAndPermissionSeeder --force
   ```
5. Crear el superadministrador inicial de forma interactiva:
   ```bash
   C:\php84\php.exe artisan app:make-superadmin
   ```
6. Optimizar cachés de configuración, rutas y vistas:
   ```bash
   C:\php84\php.exe artisan optimize
   ```

### Checklist Pre-Producción (Validación Legal y Operativa)
- [ ] Validar legalmente tasas efectivas anuales (TEA) y límites del BCRP/SBS aplicables.
- [ ] Definir política contractual de feriados e interés moratorio antes de habilitar cobro de mora.
- [ ] Aprobar plantillas contractuales definitivas antes de retirar la leyenda DEMO.
- [ ] Configurar respaldos automatizados diarios de MariaDB y del almacenamiento privado (`storage/app/private`).

---

## 3. Solución de problemas

### Error 419 «Page Expired» al guardar un formulario
El error 419 indica que el token CSRF de la página no coincide con la sesión del servidor. No es un fallo de la operación ni de la base de datos: la página quedó desactualizada respecto de la sesión.

Causas habituales:
- La página estuvo abierta más de `SESSION_LIFETIME` minutos (120 por defecto).
- Se cambió `APP_KEY`, `APP_NAME`, `SESSION_COOKIE` o se limpiaron las sesiones de la base de datos.
- Se alternó entre `localhost` y `127.0.0.1` (las cookies no se comparten entre ambos hosts).
- Se reinició el navegador o se borraron cookies con el formulario abierto.

Solución:
1. Recargar la página con `Ctrl + F5` y volver a enviar el formulario.
2. Si persiste, borrar las cookies del sitio (o usar una ventana de incógnito).
3. Iniciar sesión nuevamente.
4. En el servidor, si se modificó configuración: `C:\php84\php.exe artisan optimize:clear`.

La aplicación cuenta con `resources/views/errors/419.blade.php`, que muestra un mensaje en español con accesos directos para recargar o volver al inicio de sesión.
