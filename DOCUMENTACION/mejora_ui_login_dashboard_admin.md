# Mejora UI login, dashboard y panel admin

## Archivos modificados

- `resources/views/auth/login.blade.php`
- `resources/views/dashboard.blade.php`
- `resources/views/admin/codigos_qr/index.blade.php`
- `public/css/landing.css`

No se modificaron controladores, migraciones, seeders, middleware ni la logica de registro por QR.

## Mejoras visuales realizadas

### Login

- Pantalla premium con fondo oscuro, gradientes y textura tipo cancha.
- Tarjeta central con marca `Mundial QR`.
- Campo de correo y contrasena con estilos grandes y comodos.
- Boton principal `Entrar al juego`.
- Link `Volver al inicio`.
- Caja visual para errores de validacion, credenciales invalidas o usuario inactivo/bloqueado.
- Nota visible: `El registro solo está disponible mediante QR`.
- No se agrego registro publico.

### Dashboard de usuario

- Header simple con logo, enlace a la landing y logout por `POST`.
- Hero de bienvenida con estado de acceso QR.
- Cards visuales para futuras funciones:
  - Mis predicciones
  - Proximos partidos
  - Ranking
  - Equipos seguidos
  - Notificaciones
- Cada card incluye icono, titulo, descripcion y etiqueta `Proximamente`.
- Diseno responsive para celular y escritorio.

### Panel admin de codigos QR

- Header admin con navegacion a landing y logout por `POST`.
- Bloque principal: `Panel Admin - Códigos QR`.
- Subtitulo: `Genera, controla y revisa los accesos únicos del torneo`.
- Card moderna para generar QRs por cantidad.
- Cards para los QRs generados, con codigo, URL y boton para abrir.
- Tabla oscura responsive con:
  - Codigo
  - Estado
  - Usuario asociado
  - Fecha de uso
- Badges de estado:
  - `disponible`: verde
  - `usado`: dorado
  - `bloqueado`: rojo

## Clases CSS agregadas

Se agregaron estilos al final de `public/css/landing.css`, usando las variables existentes:

- `--color-primary`
- `--color-secondary`
- `--color-accent`
- `--color-surface`
- `--color-surface-elevated`
- `--color-border`

Clases principales:

- `.auth-page`
- `.auth-shell`
- `.auth-card`
- `.auth-form`
- `.auth-field`
- `.auth-error-box`
- `.auth-side-card`
- `.dashboard-page`
- `.dashboard-shell`
- `.dashboard-hero-panel`
- `.dashboard-grid`
- `.dashboard-card`
- `.admin-page`
- `.admin-shell`
- `.admin-header`
- `.admin-card`
- `.admin-generate-form`
- `.generated-qr-grid`
- `.generated-qr-card`
- `.admin-table`
- `.status-badge`
- `.status-disponible`
- `.status-usado`
- `.status-bloqueado`

## Como probar login

1. Abrir `/login`.
2. Confirmar que carga la pantalla oscura con tarjeta central.
3. Probar credenciales incorrectas y verificar la caja de error.
4. Probar usuario inactivo o bloqueado y verificar que no inicia sesion.
5. Iniciar sesion con admin y confirmar redireccion a `/admin/codigos-qr`.
6. Iniciar sesion con usuario normal y confirmar redireccion a `/dashboard`.

## Como probar dashboard

1. Iniciar sesion con un usuario normal.
2. Abrir `/dashboard`.
3. Confirmar bienvenida con nombre y apellido.
4. Revisar las cinco cards de funciones futuras.
5. Probar el boton `Volver al inicio`.
6. Probar `Cerrar sesión` y confirmar retorno a `/`.

## Como probar panel admin

1. Iniciar sesion con el admin.
2. Abrir `/admin/codigos-qr`.
3. Confirmar el header y el bloque `Panel Admin - Códigos QR`.
4. Generar `1` QR.
5. Confirmar que el QR generado aparece en una card con codigo, URL y boton.
6. Revisar la tabla de codigos y los badges de estado.
7. Probar `Cerrar sesión` y confirmar retorno a `/`.

## Nota importante

No se modifico la logica de QR ni roles. El registro publico sigue sin existir; los usuarios normales solo se registran mediante QR valido.
