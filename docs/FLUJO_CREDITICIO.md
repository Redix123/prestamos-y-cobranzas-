# Flujo Crediticio — Préstamos y Cobranzas

## Estados de solicitud
draft → submitted → under_review → approved/rejected/cancelled

## Flujo
1. Crear solicitud (borrador) con cliente, producto, versión publicada, monto, plazo, fecha.
2. Presentar solicitud (submitted).
3. Evaluar (under_review): ingresos/gastos/obligaciones, capacidad estimada, recomendación.
4. Aprobar o rechazar (motivo obligatorio). Separación de funciones: creador ≠ aprobador.
5. Formalizar crédito: conserva versión contractual, genera cronograma (Fase 4).
6. Desembolso DEMO: preparar + confirmar (idempotente, con bloqueo).

## Modelo de datos
- loan_applications, loan_evaluations, loan_decisions
- loans, loan_schedule_versions, loan_installments
- loan_disbursements (UUID + idempotency_key)
- loan_events (append-only)

## Idempotencia y concurrencia
- UUID de operación + idempotency_key único.
- lockForUpdate en confirmación.
- Rollback ante error.

## Restricciones
- Desembolso deshabilitado en producción por defecto.
- No se realizan transferencias reales.
- No se crean pagos ni cobranzas.