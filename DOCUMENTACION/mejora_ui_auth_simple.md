# Mejora UI auth simple

## Vistas redisenadas

- `resources/views/auth/login.blade.php`
- `resources/views/auth/registro_qr.blade.php`
- `resources/views/auth/qr_usado.blade.php`

El rediseño reemplaza las pantallas cargadas por formularios centrados, limpios y profesionales.

## Clases CSS agregadas

Se agrego un bloque al final de `public/css/landing.css` para no romper la landing ni las pantallas existentes.

Clases principales:

- `.auth-simple-page`
- `.auth-simple-card`
- `.auth-logo`
- `.auth-title`
- `.auth-subtitle`
- `.auth-badge-row`
- `.auth-badge`
- `.auth-badge-success`
- `.auth-form`
- `.auth-field`
- `.auth-label`
- `.auth-input`
- `.auth-password-wrapper`
- `.auth-password-toggle`
- `.auth-help`
- `.auth-error-box`
- `.auth-button`
- `.auth-link`
- `.auth-footer-text`

## JS agregado o ajustado

En `public/js/landing.js` se mantiene el comportamiento sin frameworks:

- Toggle de contrasena para botones con `data-password-toggle`.
- Compatibilidad con `.auth-password-wrapper`.
- Loading visual al enviar formularios con `data-auth-form`.
- Validacion visual ligera de telefono con `data-phone-input`.

## Logica mantenida intacta

No se modifico:

- `LoginController`
- `RegistroQrController`
- Middleware
- Rutas
- Migraciones
- Seeders
- Generacion de QR
- Registro por QR
- Login/logout
- Roles

El registro publico normal sigue sin existir. El registro sigue funcionando solo desde `/registro-qr/{token}`.

## Como probar login

1. Abrir `/login`.
2. Confirmar que se ve una card central simple.
3. Probar el boton `Ver/Ocultar` de contrasena.
4. Probar login correcto.
5. Probar login incorrecto y revisar la caja de errores.

## Como probar registro QR

1. Iniciar sesion como admin.
2. Generar un QR desde el panel admin.
3. Abrir la URL `/registro-qr/{token}`.
4. Confirmar formulario central limpio.
5. Verificar que nombre y apellidos se convierten a mayusculas.
6. Verificar telefono con `maxlength="8"` y patron `[67][0-9]{7}`.
7. Registrar usuario y confirmar redireccion al dashboard.

## Como probar QR usado

1. Volver a abrir el mismo `/registro-qr/{token}` ya usado.
2. Confirmar la card simple con el mensaje `Este QR ya fue utilizado`.
3. Probar el boton `Iniciar sesión`.
4. Probar el link `Volver al inicio`.
