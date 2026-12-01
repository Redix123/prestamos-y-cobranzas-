# Contribuir a Préstamos y Cobranzas

¡Gracias por querer mejorar el proyecto! Esta guía explica cómo proponer cambios, mantener la calidad y respetar las reglas de un sistema financiero.

Al participar aceptas el [Código de Conducta](CODE_OF_CONDUCT.md). Las contribuciones se publican bajo la licencia [MIT](LICENSE).

---

## 1. Formas de contribuir

No hace falta ser desarrollador para aportar:

- **Reportar errores** con pasos claros de reproducción.
- **Proponer mejoras** funcionales o de experiencia.
- **Mejorar la documentación** (incluida esta guía).
- **Escribir o ampliar pruebas**.
- **Traducir** textos o documentación.
- **Revisar pull requests** de otras personas.
- **Compartir el proyecto** con quien pueda usarlo.

---

## 2. Antes de empezar

1. Busca si ya existe un issue o pull request relacionado.
2. Para cambios pequeños (typos, pruebas, docs), abre directamente un PR.
3. Para cambios grandes (nuevo módulo, cambio de reglas de negocio, migraciones), **abre primero un issue** describiendo:
   - problema u objetivo,
   - alcance propuesto,
   - impacto en datos existentes,
   - cómo se probará.
4. Espera la confirmación de los mantenedores antes de invertir mucho trabajo.

> **Regla de oro:** no cambies reglas financieras, históricos ni datos de clientes sin un mecanismo auditable y aprobación explícita.

---

## 3. Entorno de desarrollo

### Requisitos

