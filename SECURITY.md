# Política de Seguridad

## Versiones soportadas

El proyecto está en desarrollo activo (serie `0.x`) y se publica como referencia y contribución comunitaria. **No hay una versión de producción soportada** todavía.

| Versión | Soporte de seguridad |
|---|---|
| `0.x` (rama principal) | Sí, mejores esfuerzos |
| Versiones antiguas/forks | No |

Las correcciones se aplican sobre la rama principal. Si usas un fork, eres responsable de mantenerlo actualizado.

---

## Cómo reportar una vulnerabilidad

**No abras un issue público.** Los detalles de una vulnerabilidad pueden poner en riesgo a otras instalaciones.

Usa uno de estos canales privados:

1. **GitHub Security Advisory** del repositorio (pestaña *Security* → *Report a vulnerability*), si está habilitado.
2. Mensaje privado a los mantenedores del proyecto.

Incluye, en lo posible:

- Descripción del problema y su impacto.
- Versión o commit afectado.
- Pasos de reproducción o prueba de concepto mínima.
- Configuración relevante (sin credenciales ni datos reales).
- Sugerencia de mitigación, si la tienes.
- Si divulgaste el problema a terceros.

No incluyas datos personales reales, contraseñas, claves, bases de datos ni capturas con información de clientes.

---

## Qué esperar

- **Acuse de recibo:** mejores esfuerzos dentro de 72 horas.
- **Evaluación:** confirmación, severidad y plan de corrección.
- **Corrección:** se trabajará en un parche y se coordinará la divulgación.
- **Crédito:** si lo deseas, se reconocerá tu aporte en la divulgación.

No se garantiza un plazo formal; es un proyecto mantenido por la comunidad.

---

## Alcance

Se consideran vulnerabilidades relevantes:

- Autenticación, sesiones, CSRF y fijación de sesión.
- Autorización faltante o elusión de permisos (incluido IDOR entre clientes, préstamos, pagos, cajas y documentos).
- Inyección SQL, XSS, inclusión de archivos, path traversal.
- Carga/descarga insegura de documentos.
- Exposición de datos personales o financieros.
- Elusión de las salvaguardas DEMO o de los bloqueos de producción.
- Alteración de la integridad financiera: doble pago, doble desembolso, doble rendición, redondeo malicioso, reapertura indebida, edición de históricos.
- Inyección de fórmulas en exportaciones CSV.
- Escalada de privilegios o aprobación de la propia solicitud/rendición.
- Deficiencias en cabeceras de seguridad o configuración segura por defecto.

## Fuera de alcance

- Funcionalidades incompletas documentadas como pendientes (por ejemplo, pagos en campo sin pantalla).
- Advertencias sobre el modo DEMO o la ausencia de HTTPS en desarrollo local.
- Ataques que requieran acceso físico al dispositivo o credenciales ya comprometidas.
- Ingeniería social, spam o denegación de servicio contra infraestructura de terceros.
- Reportes automatizados sin impacto demostrable.
- Vulnerabilidades en dependencias sin una ruta de explotación en este proyecto (repórtalas igualmente, pero se priorizarán según impacto).

---

## Reglas de divulgación responsable

- Da un plazo razonable para corregir antes de publicar detalles.
- No accedas, modifiques ni exfiltres datos de otras personas.
- No pruebes contra instalaciones de terceros sin autorización expresa.
- No uses datos reales en pruebas.
- No interrumpas servicios ni destruyas información.

---

## Salvo conducto (safe harbor)

Si actúas de buena fe, respetas esta política y no causas daño, consideraremos tu investigación como autorizada y no tomaremos acciones legales por ella. Esta cláusula no cubre accesos maliciosos, exfiltración de datos ni daños intencionales.

---

## Buenas prácticas para instalaciones

- Usa `APP_ENV=production` y `APP_DEBUG=false`.
- Configura HTTPS y cookies seguras.
- Mantén dependencias actualizadas.
- Usa credenciales de base de datos de mínimo privilegio.
- Realiza respaldos cifrados y prueba su restauración.
- Restringe el acceso a `storage/` y a los archivos `.env`.
- No habilites pagos/desembolsos reales sin validación legal y de tesorería.
- Revisa los permisos de cada rol antes de poner el sistema en uso.
