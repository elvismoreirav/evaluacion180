<?php
/**
 * Logica de negocio de evaluacion 180
 */

class Evaluation180
{
    private static bool $schemaEnsured = false;

    public const AREA_DOCENTE = 'DOCENTE';
    public const AREA_ADMINISTRATIVO = 'ADMINISTRATIVO';
    public const AREA_BIENESTAR = 'BIENESTAR_ESTUDIANTIL';
    public const AREA_APOYO = 'APOYO_MANTENIMIENTO';
    public const AREA_DIRECTIVO = 'DIRECTIVO';

    public const TYPE_SELF = 'AUTO';
    public const TYPE_SUPERVISOR = 'SUPERIOR';

    public function __construct()
    {
        $this->ensureSchemaCompatibility();
        $this->ensureAreaCatalog();
    }

    public static function areaCatalog(): array
    {
        return [
            self::AREA_DOCENTE => [
                'nombre' => 'Personal Docente',
                'descripcion' => 'Instrumento para personal docente.',
                'orden' => 1,
            ],
            self::AREA_ADMINISTRATIVO => [
                'nombre' => 'Personal Administrativo',
                'descripcion' => 'Instrumento para personal administrativo.',
                'orden' => 2,
            ],
            self::AREA_BIENESTAR => [
                'nombre' => 'Personal Bienestar Estudiantil',
                'descripcion' => 'Instrumento para bienestar estudiantil.',
                'orden' => 3,
            ],
            self::AREA_APOYO => [
                'nombre' => 'Personal de Apoyo y Mantenimiento',
                'descripcion' => 'Instrumento para apoyo y mantenimiento.',
                'orden' => 4,
            ],
            self::AREA_DIRECTIVO => [
                'nombre' => 'Personal Directivo',
                'descripcion' => 'Instrumento para directivos.',
                'orden' => 5,
            ],
        ];
    }

    public static function defaultScaleDefinition(): array
    {
        return [
            [
                'valor' => 1.0,
                'etiqueta' => 'Insuficiente',
                'descripcion' => 'El desempeno no cumple el nivel esperado.',
                'orden' => 1,
            ],
            [
                'valor' => 2.0,
                'etiqueta' => 'En proceso de mejora',
                'descripcion' => 'Requiere acompanamiento y mejora.',
                'orden' => 2,
            ],
            [
                'valor' => 3.0,
                'etiqueta' => 'Satisfactorio',
                'descripcion' => 'Cumple con lo esperado para el cargo.',
                'orden' => 3,
            ],
            [
                'valor' => 4.0,
                'etiqueta' => 'Sobresaliente',
                'descripcion' => 'Supera de forma consistente lo esperado.',
                'orden' => 4,
            ],
        ];
    }

    public static function defaultManualDefinition(): array
    {
        return [
            self::AREA_DOCENTE => [
                'dimensions' => [
                    [
                        'name' => 'Formacion de la persona (4C)',
                        'weight' => 30,
                        'questions' => [
                            'Promueve en sus estudiantes actitudes de conciencia critica y reflexion.',
                            'Fomenta el desarrollo de competencias academicas con rigor y calidad.',
                            'Evidencia actitudes de respeto, empatia y acompanamiento.',
                            'Promueve compromiso social y responsabilidad en sus estudiantes.',
                        ],
                    ],
                    [
                        'name' => 'Implementacion de las Cuatro Transformaciones',
                        'weight' => 25,
                        'questions' => [
                            'Aplica metodologias activas y centradas en el estudiante.',
                            'Integra herramientas tecnologicas pertinentes al proceso pedagogico.',
                            'Planifica considerando evaluacion formativa.',
                            'Participa en procesos de innovacion institucional.',
                        ],
                    ],
                    [
                        'name' => 'Gestion pedagogica',
                        'weight' => 30,
                        'questions' => [
                            'Planifica oportunamente sus clases.',
                            'Cumple con entrega de planificaciones y documentos requeridos.',
                            'Evalua con criterios claros y coherentes.',
                            'Presenta resultados academicos acordes al nivel institucional.',
                        ],
                    ],
                    [
                        'name' => 'Compromiso institucional',
                        'weight' => 15,
                        'questions' => [
                            'Cumple con horarios y puntualidad.',
                            'Participa activamente en reuniones y actividades.',
                            'Mantiene comunicacion respetuosa con la comunidad educativa.',
                            'Cumple disposiciones institucionales.',
                        ],
                    ],
                ],
            ],
            self::AREA_ADMINISTRATIVO => [
                'dimensions' => [
                    [
                        'name' => 'Cumplimiento de funciones',
                        'weight' => 35,
                        'questions' => [
                            'Ejecuta sus funciones conforme a su perfil de cargo.',
                            'Cumple plazos establecidos.',
                            'Organiza adecuadamente su trabajo.',
                        ],
                    ],
                    [
                        'name' => 'Calidad del servicio',
                        'weight' => 30,
                        'questions' => [
                            'Atiende con respeto y eficiencia.',
                            'Resuelve situaciones con criterio y responsabilidad.',
                            'Mantiene confidencialidad en la informacion.',
                        ],
                    ],
                    [
                        'name' => 'Trabajo en equipo',
                        'weight' => 20,
                        'questions' => [
                            'Colabora con otras areas.',
                            'Mantiene comunicacion asertiva.',
                            'Contribuye al buen clima laboral.',
                        ],
                    ],
                    [
                        'name' => 'Compromiso institucional',
                        'weight' => 15,
                        'questions' => [
                            'Cumple normas internas.',
                            'Representa adecuadamente a la institucion.',
                            'Participa en actividades institucionales.',
                        ],
                    ],
                ],
            ],
            self::AREA_BIENESTAR => [
                'dimensions' => [
                    [
                        'name' => 'Gestion tecnica',
                        'weight' => 40,
                        'questions' => [
                            'Ejecuta procesos de acompanamiento oportunamente.',
                            'Registra adecuadamente intervenciones.',
                            'Aplica protocolos institucionales.',
                        ],
                    ],
                    [
                        'name' => 'Acompanamiento integral',
                        'weight' => 35,
                        'questions' => [
                            'Promueve cultura de cuidado y prevencion.',
                            'Mantiene comunicacion efectiva con familias.',
                            'Trabaja articuladamente con docentes y directivos.',
                        ],
                    ],
                    [
                        'name' => 'Compromiso institucional',
                        'weight' => 25,
                        'questions' => [
                            'Cumple normas internas.',
                            'Representa adecuadamente a la institucion.',
                            'Participa en actividades institucionales.',
                        ],
                    ],
                ],
            ],
            self::AREA_APOYO => [
                'dimensions' => [
                    [
                        'name' => 'Cumplimiento de funciones',
                        'weight' => 45,
                        'questions' => [
                            'Realiza sus tareas conforme a lo establecido.',
                            'Mantiene orden y limpieza adecuados.',
                            'Cumple horarios asignados.',
                        ],
                    ],
                    [
                        'name' => 'Responsabilidad',
                        'weight' => 30,
                        'questions' => [
                            'Maneja adecuadamente recursos asignados.',
                            'Respeta normas de convivencia.',
                            'Colabora cuando se requiere apoyo adicional.',
                        ],
                    ],
                    [
                        'name' => 'Compromiso institucional',
                        'weight' => 25,
                        'questions' => [
                            'Cumple normas internas.',
                            'Representa adecuadamente a la institucion.',
                            'Participa en actividades institucionales.',
                        ],
                    ],
                ],
            ],
            self::AREA_DIRECTIVO => [
                'dimensions' => [
                    [
                        'name' => 'Liderazgo',
                        'weight' => 40,
                        'questions' => [
                            'Orienta y acompana a su equipo.',
                            'Toma decisiones oportunas y fundamentadas.',
                            'Resuelve conflictos con criterio institucional.',
                        ],
                    ],
                    [
                        'name' => 'Gestion',
                        'weight' => 35,
                        'questions' => [
                            'Cumple metas establecidas.',
                            'Organiza adecuadamente su area.',
                            'Presenta informes oportunos y claros.',
                        ],
                    ],
                    [
                        'name' => 'Coherencia institucional',
                        'weight' => 25,
                        'questions' => [
                            'Promueve la identidad ignaciana.',
                            'Alinea su gestion al PEI.',
                            'Trabaja articuladamente con Direccion General.',
                        ],
                    ],
                ],
            ],
        ];
    }

