# Modulo de inicio de sesion y landing

## Rutas creadas y protegidas

- `GET /`: landing publica del juego.
- `GET /login`: formulario de inicio de sesion.
- `POST /login`: valida credenciales e inicia sesion.
- `POST /logout`: cierra la sesion, invalida la sesion actual y redirige al inicio.
- `GET /dashboard`: panel basico del usuario, protegido con `auth`.
- `GET /admin/codigos-qr`: listado de codigos QR, protegido con `auth` y `admin`.
- `POST /admin/codigos-qr/generar`: generacion de codigos QR, protegido con `auth` y `admin`.

## Controlador creado

- `app/Http/Controllers/Auth/LoginController.php`

Responsabilidades:

- Mostrar el formulario de login.
- Validar `email` y `password`.
- Verificar que el usuario exista, la contrasena sea correcta y `estado` sea `activo`.
- Redirigir segun rol:
  - `admin` a `/admin/codigos-qr`.
  - `usuario` a `/dashboard`.
- Cerrar sesion de forma segura.

## Vistas creadas o actualizadas

- `resources/views/layouts/public.blade.php`: layout publico compartido.
- `resources/views/welcome.blade.php`: landing page publica tematizada estilo Mundial/futbol.
- `resources/views/auth/login.blade.php`: vista de inicio de sesion.
- `resources/views/dashboard.blade.php`: dashboard basico del usuario.
- `resources/views/admin/codigos_qr/index.blade.php`: panel QR con proteccion admin y logout.

Assets estaticos:

- `public/css/landing.css`
- `public/js/landing.js`

No se usa Vite, npm ni paquetes externos de frontend.

## Middleware usado

- `app/Http/Middleware/VerificarAdmin.php`
- Alias registrado en `bootstrap/app.php`:
  - `admin => App\Http\Middleware\VerificarAdmin::class`

Comportamiento:

- Si el visitante no esta autenticado, redirige a `/login`.
- Si esta autenticado pero no tiene rol `admin`, responde con error `403`.
- Las rutas `/admin/*` quedan dentro del grupo `auth` + `admin`.

## Flujo de login por rol

1. El usuario entra a `/login`.
2. Ingresa `email` y `password`.
3. El sistema valida credenciales.
4. El sistema exige `estado = activo`.
5. Si el rol es `admin`, redirige a `/admin/codigos-qr`.
6. Si el rol es `usuario`, redirige a `/dashboard`.

## Credenciales del admin seed

- Email: `admin@mundialqr.com`
- Password: `Admin123456`
- Rol: `admin`

## Pruebas manuales recomendadas

- Iniciar sesion con el admin y verificar acceso a `/admin/codigos-qr`.
- Iniciar sesion con un usuario normal y verificar acceso a `/dashboard`.
- Intentar entrar a `/admin/codigos-qr` como usuario normal y confirmar error `403`.
- Intentar entrar a `/dashboard` sin sesion y confirmar redireccion a `/login`.
- Intentar entrar a `/admin/codigos-qr` sin sesion y confirmar redireccion a `/login`.
- Probar login con contrasena incorrecta y confirmar mensaje de error.
- Cambiar `estado` de un usuario a `inactivo` o `bloqueado` y confirmar que no puede iniciar sesion.
- Confirmar que no existe registro publico en `/register`; el registro se mantiene solo mediante QR.