- PHP **8.4** (extensiones `bcmath`, `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `curl`, `xml`, `intl`, `zip`).
- Composer 2.x.
- Node.js 20+ y npm.
- MariaDB 11.8+ / MySQL 8+ (o SQLite).
- Git.

### Instalación

```bash
git clone <url-de-tu-fork>
cd prestamos-cobranzas

composer install
cp .env.example .env
php artisan key:generate

# Configura DB en .env (base nueva y vacía)
php artisan migrate
php artisan db:seed --class=RoleAndPermissionSeeder
php artisan app:make-superadmin

npm install
npm run build
php artisan serve
```

En Windows, usa siempre PHP 8.4:

```powershell
C:\php84\php.exe artisan test
C:\php84\php.exe artisan serve --port=8001
```

### Nunca hagas esto

- `migrate:fresh`, `migrate:refresh` o `db:wipe` sobre una base con datos.
- Usar datos personales reales en desarrollo o pruebas.
- Subir `.env`, `.env.testing`, respaldos o bases de datos.
- Publicar credenciales, tokens o claves.
- Editar cuotas, pagos o movimientos históricos directamente en la base.
- Habilitar pagos/desembolsos reales en producción sin validación legal y de tesorería.

---

## 4. Reglas del dominio que debes respetar

- **Dinero:** DECIMAL en base de datos y BCMath en PHP. Nunca `float`/`double` para importes.
- **Centavos:** todos los cálculos monetarios se redondean a 2 decimales; la última cuota absorbe el ajuste.
- **Historial inmutable:** un pago no se edita ni se elimina; se revierte con trazabilidad.
- **Cronogramas versionados:** no sobrescribas un cronograma activo; crea una nueva versión.
- **Permisos en servidor:** toda acción Livewire debe validar `Auth::user()->can(...)`; no confíes solo en ocultar botones.
- **Idempotencia:** pagos y desembolsos deben tolerar reintentos.
- **Transacciones y bloqueos:** operaciones de aprobación, pago, caja y rendición usan `DB::transaction` y `lockForUpdate`.
- **Modo DEMO:** cualquier operación monetaria debe quedar marcada como demostración.
- **No inventes reglas legales o financieras:** si falta una definición, documéntala como pendiente.

Consulta `docs/REGLAS_NEGOCIO.md`, `docs/MOTOR_FINANCIERO.md` y `docs/GUIA_FUNCIONAL.md` antes de tocar lógica financiera.

---

## 5. Estándares de código

- **PHP:** PSR-12 y Laravel Pint.
- **Nombres de código:** inglés (clases, métodos, variables), consistente con el proyecto.
- **Textos de interfaz y documentación:** español.
- **Livewire:** un componente por pantalla o bloque funcional; validación con `$this->validate()`; permisos con `abort_unless`.
- **Servicios:** la lógica de negocio va en `app/Services`, no en los componentes.
- **Migraciones:** nuevas, no destructivas; nunca editar migraciones ya ejecutadas en otras instalaciones.
- **Comentarios:** solo cuando aportan contexto; evita comentarios obvios.
- **Formato:**

```bash
./vendor/bin/pint
# Windows:
C:\php84\php.exe vendor\bin\pint
```

---

## 6. Pruebas

- Toda funcionalidad crítica debe incluir pruebas.
- Usa la base de pruebas (`prestamos_cobranzas_test`), nunca la de desarrollo.
- No modifiques pruebas financieras para ocultar defectos; corrige el código o explica por qué la prueba era incorrecta.
- Ejecuta la suite completa antes de abrir el PR:

```bash
php artisan test
# o
composer test
```

- Estado esperado: **todas las pruebas en verde**.

### Qué probar según el cambio

| Cambio | Pruebas mínimas |
|---|---|
| Motor financiero / cronogramas | Unitarias de cálculo, redondeo e invariantes |
| Pagos / reversiones | Integración con saldos, caja y eventos |
| Originación / desembolsos | Flujo completo y bloqueos de estado |
| Caja / rendiciones | Custodia, arqueo y diferencias |
| Permisos / UI | Acceso permitido/denegado por rol |
| Reportes / exportaciones | Formato, columnas y sanitización |

---

## 7. Commits y pull requests

### Commits

Usa mensajes claros y pequeños, preferentemente en formato Conventional Commits:

```text
feat: agregar reporte de recaudación CSV
fix: evitar doble resta en custodia de cobrador
docs: ampliar guía funcional de rendiciones
test: cubrir reversión de pago en caja cerrada
refactor: extraer cálculo de saldo a LoanBalanceService
```

- Un commit = un cambio coherente.
- No mezcles refactors masivos con correcciones funcionales.
- No incluyas archivos generados (`public/build`, `storage`, `.env`).

### Pull request

Incluye:

- [ ] Descripción del problema y de la solución.
- [ ] Issue relacionado (si existe).
- [ ] Capturas o pasos de reproducción para cambios de UI.
- [ ] Pruebas nuevas/actualizadas y resultado de `php artisan test`.
- [ ] Documentación actualizada (`README`, `docs/`, `CHANGELOG`).
- [ ] Confirmación de que no se tocaron datos históricos ni credenciales.
- [ ] Cambios pequeños y revisables.

Un mantenedor revisará el PR, pedirá ajustes si hace falta y lo integrará cuando esté listo.

---

## 8. Documentación

- Toda funcionalidad nueva debe documentarse en `docs/GUIA_FUNCIONAL.md` y, si aplica, en su documento específico.
- Actualiza `README.md` si cambian requisitos, instalación o alcance.
- Agrega una entrada en `CHANGELOG.md`.
- Mantén los documentos en español, con ejemplos y rutas reales.

---

## 9. Seguridad

- **No abras issues públicos para vulnerabilidades.** Sigue [SECURITY.md](SECURITY.md).
- No incluyas datos reales, credenciales ni rutas internas sensibles en capturas o logs.
- Si encuentras un problema de integridad financiera, repórtalo de inmediato y no lo explotes.

---

## 10. Licencia de las contribuciones

Al enviar un pull request aceptas que tu contribución se distribuya bajo la licencia **MIT** del proyecto y que tienes derecho a aportarla.

---

## 11. Preguntas

Si algo no está claro, abre un issue con la etiqueta `question` o contacta a los mantenedores. Preferimos una pregunta antes que un cambio grande en la dirección equivocada.
