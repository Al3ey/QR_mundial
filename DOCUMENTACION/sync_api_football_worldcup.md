# Sincronizacion API-Football - Mundial 2026

## Requisitos previos

### 1. Crear cuenta en API-Football
- Ir a https://dashboard.api-football.com/
- Registrarse / Iniciar sesion
- Suscribirse al plan "Free" o superior (incluye 100 requests/dia)

### 2. Obtener API Key
- En el dashboard, ir a "API" o "Settings"
- Copiar la API Key (ej: `abc123def456...`)

### 3. Configurar `.env`
```env
APIFOOTBALL_KEY=tu_api_key_aqui
APIFOOTBALL_BASE_URL=https://v3.football.api-sports.io
```

### 4. Ejecutar migraciones
```bash
php artisan migrate
```

### 5. Sincronizacion inicial
```bash
php artisan worldcup:sync --full
```

---

## Resumen

Se implemento la sincronizacion automatica de datos del Mundial 2026 desde API-Football hacia la base de datos local, junto con un sistema de predicciones donde los usuarios pueden predecir resultados de partidos y obtener puntos.

## Arquitectura

```
API-Football (v3.football.api-sports.io)
         │
         ▼
   FootballService (solo consulta, sin sync automatico)
         │
         ├─► getTeams()
         ├─► getAllFixtures()
         ├─► getTodayFixtures()
         ├─► getFixturesByDate()
         └─► getYesterdayFixtures()
         │
         ▼
   Vistas (datos de API directamente)
         │
         │ Solamente via commands:
         ▼
   WorldCupSyncService
         │
         ├─► syncTeams()
         └─► syncMatches()
         │
         ▼
   Base de datos (partidos, equipos, predicciones)
```

---

## Archivos implementados

### Nuevos archivos

| Archivo | Descripcion |
|---------|-------------|
| `app/Services/WorldCupSyncService.php` | Servicio de sincronizacion de equipos y partidos |
| `app/Console/Commands/SyncWorldCupData.php` | Command para sincronizar datos del mundial |
| `app/Console/Commands/CalculatePrediccionPoints.php` | Command para calcular puntos de predicciones |
| `database/migrations/2026_05_23_000000_add_api_fields_to_partidos_and_equipos.php` | Campos API en partidos y equipos |
| `database/migrations/2026_05_23_000001_add_api_fields_to_predicciones.php` | Campo id_api_externo en predicciones |
| `resources/views/worldcup/index.blade.php` | Vista de partidos de hoy |
| `resources/views/worldcup/fixtures.blade.php` | Vista de todos los fixtures |
| `resources/views/worldcup/teams.blade.php` | Vista de equipos |
| `resources/views/worldcup/partials/prediction-modal.blade.php` | Modal para crear predicciones |

### Archivos modificados

| Archivo | Cambios |
|---------|---------|
| `app/Models/Partido.php` | `id_api_externo` fillable, `findByApiId()`, `mapStatusFromApi()` |
| `app/Models/Equipo.php` | `id_api_externo`, `logo`, `pais` fillable, `findByApiId()` |
| `app/Models/Prediccion.php` | `id_api_externo` fillable, `determinarResultado()`, `calcularPuntos()` |
| `app/Services/FootballService.php` | Sin sync automatico (solo consultas a API) |
| `app/Http/Controllers/WorldCupController.php` | `storePrediction()`, datos de partidos para vista |
| `routes/web.php` | Ruta para guardar predicciones |
| `routes/console.php` | Schedule para sync y calculo de puntos |

---

## Modelo de Predicciones

### Prediccion
```php
// Fillable
protected $fillable = [
    'id_usuario',
    'id_partido',
    'id_api_externo',
    'goles_local_predicho',
    'goles_visitante_predicho',
    'resultado_predicho',  // 'local', 'empate', 'visitante'
    'puntos_obtenidos',   // default 0
    'estado',             // 'registrada', 'calculada'
    'fecha_prediccion',
];

// Metodos estaticos
public static function determinarResultado(int $golesLocal, int $golesVisitante): string
// Retorna: 'local', 'visitante', 'empate'

public static function calcularPuntos(...): int
// Ver seccion de puntos
```

### Sistema de puntos

| Condicion | Puntos |
|-----------|--------|
| Marcador exacto | +5 |
| Ganador/Empate correcto | +3 |
| Diferencia de goles correcta (solo si diff != 0) | +1 |

**Ejemplos:**
- Predices 2-1, resultado real 2-1 → 5 puntos (marcador exacto)
- Predices 2-1, resultado real 2-0 → 4 puntos (ganador correcto + diferencia de 1)
- Predices 2-1, resultado real 3-1 → 3 puntos (ganador correcto)
- Predices 1-1, resultado real 2-2 → 4 puntos (empate correcto + diferencia de 1)
- Predices 1-1, resultado real 2-0 → 0 puntos

---

## Comandos

### worldcup:sync
```bash
# Sincronizar fixtures de hoy
php artisan worldcup:sync

# Sincronizar fixtures de fecha especifica
php artisan worldcup:sync --date=2026-06-11

# Sincronizacion completa (equipos + todos los fixtures)
php artisan worldcup:sync --full
```

