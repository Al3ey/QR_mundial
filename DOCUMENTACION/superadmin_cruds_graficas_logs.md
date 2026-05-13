# Superadmin: CRUDs, graficas y auditoria

## Resumen

Se amplio el panel admin para funcionar como panel de Superadmin sin cambiar los roles internos (`admin` y `usuario`) ni romper login, logout, middleware admin, registro por QR o generacion real de QR.

El panel ahora incluye:

- CRUDs reales para modulos principales.
- Eliminacion logica por estados.
- Dashboard con graficas HTML/CSS.
- Actividad reciente.
- Modulo de logs/auditoria.
- Vistas especificas por modulo.
- Sidebar completo con enlaces funcionales.

## CRUDs implementados

### Equipos

Controlador:

`app/Http/Controllers/Admin/EquipoController.php`

Vistas:

- `resources/views/admin/equipos/index.blade.php`
- `resources/views/admin/equipos/create.blade.php`
- `resources/views/admin/equipos/edit.blade.php`
- `resources/views/admin/equipos/show.blade.php`

Rutas:

- `GET /admin/equipos`
- `GET /admin/equipos/crear`
- `POST /admin/equipos`
- `GET /admin/equipos/{equipo}`
- `GET /admin/equipos/{equipo}/editar`
- `PUT /admin/equipos/{equipo}`
- `PATCH /admin/equipos/{equipo}/activar`
- `PATCH /admin/equipos/{equipo}/desactivar`

Estados: `activo`, `inactivo`.

### Ligas

Controlador:

`app/Http/Controllers/Admin/LigaController.php`

Vistas:

- `resources/views/admin/ligas/index.blade.php`
- `resources/views/admin/ligas/create.blade.php`
- `resources/views/admin/ligas/edit.blade.php`
- `resources/views/admin/ligas/show.blade.php`

Estados: `activa`, `inactiva`.

### Partidos

Controlador:

`app/Http/Controllers/Admin/PartidoController.php`

Vistas:

- `resources/views/admin/partidos/index.blade.php`
- `resources/views/admin/partidos/create.blade.php`
- `resources/views/admin/partidos/edit.blade.php`
- `resources/views/admin/partidos/show.blade.php`

Acciones de estado:

- `PATCH /admin/partidos/{partido}/en-vivo`
- `PATCH /admin/partidos/{partido}/finalizar`
- `PATCH /admin/partidos/{partido}/suspender`
- `PATCH /admin/partidos/{partido}/cancelar`

Estados: `programado`, `en_vivo`, `finalizado`, `suspendido`, `cancelado`.

Cuando se finaliza un partido, queda con estado `finalizado` y listo para que un modulo posterior calcule puntos de predicciones.

### Premios

Controlador:

`app/Http/Controllers/Admin/PremioController.php`

Vistas:

- `resources/views/admin/premios/index.blade.php`
- `resources/views/admin/premios/create.blade.php`
- `resources/views/admin/premios/edit.blade.php`
- `resources/views/admin/premios/show.blade.php`

Estados: `activo`, `inactivo`, `entregado`.

### Notificaciones

Controlador:

`app/Http/Controllers/Admin/NotificacionController.php`

Vistas:

- `resources/views/admin/notificaciones/index.blade.php`
- `resources/views/admin/notificaciones/create.blade.php`
- `resources/views/admin/notificaciones/edit.blade.php`
- `resources/views/admin/notificaciones/show.blade.php`

Estados: `pendiente`, `enviada`, `leida`, `cancelada`.

Tipos sugeridos en formulario:

- `partido_cercano`
- `partido_en_vivo`
- `prediccion_pendiente`
- `ranking_actualizado`
- `premio`
- `general`

### Predicciones

Controlador:

`app/Http/Controllers/Admin/PrediccionController.php`

Vistas:

- `resources/views/admin/predicciones/index.blade.php`
- `resources/views/admin/predicciones/edit.blade.php`
- `resources/views/admin/predicciones/show.blade.php`

El admin no crea predicciones nuevas. Puede ver, editar puntos/estado, anular y restaurar.

Estados: `registrada`, `bloqueada`, `calculada`, `anulada`.

### Ranking

Controlador:

`app/Http/Controllers/Admin/RankingController.php`

Vistas:

- `resources/views/admin/ranking/index.blade.php`
- `resources/views/admin/ranking/show.blade.php`

Rutas:

- `GET /admin/ranking`
- `GET /admin/ranking/{ranking}`
- `PATCH /admin/ranking/recalcular`

El recalculo ordena por puntos y actualiza `posicion_actual`; no inventa puntos.

### Codigos QR y usuarios

Se mantuvo la generacion real de QR y la logica de registro por QR.

QR usa acciones logicas:

- Bloquear
- Reactivar
- Deshabilitar
- Restaurar
- Descargar

Usuarios usan acciones logicas:

- Activar
- Desactivar
- Bloquear
- Cambiar rol

No hay eliminacion fisica en administracion.

## Vistas reutilizables

Los CRUDs usan plantillas internas:

