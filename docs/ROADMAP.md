# Roadmap — Préstamos y Cobranzas

## Estado de fases

| Fase | Nombre | Estado |
|---|---|---|
| 0 | Preparación de Laravel y Git | ✅ COMPLETADA |
| 1 | Base de datos, autenticación, roles y estructura administrativa | ✅ COMPLETADA |
| 2 | Clientes y expedientes | ✅ COMPLETADA |
| 3 | Productos crediticios y tasas | ✅ COMPLETADA |
| 4 | Motor financiero y cronogramas | ✅ COMPLETADA |
| 5 | Solicitudes, evaluaciones y desembolsos | ✅ COMPLETADA |
| 6 | Pagos, amortización y morosidad | ✅ COMPLETADA |
| 7 | Caja y tesorería | ✅ COMPLETADA |
| 8 | Cobradores y recuperación | ✅ COMPLETADA |
| 9 | Dashboard y reportes | ✅ COMPLETADA |
| 10 | Pruebas integrales, seguridad y despliegue | ✅ COMPLETADA |
| 11 | Publicación y documentación comunitaria | ✅ COMPLETADA |

---

## Fase 0 — Preparación de Laravel y Git ✅ COMPLETADA
- **Objetivo:** Inicializar proyecto Laravel, Git y documentación base.
- **Entregables:** Laravel 12, Git, README, AGENTS, docs/.
- **Criterios de aceptación:** Laravel arranca (HTTP 200), Git inicializado, documentación creada.

## Fase 1 — Base de datos, autenticación, roles y estructura administrativa
- **Objetivo:** Configurar conexión MariaDB, autenticación y RBAC.
- **Dependencias:** Fase 0.
- **Entregables:** Conexión DB, login, roles/permisos, estructura modular.
- **Criterios de aceptación:** Login funcional, migraciones base ejecutadas en DB del proyecto.
- **Avance verificado:** Conexión a MariaDB 11.8.9 confirmada (dev: prestamos_cobranzas_dev, test: prestamos_cobranzas_test, puerto 3308). phpunit.xml ajustado para usar .env.testing.
- **Implementado:** Livewire 4.4, Fortify 1.42, Spatie Permission 6.25.0. Migraciones (users, cache, jobs, two-factor, passkeys, permission tables). Roles (superadmin, gerente, analista, cajero, cobrador, auditor) y permisos iniciales. Comando `app:make-superadmin`. Login, dashboard, layout admin, rutas protegidas. Pruebas de autenticación y permisos (13 passed).

## Fase 2 — Clientes y expedientes ✅ COMPLETADA
- **Objetivo:** CRUD de clientes y expedientes documentales.
- **Dependencias:** Fase 1.
- **Entregables:** Módulo clientes, expedientes, documentos privados, auditoría.
- **Criterios de aceptación:** Registro y consulta de clientes con expediente. (Cumplido)
- **Implementado:** Migraciones (customers, addresses, documents, events). Modelos + CustomerService. Livewire (list/form/show). Permisos (8 nuevos). Rutas REST. Documentos privados con descarga autenticada. Pruebas (41 passed).

## Fase 3 — Productos crediticios y tasas ✅ COMPLETADA
- **Objetivo:** Definición de productos y condiciones versionadas.
- **Dependencias:** Fase 1.
- **Entregables:** Módulo productos, versionado de condiciones, publicación interna.
- **Criterios de aceptación:** Creación de productos con tasas y plazos. (Cumplido)
- **Implementado:** Migraciones (credit_products, credit_product_versions). Modelos + CreditProductService. Livewire (list/form/show/version-form). Permisos (7 nuevos). Rutas REST. Versionado con publicación y creación de nueva versión. Pruebas (73 passed).

## Fase 4 — Motor financiero y cronogramas ✅ COMPLETADA
- **Objetivo:** Cálculo de interés, amortización y generación de cronogramas.
- **Dependencias:** Fase 3.
- **Entregables:** Motor de cálculo, cronogramas diario/semanal/mensual, simulador.
- **Criterios de aceptación:** Cronogramas correctos con pruebas unitarias. (Cumplido)
- **Implementado:** Servicios Finance (InterestCalculator, PaymentCalendarGenerator, AmortizationScheduleGenerator, FinancialSimulationService). Livewire Simulator. Permiso loan_simulations.view. Ruta /loan-simulator. 109 pruebas passed. docs/MOTOR_FINANCIERO.md.

## Fase 5 — Solicitudes, evaluaciones y desembolsos ✅ COMPLETADA
- **Objetivo:** Flujo de solicitud a desembolso.
- **Dependencias:** Fase 2, 3, 4.
- **Entregables:** Solicitudes, evaluación, aprobación, formalización, desembolso DEMO.
- **Criterios de aceptación:** Préstamo desembolsado con cronograma. (Cumplido en entorno DEMO)
- **Implementado:** Migraciones (8 tablas). Modelos + 5 servicios. Livewire (list/form/show para aplicaciones y préstamos). Permisos (14). Rutas. Idempotencia y concurrencia. 123 pruebas passed. docs/FLUJO_CREDITICIO.md.

