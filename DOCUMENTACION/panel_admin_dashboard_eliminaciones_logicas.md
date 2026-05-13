# Panel admin, dashboard y eliminaciones logicas

## Resumen

Se rediseño el panel administrativo de Mundial QR para usar una experiencia tipo dashboard profesional con sidebar, topbar, cards de indicadores, tablas modernas y acciones administrativas basadas en cambios de estado.

La regla principal del modulo admin es conservar trazabilidad:

- Los codigos QR no se borran fisicamente.
- Los usuarios no se borran fisicamente.
- Las acciones de baja o retiro cambian estados.
- Los QR usados se conservan como historial y no se reactivan ni deshabilitan.

## Layout admin

Archivo creado/actualizado:

`resources/views/layouts/admin.blade.php`

Incluye:

- Sidebar izquierda con secciones: Panel, Seguridad, Accesos QR, Torneo, Competencia y Sistema.
- Modulos futuros marcados como `Proximamente`.
- Topbar con texto `Acceso / Panel administrativo`.
- Boton visual `Modo oscuro`.
- Formulario POST para cerrar sesion.
- Chip del usuario logueado con inicial, nombre y rol ADMIN.
- Contenedor principal con `@yield('content')`.

## Dashboard administrativo

Ruta:

`GET /admin`

Controlador:

`app/Http/Controllers/Admin/AdminDashboardController.php`

Vista:

`resources/views/admin/dashboard.blade.php`

Muestra indicadores reales:

- Total usuarios.
- Usuarios activos.
- Usuarios bloqueados.
- Administradores activos.
- Total QRs.
- QRs disponibles.
- QRs usados.
- QRs bloqueados.
- QRs deshabilitados.
- Equipos registrados.
- Ligas registradas.
- Predicciones registradas.
- Notificaciones pendientes.

Tambien incluye:

- Estado visual de codigos QR.
- Top 5 de ranking si existe.
- Empty state cuando no hay ranking.
- Ultimos usuarios registrados.
- Ultimos QRs generados.
- Accesos rapidos.

## Panel de codigos QR

Archivo:

`resources/views/admin/codigos_qr/index.blade.php`

Mantiene la generacion real de QR con imagen SVG y URL valida. Se agregaron:

- Cards resumen para total, disponibles, usados, bloqueados y deshabilitados.
- Card para generar QRs con texto explicativo.
- Grid de QRs generados con imagen, URL, abrir URL y descargar.
- Tabla moderna con miniatura, estado, usuario, generado por, fechas y acciones.

Estados oficiales:

- `disponible`
- `usado`
- `bloqueado`
- `deshabilitado`

Acciones:

- Ver QR.
- Descargar QR.
- Bloquear.
- Reactivar.
- Deshabilitar.
- Restaurar.

No existe boton `Eliminar` en el panel QR.

## Eliminacion logica de QR

Controlador:

`app/Http/Controllers/Admin/CodigoQrController.php`

Se elimino el uso de `destroy()` desde rutas y vistas admin. La baja administrativa ahora se hace con:

`PATCH /admin/codigos-qr/{codigoQr}/deshabilitar`

Reglas:

- `disponible` puede pasar a `bloqueado`.
- `bloqueado` puede pasar a `disponible` si `id_usuario` y `fecha_uso` son null.
- `disponible` o `bloqueado` pueden pasar a `deshabilitado` si no tienen usuario ni fecha de uso.
- `deshabilitado` puede restaurarse a `disponible` solo si no tiene usuario ni fecha de uso.
- `usado` no puede reactivarse.
- `usado` no puede deshabilitarse.
- `usado` se conserva siempre como historial.
- `deshabilitado` no cuenta como disponible porque `estaDisponible()` solo acepta `estado === disponible`.

## Panel de usuarios

Archivo:

`resources/views/admin/usuarios/index.blade.php`

Incluye:

- Cards resumen: total, activos, inactivos, bloqueados, administradores y usuarios normales.
- Busqueda por nombre, apellido, email, CI o telefono.
- Filtros por rol y estado.
- Tabla con datos principales, QR asociado, fecha y acciones.

Acciones:

- Ver detalle.
- Activar.
- Desactivar.
- Bloquear.
- Cambiar rol a admin.
- Cambiar rol a usuario.

No existe boton `Eliminar` en el panel de usuarios.

## Eliminacion logica de usuarios

Controlador:

`app/Http/Controllers/Admin/UsuarioController.php`

No se usa `delete()` ni `destroy()` para usuarios en el admin.

Reglas:

- Activar cambia `estado` a `activo`.
- Desactivar cambia `estado` a `inactivo`.
- Bloquear cambia `estado` a `bloqueado`.
- El admin autenticado no puede desactivarse a si mismo.
- El admin autenticado no puede bloquearse a si mismo.
- Si un admin activo quedaria como ultimo admin activo, no puede desactivarse, bloquearse ni cambiarse a usuario.
- El login ya exige `estado = activo`, por lo que usuarios inactivos o bloqueados no pueden iniciar sesion.

