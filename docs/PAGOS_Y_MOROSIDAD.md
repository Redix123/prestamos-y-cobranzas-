# Pagos y Morosidad — Préstamos y Cobranzas

## Tipos de pago
- scheduled (programado), advance (anticipo a capital), full_settlement (cancelación total).

## Imputación (DEMO)
Cuotas exigibles más antiguas primero; interés compensatorio exigible, luego capital. Política pendiente de validación contractual/legal.

## Saldos
- Capital pendiente, capital vencido, intereses exigibles pendientes, intereses futuros no devengados.

## Morosidad (clasificación administrativa)
- 0 días: al día
- 1-7: atraso inicial
- 8-30: mora temprana
- 31-60: mora intermedia
- >60: mora prolongada

No se cobran intereses moratorios ni penalidades (pendiente de validación legal).

## Reversiones
- Motivo obligatorio, permiso especial, registro auditable. Pagos inmutables (no eliminación física).

## Idempotencia
- UUID de operación + idempotency_key único. Misma clave + datos distintos → conflicto.

## Restricciones DEMO
- Operaciones limitadas a entorno DEMO. No cobros reales en producción.