    public function getAvailablePeriods(): array
    {
        return Database::fetchAll(
            "SELECT p.serial_per,
                    p.nombre_per,
                    p.codigo_per,
                    p.activo_per,
                    p.fecini_per,
                    p.fecfin_per,
                    ep.serial_cfg,
                    ep.estado_cfg
             FROM periodo p
             LEFT JOIN eval180_periodos ep ON ep.serial_per = p.serial_per
             ORDER BY p.serial_per DESC"
        );
    }

    public function getActiveAcademicPeriod(): ?array
    {
        return Database::fetchOne(
            "SELECT *
             FROM periodo
             WHERE activo_per IN ('SI', 'ACTIVO')
             ORDER BY serial_per DESC
             LIMIT 1"
        );
    }

    public function getConfiguredPeriod(int $serialPer): ?array
    {
        return Database::fetchOne(
            "SELECT p.*,
                    ep.serial_cfg,
                    ep.fecha_inicio_autoevaluacion,
                    ep.fecha_fin_autoevaluacion,
                    ep.fecha_inicio_supervisor,
                    ep.fecha_fin_supervisor,
                    ep.estado_cfg,
                    ep.observacion_cfg
             FROM periodo p
             LEFT JOIN eval180_periodos ep ON ep.serial_per = p.serial_per
             WHERE p.serial_per = ?
             LIMIT 1",
            [$serialPer]
        );
    }

    public function ensurePeriodConfigured(int $serialPer): void
    {
        $this->ensureAreaCatalog();

        $period = Database::fetchOne(
            "SELECT *
             FROM periodo
             WHERE serial_per = ?
             LIMIT 1",
            [$serialPer]
        );

        if (!$period) {
            throw new InvalidArgumentException('Periodo no encontrado.');
        }

        $configured = Database::fetchOne(
            "SELECT serial_cfg
             FROM eval180_periodos
             WHERE serial_per = ?
             LIMIT 1",
            [$serialPer]
        );

        if (!$configured) {
            Database::insert('eval180_periodos', [
                'serial_per' => $serialPer,
                'fecha_inicio_autoevaluacion' => !empty($period['fecini_per']) ? $period['fecini_per'] . ' 00:00:00' : null,
                'fecha_fin_autoevaluacion' => !empty($period['fecfin_per']) ? $period['fecfin_per'] . ' 23:59:59' : null,
                'fecha_inicio_supervisor' => !empty($period['fecini_per']) ? $period['fecini_per'] . ' 00:00:00' : null,
                'fecha_fin_supervisor' => !empty($period['fecfin_per']) ? $period['fecfin_per'] . ' 23:59:59' : null,
                'estado_cfg' => 'BORRADOR',
                'observacion_cfg' => null,
            ]);
        }

        if (!Database::fetchOne("SELECT serial_dim FROM eval180_dimensiones WHERE serial_per = ? LIMIT 1", [$serialPer])) {
            $this->seedManualForPeriod($serialPer);
        }

        if (!Database::fetchOne("SELECT serial_esc FROM eval180_escalas WHERE serial_per = ? LIMIT 1", [$serialPer])) {
            $this->seedDefaultScaleForPeriod($serialPer);
        }
    }

    public function syncActiveEmployees(int $serialPer): array
    {
        $this->ensurePeriodConfigured($serialPer);
        $employees = $this->getActiveEmployees();
        $existingRows = Database::fetchAll(
            "SELECT serial_epl
             FROM eval180_clasificaciones
             WHERE serial_per = ?",
            [$serialPer]
        );
        $existing = array_flip(array_map(static fn(array $row): int => (int) $row['serial_epl'], $existingRows));
        $inserted = 0;

        foreach ($employees as $employee) {
            $employeeId = (int) $employee['SERIAL_EPL'];
            if (isset($existing[$employeeId])) {
                continue;
            }

            $suggestion = $this->suggestClassification($employee);
            Database::insert('eval180_clasificaciones', [
                'serial_per' => $serialPer,
                'serial_epl' => $employeeId,
                'codigo_area' => $suggestion['codigo_area'],
                'es_docente' => $suggestion['es_docente'],
                'fuente_sugerida' => $suggestion['fuente'],
                'observacion' => null,
            ]);
            $inserted++;
        }

        return [
            'total_activos' => count($employees),
            'insertados' => $inserted,
        ];
    }

    public function getActiveEmployees(): array
    {
        return Database::fetchAll(
            "SELECT e.SERIAL_EPL,
                    e.DOCUMENTOIDENTIDAD_EPL,
                    e.NOMBRE_EPL,
                    e.APELLIDO_EPL,
                    e.EMAIL_EPL,
                    e.mailPersonal_epl,
                    e.emailpersonal_epl,
                    e.CELULAR_EPL,
                    e.serial_depc,
                    d.DESCRIPCION_DEP,
                    p.serial_pro,
                    p.categoria_pro,
                    p.profesor_pro,
                    p.dirigente_pro,
                    p.director_pro,
                    p.inspector_pro,
                    p.coordinador_pro,
                    p.directoracademico_pro
             FROM empleado e
             LEFT JOIN departamentos d ON d.SERIAL_DEP = e.serial_depc
             LEFT JOIN profesor p ON p.serial_epl = e.SERIAL_EPL
             WHERE e.ESTADOEMPLEADO_EPL = 'ACTIVO'
               AND TRIM(COALESCE(e.DOCUMENTOIDENTIDAD_EPL, '')) <> ''
             ORDER BY e.APELLIDO_EPL, e.NOMBRE_EPL"
        );
    }

    public function getEmployeeById(int $employeeId): ?array
    {
        return Database::fetchOne(
            "SELECT e.*,
                    d.DESCRIPCION_DEP,
                    COALESCE(NULLIF(e.EMAIL_EPL, ''), NULLIF(e.mailPersonal_epl, ''), NULLIF(e.emailpersonal_epl, '')) AS correo_contacto
             FROM empleado e
             LEFT JOIN departamentos d ON d.SERIAL_DEP = e.serial_depc
             WHERE e.SERIAL_EPL = ?
             LIMIT 1",
            [$employeeId]
        );
    }

    public function getAreas(): array
    {
        return Database::fetchAll(
            "SELECT *
             FROM eval180_areas
             WHERE activo_area = 'SI'
             ORDER BY orden_area ASC, codigo_area ASC"
        );
    }

    public function getScaleOptions(int $serialPer, bool $onlyActive = true): array
    {
        $sql = "SELECT *
                FROM eval180_escalas
                WHERE serial_per = ?";
        $params = [$serialPer];

        if ($onlyActive) {
            $sql .= " AND activo_esc = 'SI'";
        }

        $sql .= " ORDER BY orden_esc ASC, valor_esc ASC";

        return Database::fetchAll($sql, $params);
    }

    public function getScaleSummaryText(int $serialPer): string
    {
        $options = $this->getScaleOptions($serialPer);
        if (empty($options)) {
            return '';
        }

        $parts = [];
        foreach ($options as $option) {
            $parts[] = format_score((float) $option['valor_esc'], 2) . ' ' . trim((string) $option['etiqueta_esc']);
        }

        return implode(' · ', $parts);
    }

    public function isScaleLocked(int $serialPer): bool
    {
        return (int) Database::fetchColumn(
            "SELECT COUNT(*)
             FROM eval180_evaluaciones
             WHERE serial_per = ?
               AND estado_eva = 'ENVIADA'",
            [$serialPer]
        ) > 0;
    }

    public function getAreaName(string $areaCode): string
    {
        $area = Database::fetchOne(
            "SELECT nombre_area
             FROM eval180_areas
             WHERE codigo_area = ?
             LIMIT 1",
            [$areaCode]
        );

        return $area['nombre_area'] ?? $areaCode;
    }