## Rutas admin

Todas estan protegidas por `auth` y `admin`.

- `GET /admin`
- `GET /admin/codigos-qr`
- `POST /admin/codigos-qr/generar`
- `GET /admin/codigos-qr/{codigoQr}`
- `GET /admin/codigos-qr/{codigoQr}/descargar`
- `PATCH /admin/codigos-qr/{codigoQr}/bloquear`
- `PATCH /admin/codigos-qr/{codigoQr}/reactivar`
- `PATCH /admin/codigos-qr/{codigoQr}/deshabilitar`
- `PATCH /admin/codigos-qr/{codigoQr}/restaurar`
- `GET /admin/usuarios`
- `GET /admin/usuarios/{user}`
- `PATCH /admin/usuarios/{user}/activar`
- `PATCH /admin/usuarios/{user}/desactivar`
- `PATCH /admin/usuarios/{user}/bloquear`
- `PATCH /admin/usuarios/{user}/rol`

## Modelos

Se verifico `CodigoQr`:

- Tabla `codigos_qr`.
- Primary key `id_qr`.
- Fillables con campos QR, token cifrado, imagen y fechas.
- Casts de `fecha_generacion` y `fecha_uso`.
- Relaciones `usuario()` y `generadoPor()`.
- `estaDisponible()` conserva la regla de estado disponible sin usuario.

Se verifico `User`:

- Fillables principales, incluyendo `id_equipo_favorito`.
- Relaciones con QR, predicciones, ranking, notificaciones, equipos seguidos, ligas seguidas y equipo favorito.

Se agrego relacion `usuario()` en `Ranking` para mostrar el Top 5 del dashboard.

## CSS agregado

Archivo:

`public/css/landing.css`

Se agrego al final un bloque `PROFESSIONAL ADMIN DASHBOARD` para no romper la landing.

Clases principales:

- `.admin-shell`
- `.admin-sidebar`
- `.admin-sidebar-collapsed`
- `.admin-brand`
- `.admin-brand-title`
- `.admin-brand-subtitle`
- `.admin-sidebar-section`
- `.admin-sidebar-title`
- `.admin-sidebar-link`
- `.admin-sidebar-link.active`
- `.admin-sidebar-link.disabled`
- `.admin-main`
- `.admin-topbar`
- `.admin-topbar-left`
- `.admin-topbar-actions`
- `.admin-user-chip`
- `.admin-user-avatar`
- `.admin-user-meta`
- `.admin-page-header`
- `.admin-page-kicker`
- `.admin-page-title`
- `.admin-page-subtitle`
- `.admin-kpi-grid`
- `.admin-kpi-card`
- `.admin-kpi-value`
- `.admin-kpi-label`
- `.admin-grid`
- `.admin-card`
- `.admin-card-header`
- `.admin-table-wrapper`
- `.admin-table`
- `.admin-actions`
- `.admin-filter-bar`
- `.admin-form-inline`
- `.admin-input`
- `.admin-select`
- `.admin-button`
- `.admin-button-primary`
- `.admin-button-warning`
- `.admin-button-danger`
- `.admin-button-success`
- `.admin-button-muted`
- `.status-badge`
- `.role-badge`
- `.qr-card-grid`
- `.qr-card`
- `.qr-preview`
- `.qr-miniature`
- `.admin-empty-state`
- `.admin-alert`

## Pruebas manuales recomendadas

1. Login como admin.
2. Entrar a `/admin`.
3. Ver dashboard con sidebar y topbar.
4. Ver cards estadisticas.
5. Entrar a `/admin/codigos-qr`.
6. Generar QR real.
7. Ver imagen QR.
8. Descargar QR.
9. Bloquear QR disponible.
10. Reactivar QR bloqueado.
11. Deshabilitar QR disponible o bloqueado.
12. Confirmar que QR deshabilitado no permite registro.
13. Confirmar que QR usado no se puede deshabilitar ni reactivar.
14. Entrar a `/admin/usuarios`.
15. Buscar usuario.
16. Desactivar usuario.
17. Bloquear usuario.
18. Activar usuario.
19. Cambiar rol usuario/admin.
20. Confirmar que el admin no puede bloquearse a si mismo.
21. Confirmar que no se puede dejar el sistema sin admin activo.
22. Confirmar que usuario normal no puede entrar a `/admin`.
23. Confirmar que la landing no se rompio.
24. Confirmar que el dashboard usuario no se rompio.

## Validacion ejecutada

Se ejecuto:

```bash
php -l app/Http/Controllers/Admin/AdminDashboardController.php
php -l app/Http/Controllers/Admin/CodigoQrController.php
php -l app/Http/Controllers/Admin/UsuarioController.php
php -l app/Models/Ranking.php
php artisan route:list --path=admin
php artisan view:cache
php artisan view:clear
```

Resultados:

- Sin errores de sintaxis.
- Se listaron 15 rutas admin.
- Las vistas Blade compilaron correctamente.
- Luego se limpio el cache de vistas.
