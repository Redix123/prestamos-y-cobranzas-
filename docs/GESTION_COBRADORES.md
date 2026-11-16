# Gestión de Cobradores — Préstamos y Cobranzas

## Asignación de cartera
- Gerente/superadmin asigna créditos a cobradores.
- Un crédito tiene un cobrador principal activo.
- Historial de reasignaciones conservado.

## Panel móvil
- Rutas: /collector, /collector/portfolio, /collector/actions, /collector/settlements.
- Resumen del día, cartera, gestiones, recaudaciones.

## Gestiones
- Tipos: visita, contacto, sin contacto, compromiso de pago, otro.
- Promesas de pago (no son pagos).

## Pagos en campo
- Reutiliza LoanPaymentService. Cobrador registra pagos de su cartera.

## Custodia
- Saldo = ingresos - entregas aceptadas. Centavos exactos.

## Rendiciones
- Estados: draft/submitted/accepted/rejected.
- Al aceptar, genera entrada en caja receptora.
- No autorizar la propia rendición.

## Restricciones DEMO
- No cobros reales, no apps nativas, no GPS, no modo offline.