    public function getPeriodConfiguration(int $serialPer): array
    {
        $this->ensurePeriodConfigured($serialPer);
        $period = $this->getConfiguredPeriod($serialPer);
        $areas = $this->getAreas();
        $dimensions = Database::fetchAll(
            "SELECT *
             FROM eval180_dimensiones
             WHERE serial_per = ?
             ORDER BY codigo_area ASC, orden_dim ASC",
            [$serialPer]
        );
        $questions = Database::fetchAll(
            "SELECT *
             FROM eval180_preguntas
             WHERE serial_per = ?
             ORDER BY codigo_area ASC, serial_dim ASC, orden_pre ASC",
            [$serialPer]
        );

        $questionsByDimension = [];
        foreach ($questions as $question) {
            $questionsByDimension[(int) $question['serial_dim']][] = $question;
        }

        $dimensionsByArea = [];
        foreach ($dimensions as $dimension) {
            $dimension['preguntas'] = $questionsByDimension[(int) $dimension['serial_dim']] ?? [];
            $dimensionsByArea[$dimension['codigo_area']][] = $dimension;
        }

        return [
            'periodo' => $period,
            'areas' => $areas,
            'escala' => $this->getScaleOptions($serialPer, false),
            'escala_resumen' => $this->getScaleSummaryText($serialPer),
            'dimensiones_por_area' => $dimensionsByArea,
        ];
    }

    public function saveScaleOptions(int $serialPer, array $scales): void
    {
        $this->assertScaleEditable($serialPer);

        if (empty($scales)) {
            throw new InvalidArgumentException('Debe mantener al menos dos opciones de escala en el periodo.');
        }

        $existingRows = Database::fetchAll(
            "SELECT serial_esc
             FROM eval180_escalas
             WHERE serial_per = ?",
            [$serialPer]
        );
        $existingIds = array_flip(array_map(static fn(array $row): int => (int) $row['serial_esc'], $existingRows));
        $normalizedScales = [];
        $valueRegistry = [];
        $orderRegistry = [];
        $activeCount = 0;

        foreach ($scales as $scaleId => $data) {
            $scaleId = (int) $scaleId;
            if ($scaleId <= 0 || !isset($existingIds[$scaleId])) {
                throw new InvalidArgumentException('La opcion de escala indicada no pertenece al periodo seleccionado.');
            }

            $label = trim((string) ($data['etiqueta_esc'] ?? ''));
            if ($label === '') {
                throw new InvalidArgumentException('Todas las opciones de escala deben tener una etiqueta.');
            }

            if (!is_numeric((string) ($data['valor_esc'] ?? null))) {
                throw new InvalidArgumentException('Todos los valores de la escala deben ser numericos.');
            }

            $value = (float) $data['valor_esc'];
            $valueKey = $this->normalizeNumericString($value);
            if ($valueKey === null) {
                throw new InvalidArgumentException('Todos los valores de la escala deben ser numericos.');
            }

            if (isset($valueRegistry[$valueKey])) {
                throw new InvalidArgumentException('No se pueden repetir valores dentro de la misma escala.');
            }
            $valueRegistry[$valueKey] = true;

            $order = (int) ($data['orden_esc'] ?? 0);
            if ($order <= 0) {
                throw new InvalidArgumentException('El orden de cada opcion de escala debe ser mayor a cero.');
            }

            if (isset($orderRegistry[$order])) {
                throw new InvalidArgumentException('No se pueden repetir ordenes dentro de la misma escala.');
            }
            $orderRegistry[$order] = true;

            $active = ($data['activo_esc'] ?? 'NO') === 'SI' ? 'SI' : 'NO';
            if ($active === 'SI') {
                $activeCount++;
            }

            $normalizedScales[$scaleId] = [
                'valor_esc' => $value,
                'etiqueta_esc' => $label,
                'descripcion_esc' => trim((string) ($data['descripcion_esc'] ?? '')) ?: null,
                'orden_esc' => $order,
                'activo_esc' => $active,
            ];
        }

        if (count($normalizedScales) < 2) {
            throw new InvalidArgumentException('La escala del periodo debe tener al menos dos opciones.');
        }

        if ($activeCount < 2) {
            throw new InvalidArgumentException('La escala del periodo debe tener al menos dos opciones activas.');
        }

        Database::beginTransaction();

        try {
            foreach (array_keys($normalizedScales) as $scaleId) {
                Database::update(
                    'eval180_escalas',
                    [
                        'valor_esc' => 500000 + (((int) $scaleId) / 10000),
                        'orden_esc' => 100000 + (int) $scaleId,
                    ],
                    'serial_esc = ?',
                    [$scaleId]
                );
            }

            foreach ($normalizedScales as $scaleId => $data) {
                Database::update(
                    'eval180_escalas',
                    $data,
                    'serial_esc = ?',
                    [$scaleId]
                );
            }

            Database::commit();
        } catch (Throwable $throwable) {
            Database::rollBack();
            throw $throwable;
        }
    }

    public function createScaleOption(int $serialPer, float $value, string $label, ?string $description = null, string $active = 'SI'): void
    {
        $this->assertScaleEditable($serialPer);

        $label = trim($label);
        if ($label === '') {
            throw new InvalidArgumentException('La nueva opcion de escala requiere una etiqueta.');
        }

        if ($this->normalizeNumericString($value) === null) {
            throw new InvalidArgumentException('El valor de la nueva opcion de escala debe ser numerico.');
        }

        if (Database::fetchOne(
            "SELECT serial_esc
             FROM eval180_escalas
             WHERE serial_per = ?
               AND valor_esc = ?
             LIMIT 1",
            [$serialPer, $value]
        )) {
            throw new InvalidArgumentException('Ya existe una opcion con ese valor dentro del periodo.');
        }

        $maxOrder = (int) Database::fetchColumn(
            "SELECT COALESCE(MAX(orden_esc), 0)
             FROM eval180_escalas
             WHERE serial_per = ?",
            [$serialPer]
        );

        Database::insert('eval180_escalas', [
            'serial_per' => $serialPer,
            'valor_esc' => $value,
            'etiqueta_esc' => $label,
            'descripcion_esc' => trim((string) $description) ?: null,
            'orden_esc' => $maxOrder + 1,
            'activo_esc' => $active === 'SI' ? 'SI' : 'NO',
        ]);
    }

    public function deleteScaleOption(int $serialPer, int $scaleId): void
    {
        $this->assertScaleEditable($serialPer);

        $scale = Database::fetchOne(
            "SELECT *
             FROM eval180_escalas
             WHERE serial_esc = ?
               AND serial_per = ?
             LIMIT 1",
            [$scaleId, $serialPer]
        );
        if (!$scale) {
            throw new InvalidArgumentException('La opcion de escala indicada no pertenece al periodo seleccionado.');
        }

        $total = (int) Database::fetchColumn(
            "SELECT COUNT(*)
             FROM eval180_escalas
             WHERE serial_per = ?",
            [$serialPer]
        );
        if ($total <= 2) {
            throw new InvalidArgumentException('La escala del periodo debe conservar al menos dos opciones.');
        }

        if (($scale['activo_esc'] ?? 'NO') === 'SI') {
            $active = (int) Database::fetchColumn(
                "SELECT COUNT(*)
                 FROM eval180_escalas
                 WHERE serial_per = ?
                   AND activo_esc = 'SI'",
                [$serialPer]
            );
            if ($active <= 2) {
                throw new InvalidArgumentException('La escala del periodo debe conservar al menos dos opciones activas.');
            }
        }

        Database::delete('eval180_escalas', 'serial_esc = ?', [$scaleId]);
    }

    public function savePeriodSettings(int $serialPer, array $data): void
    {
        $this->ensurePeriodConfigured($serialPer);
        Database::update(
            'eval180_periodos',
            [
                'fecha_inicio_autoevaluacion' => $this->normalizeDateTimeValue($data['fecha_inicio_autoevaluacion'] ?? null),
                'fecha_fin_autoevaluacion' => $this->normalizeDateTimeValue($data['fecha_fin_autoevaluacion'] ?? null),
                'fecha_inicio_supervisor' => $this->normalizeDateTimeValue($data['fecha_inicio_supervisor'] ?? null),
                'fecha_fin_supervisor' => $this->normalizeDateTimeValue($data['fecha_fin_supervisor'] ?? null),
                'estado_cfg' => $data['estado_cfg'] ?: 'BORRADOR',
                'observacion_cfg' => trim((string) ($data['observacion_cfg'] ?? '')) ?: null,
            ],
            'serial_per = ?',
            [$serialPer]
        );
    }

