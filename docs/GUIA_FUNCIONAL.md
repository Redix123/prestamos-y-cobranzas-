# Guía funcional completa — Préstamos y Cobranzas

> **Qué es este documento:** el catálogo real de todo lo que el sistema puede hacer al cierre de la Fase 10. Está escrito para usuarios, administradores, auditores y desarrolladores que quieran entender o extender el proyecto.
>
> **Convenciones:**
> - ✅ Disponible y probado.
> - 👁 Solo lectura.
> - ⚙ Disponible parcialmente (con una limitación indicada).
> - ⏳ Definido o planificado, todavía **no** disponible en la interfaz.
> - **DEMO:** toda operación monetaria se registra como demostración; no mueve dinero real.

---

## 1. Qué es y qué no es

**Es** un sistema web monolítico modular para una empresa prestamista peruana. Cubre el ciclo completo:

```text
Cliente → Solicitud → Evaluación → Aprobación → Formalización → Desembolso
        → Cronograma → Cobranza/Pagos → Morosidad → Cierre
```

**No es:**

- Un SaaS multiempresa ni multisucursal.
- Un sistema contable (no genera asientos, balances ni estados financieros formales).
- Un sistema de facturación electrónica ni integración con SUNAT.
- Una app móvil nativa; el panel del cobrador es web responsive.
- Un procesador de pagos reales: los pagos y desembolsos están en modo DEMO y bloqueados en producción por defecto.

**Moneda:** soles peruanos (PEN), con precisión de centavos.

---

## 2. Acceso, sesión y navegación

### 2.1 Inicio de sesión

- URL: `/login`.
- Autenticación con **Laravel Fortify**.
- El **registro público está deshabilitado**: los usuarios solo los crea un `superadmin` o el comando `app:make-superadmin`.
- La recuperación de contraseña por correo está deshabilitada (no hay servicio de correo configurado).
- Al iniciar sesión se redirige al dashboard financiero (si el rol tiene acceso).

### 2.2 Cierre de sesión

- Botón **Cerrar sesión** en la barra lateral; envía `POST /logout` con token CSRF.

### 2.3 Error 419 «Page Expired»

Aparece cuando el token CSRF de la página ya no coincide con la sesión (página vieja, sesión expirada, cookies borradas o cambio de configuración). Solución:

1. Recargar con `Ctrl + F5`.
2. Borrar cookies del sitio o usar incógnito.
3. Iniciar sesión otra vez.
4. En el servidor: `php artisan optimize:clear`.

La aplicación tiene una página 419 en español con botones para recargar o volver al login.

### 2.4 Rutas principales

| Ruta | Pantalla | Permiso de acceso |
|---|---|---|
| `/dashboard` | Dashboard financiero | `dashboard.financial.view` |
| `/customers` | Clientes | `customers.view` |
| `/credit-products` | Productos crediticios | `credit_products.view` |
| `/loan-simulator` | Simulador | `loan_simulations.view` |
| `/loan-applications` | Solicitudes | `loan_applications.view` |
| `/loans` | Préstamos | `loans.view` |
| `/loan-payments` | Pagos | `loan_payments.view` |
| `/delinquency` | Cartera vencida | `loan_delinquency.view` |
| `/cash-boxes` | Cajas | `cash_boxes.view` |
| `/treasury` | Tesorería | `treasury.view` |
| `/collection-assignments` | Asignación de cartera | `collection_assignments.view` |
| `/collector-settlements` | Revisión de rendiciones | `collector_settlements.approve` |
| `/collector` | Panel del cobrador | `collector_dashboard.view` |
| `/collector/portfolio` | Mi cartera | `collector_dashboard.view` |
| `/collector/actions` | Registrar gestión | `collection_actions.create` |
| `/collector/settlements` | Mis rendiciones | `collector_settlements.create` |
| `/reports` | Reportes | `reports.view` |
| `/users` | Usuarios | `users.view` |
| `/settings` | Configuración | `settings.view` |

---

## 3. Roles y matriz de acceso

El sistema incluye **6 roles** creados por `RoleAndPermissionSeeder`. Un usuario puede tener uno o más roles en base de datos, aunque la pantalla de usuarios asigna uno.

