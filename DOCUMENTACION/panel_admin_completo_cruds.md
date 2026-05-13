# Panel admin completo con CRUDs y sidebar corregida

## Resumen

Se corrigio el layout del panel admin para que funcione como dashboard real:

- Sidebar fija/alineada a la izquierda.
- Topbar horizontal en el area principal.
- Contenido ocupando todo el espacio restante.
- Tablas con scroll horizontal.
- Cards, filtros, formularios y acciones con estilo oscuro premium.
- CRUDs reales para los modulos principales del panel.
- Eliminaciones logicas mediante cambios de estado.

No se modifico la logica de login, logout, middleware admin, generacion real de QR ni registro por QR.

## Layout admin corregido

Archivo:

`resources/views/layouts/admin.blade.php`

Estructura:

```html
<div class="admin-shell">
    <aside class="admin-sidebar">...</aside>
    <div class="admin-main">
        <header class="admin-topbar">...</header>
        <main class="admin-content">@yield('content')</main>
    </div>
</div>
```

Correcciones aplicadas:

- `.admin-shell` usa `grid-template-columns: 280px minmax(0, 1fr)`.
- `.admin-sidebar` usa ancho fijo de 280px, altura `100vh` y `overflow-y: auto`.
- `.admin-main` usa `min-width: 0` y ocupa el resto del ancho.
- `.admin-content` ya no usa `max-width` centrado.
- `.admin-topbar` es sticky, alineada y con blur.
- En pantallas chicas el sidebar pasa arriba y las tablas quedan con scroll.

El sidebar ahora tiene iconos SVG simples y enlaces reales para:

- Resumen
- Usuarios
- Codigos QR
- Equipos
- Ligas
- Partidos
- Predicciones
- Ranking
- Premio
- Notificaciones
- Landing

## CRUDs implementados

### Codigos QR

Controlador existente:

`app/Http/Controllers/Admin/CodigoQrController.php`

Rutas:

- `GET /admin/codigos-qr`
- `POST /admin/codigos-qr/generar`
- `GET /admin/codigos-qr/{codigoQr}`
- `GET /admin/codigos-qr/{codigoQr}/descargar`
- `PATCH /admin/codigos-qr/{codigoQr}/bloquear`
- `PATCH /admin/codigos-qr/{codigoQr}/reactivar`
- `PATCH /admin/codigos-qr/{codigoQr}/deshabilitar`
- `PATCH /admin/codigos-qr/{codigoQr}/restaurar`

Reglas:

- No hay borrado fisico.
- `disponible` puede bloquearse.
- `bloqueado` puede reactivarse si no tiene usuario ni fecha de uso.
- `disponible` o `bloqueado` pueden deshabilitarse si no tienen usuario ni fecha de uso.
- `deshabilitado` puede restaurarse si no tiene usuario ni fecha de uso.
- `usado` conserva historial y no se reactiva ni deshabilita.

### Usuarios

Controlador:

`app/Http/Controllers/Admin/UsuarioController.php`

Rutas:

- `GET /admin/usuarios`
- `GET /admin/usuarios/{user}`
- `PATCH /admin/usuarios/{user}/activar`
- `PATCH /admin/usuarios/{user}/desactivar`
- `PATCH /admin/usuarios/{user}/bloquear`
- `PATCH /admin/usuarios/{user}/rol`

Reglas:

- No hay borrado fisico.
- Activar, desactivar y bloquear cambian `estado`.
- El admin autenticado no puede bloquearse ni desactivarse.
- No se puede dejar el sistema sin admin activo.
- El login sigue permitiendo solo usuarios con `estado = activo`.

### Equipos

Controlador:

`app/Http/Controllers/Admin/EquipoController.php`

Rutas:

- Listar, crear, guardar, ver, editar, actualizar.
- `PATCH activar`
- `PATCH desactivar`

Estados:

- `activo`
- `inactivo`

### Ligas

Controlador:

`app/Http/Controllers/Admin/LigaController.php`

Estados:

- `activa`
- `inactiva`

Incluye listado, crear, editar, ver, activar y desactivar.

### Partidos

Controlador:

`app/Http/Controllers/Admin/PartidoController.php`

Estados:

- `programado`
- `en_vivo`
- `finalizado`
- `suspendido`
- `cancelado`

Incluye:

- Listado con filtros por liga, estado y fecha.
- Crear partido.
- Editar partido.
- Ver detalle.
- Cancelar, suspender y finalizar.
- Validacion para que equipo local y visitante no sean iguales.

### Predicciones

Controlador:

`app/Http/Controllers/Admin/PrediccionController.php`

No se crean predicciones desde admin.

Estados:

- `registrada`
- `bloqueada`
- `calculada`
- `anulada`

Incluye:

- Listado con busqueda por usuario, filtro por partido y filtro por estado.
- Detalle.
- Edicion de goles, resultado, puntos y estado.
- Anular/restaurar.

### Ranking

Controlador:

`app/Http/Controllers/Admin/RankingController.php`

Rutas:

- `GET /admin/ranking`
- `GET /admin/ranking/{ranking}`
- `PATCH /admin/ranking/recalcular`

El recalculo ordena por:

1. `puntos_totales` desc
2. `aciertos_exactos` desc
3. `aciertos_resultado` desc

Luego actualiza `posicion_actual` sin inventar puntos.

### Premios

