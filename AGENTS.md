# AGENTS.md — Préstamos y Cobranzas

Instrucciones breves para futuros agentes de IA que trabajen en este repositorio.

## Contexto
- Proyecto Laravel 12 (monolítico modular) para empresa prestamista peruana.
- Modalidades de pago: diario, semanal, mensual.
- Stack: Laravel 12, Livewire, Tailwind CSS, MariaDB.
- Directorio: C:\xampp\htdocs\prestamos-cobranzas

## Reglas obligatorias
- No crear módulos financieros fuera de la fase autorizada.
- No crear tablas de préstamos ni clientes sin autorización.
- No ejecutar migraciones sobre bases de datos existentes.
- No borrar archivos, bases de datos ni repositorios.
- No modificar contraseñas ni credenciales existentes.
- No asumir que MariaDB ya tiene una base de datos configurada.
- No instalar paquetes innecesarios.
- Si una operación requiere decisiones importantes, detenerla e informar al usuario.

## Entorno
- PHP 8.2.12 (XAMPP)
- Composer 2.10.2
- Node.js v24.14.1 / npm 11.11.0
- MariaDB 10.4.32 (servicio XAMPP, puerto 3306)
- SQLite disponible para desarrollo local (database/database.sqlite)

## Convenciones
- Mantener cambios pequeños y enfocados en la fase actual.
- Preferir Livewire para UI interactiva.
- Usar Tailwind CSS para estilos.
- Documentar cambios en README.md sin eliminar información existente.
- Actualizar AGENTS.md cuando haya cambios estructurales relevantes.