    public function saveDimensions(array $dimensions): void
    {
        foreach ($dimensions as $dimensionId => $data) {
            Database::update(
                'eval180_dimensiones',
                [
                    'nombre_dim' => trim((string) ($data['nombre_dim'] ?? '')),
                    'peso_dim' => (float) ($data['peso_dim'] ?? 0),
                    'activo_dim' => ($data['activo_dim'] ?? 'NO') === 'SI' ? 'SI' : 'NO',
                ],
                'serial_dim = ?',
                [(int) $dimensionId]
            );
        }
    }

    public function createDimension(int $serialPer, string $areaCode, string $name, float $weight): void
    {
        $maxOrder = (int) Database::fetchColumn(
            "SELECT COALESCE(MAX(orden_dim), 0)
             FROM eval180_dimensiones
             WHERE serial_per = ?
               AND codigo_area = ?",
            [$serialPer, $areaCode]
        );

        Database::insert('eval180_dimensiones', [
            'serial_per' => $serialPer,
            'codigo_area' => $areaCode,
            'nombre_dim' => trim($name),
            'peso_dim' => $weight,
            'orden_dim' => $maxOrder + 1,
            'activo_dim' => 'SI',
        ]);
    }

    public function saveQuestion(int $questionId, array $data): void
    {
        Database::update(
            'eval180_preguntas',
            [
                'enunciado_pre' => trim((string) ($data['enunciado_pre'] ?? '')),
                'rol_aplica' => $data['rol_aplica'] ?? 'AMBOS',
                'orden_pre' => (int) ($data['orden_pre'] ?? 1),
                'activo_pre' => ($data['activo_pre'] ?? 'NO') === 'SI' ? 'SI' : 'NO',
            ],
            'serial_pre = ?',
            [$questionId]
        );
    }

    public function createQuestion(int $serialPer, string $areaCode, int $dimensionId, string $text, string $role = 'AMBOS'): void
    {
        $maxOrder = (int) Database::fetchColumn(
            "SELECT COALESCE(MAX(orden_pre), 0)
             FROM eval180_preguntas
             WHERE serial_per = ?
               AND serial_dim = ?",
            [$serialPer, $dimensionId]
        );

        Database::insert('eval180_preguntas', [
            'serial_per' => $serialPer,
            'codigo_area' => $areaCode,
            'serial_dim' => $dimensionId,
            'enunciado_pre' => trim($text),
            'rol_aplica' => $role,
            'orden_pre' => $maxOrder + 1,
            'activo_pre' => 'SI',
        ]);
    }

    public function deleteQuestion(int $questionId): void
    {
        Database::delete('eval180_preguntas', 'serial_pre = ?', [$questionId]);
    }

    public function getEmployeesForAdmin(int $serialPer, array $filters = []): array
    {
        $this->syncActiveEmployees($serialPer);

        $where = ['c.serial_per = ?', "e.ESTADOEMPLEADO_EPL = 'ACTIVO'"];
        $params = [$serialPer];

        $search = trim((string) ($filters['search'] ?? ''));
        if ($search !== '') {
            $where[] = "(e.APELLIDO_EPL LIKE ? OR e.NOMBRE_EPL LIKE ? OR e.DOCUMENTOIDENTIDAD_EPL LIKE ?)";
            $params[] = '%' . $search . '%';
            $params[] = '%' . $search . '%';
            $params[] = '%' . $search . '%';
        }

        $areaCode = trim((string) ($filters['area'] ?? ''));
        if ($areaCode !== '') {
            $where[] = 'c.codigo_area = ?';
            $params[] = $areaCode;
        }

        $docente = trim((string) ($filters['docente'] ?? ''));
        if (in_array($docente, ['SI', 'NO'], true)) {
            $where[] = 'c.es_docente = ?';
            $params[] = $docente;
        }

        $sql = "SELECT c.*,
                       e.DOCUMENTOIDENTIDAD_EPL,
                       e.NOMBRE_EPL,
                       e.APELLIDO_EPL,
                       e.EMAIL_EPL,
                       e.mailPersonal_epl,
                       e.emailpersonal_epl,
                       d.DESCRIPCION_DEP,
                       a.serial_epl_superior,
                       sup.NOMBRE_EPL AS supervisor_nombre,
                       sup.APELLIDO_EPL AS supervisor_apellido,
                       auto.estado_eva AS estado_auto,
                       auto.puntaje_final AS puntaje_auto,
                       auto.puntaje_normalizado AS puntaje_auto_normalizado,
                       boss.estado_eva AS estado_superior,
                       boss.puntaje_final AS puntaje_superior,
                       boss.puntaje_normalizado AS puntaje_superior_normalizado
                FROM eval180_clasificaciones c
                INNER JOIN empleado e ON e.SERIAL_EPL = c.serial_epl
                LEFT JOIN departamentos d ON d.SERIAL_DEP = e.serial_depc
                LEFT JOIN eval180_asignaciones a
                    ON a.serial_per = c.serial_per
                   AND a.serial_epl_subordinado = c.serial_epl
                LEFT JOIN empleado sup ON sup.SERIAL_EPL = a.serial_epl_superior
                LEFT JOIN eval180_evaluaciones auto
                    ON auto.serial_per = c.serial_per
                   AND auto.serial_epl_evaluado = c.serial_epl
                   AND auto.tipo_eva = 'AUTO'
                LEFT JOIN eval180_evaluaciones boss
                    ON boss.serial_per = c.serial_per
                   AND boss.serial_epl_evaluado = c.serial_epl
                   AND boss.tipo_eva = 'SUPERIOR'
                WHERE " . implode(' AND ', $where) . "
                ORDER BY e.APELLIDO_EPL, e.NOMBRE_EPL";

        return Database::fetchAll($sql, $params);
    }

    public function getPotentialSupervisors(): array
    {
        return Database::fetchAll(
            "SELECT SERIAL_EPL,
                    DOCUMENTOIDENTIDAD_EPL,
                    NOMBRE_EPL,
                    APELLIDO_EPL
             FROM empleado
             WHERE ESTADOEMPLEADO_EPL = 'ACTIVO'
               AND TRIM(COALESCE(DOCUMENTOIDENTIDAD_EPL, '')) <> ''
             ORDER BY APELLIDO_EPL, NOMBRE_EPL"
        );
    }

    public function updateEmployeeClassification(int $serialPer, int $employeeId, string $areaCode, string $isDocente, ?string $observation = null): void
    {
        $this->syncActiveEmployees($serialPer);
        Database::update(
            'eval180_clasificaciones',
            [
                'codigo_area' => $areaCode,
                'es_docente' => $isDocente === 'SI' ? 'SI' : 'NO',
                'observacion' => trim((string) $observation) ?: null,
            ],
            'serial_per = ? AND serial_epl = ?',
            [$serialPer, $employeeId]
        );
    }

    public function bulkUpdateClassifications(int $serialPer, array $employeeIds, ?string $areaCode, ?string $isDocente): int
    {
        $this->syncActiveEmployees($serialPer);
        $updated = 0;

        foreach ($employeeIds as $employeeId) {
            $employeeId = (int) $employeeId;
            if ($employeeId <= 0) {
                continue;
            }

            $current = Database::fetchOne(
                "SELECT *
                 FROM eval180_clasificaciones
                 WHERE serial_per = ?
                   AND serial_epl = ?
                 LIMIT 1",
                [$serialPer, $employeeId]
            );
            if (!$current) {
                continue;
            }

            Database::update(
                'eval180_clasificaciones',
                [
                    'codigo_area' => $areaCode ?: $current['codigo_area'],
                    'es_docente' => $isDocente ?: $current['es_docente'],
                ],
                'serial_per = ? AND serial_epl = ?',
                [$serialPer, $employeeId]
            );
            $updated++;
        }

        return $updated;
    }

    public function assignSupervisor(int $serialPer, int $subordinateId, ?int $supervisorId): void
    {
        if ($supervisorId !== null && $subordinateId === $supervisorId) {
            throw new InvalidArgumentException('Un colaborador no puede ser su propio superior.');
        }

        $existing = Database::fetchOne(
            "SELECT serial_asi
             FROM eval180_asignaciones
             WHERE serial_per = ?
               AND serial_epl_subordinado = ?
             LIMIT 1",
            [$serialPer, $subordinateId]
        );

        if ($supervisorId === null || $supervisorId <= 0) {
            if ($existing) {
                Database::delete('eval180_asignaciones', 'serial_asi = ?', [(int) $existing['serial_asi']]);
            }
            return;
        }

        if ($existing) {
            Database::update(
                'eval180_asignaciones',
                ['serial_epl_superior' => $supervisorId],
                'serial_asi = ?',
                [(int) $existing['serial_asi']]
            );
            return;
        }

        Database::insert('eval180_asignaciones', [
            'serial_per' => $serialPer,
            'serial_epl_superior' => $supervisorId,
            'serial_epl_subordinado' => $subordinateId,
            'observacion_asi' => null,
        ]);
    }

