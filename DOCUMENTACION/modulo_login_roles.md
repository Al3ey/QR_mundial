# Modulo de login y roles

## Controlador creado

Archivo:

- `app/Http/Controllers/Auth/LoginController.php`

Metodos implementados:

- `showLoginForm()`: muestra el formulario de inicio de sesion. Si el usuario ya esta autenticado, lo redirige segun su rol.
- `login(Request $request)`: valida email y password, autentica con `Auth::attempt()` exigiendo `estado = activo`, regenera la sesion y redirige por rol.
- `logout(Request $request)`: cierra la sesion de forma segura, invalida la sesion, regenera el token CSRF y redirige a `/`.

## Rutas creadas

En `routes/web.php`:

- `GET /login` con nombre `login`.
- `POST /login` con nombre `login.store`.
- `POST /logout` con nombre `logout` y middleware `auth`.

Rutas protegidas:

- `GET /dashboard` requiere `auth`.
- `GET /admin/codigos-qr` requiere `auth` y `admin`.
- `POST /admin/codigos-qr/generar` requiere `auth` y `admin`.

## Vista creada

Archivo:

- `resources/views/auth/login.blade.php`

La vista carga el estilo visual existente mediante:

- `public/css/landing.css`
- `public/js/landing.js`

Incluye:

- Titulo `Iniciar sesión`.
- Subtitulo `Entra a tu cuenta y continúa con tus predicciones`.
- Campo `email`.
- Campo `password`.
- Boton `Entrar al juego`.
- Link `Volver al inicio`.
- Mensajes de validacion y errores de acceso.
- Nota: `El registro solo está disponible mediante QR`.

No se agrego ningun boton ni enlace de registro publico.

## Middleware creado

Archivo:

- `app/Http/Middleware/VerificarAdmin.php`

Comportamiento:

- Si el visitante no esta autenticado, redirige a la ruta `login`.
- Si esta autenticado pero su rol no es `admin`, responde con `403`.
- Si su rol es `admin`, permite continuar.

Alias registrado en `bootstrap/app.php`:

```php
'admin' => \App\Http\Middleware\VerificarAdmin::class
```

## Redireccion por roles

Despues de iniciar sesion:

- Rol `admin`: redirige a `/admin/codigos-qr`.
- Rol `usuario`: redirige a `/dashboard`.

Si un usuario autenticado entra a `/login`, se aplica la misma redireccion por rol.

## Funcionamiento del logout

El logout solo funciona por `POST /logout`.

Flujo:

1. `Auth::logout()`.
2. `$request->session()->invalidate()`.
3. `$request->session()->regenerateToken()`.
4. Redireccion a `/`.

Se agrego cierre de sesion en el dashboard y en el panel admin.

## Pruebas manuales recomendadas

- Abrir `/` y confirmar que la landing carga correctamente.
- Abrir `/login` y confirmar que aparece el formulario.
- Iniciar sesion con admin y confirmar redireccion a `/admin/codigos-qr`.
- Iniciar sesion con usuario normal y confirmar redireccion a `/dashboard`.
- Intentar entrar a `/admin/codigos-qr` con usuario normal y confirmar error `403`.
- Intentar entrar a `/dashboard` sin sesion y confirmar redireccion a `/login`.
- Intentar entrar a `/admin/codigos-qr` sin sesion y confirmar redireccion a `/login`.
- Probar login con contrasena incorrecta y confirmar mensaje de credenciales incorrectas.
- Probar login con usuario `inactivo` o `bloqueado` y confirmar que el acceso se impide.
- Ejecutar logout y confirmar que vuelve a `/` y la sesion queda cerrada.

## Nota importante sobre registro

El registro publico normal no existe y no debe habilitarse. El unico flujo valido para crear usuarios normales es mediante un QR valido generado por el administrador.