| Módulo | superadmin | gerente | analista | cajero | cobrador | auditor |
|---|---|---|---|---|---|---|
| Dashboard financiero | ✅ | ✅ | ✅ | — | — | ✅ |
| Clientes y expedientes | ✅ | ✅ | ✅ | — | — | 👁 |
| Productos crediticios | ✅ | ✅ | 👁 | — | — | 👁 |
| Simulador | ✅ | ✅ | ✅ | — | — | ✅ |
| Solicitudes | ✅ | ⚙ ver/aprobar/rechazar | ⚙ crear/evaluar | — | — | 👁 |
| Préstamos y cronogramas | ✅ | ✅ | 👁 | ⚙ preparar desembolso | — | 👁 |
| Pagos | ✅ | ✅ crear/revertir | 👁 | ⚙ crear (no revertir) | — | 👁 |
| Morosidad | ✅ | ✅ | ✅ | — | — | ✅ |
| Caja | ✅ | ✅ | — | ⚙ abrir/cerrar/arquear | — | 👁 |
| Tesorería | ✅ | ✅ | — | — | — | 👁 |
| Asignación de cartera | ✅ | ✅ | — | — | — | 👁 |
| Rendiciones | ✅ | ✅ crear/aprobar | — | ⚙ aprobar | ⚙ crear/ver | 👁 |
| Reportes | ✅ | ✅ | ⚙ cartera/pagos/morosidad | ⚙ tesorería | — | ✅ |
| Usuarios | ✅ | 👁 | — | — | — | — |
| Configuración | ✅ (placeholder) | — | — | — | — | — |

**Reglas de rol relevantes:**

- Solo `superadmin` puede crear/editar usuarios y asignar roles (`users.create`, `users.update`, `users.manage_roles`).
- `gerente` puede ver la lista de usuarios, pero no modificarla.
- `cajero` puede **aprobar rendiciones**, pero no crear cajas ni revertir pagos.
- `cobrador` no accede a pagos de oficina, caja ni reportes generales.
- `auditor` es **solo lectura** en todos los módulos y puede exportar reportes.
- Ningún rol puede aprobar su propia solicitud ni su propia rendición.

---

## 4. Módulos en detalle

### 4.1 Dashboard financiero

**Ruta:** `/dashboard` · **Permiso:** `dashboard.financial.view`

**Indicadores (con filtro de fecha desde/hasta):**

- Capital desembolsado.
- Capital pendiente.
- Capital vencido.
- Recaudación.
- Intereses cobrados.
- Créditos activos.
- Créditos en mora.
- Custodia pendiente de cobradores.
- Alerta cuando hay desembolsos en efectivo sin vínculo a una sesión de caja.

**No incluye:** gráficos, comparativos mensuales ni proyecciones (pendiente).

**Acceso:** superadmin, gerente, analista y auditor. `cajero` y `cobrador` no tienen `dashboard.financial.view`; usan sus propios paneles (limitación de navegación conocida: el enlace «Dashboard» del menú se muestra a todos, pero a estos roles les devuelve 403).

---

### 4.2 Clientes y expedientes

**Rutas:** `/customers`, `/customers/create`, `/customers/{id}`, `/customers/{id}/edit`

**Listado y búsqueda:**

- Búsqueda por nombre o documento.
- Filtro por estado (`active`/`inactive`) y por tipo (`person`/`business`).
- Paginación.

**Datos que registra:**

- Tipo: persona natural o jurídica.
- Tipo de documento: DNI, CE, Pasaporte o RUC.
- Número de documento (DNI de 8 dígitos; RUC validado con regla propia).
- Nombres y apellidos (persona) o razón social (empresa).
- Correo, teléfono y teléfono alternativo.
- Ocupación / actividad económica.
- Dirección: departamento, provincia, distrito, línea de dirección y referencia.
- Observaciones.
- Estado: activo o inactivo.

**Expediente documental:**

- Subida de archivos PDF, JPG, JPEG o PNG de hasta **5 MB**.
- Categoría de documento (texto).
- Descarga mediante ruta autenticada (`/customers/{customer}/documents/{document}/download`); los archivos se guardan en disco privado.
- Retiro de documentos con permiso `customers.documents.remove`.

**Historial y auditoría:**