    public function bulkAssignSupervisor(int $serialPer, array $subordinates, int $supervisorId): int
    {
        $updated = 0;
        foreach ($subordinates as $subordinateId) {
            $subordinateId = (int) $subordinateId;
            if ($subordinateId <= 0 || $subordinateId === $supervisorId) {
                continue;
            }
            $this->assignSupervisor($serialPer, $subordinateId, $supervisorId);
            $updated++;
        }

        return $updated;
    }

    public function getCollaboratorDashboard(int $employeeId, ?int $serialPer = null): array
    {
        $period = $serialPer
            ? $this->getConfiguredPeriod($serialPer)
            : $this->getConfiguredPeriod((int) ($this->getActiveAcademicPeriod()['serial_per'] ?? 0));

        if (!$period) {
            throw new RuntimeException('No existe un periodo configurado.');
        }

        $serialPer = (int) $period['serial_per'];
        $this->syncActiveEmployees($serialPer);

        $employee = $this->getEmployeeById($employeeId);
        $classification = Database::fetchOne(
            "SELECT *
             FROM eval180_clasificaciones
             WHERE serial_per = ?
               AND serial_epl = ?
             LIMIT 1",
            [$serialPer, $employeeId]
        );

        $selfEvaluation = Database::fetchOne(
            "SELECT *
             FROM eval180_evaluaciones
             WHERE serial_per = ?
               AND serial_epl_evaluado = ?
               AND tipo_eva = 'AUTO'
             LIMIT 1",
            [$serialPer, $employeeId]
        );

        $supervisorTasks = Database::fetchAll(
            "SELECT a.serial_epl_subordinado,
                    c.codigo_area,
                    e.NOMBRE_EPL,
                    e.APELLIDO_EPL,
                    e.DOCUMENTOIDENTIDAD_EPL,
                    boss.estado_eva,
                    boss.puntaje_final
             FROM eval180_asignaciones a
             INNER JOIN eval180_clasificaciones c
                 ON c.serial_per = a.serial_per
                AND c.serial_epl = a.serial_epl_subordinado
             INNER JOIN empleado e ON e.SERIAL_EPL = a.serial_epl_subordinado
             LEFT JOIN eval180_evaluaciones boss
                 ON boss.serial_per = a.serial_per
                AND boss.serial_epl_evaluado = a.serial_epl_subordinado
                AND boss.tipo_eva = 'SUPERIOR'
             WHERE a.serial_per = ?
               AND a.serial_epl_superior = ?
               AND e.ESTADOEMPLEADO_EPL = 'ACTIVO'
             ORDER BY e.APELLIDO_EPL, e.NOMBRE_EPL",
            [$serialPer, $employeeId]
        );

        $result = $this->getEmployeeResult($serialPer, $employeeId);

        return [
            'periodo' => $period,
            'empleado' => $employee,
            'clasificacion' => $classification,
            'autoevaluacion' => $selfEvaluation,
            'tareas_supervisor' => $supervisorTasks,
            'resultado' => $result,
        ];
    }

    public function getEvaluationFormContext(int $serialPer, int $loggedEmployeeId, string $type, ?int $evaluatedEmployeeId = null): array
    {
        $this->syncActiveEmployees($serialPer);
        if (!$this->isEvaluationWindowOpen($serialPer, $type)) {
            throw new RuntimeException('La ventana de evaluacion para este periodo no se encuentra habilitada.');
        }

        if ($type === self::TYPE_SELF) {
            $evaluatedEmployeeId = $loggedEmployeeId;
        }

        if ($evaluatedEmployeeId === null) {
            throw new InvalidArgumentException('Debe indicarse el colaborador evaluado.');
        }

        if ($type === self::TYPE_SUPERVISOR) {
            $assignment = Database::fetchOne(
                "SELECT serial_asi
                 FROM eval180_asignaciones
                 WHERE serial_per = ?
                   AND serial_epl_superior = ?
                   AND serial_epl_subordinado = ?
                 LIMIT 1",
                [$serialPer, $loggedEmployeeId, $evaluatedEmployeeId]
            );
            if (!$assignment) {
                throw new RuntimeException('No tiene asignada esta evaluacion como superior.');
            }
        }

        $evaluated = $this->getEmployeeById($evaluatedEmployeeId);
        $evaluator = $this->getEmployeeById($loggedEmployeeId);
        $classification = Database::fetchOne(
            "SELECT *
             FROM eval180_clasificaciones
             WHERE serial_per = ?
               AND serial_epl = ?
             LIMIT 1",
            [$serialPer, $evaluatedEmployeeId]
        );

        if (!$classification) {
            throw new RuntimeException('No existe clasificacion configurada para este colaborador.');
        }

        $evaluation = $this->getOrCreateEvaluation(
            $serialPer,
            $evaluatedEmployeeId,
            $loggedEmployeeId,
            $type,
            $classification['codigo_area']
        );

        $questions = $this->getQuestionsForEvaluation($serialPer, $classification['codigo_area'], $type);
        $responses = Database::fetchAll(
            "SELECT serial_pre, puntaje, comentario
             FROM eval180_respuestas
             WHERE serial_eva = ?",
            [(int) $evaluation['serial_eva']]
        );
        $responseMap = [];
        foreach ($responses as $response) {
            $responseMap[(int) $response['serial_pre']] = $response;
        }

        foreach ($questions as &$dimension) {
            foreach ($dimension['preguntas'] as &$question) {
                $response = $responseMap[(int) $question['serial_pre']] ?? null;
                $question['puntaje_actual'] = $response['puntaje'] ?? null;
                $question['comentario_actual'] = $response['comentario'] ?? '';
            }
            unset($question);
        }
        unset($dimension);

        $scaleOptions = $this->getScaleOptions($serialPer);

        return [
            'periodo' => $this->getConfiguredPeriod($serialPer),
            'tipo' => $type,
            'evaluacion' => $evaluation,
            'evaluado' => $evaluated,
            'evaluador' => $evaluator,
            'clasificacion' => $classification,
            'dimensiones' => $questions,
            'escala' => $scaleOptions,
            'escala_resumen' => $this->getScaleSummaryText($serialPer),
        ];
    }

