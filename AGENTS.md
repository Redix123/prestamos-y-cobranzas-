# AGENTS.md — Préstamos y Cobranzas

Instrucciones para OpenCode y futuros agentes de IA. **Leer antes de comenzar.**

## Contexto
- Proyecto Laravel 12 (monolítico modular) para empresa prestamista peruana.
- Modalidades de pago: diario, semanal, mensual.
- Stack confirmado: PHP 8.2.12, Laravel 12.72.0, Composer 2.10.2, Node 24.14.1, npm 11.11.0.
- Stack planificado: Livewire, Tailwind CSS, PWA (posterior), MariaDB 11.8.9 (puerto 3308).
- Directorio: C:\xampp\htdocs\prestamos-cobranzas

## Reglas obligatorias
1. Leer AGENTS.md antes de comenzar.
2. Consultar docs/ALCANCE_FUNCIONAL.md.
3. Consultar docs/REGLAS_NEGOCIO.md cuando se trabajen funciones financieras.
4. Consultar docs/ROADMAP.md para identificar la fase actual.
5. Ejecutar tareas pequeñas y delimitadas.
6. No avanzar automáticamente de fase.
7. No modificar otras aplicaciones o bases de datos.
8. No ejecutar migraciones destructivas.
9. No modificar operaciones financieras históricas sin mecanismo auditable.
10. No inventar reglas financieras o legales.
11. No almacenar credenciales en documentación ni código.
12. Crear pruebas para funcionalidades críticas.
13. Mantener el código organizado y mantenible.
14. Actualizar documentación al completar fases.
15. Informar cambios y pruebas realizadas.
16. No implementar funciones fuera del alcance autorizado.

## Capacidad del modelo
El modelo de IA tiene capacidad limitada. Evitar operaciones extensas, análisis innecesarios y desarrollo de múltiples módulos en una sola tarea. Preferir tareas pequeñas y verificables.

## Restricciones adicionales
- No crear módulos financieros fuera de la fase autorizada.
- No crear tablas de préstamos ni clientes sin autorización.
- No ejecutar migraciones sobre bases existentes.
- No borrar archivos, bases de datos ni repositorios.
- No modificar contraseñas ni credenciales existentes.
- No asumir que MariaDB ya tiene una base de datos configurada.
- No instalar paquetes innecesarios.
- Si una operación requiere decisiones importantes, detenerla e informar.

## Documentación de referencia
- docs/ALCANCE_FUNCIONAL.md
- docs/REGLAS_NEGOCIO.md
- docs/ROADMAP.md
- docs/GUIA_FUNCIONAL.md
- docs/SEGURIDAD_Y_DESPLIEGUE.md
- CONTRIBUTING.md
- SECURITY.md
- CHANGELOG.md
- README.md

## Entorno
- PHP 8.4.26 (C:\php84\php.exe) — OBLIGATORIO. No usar PHP 8.2 de XAMPP.
- Composer 2.10.2 (invocar con C:\php84\php.exe .../composer.phar)
- Node.js v24.14.1 / npm 11.11.0
- MariaDB 11.8.9 (servicio Windows "MariaDB", host 127.0.0.1, puerto 3308)
- SQLite disponible para desarrollo local (database/database.sqlite)

## Convenciones
- Mantener cambios pequeños y enfocados en la fase actual.
- Usar Fortify para autenticación y Spatie Permission para RBAC.
- El superadmin se crea solo mediante `php artisan app:make-superadmin`.
- El registro público está deshabilitado.
- Los documentos de clientes se almacenan en disco privado; descargar solo vía ruta autenticada.
- Validar permisos en servidor (no solo en UI).
- No exponer datos personales en logs.
- No modificar pruebas financieras para ocultar defectos.
- La precisión de centavos es obligatoria en cronogramas.
- No modificar cuotas históricas persistidas.
- Los desembolsos reales están deshabilitados por defecto.
- Los pagos reales están limitados a entorno DEMO.
- No revertir pagos sin permiso especial.
- No editar saldos de caja directamente.
- Promesas de pago no son pagos; no alterar saldos.
- Los reportes son de solo lectura; no modificar datos.
- Preferir Livewire para UI interactiva.
- Usar Tailwind CSS para estilos.
- Documentar cambios en README.md sin eliminar información existente.
- Actualizar AGENTS.md cuando haya cambios estructurales relevantes.