- Historial de préstamos y pagos del cliente.
- Eventos del cliente con actor y fecha.
- Cambio de estado con permiso `customers.change_status`.

**Validaciones:**

- Documento único por tipo (`document_type` + `document_number`).
- Correo con formato válido.
- No se elimina un cliente: solo se cambia a inactivo.

---

### 4.3 Productos crediticios versionados

**Rutas:** `/credit-products`, `/credit-products/create`, `/credit-products/{id}`, `/credit-products/{id}/edit`, versiones.

**Producto:**

- Código único (máx. 30 caracteres).
- Nombre (máx. 150).
- Descripción.
- Estado: `draft`, `active`, `inactive`.

**Versión de condiciones:**

- Frecuencia de pago: **diaria**, **semanal** o **mensual**.
- Método de amortización: **francés** (cuota nivelada) o **capital constante**.
- TEA (%) entre 0 y 1000.
- Monto mínimo y máximo.
- Cuotas mínimas y máximas.
- Calendario:
  - Diaria: días ISO de vencimiento (1 = lunes … 7 = domingo).
  - Semanal: día de la semana (1-7).
  - Mensual: día del mes (1-31).

**Ciclo de versiones:**

- Las versiones nuevas nacen en **borrador** y son editables.
- Al **publicar** una versión, la anterior publicada pasa a `superseded`.
- Una versión publicada **no se edita**: se crea una nueva versión desde ella y se publica.
- Cada solicitud y préstamo conserva la versión con la que se originó (trazabilidad).
- El producto puede activarse o desactivarse; solo los productos activos aparecen en el simulador.

**Permisos:** ver (`credit_products.view`, `credit_products.versions.view`), crear/editar (`create`, `update`), publicar (`publish`), cambiar estado (`change_status`).

---

### 4.4 Simulador de préstamos

**Ruta:** `/loan-simulator` · **Permiso:** `loan_simulations.view`

**Entradas:**

- Producto activo.
- Versión publicada.
- Monto.
- Número de cuotas.
- Fecha prevista de desembolso.

**Salidas:**

- Cronograma completo: número de cuota, fecha de vencimiento, días del período, saldo inicial, interés, capital, cuota y saldo final.
- Resumen de totales (capital, interés, total a pagar).
- Mensajes de error si el monto/cuotas están fuera de rango o la fecha es inválida.

**Importante:** el simulador **no guarda** la simulación ni crea solicitudes; es una herramienta de cálculo.

---

### 4.5 Solicitudes de crédito

**Rutas:** `/loan-applications`, `/loan-applications/create`, `/loan-applications/{id}`, `/loan-applications/{id}/edit`

**Estados:**

```text
draft → submitted → under_review → approved → (préstamo formalizado)
   ↘        ↘            ↘
 cancelled  rejected     rejected
```

- `draft`: editable y presentable.
- `submitted`: presentada; puede evaluarse o rechazarse.
- `under_review`: evaluada; puede aprobarse o rechazarse.
- `approved`: aprobada; puede formalizarse una sola vez.
- `rejected` / `cancelled`: cerradas, sin préstamo.

**Creación:**

- Cliente **activo**.
- Producto y versión publicada.
- Monto solicitado y número de cuotas dentro de los rangos de la versión.
- Fecha estimada de desembolso.
- Motivo de la solicitud.

**Evaluación:**

- Ingresos mensuales declarados.
- Egresos mensuales declarados.
- Obligaciones mensuales existentes.
- Capacidad de pago calculada: `ingresos − egresos − obligaciones`.
- Recomendación: aprobar, rechazar o revisar.
- Observaciones.
- Cada evaluación queda registrada con evaluador y fecha.

**Aprobación:**

- Solo sobre solicitudes en `under_review`.
- No puede aprobar quien creó la solicitud.
- Monto y cuotas aprobadas deben estar dentro del rango de la versión.
- Se registra decisión, actor, monto, cuotas, motivo y fecha.
- Bloqueo transaccional para evitar aprobaciones duplicadas.

**Rechazo y cancelación:**

- Rechazo desde `submitted` o `under_review`, con motivo obligatorio; no puede rechazar el creador.
- Cancelación mientras no esté aprobada, rechazada o cancelada, con motivo obligatorio.

**Formalización:**

