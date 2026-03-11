# Sistema de Evaluacion 180 - UECR

Aplicacion PHP para evaluacion 180 del personal institucional, construida sobre la misma base tecnica y visual de `becas_system` y conectada a la base `admision2627`.

## Accesos

- Colaborador: `public/index.php`
- Panel administrativo: `admin/login.php`
- API basica: `api/index.php`

## Credenciales iniciales

- Administrador fijo:
  - Usuario: `admin`
  - Contrasena: `admin123`
- Colaboradores:
  - Usuario: su cedula
  - Contrasena: su misma cedula

## Configuracion local sensible

- No suba secretos al repositorio.
- Para OAuth de correo use `config/local.php` basado en `config/local.php.example`, o variables de entorno `EVAL180_OAUTH_CLIENT_ID`, `EVAL180_OAUTH_CLIENT_SECRET` y `EVAL180_OAUTH_REFRESH_TOKEN`.

## Lo que hace el sistema

- Toma colaboradores activos desde `empleado` (`ESTADOEMPLEADO_EPL = 'ACTIVO'`).
- Sugiere docentes desde `profesor`, pero permite marcar docentes de forma masiva o individual por periodo.
- Permite clasificar por area de instrumento:
  - Docente
  - Administrativo
  - Bienestar Estudiantil
  - Apoyo y Mantenimiento
  - Directivo
- Permite asignar un superior a cada colaborador por periodo.
- Gestiona autoevaluacion y evaluacion del superior.
- Calcula resultado institucional con formula:
  - Superior 60%
  - Autoevaluacion 40%
- Permite configurar por periodo:
  - Fechas de apertura y cierre
  - Estado del proceso
  - Escala de valoracion propia del periodo
  - Ponderaciones por dimension
  - Preguntas por area y dimension
- Normaliza los resultados a `0-100` para comparar periodos con escalas distintas.
- Bloquea cambios de escala cuando ya existen evaluaciones enviadas en el periodo, para no alterar la medicion.

## Base de datos

- El esquema del modulo esta en `database/schema.sql`.
- El sistema crea y usa tablas con prefijo `eval180_`.

## Estado inicial cargado

- Se importo el esquema en `admision2627`.
- Se sembro el instrumento base del manual para el periodo activo.
- Se sincronizaron los colaboradores activos del periodo configurado.

## Estructura

- `admin/`: panel administrativo
- `public/`: acceso y evaluaciones del colaborador
- `core/`: autenticacion, base de datos, mailer y logica del negocio
- `templates/`: layouts y correos
- `database/`: esquema SQL