- `resources/views/admin/crud/index.blade.php`
- `resources/views/admin/crud/form.blade.php`
- `resources/views/admin/crud/show.blade.php`
- `resources/views/admin/crud/partials/actions.blade.php`

Cada modulo tiene vistas especificas que extienden estas plantillas para cumplir con rutas y organizacion por modulo.

## Dashboard con graficas

Vista:

`resources/views/admin/dashboard.blade.php`

Controlador:

`app/Http/Controllers/Admin/AdminDashboardController.php`

Se agregaron graficas HTML/CSS sin npm ni CDN:

- Estados QR.
- Usuarios por estado.
- Usuarios por rol.
- Partidos por estado.
- Predicciones por estado.
- Top ranking.

Tambien muestra:

- Ultimos QR generados.
- Ultimos usuarios registrados.
- Ultimas predicciones.
- Ultimas notificaciones.
- Proximos partidos.
- Accesos rapidos.

## Logs / auditoria

Migracion:

`database/migrations/2026_05_13_130000_create_auditoria_logs_table.php`

Modelo:

`app/Models/AuditoriaLog.php`

Servicio:

`app/Services/AuditoriaService.php`

Controlador:

`app/Http/Controllers/Admin/AuditoriaLogController.php`

Vistas:

- `resources/views/admin/logs/index.blade.php`
- `resources/views/admin/logs/show.blade.php`

Rutas:

- `GET /admin/logs`
- `GET /admin/logs/{log}`

Filtros:

- Usuario
- Modulo
- Accion
- Fecha desde
- Fecha hasta

El detalle muestra datos anteriores y nuevos en JSON.

## Acciones que generan logs

Usuarios:

- activar
- desactivar
- bloquear
- cambiar rol

QR:

- generar
- descargar
- bloquear
- reactivar
- deshabilitar
- restaurar

Equipos:

- crear
- actualizar
- activar
- desactivar

Ligas:

- crear
- actualizar
- activar
- desactivar

Partidos:

- crear
- actualizar
- en vivo
- finalizar
- suspender
- cancelar

Premios:

- crear
- actualizar
- activar
- desactivar
- marcar entregado

Notificaciones:

- crear
- actualizar
- cancelar
- marcar enviada

Predicciones:

- actualizar
- anular
- restaurar

Ranking:

- recalcular

## Eliminacion logica

No se agregaron llamadas `delete()` ni `forceDelete()` en controladores admin para:

- users
- codigos_qr
- equipos
- ligas
- partidos
- predicciones
- ranking
- premios
- notificaciones

Las bajas se hacen con cambios de estado.

Nota: siguen existiendo rutas `DELETE` fuera del admin para dejar de seguir equipos/ligas en tablas pivote de preferencias del usuario. No borran los registros principales del panel Superadmin.

## CSS agregado

Archivo:

`public/css/landing.css`

Se agregaron clases para:

- Formularios admin.
- Graficas de barras.
- JSON de auditoria.
- Detalles.
- Inputs, selects, textareas y errores.

Clases relevantes:

- `.admin-form-grid`
- `.admin-form-row`
- `.admin-form-group`
- `.admin-label`
- `.admin-input`
- `.admin-select`
- `.admin-textarea`
- `.admin-error`
- `.admin-detail-grid`
- `.admin-detail-item`
- `.admin-chart-card`
- `.admin-chart-bars`
- `.admin-chart-bar`
- `.admin-log-json`

## Validacion ejecutada

Comandos ejecutados:

```bash
./vendor/bin/sail artisan migrate
./vendor/bin/sail artisan optimize:clear
php artisan route:list --path=admin
php artisan view:cache
php artisan view:clear
php -l app/Services/AuditoriaService.php
php -l app/Http/Controllers/Admin/AuditoriaLogController.php
php -l app/Models/AuditoriaLog.php
php -l app/Http/Controllers/Admin/NotificacionController.php
php -l app/Http/Controllers/Admin/CodigoQrController.php
php -l app/Http/Controllers/Admin/UsuarioController.php
```

Resultados:

- `migrate` respondio: `Nothing to migrate`.
- `optimize:clear` completo correctamente.
- `route:list --path=admin` mostro 69 rutas.
- Blade compilo correctamente.
- No hubo errores de sintaxis en archivos revisados.

## Pruebas manuales

1. Login como admin.
2. Entrar a `/admin`.
3. Ver graficas y cards.
4. Crear, editar y desactivar equipo.
5. Crear, editar y desactivar liga.
6. Crear, editar, marcar en vivo, finalizar, suspender o cancelar partido.
7. Ver y anular/restaurar predicciones.
8. Recalcular ranking.
9. Crear, editar, desactivar y marcar premio entregado.
10. Crear, editar, cancelar y marcar notificacion enviada.
11. Administrar QR sin borrado fisico.
12. Administrar usuarios sin borrado fisico.
13. Entrar a `/admin/logs`.
14. Filtrar logs.
15. Ver detalle de log con JSON anterior/nuevo.
16. Confirmar que usuario normal no accede al admin.
17. Confirmar que landing, login, logout, registro QR y dashboard usuario siguen funcionando.