- Solo desde `approved` y solo una vez.
- Crea el préstamo y el cronograma inicial en estado `pending_disbursement`.
- Registra evento `loan_formalized`.
- Redirige al detalle del préstamo.

---

### 4.6 Préstamos, cronogramas y desembolsos

**Rutas:** `/loans`, `/loans/{id}`

**Estados del préstamo:**

- `pending_disbursement`: formalizado, aún sin desembolso.
- `active`: desembolsado y en cobranza.
- `closed`: sin saldo pendiente.

**Detalle del préstamo:**

- Datos del cliente, producto, versión, monto, TEA, frecuencia y método.
- Cronograma activo con cuotas, fechas, saldos e intereses.
- Desembolsos preparados y confirmados.
- Eventos del préstamo (formalización, desembolso, pagos, reversiones).
- Totales del cronograma.

**Recálculo:**

- Disponible solo antes del desembolso (`pending_disbursement`).
- Recalcula el cronograma usando la fecha real de desembolso.
- Genera una nueva versión de cronograma y marca la anterior como `superseded`; conserva el historial.

**Desembolso DEMO:**

1. **Preparar**: monto, medio (texto libre, por defecto efectivo), referencia externa opcional y evidencia (archivo privado). No cambia el estado del préstamo.
2. **Confirmar**: requiere permiso `loans.disburse_confirm`; marca el desembolso como `confirmed`, el préstamo pasa a `active` y se registra `disbursed_at`.
3. Si el medio es efectivo y se selecciona una **sesión de caja abierta**, se genera un egreso `loan_disbursement` en esa caja.
4. Solo puede existir **un desembolso confirmado** por préstamo.
5. En producción, la confirmación está bloqueada por defecto.

**Cierre automático:** cuando el saldo total pendiente llega a `0.00`, el préstamo pasa a `closed`.

---

### 4.7 Pagos

**Rutas:** `/loan-payments`, `/loan-payments/create`, `/loan-payments/{id}`

**Registro:**

- Préstamo **activo**.
- Importe mayor que cero.
- Tipo:
  - **Programado** (`scheduled`): imputa solo a cuotas vencidas (fecha de vencimiento ≤ hoy), primero interés y luego capital.
  - **Anticipo a capital** (`advance`): imputa solo capital, comenzando por las cuotas más lejanas; no paga interés.
  - **Cancelación total** (`full_settlement`): imputa a todas las cuotas pendientes (incluidas futuras), primero interés y luego capital.
- Medio de pago (texto libre; por defecto `cash`).
- Fecha efectiva.
- Referencia externa opcional.
- Si el importe supera las obligaciones elegibles, la operación se rechaza.
- Los pagos parciales están permitidos.

**Comprobante:**

- Número correlativo `PAY-XXXX`.
- UUID de operación.
- Distribución por cuota y concepto (interés compensatorio / capital).
- Estado `posted` o `reversed`.

**Idempotencia:**

- El servicio acepta una clave de idempotencia y devuelve el pago existente si la clave se repite con el mismo importe; si el importe difiere, lanza conflicto.
- La interfaz genera una clave nueva por envío.

**Reversión:**

- Permiso `loan_payments.reverse`.
- Motivo obligatorio.
- Bloqueada si el pago pertenece a una **sesión de caja cerrada** o a una **rendición presentada/aceptada**.
- Genera contramovimiento en caja (si corresponde) y ajuste en custodia del cobrador (si corresponde).
- Marca el pago como `reversed`, registra evento y **reabre** el préstamo si estaba `closed`.
- No se edita ni se elimina un pago; solo se revierte.

**Limitación actual:** el formulario de pagos de oficina no ofrece selector de sesión de caja; el ingreso automático a caja está implementado en el servicio, pero no se usa desde esa pantalla.

---

### 4.8 Morosidad

**Ruta:** `/delinquency` · **Permiso:** `loan_delinquency.view`

**Qué muestra:**

- Préstamos activos con cuotas vencidas y saldo pendiente.
- Número de cuotas vencidas.
- Días de atraso máximos.
- Capital vencido e interés exigible.
- Clasificación administrativa:
  - **Atraso inicial:** hasta 7 días.
  - **Mora temprana:** 8 a 30 días.
  - **Mora intermedia:** 31 a 60 días.
  - **Mora prolongada:** más de 60 días.