    public function submitEvaluation(
        int $serialPer,
        int $loggedEmployeeId,
        string $type,
        ?int $evaluatedEmployeeId,
        array $scores,
        string $observation = ''
    ): array {
        $context = $this->getEvaluationFormContext($serialPer, $loggedEmployeeId, $type, $evaluatedEmployeeId);
        $evaluation = $context['evaluacion'];
        $expectedQuestions = [];

        foreach ($context['dimensiones'] as $dimension) {
            foreach ($dimension['preguntas'] as $question) {
                $expectedQuestions[] = (int) $question['serial_pre'];
            }
        }

        if (empty($expectedQuestions)) {
            throw new RuntimeException('No existen preguntas activas para esta evaluacion.');
        }

        if (empty($context['escala'])) {
            throw new RuntimeException('No existe una escala activa configurada para este periodo.');
        }

        $allowedValues = [];
        foreach ($context['escala'] as $option) {
            $allowedValues[$this->normalizeNumericString($option['valor_esc'])] = true;
        }

        foreach ($expectedQuestions as $questionId) {
            $value = $scores[$questionId] ?? null;
            $normalizedValue = $this->normalizeNumericString($value);
            if ($normalizedValue === null || !isset($allowedValues[$normalizedValue])) {
                throw new InvalidArgumentException('Debe responder todas las preguntas con un valor valido de la escala configurada.');
            }
        }

        Database::beginTransaction();

        try {
            foreach ($expectedQuestions as $questionId) {
                $value = (float) $scores[$questionId];
                $existing = Database::fetchOne(
                    "SELECT serial_res
                     FROM eval180_respuestas
                     WHERE serial_eva = ?
                       AND serial_pre = ?
                     LIMIT 1",
                    [(int) $evaluation['serial_eva'], $questionId]
                );

                if ($existing) {
                    Database::update(
                        'eval180_respuestas',
                        ['puntaje' => $value],
                        'serial_res = ?',
                        [(int) $existing['serial_res']]
                    );
                } else {
                    Database::insert('eval180_respuestas', [
                        'serial_eva' => (int) $evaluation['serial_eva'],
                        'serial_pre' => $questionId,
                        'puntaje' => $value,
                        'comentario' => null,
                    ]);
                }
            }

            $calculation = $this->calculateEvaluationScore((int) $evaluation['serial_eva']);

            Database::update(
                'eval180_evaluaciones',
                [
                    'estado_eva' => 'ENVIADA',
                    'puntaje_final' => $calculation['puntaje_final'],
                    'puntaje_normalizado' => $calculation['puntaje_normalizado'],
                    'observacion_general' => trim($observation) ?: null,
                    'fecha_envio' => date('Y-m-d H:i:s'),
                ],
                'serial_eva = ?',
                [(int) $evaluation['serial_eva']]
            );

            Database::commit();

            $this->log(
                $serialPer,
                $loggedEmployeeId,
                null,
                'EVALUACION_ENVIADA',
                sprintf(
                    'tipo=%s; evaluado=%d; puntaje=%.3f; normalizado=%.3f',
                    $type,
                    (int) $context['evaluado']['SERIAL_EPL'],
                    $calculation['puntaje_final'],
                    $calculation['puntaje_normalizado']
                )
            );

            if ($type === self::TYPE_SELF) {
                $supervisor = Database::fetchOne(
                    "SELECT e.*
                     FROM eval180_asignaciones a
                     INNER JOIN empleado e ON e.SERIAL_EPL = a.serial_epl_superior
                     WHERE a.serial_per = ?
                       AND a.serial_epl_subordinado = ?
                       AND e.ESTADOEMPLEADO_EPL = 'ACTIVO'
                     LIMIT 1",
                    [$serialPer, (int) $context['evaluado']['SERIAL_EPL']]
                );
                if ($supervisor && !empty($supervisor['EMAIL_EPL'])) {
                    Mailer::sendSupervisorPendingNotification((string) $supervisor['EMAIL_EPL'], [
                        'nombre' => employee_full_name($supervisor),
                        'mensaje' => employee_full_name($context['evaluado']) . ' ya completo su autoevaluacion y tiene pendiente su valoracion como jefe inmediato.',
                    ]);
                }
            }

            return [
                'evaluacion' => $this->getEvaluationById((int) $evaluation['serial_eva']),
                'calculo' => $calculation,
                'resultado' => $this->getEmployeeResult($serialPer, (int) $context['evaluado']['SERIAL_EPL']),
            ];
        } catch (Throwable $throwable) {
            Database::rollBack();
            throw $throwable;
        }
    }

    public function calculateEvaluationScore(int $evaluationId): array
    {
        $evaluation = Database::fetchOne(
            "SELECT *
             FROM eval180_evaluaciones
             WHERE serial_eva = ?
             LIMIT 1",
            [$evaluationId]
        );

        if (!$evaluation) {
            throw new RuntimeException('Evaluacion no encontrada.');
        }

        $dimensions = $this->getQuestionsForEvaluation(
            (int) $evaluation['serial_per'],
            (string) $evaluation['codigo_area'],
            (string) $evaluation['tipo_eva']
        );

        $responses = Database::fetchAll(
            "SELECT serial_pre, puntaje
             FROM eval180_respuestas
             WHERE serial_eva = ?",
            [$evaluationId]
        );
        $scaleRange = $this->getScaleRange((int) $evaluation['serial_per']);
        $responseMap = [];
        foreach ($responses as $response) {
            $responseMap[(int) $response['serial_pre']] = (float) $response['puntaje'];
        }

        $weighted = 0.0;
        $dimensionResults = [];

        foreach ($dimensions as $dimension) {
            $values = [];
            foreach ($dimension['preguntas'] as $question) {
                $questionId = (int) $question['serial_pre'];
                if (isset($responseMap[$questionId])) {
                    $values[] = $responseMap[$questionId];
                }
            }

            $average = !empty($values) ? array_sum($values) / count($values) : 0.0;
            $weighted += $average * (((float) $dimension['peso_dim']) / 100);
            $dimensionResults[] = [
                'serial_dim' => (int) $dimension['serial_dim'],
                'nombre_dim' => $dimension['nombre_dim'],
                'peso_dim' => (float) $dimension['peso_dim'],
                'promedio' => round($average, 3),
                'promedio_normalizado' => $this->normalizeScore($average, $scaleRange['min'], $scaleRange['max']),
            ];
        }

        return [
            'puntaje_final' => round($weighted, 3),
            'puntaje_normalizado' => $this->normalizeScore($weighted, $scaleRange['min'], $scaleRange['max']),
            'dimensiones' => $dimensionResults,
        ];
    }

    public function getEmployeeResult(int $serialPer, int $employeeId): array
    {
        $self = Database::fetchOne(
            "SELECT *
             FROM eval180_evaluaciones
             WHERE serial_per = ?
               AND serial_epl_evaluado = ?
               AND tipo_eva = 'AUTO'
               AND estado_eva = 'ENVIADA'
             LIMIT 1",
            [$serialPer, $employeeId]
        );

        $supervisor = Database::fetchOne(
            "SELECT *
             FROM eval180_evaluaciones
             WHERE serial_per = ?
               AND serial_epl_evaluado = ?
               AND tipo_eva = 'SUPERIOR'
               AND estado_eva = 'ENVIADA'
             LIMIT 1",
            [$serialPer, $employeeId]
        );

        $scaleRange = $this->getScaleRange($serialPer);
        $selfNormalized = null;
        $supervisorNormalized = null;
        if ($self && $self['puntaje_final'] !== null) {
            $selfNormalized = $self['puntaje_normalizado'] !== null
                ? (float) $self['puntaje_normalizado']
                : $this->normalizeScore((float) $self['puntaje_final'], $scaleRange['min'], $scaleRange['max']);
            $self['puntaje_normalizado'] = $selfNormalized;
        }
        if ($supervisor && $supervisor['puntaje_final'] !== null) {
            $supervisorNormalized = $supervisor['puntaje_normalizado'] !== null
                ? (float) $supervisor['puntaje_normalizado']
                : $this->normalizeScore((float) $supervisor['puntaje_final'], $scaleRange['min'], $scaleRange['max']);
            $supervisor['puntaje_normalizado'] = $supervisorNormalized;
        }

        $institutional = null;
        $institutionalNormalized = null;
        $difference = null;
        $differenceNormalized = null;
        $hasSignificantDifference = false;
        if ($self && $supervisor) {
            $institutional = round(((float) $supervisor['puntaje_final'] * SUPERVISOR_WEIGHT) + ((float) $self['puntaje_final'] * SELF_WEIGHT), 3);
            if ($selfNormalized !== null && $supervisorNormalized !== null) {
                $institutionalNormalized = round(($supervisorNormalized * SUPERVISOR_WEIGHT) + ($selfNormalized * SELF_WEIGHT), 3);
                $differenceNormalized = round(abs($supervisorNormalized - $selfNormalized), 3);
            } else {
                $institutionalNormalized = $this->normalizeScore($institutional, $scaleRange['min'], $scaleRange['max']);
                $differenceNormalized = $this->normalizeDifference(
                    abs((float) $supervisor['puntaje_final'] - (float) $self['puntaje_final']),
                    $scaleRange['min'],
                    $scaleRange['max']
                );
            }
            $difference = abs((float) $supervisor['puntaje_final'] - (float) $self['puntaje_final']);
            $hasSignificantDifference = $differenceNormalized > 25.0;
        }

        return [
            'autoevaluacion' => $self,
            'supervisor' => $supervisor,
            'puntaje_institucional' => $institutional,
            'puntaje_institucional_normalizado' => $institutionalNormalized,
            'interpretacion' => score_label($institutionalNormalized),
            'diferencia' => $difference,
            'diferencia_normalizada' => $differenceNormalized,
            'diferencia_significativa' => $hasSignificantDifference,
            'escala' => $this->getScaleOptions($serialPer),
            'escala_resumen' => $this->getScaleSummaryText($serialPer),
        ];
    }

