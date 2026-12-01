# Reportes Financieros — Préstamos y Cobranzas

## KPIs del dashboard

Disponibles en `/dashboard` (permiso `dashboard.financial.view`), con filtro de fechas:

- Capital desembolsado.
- Capital pendiente.
- Capital vencido.
- Recaudación.
- Intereses cobrados.
- Créditos activos.
- Créditos en mora.
- Custodia pendiente de cobradores.
- Alerta de desembolsos en efectivo sin vínculo a caja.

## Exportaciones disponibles (CSV)

| Reporte | Ruta | Permiso | Columnas |
|---|---|---|---|
| Cartera de préstamos | `/reports/portfolio.csv` | `reports.portfolio` | Código, cliente, producto, capital original, capital pendiente real, estado, fecha de desembolso, entorno |
| Caja y tesorería | `/reports/treasury.csv` | `reports.treasury` | Número, caja, tipo, dirección, importe, descripción, entorno |

El capital pendiente de la cartera se calcula con `LoanBalanceService::capitalPending()`, no con el monto original.

## Formato y seguridad

- UTF-8 con BOM (compatible con Excel).
- Delimitador `;`.
- Encabezados en español.
- Columna `DEMO` en cada fila.
- Sanitización contra inyección de fórmulas: las celdas que comienzan con `=`, `+`, `-`, `@`, tabulación o retorno de carro se prefijan con `'`.
- Generación por streaming con `lazy(200)` para no cargar toda la cartera en memoria.

## Reportes definidos pero aún no disponibles

Los permisos existen en el seeder, pero todavía no hay pantalla ni exportación para:

- Recaudación (`reports.payments`).
- Morosidad (`reports.delinquency`).
- Desembolsos (`reports.disbursements`).
- Rendimiento por cobrador (`reports.collectors`).
- Auditoría (`reports.audit`).
- Exportación genérica (`reports.export`).

Tampoco hay exportación XLSX, PDF, gráficos ni envío por correo.

## Restricciones

- Entorno DEMO: las exportaciones incluyen la marca DEMO.
- Acceso por permisos; los reportes son de solo lectura y no modifican datos.
- No incluir datos personales reales en entornos de desarrollo.