**Importante:** la mora es una **clasificación administrativa**. No se genera automáticamente un interés moratorio ni un cargo por mora; eso requiere una decisión de negocio y validación legal pendiente.

---

### 4.9 Caja

**Rutas:** `/cash-boxes`, `/cash-sessions/{id}`

**Cajas:**

- Crear caja con código, nombre y descripción (permiso `cash_boxes.manage`; solo superadmin y gerente).
- Estado de la caja y si tiene una sesión abierta.

**Sesiones:**

- Abrir sesión con monto de apertura (permiso `cash_sessions.open`).
- Solo puede haber **una sesión abierta por caja** (bloqueo transaccional).
- Ver movimientos de la sesión y saldo esperado.
- Cerrar sesión con efectivo contado (permiso `cash_sessions.close`).
- Si el contado difiere del esperado, las **observaciones son obligatorias**.
- Al cerrar se guarda el arqueo (`CashCount`) con esperado, contado y diferencia.

**Saldo esperado:**

```text
apertura + ingresos − egresos
```

**Movimientos del sistema:**

- Ingreso por pago (`loan_payment`), cuando el pago se vincula a una sesión.
- Egreso por desembolso (`loan_disbursement`), cuando se confirma con sesión y medio efectivo.
- Ingreso por rendición aceptada (`authorized_adjustment`).
- Contramovimientos por reversión de pagos.

**No disponible en UI:** ajustes manuales de caja (`cash_movements.adjust` existe como permiso, pero no hay pantalla para crearlos).

---

### 4.10 Tesorería

**Ruta:** `/treasury` · **Permiso:** `treasury.view`

- Lista global de movimientos de caja (todas las cajas y sesiones).
- Columnas: número, caja, tipo, dirección, importe y descripción.
- Paginación de 20 registros.
- Solo lectura; no permite editar ni eliminar.
- `treasury.reconcile` está definido, pero **no hay pantalla de conciliación** todavía.

---

### 4.11 Cobradores y asignación de cartera

**Rutas:** `/collection-assignments` (administración), `/collector`, `/collector/portfolio`, `/collector/actions`, `/collector/settlements` (cobrador).

**Asignación:**

- Seleccionar crédito, cobrador y motivo.
- Un crédito tiene un cobrador principal activo.
- El historial de asignaciones se conserva.
- Permite asignar solo a usuarios con rol de cobrador.

**Panel del cobrador:**

- Cartera asignada activa.
- Cuotas del día y vencidas de su cartera.
- Saldo en custodia.
- Accesos a cartera, gestiones y rendiciones.

**Cartera:**

- Lista de préstamos asignados con cliente y cronograma.
- El cobrador solo ve su propia cartera.

**Gestiones:**

- Tipos: visita, contacto, sin contacto, compromiso de pago, otro.
- Resultado y notas.
- Si el tipo es **compromiso de pago**, se puede registrar monto y fecha prometidos.
- Las promesas de pago **no son pagos** y no alteran saldos.
- Solo se registra sobre una asignación activa del propio cobrador.

**Pagos en campo:**

- El permiso `collector_payments.create` y el servicio de custodia existen.
- **Limitación actual:** no hay formulario web para que el cobrador registre el pago en campo. El flujo de recibos está implementado a nivel de servicio y pruebas, pero falta la pantalla.

---

### 4.12 Rendiciones y custodia

**Rutas:** `/collector/settlements` (cobrador), `/collector-settlements` (revisión).

**Custodia:**

```text
saldo = recibos de cobro (ingresos) − rendiciones entregadas (egresos) ± ajustes
```

- Se calcula con BCMath en centavos.
- Un recibo es un movimiento `receipt` asociado a un pago.
- La rendición genera un egreso por el **monto realmente entregado**.

**Rendición (cobrador):**

- Selecciona uno o más recibos no rendidos.
- Indica el monto entregado.
- El sistema calcula: esperado, entregado y diferencia.
- Estado inicial: `submitted`.
- Un recibo no puede incluirse en dos rendiciones activas o aceptadas.

**Revisión (gerente/cajero/superadmin):**

