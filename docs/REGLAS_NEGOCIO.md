# Reglas de Negocio — Préstamos y Cobranzas

> **Leyenda:**  
> ✅ Aprobada | ⚠️ Propuesta pendiente de validación | 📋 PENDIENTE DE VALIDACIÓN LEGAL

## A. Préstamos
- ✅ Modalidades: diaria, semanal, mensual.
- ✅ Monto y plazo configurables por producto.
- ✅ Productos con condiciones versionadas.
- ✅ Aprobación requerida antes del desembolso.
- ✅ Contrato y cronograma identificables y versionados.
- ✅ Estado contractual separado del estado de morosidad.

## B. Intereses
- ✅ Método principal: interés sobre saldo insoluto.
- ✅ Tasas efectivas anuales como referencia (conversión según días reales).
- ✅ Métodos de amortización configurables.
- ✅ Precisión decimal para cálculos (alta precisión interna).
- ✅ Redondeo monetario controlado (2 decimales en presentación).
- ⚠️ Validación de límites legales aplicables — 📋 PENDIENTE DE VALIDACIÓN LEGAL.
- ✅ No capitalizar intereses automáticamente.
- ⚠️ No implementar interés fijo sobre capital original sin evaluación previa.

## C. Cronogramas
- ✅ Fechas de vencimiento por modalidad.
- ✅ Calendarios configurables.
- ⚠️ Tratamiento de feriados — 📋 PENDIENTE DE VALIDACIÓN (política de la empresa).
- ✅ Versionado de reprogramaciones.
- ✅ Conservación del cronograma original (inmutable).

## D. Pagos
- ✅ Pago completo, parcial, anticipado y cancelación total.
- ✅ Distribución por conceptos (capital, interés, mora, comisiones).
- ✅ Recibos correlativos con identificadores únicos.
- ✅ Reversiones solo mediante mecanismo auditable.
- ✅ Protección contra pagos duplicados (idempotencia).
- ✅ Prohibición de eliminación física de pagos financieros.

## E. Morosidad
- ✅ Días de atraso calculados sobre fecha de vencimiento.
- ⚠️ Interés moratorio sujeto a reglas legales — 📋 PENDIENTE DE VALIDACIÓN LEGAL.
- ✅ Cuotas vencidas identificables.
- ✅ Clasificación de cartera (vigente, vencida, judicial, etc.).
- ✅ Promesas de pago registradas.
- ✅ Registro de gestiones de recuperación.
- ⚠️ Restricciones legales de cobranza — 📋 PENDIENTE DE VALIDACIÓN LEGAL.

## F. Cobradores
- ✅ Asignación de cartera por administrador.
- ✅ Acceso restringido a clientes asignados.
- ✅ Registro de pagos y visitas.
- ✅ Compromisos de pago.
- ✅ Rendición de efectivo.
- ✅ Control de diferencias de caja.

## G. Seguridad
- ✅ Roles y permisos (RBAC).
- ✅ Auditoría de operaciones críticas.
- ✅ Protección de información personal (ley de protección de datos).
- ✅ Registro de responsables en operaciones.
- ✅ Separación entre desarrollo y pruebas.
- ✅ Respaldo y recuperación.
- ✅ No almacenar credenciales en código ni documentación.

## N. Cobradores y recuperación (implementado)
- ✅ Asignación de cartera por gerente.
- ✅ Cobrador solo ve su cartera.
- ✅ Gestiones y promesas (promesa no es pago).
- ✅ Pagos en campo reutilizan motor de pagos.
- ✅ Custodia de efectivo con saldo exacto.
- ✅ Rendiciones con aceptación/rechazo.
- ⚠️ Reversiones complejas: bloqueadas si hay dependencias.

## M. Caja y tesorería (implementado)
- ✅ Una sesión abierta por caja.
- ✅ Saldo inicial separado de movimientos.
- ✅ Movimientos inmutables con UUID.
- ✅ Transferencias no incrementan efectivo.
- ✅ Arqueo con diferencia auditable.
- ✅ Sesión cerrada inmutable.
- ⚠️ Conciliación bancaria real: pendiente.

## L. Pagos y morosidad (implementado)
- ✅ Pagos normal, parcial, anticipo, cancelación total.
- ✅ Reversiones auditadas.
- ✅ Morosidad clasificada (tramos administrativos).
- ✅ Idempotencia de operaciones.
- ⚠️ Interés moratorio: pendiente de validación legal.
- ⚠️ Imputación: pendiente de validación contractual.

## K. Flujo crediticio (implementado)
- ✅ Estados de solicitud y transiciones.
- ✅ Evaluación con capacidad estimada (decimales).
- ✅ Aprobación/rechazo con motivo.
- ✅ Separación solicitante/aprobador.
- ✅ Formalización conserva versión contractual.
- ✅ Desembolso DEMO con idempotencia y bloqueo.
- ⚠️ Desembolsos reales: deshabilitados en producción.

## J. Motor financiero (implementado)
- ✅ Interés sobre saldo insoluto.
- ✅ TEA convertible por días reales (base 365).
- ✅ Amortización francesa y capital constante.
- ✅ Redondeo a 2 decimales, ajuste en última cuota.
- ✅ Calendarios diario/semanal/mensual.
- ✅ Simulación referencial (no contrato).
- ⚠️ Feriados: pendiente.
- ⚠️ Validación legal de tasas: pendiente.

## I. Productos crediticios (implementado)
- ✅ Frecuencias: diaria, semanal, mensual.
- ✅ Métodos: francés, capital constante.
- ✅ TEA configurable por versión (decimal).
- ✅ Montos y cuotas con min/max validados.
- ✅ Calendario configurable (días ISO, día semanal, día mensual).
- ✅ Versionado inmutable de condiciones publicadas.
- ✅ Solo una versión publicada vigente por producto.
- ✅ Estados: borrador, activo, inactivo.
- ⚠️ Feriados y traslado de vencimientos: pendiente.
- ⚠️ Validación legal de tasas: pendiente.

## H. Clientes y expedientes (implementado)
- ✅ Persona natural o jurídica.
- ✅ DNI 8 dígitos, RUC 11 dígitos con dígito verificador.
- ✅ Sin duplicados de tipo+documento.
- ✅ Código interno único (CUST-XXXXXX).
- ✅ Estados activo/inactivo, sin eliminación física.
- ✅ Documentos privados (PDF/JPG/PNG, máx 5MB), descarga autenticada.
- ✅ Auditoría de eventos (creación, edición, estado, documentos).
- ✅ Paginación server-side.

## Decisiones pendientes de validación
1. Tasa de interés moratorio máxima permitida en Perú.
2. Tratamiento de feriados y fines de semana en cronogramas.
3. Límites de comisiones y seguros.
4. Obligaciones de reporte a entidades regulatorias.
5. Plazos legales para cobranza extrajudicial.