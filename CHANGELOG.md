# Changelog

Todos los cambios relevantes del proyecto se documentan aquí.

El formato sigue la idea de [Keep a Changelog](https://keepachangelog.com/es/1.0.0/) y el proyecto usa versiones `0.x` mientras está en desarrollo.

---

## [Unreleased]

### Added

- Documentación comunitaria: `README` renovado, guía funcional completa, `CONTRIBUTING`, `SECURITY`, `CODE_OF_CONDUCT`, `CHANGELOG` y licencia MIT.
- Página de error 419 en español con accesos para recargar o volver al inicio de sesión.
- Prueba de regresión que verifica el token CSRF de Livewire en la pantalla de usuarios.
- Gestión de usuarios y roles desde `/users` con Livewire (crear, editar, buscar y asignar rol).
- Parámetro `--update` en `app:make-superadmin` para actualizar un superadministrador existente.

### Changed

- `APP_NAME`, `APP_LOCALE` y `SESSION_COOKIE` alineados con el proyecto en el entorno de desarrollo.
- Documentación de seguridad ampliada con solución de problemas del error 419.

### Fixed

- El botón **Confirmar desembolso** de la interfaz ya no elude el bloqueo de producción del servicio.
- Relación `CollectorSettlementItem::settlement()` corregida (`collector_settlement_id`).
- Exportaciones CSV con `lazy()` en lugar de `chunk()` dentro de `foreach`.
- Middleware de controladores incompatible con Laravel 12 eliminado (`UserController`, `SettingController`).

### Security

- Bloqueo de pagos y desembolsos en producción también desde la interfaz.
- Validación de permisos en servidor en todas las acciones Livewire.
- Sanitización de fórmulas en celdas CSV.
- Actualización de Symfony 7.4.24/7.4.25, Serializer 8.1.13 y `web-auth/webauthn-lib` 5.3.17; `composer audit` sin avisos.

---

## [0.10.0] - 2026-12-01

**Fase 10 — Pruebas integrales, seguridad y despliegue.**

### Added

- Suite de integración end-to-end: originación, desembolso, cobros, custodia, rendición, cierre y reversión.
- Middleware `SecurityHeadersMiddleware` (`X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`, `Permissions-Policy`).
- Guía `docs/SEGURIDAD_Y_DESPLIEGUE.md` con checklist de producción.
- Pruebas de permisos por rol, bloqueo de producción, arqueo con diferencia, CSV y cabeceras.

### Changed

- Custodia de cobradores sin doble resta de rendiciones aceptadas.
- Rendiciones: egreso por el monto realmente entregado y bloqueo de recibos duplicados.
- Aprobación de solicitudes con `lockForUpdate` y revalidación de estado/rangos.
- Reversión de pagos con validación de caja cerrada y rendición activa.
- Cierre automático del préstamo al llegar a saldo cero y reapertura al revertir.
- Desembolso con vínculo opcional a una sesión de caja abierta.
- Zona horaria `America/Lima`, locale `es` y plantilla `.env.example` actualizada.

### Fixed

- Cálculo del capital pendiente real en la exportación de cartera.
- Permisos de acciones Livewire y prevención de IDOR.
- Observaciones obligatorias en arqueos con diferencia.

### Security

- Bloqueo de operaciones monetarias en `APP_ENV=production`.
- Protección contra inyección de fórmulas en CSV.
- Autorización en servidor para acciones sensibles.

---

## Historial de fases anteriores (0–9)

| Fase | Entregable principal |
|---|---|
| 0 | Laravel inicializado, Git y documentación base |
| 1 | Autenticación, roles, permisos y layout administrativo |
| 2 | Clientes, expedientes y documentos privados |
| 3 | Productos crediticios versionados y publicación |
| 4 | Motor financiero, cronogramas y simulador |
| 5 | Solicitudes, evaluación, aprobación, formalización y desembolso DEMO |
| 6 | Pagos, imputación, reversiones y morosidad |
| 7 | Caja, sesiones, movimientos, arqueos y tesorería DEMO |
| 8 | Cobradores, asignaciones, gestiones, custodia y rendiciones DEMO |
| 9 | Dashboard financiero y exportaciones CSV |

El detalle de cada fase está en [docs/ROADMAP.md](docs/ROADMAP.md).