## Fase 6 — Pagos, amortización y morosidad ✅ COMPLETADA
- **Objetivo:** Registro de pagos y control de morosidad.
- **Dependencias:** Fase 5.
- **Entregables:** Pagos (normal/parcial/anticipo/cancelación), reversiones, morosidad.
- **Criterios de aceptación:** Pagos distribuidos correctamente, mora clasificada. (Cumplido)
- **Implementado:** Migraciones (loan_payments, allocations, reversals). Servicios (LoanPaymentService, LoanBalanceService, PaymentReversalService). Livewire (list/form/show, delinquency). Permisos (7). Rutas. 141 pruebas passed. docs/PAGOS_Y_MOROSIDAD.md.

## Fase 7 — Caja y tesorería ✅ COMPLETADA
- **Objetivo:** Control de efectivo y rendiciones.
- **Dependencias:** Fase 6.
- **Entregables:** Cajas, sesiones, movimientos, arqueos, tesorería.
- **Criterios de aceptación:** Rendiciones conciliadas. (Cumplido en DEMO)
- **Implementado:** Migraciones (cash_boxes, cash_sessions, cash_movements, cash_counts). Servicios (CashBoxService, CashSessionService, CashMovementService, CashBalanceService). Livewire (cash boxes, session, treasury). Permisos (10). Rutas. 156 pruebas passed. docs/CAJA_TESORERIA.md.

## Fase 8 — Cobradores y recuperación ✅ COMPLETADA
- **Objetivo:** Gestión de cobradores y recuperación.
- **Dependencias:** Fase 6, 7.
- **Entregables:** Asignaciones, panel móvil, gestiones, promesas, pagos en campo, custodia, rendiciones.
- **Criterios de aceptación:** Asignación y rendición funcionando. (Cumplido en DEMO)
- **Implementado:** Migraciones (6 tablas). Servicios (CollectionAssignmentService, CollectorCashService, CollectorSettlementService). Livewire (assignments, collector dashboard/portfolio/actions/settlements, settlement review). Permisos (10). Rutas. 175 pruebas passed. docs/GESTION_COBRADORES.md.

## Fase 9 — Dashboard y reportes ✅ COMPLETADA
- **Objetivo:** Indicadores y reportes gerenciales.
- **Dependencias:** Fase 6, 7, 8.
- **Entregables:** Dashboard financiero, reportes, exportación CSV.
- **Criterios de aceptación:** Reportes exportables y correctos. (Cumplido)
- **Implementado:** FinancialDashboardService, Livewire Dashboard, ReportController, ReportsIndex. Permisos (11). Rutas. Integración desembolsos-caja (opcional). 186 pruebas passed. docs/REPORTES_FINANCIEROS.md.

## Fase 10 — Pruebas integrales, seguridad y despliegue ✅ COMPLETADA
- **Objetivo:** Hardening, pruebas integrales end-to-end y preparación de despliegue.
- **Dependencias:** Todas las anteriores (Fases 0–9).
- **Entregables:** Auditoría de seguridad, protección de acciones Livewire e IDOR, cabeceras HTTP de seguridad, corrección de custodia/rendiciones/reversiones, sanitización CSV, suite E2E y guía de despliegue.
- **Criterios de aceptación:** Sistema estable, seguro y verificado con suite completa. (Cumplido)
- **Implementado:** `SecurityHeadersMiddleware`, autorizaciones server-side en todos los componentes Livewire, cierre automático de préstamos pagados y reapertura en reversión, corrección de custodia sin doble resta, sanitización anti-fórmulas en CSV, `Phase10IntegrationAndSecurityTest` y `docs/SEGURIDAD_Y_DESPLIEGUE.md`. 192 pruebas passed (435 assertions).

---

## Fase 11 — Publicación y documentación comunitaria ✅ COMPLETADA
- **Objetivo:** Preparar el proyecto como contribución abierta a la comunidad.
- **Dependencias:** Fases 0–10.
- **Entregables:** README comunitario, guía funcional completa, CONTRIBUTING, SECURITY, CODE_OF_CONDUCT, CHANGELOG, LICENSE MIT y metadatos de Composer.
- **Criterios de aceptación:** Documentación completa, licencia definida y suite en verde. (Cumplido)
- **Implementado:** `docs/GUIA_FUNCIONAL.md`, `README.md`, `CONTRIBUTING.md`, `SECURITY.md`, `CODE_OF_CONDUCT.md`, `CHANGELOG.md` y `LICENSE` (MIT). 194 pruebas passed.

---

## Decisiones pendientes
1. ~~Nombre final de las bases de datos (dev/test).~~ Resuelto: prestamos_cobranzas_dev / prestamos_cobranzas_test.
2. Motor de cálculo de interés (fórmula exacta).
3. Política de feriados y fines de semana.
4. Tasa de interés moratorio legal.
5. Estructura modular (carpetas) a adoptar.
6. Instalación de Livewire y Tailwind (fase a definir).