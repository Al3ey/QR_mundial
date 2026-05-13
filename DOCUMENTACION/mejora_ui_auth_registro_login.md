# Mejora UI auth, registro QR y login

## Archivos modificados

- `resources/views/auth/registro_qr.blade.php`
- `resources/views/auth/login.blade.php`
- `resources/views/auth/qr_usado.blade.php`
- `public/css/landing.css`
- `public/js/landing.js`

No se modificaron controladores, middleware, migraciones, seeders, rutas ni la logica base de QR, login, logout o roles.

## Cambios visuales en registro QR

- Nueva pantalla premium con fondo oscuro, gradientes, luces de estadio y lineas de cancha.
- Layout en dos columnas:
  - Panel izquierdo con explicacion del QR, codigo visible y badges.
  - Panel derecho con formulario de registro.
- Titulo: `Registro exclusivo por QR`.
- Subtitulo: `Completa tus datos para activar tu acceso al juego de predicciones`.
- Muestra `Código: QR-XXXX` usando `$codigoQr->codigo`.
- Badges visuales:
  - `QR válido`
  - `Acceso único`
  - `Solo se puede usar una vez`
- Mantiene el formulario original:
  - `method="POST"`
  - `action="{{ route('registro.qr.store', $token) }}"`
  - `@csrf`
- Mantiene `old()` en los campos.
- No agrega registro publico.

## Cambios visuales en login

- Nueva pantalla oscura premium con gradientes tipo estadio.
- Card moderna con marca textual `Mundial QR`.
- Elemento visual de marcador y copa hecho con CSS.
- Titulo: `Iniciar sesión`.
- Subtitulo: `Entra a tu cuenta y continúa con tus predicciones`.
- Campos amplios para correo y contrasena.
- Boton principal: `Entrar al juego`.
- Link: `Volver al inicio`.
- Nota visible: `El registro solo está disponible mediante QR`.
- Caja visual para errores de validacion, credenciales incorrectas o usuario inactivo/bloqueado.
- No se agrego link ni boton de crear cuenta.

## Cambios visuales en QR usado

- Nueva pantalla con fondo oscuro, glow rojo y lineas de cancha.
- Card central con icono de candado.
- Titulo: `Este QR ya fue utilizado`.
- Texto: `El código QR ya está asociado a una cuenta y no puede volver a utilizarse`.
- Botones:
  - `Volver al inicio`
  - `Iniciar sesión`

## Clases CSS agregadas

Se agregaron clases al final de `public/css/landing.css`, respetando las variables visuales existentes:

- `.auth-screen`
- `.auth-background`
- `.auth-layout`
- `.auth-brand`
- `.auth-card`
- `.auth-card-wide`
- `.auth-side-panel`
- `.auth-form-panel`
- `.auth-title`
- `.auth-subtitle`
- `.auth-badge`
- `.auth-badge-success`
- `.auth-badge-warning`
- `.auth-input-group`
- `.auth-input`
- `.auth-help`
- `.auth-error-box`
- `.auth-actions`
- `.auth-submit`
- `.auth-secondary-link`
- `.auth-qr-preview`
- `.auth-qr-code-card`
- `.auth-feature-list`
- `.password-toggle`
- `.qr-used-card`
- `.auth-glow`
- `.stadium-light`
- `.pitch-lines`

## JS agregado

En `public/js/landing.js` se agrego comportamiento sin frameworks:

- Toggle para mostrar/ocultar contrasena.
- Estado visual de loading al enviar formularios de auth.
- Validacion visual ligera del telefono:
  - Si cumple `[67][0-9]{7}`, marca el input como valido.
  - Si no cumple, lo marca como invalido.
- Limpieza del telefono para permitir solo digitos y maximo 8 caracteres.

## Validaciones visuales

- Nombre y apellidos se convierten visualmente a mayusculas con `oninput`.
- Los inputs de nombre y apellidos usan `text-transform: uppercase`.
- Telefono celular:
  - `maxlength="8"`
  - `pattern="[67][0-9]{7}"`
  - `placeholder="Ej: 71234567"`
  - Ayuda: `Debe iniciar con 6 o 7 y tener 8 dígitos`.
- Contrasena:
  - Ayuda visual: `Mínimo 8 caracteres`.
  - Boton `Ver/Ocultar`.

## Pruebas manuales recomendadas

1. Abrir `/` y confirmar que la landing no se rompio.
2. Abrir `/login` y revisar la nueva UI.
3. Probar login con admin.
4. Probar login con usuario normal.
5. Probar contrasena incorrecta y revisar la caja de error.
6. Probar usuario inactivo o bloqueado, si existe.
7. Entrar al panel admin y generar un QR.
8. Abrir la URL `/registro-qr/{token}` generada.
9. Confirmar que aparece la pantalla premium de registro QR.
10. Completar el registro.
11. Confirmar redireccion al dashboard.
12. Volver a abrir el mismo QR y confirmar pantalla `Este QR ya fue utilizado`.
13. Confirmar que `/register` no existe.
14. Confirmar que dashboard usuario y panel admin siguen cargando.

## Nota importante

No se creo registro publico normal. El registro sigue funcionando unicamente desde `/registro-qr/{token}` con un QR valido generado por el administrador.
