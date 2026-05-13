# Módulo Dashboard Usuario y Preferencias

## Alcance

El dashboard del usuario ahora trabaja con los equipos reales cargados por el seeder `EquiposMundial2026Seeder`.

Los datos de selecciones, torneos y seguimientos ya no se definen como arreglos quemados en Blade. La pantalla consume registros desde:

- `equipos`
- `ligas`
- `equipo_ligas`
- `seguimientos_equipos`
- `seguimientos_ligas`
- `users`

## Migración agregada

Se creó una migración nueva para agregar `users.id_equipo_favorito`:

- Campo nullable.
- Llave foránea hacia `equipos.id_equipo`.
- `nullOnDelete()` para no bloquear la eliminación de equipos.

No se modificaron migraciones antiguas.

## Rutas agregadas

Todas las rutas están protegidas con `auth`:

- `GET /dashboard` - muestra el panel del usuario.
- `PATCH /usuario/equipo-favorito` - guarda la selección favorita.
- `POST /usuario/seguir-equipo` - sigue un equipo.
- `DELETE /usuario/seguir-equipo/{equipo}` - deja de seguir un equipo.
- `POST /usuario/seguir-liga` - sigue una liga o torneo.
- `DELETE /usuario/seguir-liga/{liga}` - deja de seguir una liga o torneo.

Los route model bindings funcionan con las llaves personalizadas:

- `Equipo`: `id_equipo`
- `Liga`: `id_liga`

## Controladores

### DashboardController

`DashboardController@index` carga:

- Usuario autenticado.
- Ranking del usuario si existe.
- Cantidad de predicciones.
- Cantidad de notificaciones pendientes.
- Equipos activos ordenados por nombre.
- Ligas activas ordenadas por nombre.
- Equipo favorito del usuario.
- Equipos seguidos.
- Ligas seguidas.
- Últimas notificaciones.

Si no hay equipos, la vista muestra: "Aún no hay equipos registrados."

Si no hay ligas, la vista muestra: "Aún no hay torneos disponibles."

### PreferenciaController

Se creó `App\Http\Controllers\Usuario\PreferenciaController`.

Métodos:

- `actualizarEquipoFavorito(Request $request)`: valida `id_equipo_favorito` nullable y existente en equipos activos, luego actualiza `users.id_equipo_favorito`.
- `seguirEquipo(Request $request)`: valida `id_equipo`, registra el seguimiento con `firstOrCreate` y usa `auth()->id()`.
- `dejarEquipo(Equipo $equipo)`: elimina solo el seguimiento que pertenece al usuario autenticado.
- `seguirLiga(Request $request)`: valida `id_liga`, registra el seguimiento con `firstOrCreate` y usa `auth()->id()`.
- `dejarLiga(Liga $liga)`: elimina solo el seguimiento que pertenece al usuario autenticado.

## Relaciones agregadas

### User

- `equipoFavorito()`
- `equiposSeguidos()`
- `ligasSeguidas()`
- `ranking()`
- `predicciones()`
- `notificaciones()`

### Equipo

- Tabla: `equipos`
- Primary key: `id_equipo`
- Fillable: `nombre`, `codigo_fifa`, `bandera`, `estado`
- Relaciones: `seguidores()`, `partidosLocal()`, `partidosVisitante()`, `ligas()`

### Liga

- Tabla: `ligas`
- Primary key: `id_liga`
- Fillable: `nombre`, `descripcion`, `fecha_inicio`, `fecha_fin`, `estado`
- Relaciones: `equipos()`, `seguidores()`, `partidos()`

### SeguimientoEquipo

- Tabla: `seguimientos_equipos`
- Primary key: `id_seguimiento_equipo`
- Fillable: `id_usuario`, `id_equipo`, `fecha_seguimiento`

### SeguimientoLiga

- Tabla: `seguimientos_ligas`
- Primary key: `id_seguimiento_liga`
- Fillable: `id_usuario`, `id_liga`, `fecha_seguimiento`

También se configuraron nombres de tabla y primary keys para modelos usados por el dashboard:

- `Ranking`
- `Prediccion`
- `Notificacion`
- `Partido`

## Uso manual

### Elegir equipo favorito

1. Iniciar sesión como usuario normal.
2. Entrar a `/dashboard`.
3. En "Mi selección favorita", elegir un equipo activo del select.
4. Presionar "Guardar favorito".

Si el usuario ya tiene favorito, se muestra en una card destacada con bandera y nombre.

### Seguir equipos

1. En "Equipos que sigo", seleccionar un equipo del Mundial 2026.
2. Presionar "Seguir equipo".
3. El equipo aparece en la lista con bandera, nombre y código FIFA.

El sistema usa `firstOrCreate`, por lo que no duplica seguimientos del mismo usuario y equipo.

### Quitar equipos seguidos

1. En la lista de equipos seguidos, presionar "Quitar".
2. Solo se elimina el seguimiento del usuario autenticado.
3. No se eliminan seguimientos de otros usuarios.

### Seguir ligas

1. En "Torneos que sigo", seleccionar una liga activa.
2. Presionar "Seguir torneo".
3. La liga aparece en la lista de torneos seguidos.

### Quitar ligas seguidas

1. En la lista de torneos seguidos, presionar "Quitar".
2. Solo se elimina el seguimiento del usuario autenticado.

## Pruebas manuales sugeridas

1. Ejecutar el seeder si hace falta:
   `sail artisan db:seed --class=EquiposMundial2026Seeder`
2. Iniciar sesión como usuario normal.
3. Entrar a `/dashboard`.
4. Confirmar que aparecen equipos reales del Mundial 2026 en el select.
5. Seleccionar equipo favorito.
6. Seguir varios equipos.
7. Intentar seguir el mismo equipo dos veces y verificar que no se duplica.
8. Quitar un equipo seguido.
9. Seguir la liga "Copa Mundial 2026".
10. Quitar una liga seguida.
11. Confirmar que un usuario no puede modificar seguimientos de otro usuario.
12. Confirmar que el admin sigue entrando a `/admin/codigos-qr`.
13. Confirmar que el usuario no puede entrar a rutas admin.