    public function getResultsForAdmin(int $serialPer, array $filters = []): array
    {
        $rows = $this->getEmployeesForAdmin($serialPer, $filters);
        foreach ($rows as &$row) {
            $result = $this->getEmployeeResult($serialPer, (int) $row['serial_epl']);
            $row['puntaje_institucional'] = $result['puntaje_institucional'];
            $row['puntaje_institucional_normalizado'] = $result['puntaje_institucional_normalizado'];
            $row['interpretacion'] = $result['interpretacion'];
            $row['diferencia_significativa'] = $result['diferencia_significativa'];
            $row['diferencia'] = $result['diferencia'];
            $row['diferencia_normalizada'] = $result['diferencia_normalizada'];
        }
        unset($row);

        return $rows;
    }

    public function getDashboardStats(int $serialPer): array
    {
        $activeEmployees = (int) Database::fetchColumn(
            "SELECT COUNT(*)
             FROM empleado
             WHERE ESTADOEMPLEADO_EPL = 'ACTIVO'
               AND TRIM(COALESCE(DOCUMENTOIDENTIDAD_EPL, '')) <> ''"
        );

        $classified = (int) Database::fetchColumn(
            "SELECT COUNT(*)
             FROM eval180_clasificaciones c
             INNER JOIN empleado e ON e.SERIAL_EPL = c.serial_epl
             WHERE c.serial_per = ?
               AND e.ESTADOEMPLEADO_EPL = 'ACTIVO'",
            [$serialPer]
        );

        $assigned = (int) Database::fetchColumn(
            "SELECT COUNT(*)
             FROM eval180_asignaciones a
             INNER JOIN empleado e ON e.SERIAL_EPL = a.serial_epl_subordinado
             WHERE a.serial_per = ?
               AND e.ESTADOEMPLEADO_EPL = 'ACTIVO'",
            [$serialPer]
        );

        $selfSubmitted = (int) Database::fetchColumn(
            "SELECT COUNT(*)
             FROM eval180_evaluaciones ev
             INNER JOIN empleado e ON e.SERIAL_EPL = ev.serial_epl_evaluado
             WHERE ev.serial_per = ?
               AND ev.tipo_eva = 'AUTO'
               AND ev.estado_eva = 'ENVIADA'
               AND e.ESTADOEMPLEADO_EPL = 'ACTIVO'",
            [$serialPer]
        );

        $bossSubmitted = (int) Database::fetchColumn(
            "SELECT COUNT(*)
             FROM eval180_evaluaciones ev
             INNER JOIN empleado e ON e.SERIAL_EPL = ev.serial_epl_evaluado
             WHERE ev.serial_per = ?
               AND ev.tipo_eva = 'SUPERIOR'
               AND ev.estado_eva = 'ENVIADA'
               AND e.ESTADOEMPLEADO_EPL = 'ACTIVO'",
            [$serialPer]
        );

        $completed = (int) Database::fetchColumn(
            "SELECT COUNT(*)
             FROM (
                SELECT ev.serial_epl_evaluado
                FROM eval180_evaluaciones ev
                INNER JOIN empleado e ON e.SERIAL_EPL = ev.serial_epl_evaluado
                WHERE ev.serial_per = ?
                  AND ev.estado_eva = 'ENVIADA'
                  AND e.ESTADOEMPLEADO_EPL = 'ACTIVO'
                GROUP BY ev.serial_epl_evaluado
                HAVING COUNT(DISTINCT tipo_eva) = 2
             ) completed_rows",
            [$serialPer]
        );

        return [
            'activos' => $activeEmployees,
            'clasificados' => $classified,
            'asignados' => $assigned,
            'autoevaluaciones' => $selfSubmitted,
            'supervisor' => $bossSubmitted,
            'completadas' => $completed,
        ];
    }

    public function isEvaluationWindowOpen(int $serialPer, string $type): bool
    {
        $period = $this->getConfiguredPeriod($serialPer);
        if (!$period) {
            return false;
        }
        if (($period['estado_cfg'] ?? 'BORRADOR') !== 'ACTIVO') {
            return false;
        }

        $startField = $type === self::TYPE_SELF ? 'fecha_inicio_autoevaluacion' : 'fecha_inicio_supervisor';
        $endField = $type === self::TYPE_SELF ? 'fecha_fin_autoevaluacion' : 'fecha_fin_supervisor';
        $now = time();

        if (!empty($period[$startField]) && strtotime((string) $period[$startField]) > $now) {
            return false;
        }
        if (!empty($period[$endField]) && strtotime((string) $period[$endField]) < $now) {
            return false;
        }

        return true;
    }

    public function getEvaluationById(int $evaluationId): ?array
    {
        return Database::fetchOne(
            "SELECT *
             FROM eval180_evaluaciones
             WHERE serial_eva = ?
             LIMIT 1",
            [$evaluationId]
        );
    }

    public function getAdminUsers(): array
    {
        return Database::fetchAll(
            "SELECT *
             FROM eval180_admins
             ORDER BY fecha_creacion DESC, nombre_completo ASC"
        );
    }

    public function log(int $serialPer, ?int $employeeId, ?int $adminId, string $action, ?string $detail = null): void
    {
        Database::insert('eval180_log', [
            'serial_per' => $serialPer,
            'serial_epl' => $employeeId,
            'serial_admin' => $adminId,
            'accion' => $action,
            'detalle' => $detail,
            'ip_address' => get_client_ip(),
        ]);
    }

    private function getQuestionsForEvaluation(int $serialPer, string $areaCode, string $type): array
    {
        $dimensions = Database::fetchAll(
            "SELECT *
             FROM eval180_dimensiones
             WHERE serial_per = ?
               AND codigo_area = ?
               AND activo_dim = 'SI'
             ORDER BY orden_dim ASC",
            [$serialPer, $areaCode]
        );

        $role = $type === self::TYPE_SELF ? 'AUTO' : 'SUPERIOR';
        $questions = Database::fetchAll(
            "SELECT *
             FROM eval180_preguntas
             WHERE serial_per = ?
               AND codigo_area = ?
               AND activo_pre = 'SI'
               AND rol_aplica IN ('AMBOS', ?)
             ORDER BY serial_dim ASC, orden_pre ASC",
            [$serialPer, $areaCode, $role]
        );

        $byDimension = [];
        foreach ($questions as $question) {
            $byDimension[(int) $question['serial_dim']][] = $question;
        }

        foreach ($dimensions as &$dimension) {
            $dimension['preguntas'] = $byDimension[(int) $dimension['serial_dim']] ?? [];
        }
        unset($dimension);

        return $dimensions;
    }

    private function getOrCreateEvaluation(int $serialPer, int $evaluatedId, int $evaluatorId, string $type, string $areaCode): array
    {
        $evaluation = Database::fetchOne(
            "SELECT *
             FROM eval180_evaluaciones
             WHERE serial_per = ?
               AND serial_epl_evaluado = ?
               AND serial_epl_evaluador = ?
               AND tipo_eva = ?
             LIMIT 1",
            [$serialPer, $evaluatedId, $evaluatorId, $type]
        );

        if ($evaluation) {
            if ($evaluation['codigo_area'] !== $areaCode) {
                Database::update(
                    'eval180_evaluaciones',
                    ['codigo_area' => $areaCode],
                    'serial_eva = ?',
                    [(int) $evaluation['serial_eva']]
                );
                $evaluation['codigo_area'] = $areaCode;
            }
            return $evaluation;
        }

        $evaluationId = Database::insert('eval180_evaluaciones', [
            'serial_per' => $serialPer,
            'serial_epl_evaluado' => $evaluatedId,
            'serial_epl_evaluador' => $evaluatorId,
            'tipo_eva' => $type,
            'codigo_area' => $areaCode,
            'estado_eva' => 'BORRADOR',
            'puntaje_final' => null,
            'puntaje_normalizado' => null,
            'observacion_general' => null,
            'fecha_inicio' => date('Y-m-d H:i:s'),
            'fecha_envio' => null,
        ]);

        return $this->getEvaluationById($evaluationId) ?? [];
    }

    private function ensureAreaCatalog(): void
    {
        foreach (self::areaCatalog() as $code => $area) {
            if (!Database::fetchOne("SELECT codigo_area FROM eval180_areas WHERE codigo_area = ? LIMIT 1", [$code])) {
                Database::insert('eval180_areas', [
                    'codigo_area' => $code,
                    'nombre_area' => $area['nombre'],
                    'descripcion_area' => $area['descripcion'],
                    'orden_area' => $area['orden'],
                    'activo_area' => 'SI',
                ]);
            }
        }
    }