- **Aceptar**: requiere permiso `collector_settlements.approve`; no puede aceptar su propia rendición; puede seleccionar una sesión de caja abierta para registrar el ingreso.
- **Rechazar**: revierte el egreso de custodia por el monto entregado y deja la rendición en `rejected`.
- La UI de rechazo usa un motivo fijo («Rechazada por revisión»); no solicita motivo al revisor (limitación actual).

**Estados:** `submitted`, `accepted`, `rejected`.

---

### 4.13 Reportes

**Ruta:** `/reports` · **Permiso:** `reports.view`

**Exportaciones disponibles (CSV):**

1. **Cartera de préstamos** — permiso `reports.portfolio`.
   Columnas: código, cliente, producto, capital original, capital pendiente real, estado, fecha de desembolso, entorno.
2. **Caja y tesorería** — permiso `reports.treasury`.
   Columnas: número, caja, tipo, dirección, importe, descripción, entorno.

**Formato:**

- UTF-8 con BOM (compatible con Excel).
- Delimitador `;`.
- Encabezados en español.
- Columna `DEMO`.
- Sanitización contra inyección de fórmulas (`=`, `+`, `-`, `@`, tabulación y retorno de carro se prefijan con `'`).

**Permisos definidos pero sin pantalla todavía:**

- `reports.payments` (recaudación).
- `reports.delinquency` (morosidad).
- `reports.disbursements` (desembolsos).
- `reports.collectors` (cobradores).
- `reports.audit` (auditoría).
- `reports.export` (exportación genérica).

**No disponible:** XLSX, PDF, gráficos y envío por correo.

---

### 4.14 Usuarios y roles

**Ruta:** `/users` · **Permiso:** `users.view`

- Listado con búsqueda por nombre/correo y filtro por rol.
- Crear usuario: nombre, correo único, contraseña (mínimo 8, con confirmación) y rol.
- Editar usuario: nombre, correo, contraseña opcional y rol.
- Solo `superadmin` puede crear/editar y cambiar roles.
- No se eliminan usuarios; se pueden desactivar desde la base o cambiar su rol (no hay borrado en UI).
- El superadministrador inicial se crea con:

```bash
php artisan app:make-superadmin
# actualizar uno existente:
php artisan app:make-superadmin --update
```

**Roles disponibles:** `superadmin`, `gerente`, `analista`, `cajero`, `cobrador`, `auditor`.

---

### 4.15 Configuración

**Ruta:** `/settings` · **Permiso:** `settings.view`

- Pantalla informativa «Módulo en construcción».
- No hay parámetros editables todavía (tasas, feriados, políticas, datos de empresa, etc. están pendientes).

---

## 5. Flujos paso a paso

### 5.1 Originación completa

1. Crear/verificar cliente activo y subir documentos.
2. Crear producto y publicar una versión con TEA, montos, cuotas y calendario.
3. Simular el crédito (opcional).
4. Crear solicitud con cliente, producto/versión, monto, cuotas y fecha.
5. Presentar la solicitud.
6. Registrar evaluación (ingresos, egresos, obligaciones, recomendación).
7. Aprobar con monto y cuotas (otro usuario distinto al creador).
8. Formalizar: se crea el préstamo y el cronograma.
9. Preparar el desembolso (monto, medio, referencia, evidencia).
10. Confirmar el desembolso (permiso `loans.disburse_confirm`); el préstamo pasa a `active`.
11. Si es efectivo y hay caja abierta, seleccionar la sesión para registrar el egreso.

### 5.2 Cobro en oficina

1. Abrir sesión de caja.
2. Ir a **Pagos → Nuevo pago**.
3. Seleccionar préstamo activo, importe y tipo.
4. Guardar; se genera el comprobante y la imputación.
5. Si el saldo llega a cero, el préstamo se cierra automáticamente.
6. Al final del día, cerrar caja con el efectivo contado y justificar diferencias.

### 5.3 Cobro en campo (flujo previsto)

1. Gerente asigna el crédito al cobrador.
2. El cobrador ve su cartera y registra la gestión.
3. Registra el pago en campo y el recibo entra a su custodia.
4. El cobrador presenta una rendición con los recibos y el monto entregado.
5. Gerente/cajero acepta la rendición y el efectivo ingresa a caja.

