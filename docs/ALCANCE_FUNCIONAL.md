# Alcance Funcional — Préstamos y Cobranzas

## 1. Descripción general
Sistema web para una empresa prestamista en Perú. Administra el ciclo completo del crédito: clientes, solicitudes, evaluación, aprobación, desembolso, cronogramas, pagos, morosidad, cobradores, caja y reportes. No es SaaS multiempresa; la arquitectura permitirá sucursales a futuro.

## 2. Objetivos
- Centralizar la operación crediticia de una empresa prestamista.
- Automatizar cálculos de capital, interés y cronogramas.
- Controlar recaudación, rendición de efectivo y caja.
- Reducir morosidad mediante seguimiento y gestión de cobranza.
- Proveer información gerencial y reportes financieros.

## 3. Tipo de empresa destinataria
Empresa prestamista peruana con operaciones de crédito a personas naturales y/o jurídicas, con modalidades de pago diario, semanal y mensual.

## 4. Usuarios y roles
| Rol | Funciones principales |
|---|---|
| Administrador | Configuración, usuarios, parámetros, auditoría |
| Gerente | Aprobación, dashboard, reportes, supervisión |
| Analista de crédito | Evaluación, aprobación de solicitudes |
| Cajero / Tesorería | Desembolsos, recibos, caja, rendiciones |
| Cobrador | Cartera asignada, registro de pagos, visitas |
| Auditor | Consulta de auditoría y reportes |

## 5. Módulos del sistema
01. Dashboard
02. Clientes
03. Productos crediticios
04. Solicitudes y evaluación
05. Préstamos y desembolsos
06. Cronogramas
07. Pagos y cobranzas
08. Caja y tesorería
09. Morosidad
10. Reportes
11. Gestión de cobradores
12. Configuración, usuarios y seguridad

## 6. Funcionalidades por módulo

### 01. Dashboard
- Indicadores de cartera, morosidad, recaudación.
- Alertas de cuotas vencidas y promesas de pago.
- Resumen de caja y rendiciones pendientes.

### 02. Clientes
- Registro y edición de datos personales.
- Expediente documental.
- Historial crediticio y pagos.
- Clasificación de riesgo.

### 03. Productos crediticios
- Definición de montos, plazos y tasas.
- Condiciones versionadas.
- Comisiones y seguros (si aplica).

### 04. Solicitudes y evaluación
- Registro de solicitud.
- Evaluación crediticia.
- Aprobación / rechazo / observación.
- Trazabilidad de decisiones.

### 05. Préstamos y desembolsos
- Generación de contrato.
- Desembolso con registro de fecha y medio.
- Estado contractual.

### 06. Cronogramas
- Generación por modalidad (diaria/semanal/mensual).
- Fechas de vencimiento.
- Reprogramaciones versionadas.
- Conservación del original.

### 07. Pagos y cobranzas
- Pago completo, parcial, anticipado, cancelación total.
- Distribución por conceptos.
- Recibos correlativos.
- Reversiones auditadas.

### 08. Caja y tesorería
- Apertura/cierre de caja.
- Movimientos de efectivo.
- Rendición de cobradores.
- Conciliación.

### 09. Morosidad
- Días de atraso.
- Clasificación de cartera.
- Promesas de pago.
- Gestiones de recuperación.

### 10. Reportes
- Cartera, morosidad, recaudación.
- Rendimiento por cobrador.
- Estados financieros básicos.

### 11. Gestión de cobradores
- Asignación de cartera.
- Acceso restringido a asignados.
- Historial de visitas y compromisos.

### 12. Configuración, usuarios y seguridad
- Usuarios, roles, permisos.
- Parámetros del sistema.
- Auditoría.

## 7. Flujo completo del préstamo
1. Registro de cliente y expediente.
2. Solicitud de crédito.
3. Evaluación y scoring.
4. Aprobación.
5. Generación de contrato.
6. Desembolso.
7. Generación de cronograma.
8. Cobranza y pagos.
9. Seguimiento de morosidad.
10. Cierre / cancelación.

## 8. Modalidades
- **Diaria:** cuotas con vencimiento cada día hábil (configurable).
- **Semanal:** cuotas con vencimiento cada 7 días.
- **Mensual:** cuotas con vencimiento cada mes (fecha fija).

## 9. Flujo de pagos y cobranzas
- Registro de pago con concepto y monto.
- Distribución automática a intereses, capital y mora.
- Emisión de recibo correlativo.
- Actualización de saldo y estado de cuota.
- Protección contra duplicados.

## 10. Gestión de cobradores
- Asignación de cartera por administrador.
- Acceso únicamente a clientes asignados.
- Registro de visitas y compromisos.
- Rendición de efectivo con control de diferencias.

## 11. Caja y tesorería
- Control de efectivo por caja.
- Movimientos de ingreso/egreso.
- Rendiciones de cobradores.
- Conciliación diaria.

## 12. Reportes administrativos
- Cartera vigente y vencida.
- Recaudación por período y cobrador.
- Morosidad por clasificación.
- Rentabilidad básica.

## 13. Funcionalidades del MVP
- Clientes y expedientes.
- Productos crediticios básicos.
- Solicitudes y aprobación.
- Préstamos y desembolsos.
- Cronogramas diario/semanal/mensual.
- Pagos completos y parciales.
- Morosidad básica.
- Usuarios y roles.
- Reportes básicos.

## 14. Funcionalidades para futuras versiones
- PWA para cobradores.
- Sucursales múltiples.
- Scoring automatizado avanzado.
- Integración con entidades financieras.
- Notificaciones (SMS/WhatsApp/email).
- Conciliación bancaria.

## Estado de implementación
- Fase 1: ✅ Autenticación, roles, layout admin.
- Fase 2: ✅ Clientes y expedientes (CRUD, documentos privados, auditoría, búsqueda/paginación).
- Fase 3: ✅ Productos crediticios (CRUD, versionado de condiciones, publicación interna, calendarios).
- Fase 4: ✅ Motor financiero (interés sobre saldo insoluto, amortización francesa/capital constante, calendarios, simulador).
- Fase 5: ✅ Solicitudes, evaluaciones, aprobaciones, formalización y desembolso DEMO.
- Fase 6: ✅ Pagos (normal/parcial/anticipo/cancelación), reversiones, morosidad.
- Fase 7: ✅ Caja, sesiones, movimientos, arqueos, tesorería (DEMO).
- Fase 8: ✅ Cobradores, asignaciones, gestiones, pagos en campo, custodia, rendiciones (DEMO).
- Fase 9: ✅ Dashboard financiero, reportes, exportación CSV.
- Fase 10: ✅ Pruebas integrales E2E, hardening de seguridad, cabeceras HTTP y guía de despliegue.
- Fase 11: ✅ Publicación comunitaria: README, guía funcional completa, contribución, seguridad, código de conducta, changelog y licencia MIT.

## 15. Fuera del alcance inicial
- SaaS multiempresa.
- Contabilidad completa (asientos contables).
- Facturación electrónica.
- Integración con SUNAT.
- App móvil nativa (se evaluará PWA).