    private function ensureSchemaCompatibility(): void
    {
        if (self::$schemaEnsured) {
            return;
        }

        $this->ensureScaleTable();
        $this->ensureEvaluationColumns();
        $this->ensureResponseColumns();

        self::$schemaEnsured = true;
    }

    private function ensureScaleTable(): void
    {
        if (Database::tableExists('eval180_escalas')) {
            return;
        }

        Database::query(
            "CREATE TABLE IF NOT EXISTS `eval180_escalas` (
                `serial_esc` INT AUTO_INCREMENT PRIMARY KEY,
                `serial_per` INT NOT NULL,
                `valor_esc` DECIMAL(10,4) NOT NULL,
                `etiqueta_esc` VARCHAR(120) NOT NULL,
                `descripcion_esc` VARCHAR(255) NULL,
                `orden_esc` INT NOT NULL DEFAULT 1,
                `activo_esc` CHAR(2) NOT NULL DEFAULT 'SI',
                `fecha_creacion` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                `fecha_actualizacion` DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
                UNIQUE KEY uk_eval180_escala_periodo_valor (`serial_per`, `valor_esc`),
                UNIQUE KEY uk_eval180_escala_periodo_orden (`serial_per`, `orden_esc`),
                INDEX idx_eval180_escala_periodo (`serial_per`, `activo_esc`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );
    }

    private function ensureEvaluationColumns(): void
    {
        if (!Database::tableExists('eval180_evaluaciones')) {
            return;
        }

        if (!Database::columnExists('eval180_evaluaciones', 'puntaje_normalizado')) {
            Database::query(
                "ALTER TABLE `eval180_evaluaciones`
                 ADD COLUMN `puntaje_normalizado` DECIMAL(7,3) NULL AFTER `puntaje_final`"
            );
        }

        $puntajeFinal = Database::getColumnMetadata('eval180_evaluaciones', 'puntaje_final');
        if ($puntajeFinal && strtoupper((string) ($puntajeFinal['column_type'] ?? '')) !== 'DECIMAL(10,4)') {
            Database::query(
                "ALTER TABLE `eval180_evaluaciones`
                 MODIFY COLUMN `puntaje_final` DECIMAL(10,4) NULL"
            );
        }
    }

    private function ensureResponseColumns(): void
    {
        if (!Database::tableExists('eval180_respuestas')) {
            return;
        }

        $puntaje = Database::getColumnMetadata('eval180_respuestas', 'puntaje');
        if ($puntaje && strtoupper((string) ($puntaje['column_type'] ?? '')) !== 'DECIMAL(10,4)') {
            Database::query(
                "ALTER TABLE `eval180_respuestas`
                 MODIFY COLUMN `puntaje` DECIMAL(10,4) NOT NULL"
            );
        }
    }

    private function seedManualForPeriod(int $serialPer): void
    {
        Database::beginTransaction();

        try {
            foreach (self::defaultManualDefinition() as $areaCode => $definition) {
                $order = 1;
                foreach ($definition['dimensions'] as $dimension) {
                    $dimensionId = Database::insert('eval180_dimensiones', [
                        'serial_per' => $serialPer,
                        'codigo_area' => $areaCode,
                        'nombre_dim' => $dimension['name'],
                        'peso_dim' => $dimension['weight'],
                        'orden_dim' => $order,
                        'activo_dim' => 'SI',
                    ]);

                    $questionOrder = 1;
                    foreach ($dimension['questions'] as $question) {
                        Database::insert('eval180_preguntas', [
                            'serial_per' => $serialPer,
                            'codigo_area' => $areaCode,
                            'serial_dim' => $dimensionId,
                            'enunciado_pre' => $question,
                            'rol_aplica' => 'AMBOS',
                            'orden_pre' => $questionOrder,
                            'activo_pre' => 'SI',
                        ]);
                        $questionOrder++;
                    }
                    $order++;
                }
            }

            Database::commit();
        } catch (Throwable $throwable) {
            Database::rollBack();
            throw $throwable;
        }
    }

    private function seedDefaultScaleForPeriod(int $serialPer): void
    {
        foreach (self::defaultScaleDefinition() as $option) {
            Database::insert('eval180_escalas', [
                'serial_per' => $serialPer,
                'valor_esc' => $option['valor'],
                'etiqueta_esc' => $option['etiqueta'],
                'descripcion_esc' => $option['descripcion'],
                'orden_esc' => $option['orden'],
                'activo_esc' => 'SI',
            ]);
        }
    }

    private function suggestClassification(array $employee): array
    {
        $department = strtoupper((string) ($employee['DESCRIPCION_DEP'] ?? ''));
        $category = strtoupper((string) ($employee['categoria_pro'] ?? ''));
        $isTeacher = strtoupper((string) ($employee['profesor_pro'] ?? '')) === 'SI'
            || str_contains($category, 'DOCENTE');
        $isLeader = in_array(strtoupper((string) ($employee['director_pro'] ?? 'NO')), ['SI', 'S'], true)
            || in_array(strtoupper((string) ($employee['coordinador_pro'] ?? 'NO')), ['SI', 'S'], true)
            || in_array(strtoupper((string) ($employee['directoracademico_pro'] ?? 'NO')), ['SI', 'S'], true)
            || str_contains($category, 'RECTOR')
            || str_contains($department, 'RECTORADO');

        if ($isTeacher) {
            return [
                'codigo_area' => self::AREA_DOCENTE,
                'es_docente' => 'SI',
                'fuente' => 'PROFESOR',
            ];
        }

        if ($isLeader || str_contains($department, 'GESTION EDUCATIVA')) {
            return [
                'codigo_area' => self::AREA_DIRECTIVO,
                'es_docente' => 'NO',
                'fuente' => 'SUGERENCIA',
            ];
        }

        if (str_contains($department, 'CONSEJER') || str_contains($department, 'TRABAJO SOCIAL') || str_contains($department, 'BIENESTAR')) {
            return [
                'codigo_area' => self::AREA_BIENESTAR,
                'es_docente' => 'NO',
                'fuente' => 'SUGERENCIA',
            ];
        }

        if (str_contains($department, 'MANTEN') || str_contains($department, 'LIMPI') || str_contains($department, 'SERVICIO') || str_contains($department, 'SEGURIDAD')) {
            return [
                'codigo_area' => self::AREA_APOYO,
                'es_docente' => 'NO',
                'fuente' => 'SUGERENCIA',
            ];
        }

        return [
            'codigo_area' => self::AREA_ADMINISTRATIVO,
            'es_docente' => 'NO',
            'fuente' => 'SUGERENCIA',
        ];
    }

    private function assertScaleEditable(int $serialPer): void
    {
        if ($this->isScaleLocked($serialPer)) {
            throw new RuntimeException('La escala ya no puede modificarse porque existen evaluaciones enviadas en este periodo.');
        }
    }

    private function getScaleRange(int $serialPer): array
    {
        $options = $this->getScaleOptions($serialPer);
        if (empty($options)) {
            return [
                'min' => 1.0,
                'max' => 4.0,
            ];
        }

        $values = array_map(static fn(array $option): float => (float) $option['valor_esc'], $options);
        sort($values);

        return [
            'min' => (float) $values[0],
            'max' => (float) $values[count($values) - 1],
        ];
    }

    private function normalizeScore(?float $score, float $min, float $max): ?float
    {
        if ($score === null) {
            return null;
        }

        if ($max <= $min) {
            return 100.0;
        }

        return round((($score - $min) / ($max - $min)) * 100, 3);
    }

    private function normalizeDifference(?float $difference, float $min, float $max): ?float
    {
        if ($difference === null) {
            return null;
        }

        if ($max <= $min) {
            return 0.0;
        }

        return round(($difference / ($max - $min)) * 100, 3);
    }

    private function normalizeNumericString($value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (!is_numeric((string) $value)) {
            return null;
        }

        return number_format((float) $value, 4, '.', '');
    }

    private function normalizeDateTimeValue(?string $value): ?string
    {
        $value = trim((string) $value);
        if ($value === '') {
            return null;
        }

        $value = str_replace('T', ' ', $value);
        if (strlen($value) === 16) {
            $value .= ':00';
        }

        return $value;
    }
}