> **Estado:** los pasos 1, 2, 4 y 5 están disponibles en UI. El paso 3 (registro de pago en campo) está implementado en servicios/pruebas, pero **aún no tiene pantalla**.

### 5.4 Cierre de caja

1. Abrir la sesión desde `/cash-boxes`.
2. Registrar movimientos (pagos/desembolsos/rendiciones según corresponda).
3. Ver el saldo esperado en el detalle.
4. Ingresar el efectivo contado.
5. Si hay diferencia, escribir observaciones.
6. Cerrar; se guarda el arqueo y la sesión queda `closed`.

### 5.5 Reversión de un pago

1. Abrir el detalle del pago.
2. Escribir el motivo.
3. Confirmar la reversión.
4. El sistema valida que no esté en caja cerrada ni en rendición activa.
5. Genera contramovimientos, marca el pago como `reversed` y reabre el préstamo si estaba cerrado.

---

## 6. Reglas e invariantes implementadas

- **Dinero exacto:** DECIMAL en base de datos y BCMath en servicios; nunca FLOAT/DOUBLE para cálculos monetarios.
- **Redondeo:** a 2 decimales; la última cuota absorbe el ajuste por diferencias de centavos.
- **TEA → tasa del período:** tasa efectiva equivalente según los días del período; ver `docs/MOTOR_FINANCIERO.md`.
- **Cronogramas versionados:** el original no se sobrescribe; los recálculos crean una nueva versión.
- **Pagos inmutables:** no se editan ni eliminan; se revierten con trazabilidad.
- **Idempotencia:** claves únicas en pagos y desembolsos; conflicto si cambian los datos.
- **Bloqueos:** `lockForUpdate` en aprobación, formalización, desembolso, pagos, caja y rendiciones.
- **Cierre automático:** préstamo `closed` cuando el pendiente total es `0.00`.
- **Reapertura:** una reversión válida devuelve el préstamo a `active`.
- **Custodia sin doble resta:** el saldo suma ingresos y resta egresos reales, sin volver a restar rendiciones aceptadas.
- **Rendiciones:** un recibo no puede rendirse dos veces; nadie aprueba su propia rendición.
- **Caja:** una sesión abierta por caja; diferencia de arqueo exige observaciones.
- **Producción:** pagos y desembolsos bloqueados en `APP_ENV=production` salvo habilitación explícita.
- **Auditoría:** eventos de préstamo, decisiones, evaluaciones, movimientos y documentos.
- **Seguridad:** permisos validados en servidor, prevención de IDOR, cabeceras HTTP y sanitización CSV.

---

## 7. Catálogo de permisos

| Grupo | Permisos |
|---|---|
| Dashboard | `dashboard.view`, `dashboard.financial.view` |
| Usuarios | `users.view`, `users.create`, `users.update`, `users.manage_roles` |
| Configuración | `settings.view`, `settings.update` |
| Auditoría | `audit.view` |
| Clientes | `customers.view`, `customers.create`, `customers.update`, `customers.change_status`, `customers.documents.view`, `customers.documents.upload`, `customers.documents.remove`, `customers.history.view` |
| Productos | `credit_products.view`, `credit_products.create`, `credit_products.update`, `credit_products.publish`, `credit_products.change_status`, `credit_products.versions.view` |
| Simulación | `loan_simulations.view` |
| Solicitudes | `loan_applications.view`, `loan_applications.create`, `loan_applications.update`, `loan_applications.submit`, `loan_applications.evaluate`, `loan_applications.approve`, `loan_applications.reject`, `loan_applications.cancel` |
| Préstamos | `loans.view`, `loans.disburse`, `loans.disburse_confirm`, `loans.schedule.view`, `loans.history.view` |
| Pagos y mora | `loan_payments.view`, `loan_payments.create`, `loan_payments.reverse`, `loan_payments.receipts.view`, `loan_balances.view`, `loan_delinquency.view` |
| Caja | `cash_boxes.view`, `cash_boxes.manage`, `cash_sessions.open`, `cash_sessions.close`, `cash_movements.view`, `cash_movements.adjust`, `cash_counts.create` |
| Tesorería | `treasury.view`, `treasury.reconcile` |
| Cobranzas | `collection_assignments.view`, `collection_assignments.manage`, `collection_actions.create`, `collection_actions.view`, `collection_promises.manage`, `collector_dashboard.view`, `collector_payments.create`, `collector_settlements.create`, `collector_settlements.view`, `collector_settlements.approve` |
| Reportes | `reports.view`, `reports.portfolio`, `reports.payments`, `reports.delinquency`, `reports.disbursements`, `reports.treasury`, `reports.collectors`, `reports.audit`, `reports.export` |