Controlador:

`app/Http/Controllers/Admin/PremioController.php`

Estados:

- `activo`
- `inactivo`
- `entregado`

Incluye listado, crear, editar, ver, activar, desactivar y marcar entregado.

### Notificaciones

Controlador:

`app/Http/Controllers/Admin/NotificacionController.php`

Estados:

- `pendiente`
- `enviada`
- `leida`
- `cancelada`

Incluye listado, crear, editar, ver, cancelar y marcar enviada.

## Vistas reutilizables

Se crearon vistas genericas para evitar duplicacion:

- `resources/views/admin/crud/index.blade.php`
- `resources/views/admin/crud/form.blade.php`
- `resources/views/admin/crud/show.blade.php`
- `resources/views/admin/crud/partials/actions.blade.php`

Estas vistas reciben configuracion desde cada controlador: titulo, subtitulo, ruta base, campos, columnas, filtros y acciones.

Vistas especificas que se mantienen:

- `resources/views/admin/dashboard.blade.php`
- `resources/views/admin/codigos_qr/index.blade.php`
- `resources/views/admin/codigos_qr/show.blade.php`
- `resources/views/admin/usuarios/index.blade.php`
- `resources/views/admin/usuarios/show.blade.php`

## Modelos actualizados

Se completaron fillables, casts y relaciones en:

- `Partido`
- `Prediccion`
- `Notificacion`
- `Premio`
- `Ranking`

Los modelos `Equipo` y `Liga` ya tenian tabla, primary key y fillable adecuados.

## Dashboard administrativo

Archivo:

`resources/views/admin/dashboard.blade.php`

Muestra:

- Total usuarios.
- Usuarios activos.
- Admins activos.
- QRs totales, disponibles, usados, bloqueados y deshabilitados.
- Equipos activos.
- Ligas activas.
- Partidos programados.
- Predicciones registradas.
- Notificaciones pendientes.
- Estado de QR.
- Top ranking.
- Ultimos usuarios.
- Ultimos QRs.
- Proximos partidos.
- Accesos rapidos a todos los modulos.

## CSS agregado

Archivo:

`public/css/landing.css`

Se agregaron overrides finales para:

- `.admin-shell`
- `.admin-sidebar`
- `.admin-main`
- `.admin-content`
- `.admin-topbar`
- `.admin-brand`
- `.admin-sidebar-section`
- `.admin-sidebar-title`
- `.admin-sidebar-link`
- `.admin-page-header`
- `.admin-kpi-grid`
- `.admin-card`
- `.admin-table-wrapper`
- `.admin-table`
- `.admin-form-grid`
- `.admin-form-inline`
- `.admin-input`
- `.admin-select`
- `.admin-actions`
- `.admin-button`
- `.status-badge`
- `.role-badge`
- `.admin-empty-state`
- `.admin-alert`
- `.qr-miniature`
- `.qr-card-grid`
- `.qr-card`

## Eliminacion logica

No se agregaron rutas `DELETE` ni llamadas `delete()` en controladores admin para:

- users
- codigos_qr
- equipos
- ligas
- partidos
- predicciones
- ranking
- premios
- notificaciones

Las bajas se hacen cambiando estados.

Nota: existen rutas `DELETE` fuera del admin para dejar de seguir equipos/ligas en tablas pivote de preferencias de usuario. No pertenecen a los CRUDs administrativos ni borran los registros principales listados arriba.

## Validacion ejecutada

Se ejecuto:

```bash
php -l app/Http/Controllers/Admin/EquipoController.php
php -l app/Http/Controllers/Admin/LigaController.php
php -l app/Http/Controllers/Admin/PartidoController.php
php -l app/Http/Controllers/Admin/PrediccionController.php
php -l app/Http/Controllers/Admin/RankingController.php
php -l app/Http/Controllers/Admin/PremioController.php
php -l app/Http/Controllers/Admin/NotificacionController.php
php -l app/Models/Partido.php
php -l app/Models/Prediccion.php
php -l app/Models/Notificacion.php
php -l app/Models/Premio.php
php artisan route:list --path=admin
php artisan view:cache
php artisan view:clear
```

Resultados:

- Sin errores de sintaxis.
- Se listaron 66 rutas admin.
- Las vistas Blade compilaron correctamente.
- Se limpio el cache de vistas al final.

## Pruebas manuales

1. Login como admin.
2. Entrar a `/admin`.
3. Confirmar sidebar alineada a la izquierda.
4. Confirmar topbar correctamente alineada.
5. Revisar dashboard resumen.
6. Entrar a usuarios y probar activar/desactivar/bloquear/cambiar rol.
7. Entrar a codigos QR y probar generar, bloquear, reactivar, deshabilitar y restaurar.
8. Entrar a equipos y crear/editar/desactivar.
9. Entrar a ligas y crear/editar/desactivar.
10. Entrar a partidos y crear/editar/cancelar/suspender/finalizar.
11. Entrar a predicciones y editar/anular/restaurar.
12. Entrar a ranking y recalcular.
13. Entrar a premios y crear/editar/desactivar/marcar entregado.
14. Entrar a notificaciones y crear/editar/cancelar/marcar enviada.
15. Confirmar que no se borra fisicamente ningun registro principal.
16. Confirmar que usuario normal no entra a admin.
17. Confirmar que landing y dashboard usuario siguen funcionando.
