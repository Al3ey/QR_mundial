# Modulo admin de usuarios y codigos QR

## Resumen

Se amplio el panel de administracion para manejar codigos QR reales y usuarios registrados por QR, sin cambiar el flujo publico existente:

- El registro sigue entrando por `/registro-qr/{token}`.
- La validacion sigue usando `token_hash`.
- El token original solo se guarda cifrado con `Crypt::encryptString($token)`.
- No se agrego registro publico normal.
- Los roles oficiales siguen siendo `admin` y `usuario`.

## Paquete QR usado

Se instalo por Composer:

```bash
composer require endroid/qr-code
```

Se eligio `endroid/qr-code` por compatibilidad con la version actual de PHP/Laravel del proyecto. La imagen generada se guarda como SVG para mantener calidad de impresion.

## Migracion agregada

Archivo:

`database/migrations/2026_05_13_120000_add_admin_qr_fields_to_codigos_qr_table.php`

Campos nuevos en `codigos_qr`:

- `token_encriptado`: texto nullable con el token cifrado.
- `ruta_imagen_qr`: string nullable con la ruta relativa en el disco public.
- `generado_por`: foreign id nullable hacia `users`.
- `fecha_generacion`: timestamp nullable.

## Generacion de QR real

Controlador modificado:

`app/Http/Controllers/Admin/CodigoQrController.php`

Al generar:

1. Se valida `cantidad` con minimo 1 y maximo 100.
2. Se crea un token aleatorio seguro.
3. Se guarda `token_hash = hash('sha256', $token)`.
4. Se guarda `token_encriptado = Crypt::encryptString($token)`.
5. Se genera la URL completa `url('/registro-qr/'.$token)`.
6. Se genera un SVG real con `Endroid\QrCode\Writer\SvgWriter`.
7. Se guarda en `storage/app/public/qrs/{codigo}.svg`.
8. Se guarda `ruta_imagen_qr = qrs/{codigo}.svg`.
9. Se marca `estado = disponible`.
10. Se registra `generado_por` y `fecha_generacion`.

Ruta publica esperada:

`/storage/qrs/{codigo}.svg`

El enlace publico de storage se creo con:

```bash
php artisan storage:link
```

## Rutas nuevas

Todas estan protegidas por `auth` y middleware `admin`.

### Codigos QR

- `GET /admin/codigos-qr`
- `POST /admin/codigos-qr/generar`
- `GET /admin/codigos-qr/{codigoQr}`
- `GET /admin/codigos-qr/{codigoQr}/descargar`
- `PATCH /admin/codigos-qr/{codigoQr}/bloquear`
- `PATCH /admin/codigos-qr/{codigoQr}/reactivar`
- `DELETE /admin/codigos-qr/{codigoQr}`

### Usuarios

- `GET /admin/usuarios`
- `GET /admin/usuarios/{user}`
- `PATCH /admin/usuarios/{user}/estado`
- `PATCH /admin/usuarios/{user}/rol`
- `DELETE /admin/usuarios/{user}`

## Reglas QR

- `estado` valido: `disponible`, `usado`, `bloqueado`.
- Descargar solo si existe `ruta_imagen_qr` y el archivo existe en storage.
- Bloquear solo si el QR esta `disponible`.
- Reactivar solo si esta `bloqueado` y no tiene `id_usuario`.
- No se puede reactivar un QR usado.
- No se puede eliminar un QR usado.
- Solo se puede eliminar un QR disponible o bloqueado sin usuario.
- Se evitan duplicados de `codigo` y `token_hash` al generar.

## Modelo CodigoQr

Archivo modificado:

`app/Models/CodigoQr.php`

Se agregaron fillables:

- `token_encriptado`
- `ruta_imagen_qr`
- `generado_por`
- `fecha_generacion`

Se agregaron casts:

- `fecha_generacion`
- `fecha_uso`

Relaciones:

- `usuario()`
- `generadoPor()`

Metodo nuevo:

- `imagenUrl()`

Se mantiene:

- `estaDisponible()`

## Modulo de usuarios

Controlador creado:

`app/Http/Controllers/Admin/UsuarioController.php`

Vistas creadas:

- `resources/views/admin/usuarios/index.blade.php`
- `resources/views/admin/usuarios/show.blade.php`

Funciones:

- Listar usuarios.
- Buscar por nombre, apellidos, correo, CI o telefono.
- Filtrar por rol `admin` o `usuario`.
- Filtrar por estado `activo`, `inactivo` o `bloqueado`.
- Ver detalle de usuario.
- Cambiar estado.
- Cambiar rol.
- Eliminar solo si no tiene QR usado ni predicciones.

Reglas de seguridad:

- El admin autenticado no puede eliminarse a si mismo.
- El admin autenticado no puede bloquearse a si mismo.
- No se puede dejar el sistema sin ningun admin activo.
- No se crean usuarios desde el panel admin.

## Vistas y layout

Layout creado:

`resources/views/layouts/admin.blade.php`

Vistas QR:

- `resources/views/admin/codigos_qr/index.blade.php`
- `resources/views/admin/codigos_qr/show.blade.php`

Estilos agregados al final de:

`public/css/landing.css`

Clases nuevas relevantes:

- `.admin-shell`
- `.admin-card`
- `.admin-actions`
- `.admin-table-wrapper`
- `.admin-filter-bar`
- `.status-badge`
- `.role-badge`
- `.qr-preview`
- `.qr-card-grid`
- `.qr-card`
- `.admin-form-inline`
- `.admin-button-danger`
- `.admin-button-warning`
- `.admin-button-success`

## Pruebas manuales sugeridas

1. Ejecutar migraciones con el stack Sail del proyecto activo.
2. Login como admin.
3. Entrar a `/admin/codigos-qr`.
4. Generar 1 QR.
5. Confirmar que aparece imagen SVG real.
6. Abrir la URL del QR.
7. Registrar un usuario con ese QR.
8. Confirmar que el QR cambia a `usado`.
9. Confirmar que el QR usado no puede reactivarse.
10. Descargar el QR.
11. Entrar a `/admin/usuarios`.
12. Buscar usuario por nombre/correo/CI/telefono.
13. Cambiar estado de usuario.
14. Cambiar rol de usuario.
15. Confirmar que un usuario normal no puede entrar a `/admin/usuarios`.
16. Confirmar que el admin no puede eliminarse o bloquearse a si mismo.
17. Confirmar que no se puede dejar el sistema sin admin activo.

## Validacion ejecutada en esta sesion

Se ejecuto:

```bash
php artisan storage:link
php artisan route:list --path=admin
php -l app/Http/Controllers/Admin/CodigoQrController.php
php -l app/Http/Controllers/Admin/UsuarioController.php
php -l app/Models/CodigoQr.php
php -l app/Models/User.php
```

Resultado:

- El enlace `public/storage` quedo conectado con `storage/app/public`.
- Las 12 rutas admin nuevas aparecen correctamente.
- No hay errores de sintaxis en controladores ni modelos modificados.

Nota: `php artisan optimize:clear` limpio config pero fallo al limpiar cache porque el comando se ejecuto fuera de la red Docker donde existe el host `pgsql`. Debe correr dentro del Sail activo del proyecto para completar esa parte.