Los permisos se recrean/sincronizan con:

```bash
php artisan db:seed --class=RoleAndPermissionSeeder
```

---

## 8. Limitaciones conocidas y trabajo futuro

| Área | Estado actual | Mejora propuesta |
|---|---|---|
| Pagos en campo | Servicio y permisos listos; sin formulario web | Pantalla de cobro en campo que registre el pago y el recibo de custodia |
| Reportes | Solo CSV de cartera y tesorería | Recaudación, morosidad, desembolsos, cobradores, auditoría; XLSX/PDF |
| Dashboard | KPIs y alertas | Gráficos, evolución mensual, proyecciones |
| Caja | Movimientos generados por el sistema | Ajustes manuales auditados y conciliación |
| Configuración | Placeholder | Parámetros de empresa, feriados, políticas, correo |
| Cobranza | Gestión y promesas | Notificaciones, recordatorios, SMS/WhatsApp/email |
| Movilidad | Panel web responsive | PWA, offline, GPS |
| Alcance | Una empresa | Multi-sucursal, multiempresa |
| Contabilidad | No implementada | Asientos, conciliación bancaria, SUNAT |
| Pruebas | Integración y bloqueos | Pruebas de concurrencia con dos conexiones reales |
| Navegación | Enlace Dashboard visible para roles sin permiso | Redirección por rol y ocultamiento del enlace |

**Fuera del alcance inicial:** SaaS multiempresa, contabilidad completa, facturación electrónica, integración SUNAT y app móvil nativa.

---

## 9. Glosario

- **TEA:** tasa efectiva anual.
- **Amortización francesa:** cuota nivelada; el interés baja y el capital sube con el tiempo.
- **Capital constante:** el capital se paga en partes iguales; la cuota total disminuye.
- **Cronograma:** tabla de cuotas con fechas, capital, interés, cuota y saldo.
- **Imputación:** asignación de un pago a intereses y capital de una o más cuotas.
- **Anticipo a capital:** pago que reduce capital sin pagar interés.
- **Cancelación total:** pago que cubre todas las cuotas pendientes.
- **Reversión:** anulación auditada de un pago, con contramovimientos.
- **Custodia:** efectivo cobrado por un cobrador que aún no ha sido rendido a caja.
- **Rendición:** entrega y liquidación del efectivo en custodia.
- **Arqueo:** conteo físico del efectivo y comparación con el saldo esperado.
- **DEMO:** entorno de demostración; no se mueve dinero real.

---

## 10. Preguntas frecuentes

**¿Puedo usar el sistema con clientes reales?**
Todavía no de forma directa. Es un proyecto de referencia en modo DEMO; antes de producción debes validar aspectos legales, tasas, mora, contratos y protección de datos, y habilitar las salvaguardas de forma consciente.

**¿Cómo cambio la TEA de un producto?**
No se edita una versión publicada: crea una nueva versión desde la publicada, ajusta la TEA y publícala. Los préstamos existentes conservan su tasa original.

**¿Cómo corrijo un pago mal registrado?**
No se edita ni se elimina: se revierte con motivo. La reversión deja rastro y ajusta caja/custodia cuando corresponde.

**¿El sistema cobra interés moratorio?**
No automáticamente. La morosidad es una clasificación administrativa. Cualquier cargo por mora requiere definición de negocio y validación legal.

**¿Por qué un cobrador no puede registrar un pago?**
Porque la pantalla de pagos en campo aún no está implementada; el permiso y el servicio existen. Es una de las principales tareas pendientes.

**¿Dónde reporto un error o una vulnerabilidad?**
Errores funcionales: abre un issue. Vulnerabilidades: sigue `SECURITY.md` y no publiques detalles sensibles.

**¿Puedo contribuir con un módulo nuevo?**
Sí. Lee `CONTRIBUTING.md`, abre un issue con el alcance y envía un pull request pequeño con pruebas y documentación.
