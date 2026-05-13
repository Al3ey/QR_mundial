# Modulo de onboarding de usuario

## Migracion agregada

Archivo:

- `database/migrations/2026_05_13_140000_add_onboarding_fields_to_users_table.php`

Campos agregados a `users`:

- `onboarding_completado` boolean default `false`
- `fecha_onboarding` timestamp nullable
- `recordatorio_prediccion_minutos` integer nullable
- `notifica_partido_cercano` boolean default `true`
- `notifica_partido_en_vivo` boolean default `true`
- `notifica_prediccion_pendiente` boolean default `true`
- `notifica_ranking` boolean default `true`

Tambien se actualizaron `fillable` y `casts` en `app/Models/User.php`.

## Controlador creado

Archivo:

- `app/Http/Controllers/Usuario/OnboardingController.php`

Metodos:

- `show()`: muestra el onboarding a usuarios normales pendientes. Redirige a dashboard si ya fue completado y al panel admin si el usuario es admin.
- `store(Request $request)`: valida y guarda preferencias iniciales.
- `skip(Request $request)`: marca onboarding como completado sin preferencias iniciales.

## Rutas creadas

En `routes/web.php`, protegidas con `auth`:

- `GET /onboarding` nombre `onboarding.show`
- `POST /onboarding` nombre `onboarding.store`
- `POST /onboarding/omitir` nombre `onboarding.skip`

## Vista creada

Archivo:

- `resources/views/usuario/onboarding.blade.php`

Contenido:

- Equipo favorito.
- Equipos a seguir.
- Ligas o torneos a seguir.
- Preferencias de notificaciones.
- Recordatorio de predicciones.
- Boton `Guardar preferencias`.
- Boton `Omitir por ahora`.

La vista usa `public/css/landing.css` y `public/js/landing.js`.

## Flujo despues del login

En `LoginController`:

- Rol `admin`: redirige a `admin.dashboard`.
- Rol `usuario` con `onboarding_completado = false`: redirige a `onboarding.show`.
- Rol `usuario` con `onboarding_completado = true`: redirige a `dashboard`.

En `RegistroQrController`:

- Luego de registrar por QR e iniciar sesion, redirige a `onboarding.show`.

## Campos guardados

En `users`:

- `id_equipo_favorito`
- `recordatorio_prediccion_minutos`
- `notifica_partido_cercano`
- `notifica_partido_en_vivo`
- `notifica_prediccion_pendiente`
- `notifica_ranking`
- `onboarding_completado`
- `fecha_onboarding`

## Relacion con equipos y ligas

El onboarding trabaja con datos reales:

- Equipos activos: `equipos.estado = activo`
- Ligas activas: `ligas.estado = activa`

Seguimientos:

- Equipos: relacion `equiposSeguidos()` sobre `seguimientos_equipos`
- Ligas: relacion `ligasSeguidas()` sobre `seguimientos_ligas`

Se usa `sync()` para evitar duplicados y respetar las claves unicas existentes.

## CSS agregado

Al final de `public/css/landing.css`:

- `.onboarding-page`
- `.onboarding-card`
- `.onboarding-header`
- `.onboarding-title`
- `.onboarding-subtitle`
- `.onboarding-step`
- `.onboarding-step-title`
- `.onboarding-grid`
- `.onboarding-option`
- `.onboarding-checkbox-card`
- `.onboarding-select`
- `.onboarding-actions`
- `.onboarding-button`
- `.onboarding-button-primary`
- `.onboarding-button-muted`
- `.onboarding-progress`
- `.onboarding-progress-bar`

## JS agregado

En `public/js/landing.js`:

- Estado visual para cards checkbox de onboarding.
- Busqueda rapida de equipos.
- Barra de progreso visual segun pasos con datos.

No se agregaron librerias externas.

## Como probar

1. Crear usuario mediante QR.
2. Confirmar que despues del registro redirige a `/onboarding`.
3. Seleccionar equipo favorito.
4. Seleccionar varios equipos a seguir.
5. Seleccionar Copa Mundial 2026 u otra liga activa.
6. Marcar notificaciones.
7. Elegir recordatorio.
8. Guardar preferencias.
9. Confirmar redireccion a `/dashboard`.
10. Confirmar que el dashboard muestra preferencias y no vuelve a onboarding al iniciar sesion.
11. Cerrar sesion e iniciar sesion nuevamente con el usuario.
12. Confirmar que admin no pasa por onboarding.
13. Confirmar que `/register` no existe y el registro publico normal no fue habilitado.

## Nota

No se modifico la generacion real de QR, middleware admin, panel admin, dashboard de usuario ni el registro publico. El registro sigue siendo exclusivamente mediante `/registro-qr/{token}`.