### worldcup:calculate-points
```bash
# Calcular puntos de ayer (default)
php artisan worldcup:calculate-points

# Calcular puntos de fecha especifica
php artisan worldcup:calculate-points --date=2026-06-11
```

Este command:
1. Busca partidos finalizados de la fecha
2. Compara con predicciones registradas
3. Calcula puntos segun el sistema
4. Actualiza rankings
5. Recalcula posiciones

---

## Schedule (tareas automatizadas)

```php
// routes/console.php
Schedule::command('worldcup:sync --date=' . now()->format('Y-m-d'))->dailyAt('05:30');
Schedule::command('worldcup:calculate-points --date=' . now()->subDay()->format('Y-m-d'))->dailyAt('06:00');
Schedule::command('worldcup:sync --date=' . now()->subDay()->format('Y-m-d'))->dailyAt('23:00');
```

- **5:30 AM**: Sincroniza partidos del dia (prepara datos para usuarios)
- **6:00 AM**: Calcula puntos de partidos de ayer (ya finalizaron)
- **11:00 PM**: Refresca partidos de ayer (captura cambios finales)

---

## Vistas del Mundial

### /mundial (Partidos de hoy)
- Muestra partidos del dia desde API-Football
- Equipos con logos, nombres, horarios
- Estado del partido (NS=programado, FT=finalizado, etc.)
- Boton "Hacer prediccion" para partidos disponibles
- Modal con campos: goles local, goles visitante, resultado (select)

### /mundial/partidos (Todos los fixtures)
- Filtro por fecha
- Lista de todos los partidos
- Vista compacta

### /mundial/equipos
- Grid de equipos con logos
- Nombre, codigo FIFA, pais

---

## Rutas

```php
// Grupo auth
Route::prefix('mundial')->name('worldcup.')->group(function () {
    Route::get('/', ...)->name('index');
    Route::get('/partidos', ...)->name('fixtures');
    Route::get('/fecha', ...)->name('fixtures.date');
    Route::get('/ayer', ...)->name('yesterday');
    Route::get('/equipos', ...)->name('teams');
    Route::post('/prediccion', ...)->name('prediction.store');
});
```

---

## Mapeo de estados

| API-Football status | Base de datos estado |
|---------------------|----------------------|
| NS | programado |
| 1H, 2H, HT, ET, P | en_vivo |
| FT, AET, PEN | finalizado |
| SUSP | suspendido |
| CANC | cancelado |

---

## Flujo de predicciones

```
1. Schedule 5:30am → sincroniza partidos del dia a BD
       ↓
2. Usuario accede /mundial → ve partidos del dia (datos API)
       ↓
3. Click en partido (estado=NS, sin prediccion, dentro del plazo)
       ↓
4. Abre modal → usuario ingresa:
   - Goles local (numero)
   - Goles visitante (numero)
   - Resultado predicho (select: local/empate/visitante)
       ↓
5. Validacion: 5 min antes del partido
       ↓
6. storePrediction() → crea registro en BD
       ↓
7. Schedule 6am (dia siguiente) → calculate-points
       ↓
8. Compara predicciones vs resultados → asigna puntos
```

---

## Notas importantes

1. **Sin sync automatico en requests**: Los metodos `getTodayFixtures()`, `getYesterdayFixtures()`, `getFixturesByDate()` SOLO consultan la API, no sincronizan. Esto protege las 100 requests/dia del plan free.

2. **Rate limiting**: El schedule ejecuta sincronizaciones en horarios especificos para maximizar el uso eficiente de las peticiones.

3. **Partidos en BD**: Se usan para relacionar predicciones y almacenar resultados, pero las vistas muestran datos directos de la API.

4. **Validacion de tiempo**: Las predicciones solo se aceptan hasta 5 minutos antes del partido.

5. **Una prediccion por partido**: El usuario no puede editar ni crear otra prediccion para el mismo partido.

---

## Migraciones

### Tabla `partidos`
- `id_api_externo` BIGINT UNSIGNED NULL
- `UNIQUE INDEX` en `id_api_externo`
- `INDEX` en `(fecha_partido, id_liga)`

### Tabla `equipos`
- `id_api_externo` BIGINT UNSIGNED NULL
- `logo` VARCHAR(500) NULL
- `pais` VARCHAR(100) NULL

### Tabla `predicciones`
- `id_api_externo` BIGINT UNSIGNED NULL
- `INDEX` en `(id_usuario, id_api_externo)`

---

## Validacion de sintaxis

```bash
php -l app/Services/WorldCupSyncService.php
php -l app/Console/Commands/SyncWorldCupData.php
php -l app/Console/Commands/CalculatePrediccionPoints.php
php -l app/Models/Partido.php
php -l app/Models/Equipo.php
php -l app/Models/Prediccion.php
php -l app/Services/FootballService.php
php -l app/Http/Controllers/WorldCupController.php
php artisan worldcup:sync --help
php artisan worldcup:calculate-points --help
php artisan route:list --name=worldcup
```