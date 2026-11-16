# Motor Financiero — Préstamos y Cobranzas

## Resumen
Motor de cálculo independiente de la interfaz y la BD. Ubicación: `app/Services/Finance/`.

## Clases
- `InterestCalculator`: conversión de TEA a tasa por período.
- `PaymentCalendarGenerator`: generación de fechas de vencimiento.
- `AmortizationScheduleGenerator`: construcción de cronogramas.
- `FinancialSimulationService`: validación y orquestación.

## Fórmulas
- Tasa por período: `(1 + TEA_decimal)^(dias/365) - 1`
- TEA_decimal = TEA_porcentaje / 100
- Interés del período = saldo_capital_inicial × tasa_período
- Base temporal: 365 días. Días reales entre fechas.
- Zona horaria de referencia: America/Lima.

## Métodos de amortización
- **Francés**: cuota nivelada. P = PV / Σ(1/∏(1+r_j)). Ajuste en última cuota.
- **Capital constante**: amortización = PV/n (última ajustada). Cuota variable.

## Redondeo
- Dinero: 2 decimales (BCMath, redondeo half-away).
- Tasas internas: 18 decimales.
- Residuo ajustado en la última cuota.

## Calendarios
- **Diaria**: días ISO 1-7 seleccionados.
- **Semanal**: día ISO fijo, +7 días.
- **Mensual**: día 1-31; si el mes no lo tiene, último día del mes; recuperación del día original al mes siguiente.

## Invariantes
- Σ amortizaciones = capital inicial.
- Σ cuotas = capital + intereses.
- Saldo final = 0.00.
- Sin valores negativos.

## Pendientes de validación
- Feriados y traslado de vencimientos.
- Validación legal de tasas (TEA/TCEA).
- Interés moratorio, comisiones, penalidades (fases posteriores).