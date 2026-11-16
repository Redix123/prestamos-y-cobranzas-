# Caja y Tesorería — Préstamos y Cobranzas

## Modelo
- CashBox: caja física/administrativa.
- CashSession: apertura/cierre con saldo inicial.
- CashMovement: movimientos inmutables (inflow/outflow).
- CashCount: arqueos.

## Saldo esperado
opening_amount + entradas - salidas (BCMath, 2 decimales).

## Integración
- Pagos en efectivo generan movimiento de caja (si sesión abierta).
- Transferencias/Yape/Plin no incrementan efectivo físico.

## Arqueo y cierre
- Saldo esperado vs contado → diferencia. Motivo obligatorio si diferencia ≠ 0. Sesión cerrada inmutable.

## Tesorería
- Listado de movimientos, conciliación manual (DEMO).

## Restricciones DEMO
- No cobros reales, no transferencias bancarias, no APIs externas.