<?php
require_once __DIR__ . '/../bootstrap.php';

Auth::requireAdmin();

$evaluation = new Evaluation180();
$activeAcademicPeriod = $evaluation->getActiveAcademicPeriod();
$selectedPeriodId = (int) ($_REQUEST['periodo'] ?? ($activeAcademicPeriod['serial_per'] ?? 0));

if ($selectedPeriodId <= 0) {
    throw new RuntimeException('No existe un periodo disponible.');
}

if (request_method_is('POST')) {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        throw new RuntimeException('Token CSRF invalido.');
    }

    $action = (string) ($_POST['action'] ?? '');

    try {
        if ($action === 'save_period') {
            $evaluation->savePeriodSettings($selectedPeriodId, [
                'fecha_inicio_autoevaluacion' => (string) ($_POST['fecha_inicio_autoevaluacion'] ?? ''),
                'fecha_fin_autoevaluacion' => (string) ($_POST['fecha_fin_autoevaluacion'] ?? ''),
                'fecha_inicio_supervisor' => (string) ($_POST['fecha_inicio_supervisor'] ?? ''),
                'fecha_fin_supervisor' => (string) ($_POST['fecha_fin_supervisor'] ?? ''),
                'estado_cfg' => (string) ($_POST['estado_cfg'] ?? 'BORRADOR'),
                'observacion_cfg' => (string) ($_POST['observacion_cfg'] ?? ''),
            ]);
            set_flash('success', 'Configuracion del periodo actualizada.');
        } elseif ($action === 'save_scales') {
            $evaluation->saveScaleOptions($selectedPeriodId, $_POST['escalas'] ?? []);
            set_flash('success', 'Escala del periodo actualizada.');
        } elseif ($action === 'add_scale') {
            $evaluation->createScaleOption(
                $selectedPeriodId,
                (float) ($_POST['valor_esc'] ?? 0),
                (string) ($_POST['etiqueta_esc'] ?? ''),
                (string) ($_POST['descripcion_esc'] ?? ''),
                (string) ($_POST['activo_esc'] ?? 'SI')
            );
            set_flash('success', 'Opcion de escala agregada.');
        } elseif ($action === 'delete_scale') {
            $evaluation->deleteScaleOption($selectedPeriodId, (int) ($_POST['scale_id'] ?? 0));
            set_flash('success', 'Opcion de escala eliminada.');
        } elseif ($action === 'save_dimensions') {
            $evaluation->saveDimensions($_POST['dimensiones'] ?? []);
            set_flash('success', 'Ponderaciones y dimensiones actualizadas.');
        } elseif ($action === 'add_dimension') {
            $evaluation->createDimension(
                $selectedPeriodId,
                (string) ($_POST['codigo_area'] ?? Evaluation180::AREA_ADMINISTRATIVO),
                (string) ($_POST['nombre_dim'] ?? ''),
                (float) ($_POST['peso_dim'] ?? 0)
            );
            set_flash('success', 'Dimension agregada correctamente.');
        } elseif ($action === 'save_question') {
            $evaluation->saveQuestion((int) ($_POST['question_id'] ?? 0), $_POST);
            set_flash('success', 'Pregunta actualizada.');
        } elseif ($action === 'add_question') {
            $evaluation->createQuestion(
                $selectedPeriodId,
                (string) ($_POST['codigo_area'] ?? Evaluation180::AREA_ADMINISTRATIVO),
                (int) ($_POST['serial_dim'] ?? 0),
                (string) ($_POST['enunciado_pre'] ?? ''),
                (string) ($_POST['rol_aplica'] ?? 'AMBOS')
            );
            set_flash('success', 'Pregunta agregada correctamente.');
        } elseif ($action === 'delete_question') {
            $evaluation->deleteQuestion((int) ($_POST['question_id'] ?? 0));
            set_flash('success', 'Pregunta eliminada.');
        }
    } catch (Throwable $throwable) {
        set_flash('error', $throwable->getMessage());
    }

    redirect('configuracion.php?periodo=' . $selectedPeriodId);
}

$evaluation->ensurePeriodConfigured($selectedPeriodId);
$period = $evaluation->getConfiguredPeriod($selectedPeriodId);
$periods = $evaluation->getAvailablePeriods();
$config = $evaluation->getPeriodConfiguration($selectedPeriodId);
$areas = $evaluation->getAreas();
$scales = $config['escala'];
$scaleLocked = $evaluation->isScaleLocked($selectedPeriodId);
$dimensionsByArea = $config['dimensiones_por_area'];

$pageTitle = 'Configuracion';
$activeNav = 'config';
$currentAdmin = Auth::getAdminUser();
include __DIR__ . '/../templates/admin_header.php';
?>
<div class="flex flex-wrap items-center justify-between gap-4 mb-8">
    <div>
        <p class="text-xs uppercase tracking-[0.24em] font-extrabold text-primary">Instrumento por periodo</p>
        <h1 class="mt-2 text-3xl font-extrabold text-slate-900">Configuracion de ponderaciones y preguntas</h1>
        <p class="mt-3 text-slate-600">Cada periodo lectivo puede ajustar ventanas, estado, ponderaciones y banco de preguntas.</p>
    </div>
    <form method="get" class="rounded-2xl bg-white border border-slate-200 shadow-sm px-4 py-3">
        <label class="block text-xs uppercase tracking-wide font-bold text-slate-500 mb-2">Periodo</label>
        <div class="flex items-center gap-3">
            <select name="periodo" class="rounded-xl border border-slate-200 px-4 py-2 text-sm focus:border-primary focus:outline-none">
                <?php foreach ($periods as $periodOption): ?>
                <option value="<?= (int) $periodOption['serial_per'] ?>" <?= (int) $periodOption['serial_per'] === $selectedPeriodId ? 'selected' : '' ?>>
                    <?= htmlspecialchars($periodOption['nombre_per']) ?>
                </option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="rounded-xl bg-primary px-4 py-2 text-white text-sm font-bold">Cambiar</button>
        </div>
    </form>
</div>

<section class="rounded-[2rem] bg-white border border-slate-100 shadow-sm p-8 mb-8">
    <form method="post" class="grid lg:grid-cols-5 gap-4 items-end">
        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
        <input type="hidden" name="periodo" value="<?= $selectedPeriodId ?>">
        <input type="hidden" name="action" value="save_period">
        <div>
            <label class="block text-xs uppercase tracking-wide font-bold text-slate-500 mb-2">Inicio autoevaluacion</label>
            <input type="datetime-local" name="fecha_inicio_autoevaluacion" value="<?= htmlspecialchars(!empty($period['fecha_inicio_autoevaluacion']) ? date('Y-m-d\TH:i', strtotime((string) $period['fecha_inicio_autoevaluacion'])) : '') ?>" class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:border-primary focus:outline-none">
        </div>
        <div>
            <label class="block text-xs uppercase tracking-wide font-bold text-slate-500 mb-2">Fin autoevaluacion</label>
            <input type="datetime-local" name="fecha_fin_autoevaluacion" value="<?= htmlspecialchars(!empty($period['fecha_fin_autoevaluacion']) ? date('Y-m-d\TH:i', strtotime((string) $period['fecha_fin_autoevaluacion'])) : '') ?>" class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:border-primary focus:outline-none">
        </div>
        <div>
            <label class="block text-xs uppercase tracking-wide font-bold text-slate-500 mb-2">Inicio superior</label>
            <input type="datetime-local" name="fecha_inicio_supervisor" value="<?= htmlspecialchars(!empty($period['fecha_inicio_supervisor']) ? date('Y-m-d\TH:i', strtotime((string) $period['fecha_inicio_supervisor'])) : '') ?>" class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:border-primary focus:outline-none">
        </div>
        <div>
            <label class="block text-xs uppercase tracking-wide font-bold text-slate-500 mb-2">Fin superior</label>
            <input type="datetime-local" name="fecha_fin_supervisor" value="<?= htmlspecialchars(!empty($period['fecha_fin_supervisor']) ? date('Y-m-d\TH:i', strtotime((string) $period['fecha_fin_supervisor'])) : '') ?>" class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:border-primary focus:outline-none">
        </div>
        <div>
            <label class="block text-xs uppercase tracking-wide font-bold text-slate-500 mb-2">Estado</label>
            <select name="estado_cfg" class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:border-primary focus:outline-none">
                <?php foreach (['BORRADOR', 'ACTIVO', 'CERRADO'] as $status): ?>
                <option value="<?= $status ?>" <?= ($period['estado_cfg'] ?? 'BORRADOR') === $status ? 'selected' : '' ?>><?= $status ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="lg:col-span-4">
            <label class="block text-xs uppercase tracking-wide font-bold text-slate-500 mb-2">Observacion general del periodo</label>
            <input type="text" name="observacion_cfg" value="<?= htmlspecialchars($period['observacion_cfg'] ?? '') ?>" class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:border-primary focus:outline-none" placeholder="Notas administrativas del periodo">
        </div>
        <div>
            <button type="submit" class="w-full rounded-2xl bg-primary px-5 py-3 text-white font-extrabold hover:bg-primary/90 transition">Guardar periodo</button>
        </div>
    </form>
</section>

<section class="rounded-[2rem] bg-white border border-slate-100 shadow-sm p-8 mb-8">
    <div class="flex flex-wrap items-start justify-between gap-4 mb-6">
        <div>
            <p class="text-xs uppercase tracking-[0.24em] font-extrabold text-primary">Escala del periodo</p>
            <h2 class="mt-2 text-2xl font-extrabold text-slate-900">Valores y etiquetas de valoracion</h2>
            <p class="mt-2 text-sm text-slate-500">Los resultados se normalizan automaticamente a 0-100 para mantener comparabilidad entre periodos aunque cambie esta escala.</p>
            <?php if (!empty($config['escala_resumen'])): ?>
            <p class="mt-3 text-sm font-semibold text-slate-700">Escala activa: <?= htmlspecialchars($config['escala_resumen']) ?></p>
            <?php endif; ?>
        </div>
        <form method="post" id="save-scales-form">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <input type="hidden" name="periodo" value="<?= $selectedPeriodId ?>">
            <input type="hidden" name="action" value="save_scales">
            <button type="submit" class="rounded-2xl bg-slate-900 px-5 py-3 text-white font-extrabold hover:bg-slate-800 transition disabled:cursor-not-allowed disabled:bg-slate-300" <?= $scaleLocked ? 'disabled' : '' ?>>Guardar escala</button>
        </form>
    </div>

    <?php if ($scaleLocked): ?>
    <div class="mb-6 rounded-2xl border border-amber-200 bg-amber-50 px-5 py-4 text-sm text-amber-800">
        La escala de este periodo esta bloqueada porque ya existen evaluaciones enviadas. Esto evita distorsionar los resultados medibles del periodo.
    </div>
    <?php endif; ?>

    <div class="space-y-4">
        <?php foreach ($scales as $scale): ?>
        <div class="grid xl:grid-cols-[120px,1fr,1.2fr,110px,110px,auto] gap-3 items-end rounded-3xl border border-slate-200 p-5">
            <div>
                <label class="block text-xs uppercase tracking-wide font-bold text-slate-500 mb-2">Valor</label>
                <input type="number" step="0.01" form="save-scales-form" name="escalas[<?= (int) $scale['serial_esc'] ?>][valor_esc]" value="<?= htmlspecialchars((string) $scale['valor_esc']) ?>" class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:border-primary focus:outline-none disabled:bg-slate-100 disabled:text-slate-500" <?= $scaleLocked ? 'disabled' : '' ?>>
            </div>
            <div>
                <label class="block text-xs uppercase tracking-wide font-bold text-slate-500 mb-2">Etiqueta</label>
                <input type="text" form="save-scales-form" name="escalas[<?= (int) $scale['serial_esc'] ?>][etiqueta_esc]" value="<?= htmlspecialchars($scale['etiqueta_esc']) ?>" class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:border-primary focus:outline-none disabled:bg-slate-100 disabled:text-slate-500" <?= $scaleLocked ? 'disabled' : '' ?>>
            </div>
            <div>
                <label class="block text-xs uppercase tracking-wide font-bold text-slate-500 mb-2">Descripcion</label>
                <input type="text" form="save-scales-form" name="escalas[<?= (int) $scale['serial_esc'] ?>][descripcion_esc]" value="<?= htmlspecialchars($scale['descripcion_esc'] ?? '') ?>" class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:border-primary focus:outline-none disabled:bg-slate-100 disabled:text-slate-500" <?= $scaleLocked ? 'disabled' : '' ?>>
            </div>
            <div>
                <label class="block text-xs uppercase tracking-wide font-bold text-slate-500 mb-2">Orden</label>
                <input type="number" form="save-scales-form" name="escalas[<?= (int) $scale['serial_esc'] ?>][orden_esc]" value="<?= (int) $scale['orden_esc'] ?>" class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:border-primary focus:outline-none disabled:bg-slate-100 disabled:text-slate-500" <?= $scaleLocked ? 'disabled' : '' ?>>
            </div>
            <div>
                <label class="block text-xs uppercase tracking-wide font-bold text-slate-500 mb-2">Activa</label>
                <select form="save-scales-form" name="escalas[<?= (int) $scale['serial_esc'] ?>][activo_esc]" class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:border-primary focus:outline-none disabled:bg-slate-100 disabled:text-slate-500" <?= $scaleLocked ? 'disabled' : '' ?>>
                    <option value="SI" <?= ($scale['activo_esc'] ?? 'SI') === 'SI' ? 'selected' : '' ?>>SI</option>
                    <option value="NO" <?= ($scale['activo_esc'] ?? '') === 'NO' ? 'selected' : '' ?>>NO</option>
                </select>
            </div>
            <div class="flex items-center xl:justify-end">
                <?php if ($scaleLocked): ?>
                <span class="text-xs font-bold text-slate-400">Bloqueada</span>
                <?php else: ?>
                <form method="post">
                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                    <input type="hidden" name="periodo" value="<?= $selectedPeriodId ?>">
                    <input type="hidden" name="action" value="delete_scale">
                    <input type="hidden" name="scale_id" value="<?= (int) $scale['serial_esc'] ?>">
                    <button type="submit" class="text-xs font-bold text-red-600 hover:text-red-700">Eliminar</button>
                </form>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="rounded-[2rem] bg-white border border-slate-100 shadow-sm p-8 mb-8">
    <div class="mb-6">
        <p class="text-xs uppercase tracking-[0.24em] font-extrabold text-primary">Nueva opcion de escala</p>
        <h2 class="mt-2 text-2xl font-extrabold text-slate-900">Agregar valor de valoracion</h2>
    </div>
    <form method="post" class="grid xl:grid-cols-[140px,1fr,1.2fr,140px,auto] gap-3 items-end">
        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
        <input type="hidden" name="periodo" value="<?= $selectedPeriodId ?>">
        <input type="hidden" name="action" value="add_scale">
        <div>
            <label class="block text-xs uppercase tracking-wide font-bold text-slate-500 mb-2">Valor</label>
            <input type="number" step="0.01" name="valor_esc" class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:border-primary focus:outline-none disabled:bg-slate-100 disabled:text-slate-500" required <?= $scaleLocked ? 'disabled' : '' ?>>
        </div>
        <div>
            <label class="block text-xs uppercase tracking-wide font-bold text-slate-500 mb-2">Etiqueta</label>
            <input type="text" name="etiqueta_esc" class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:border-primary focus:outline-none disabled:bg-slate-100 disabled:text-slate-500" required <?= $scaleLocked ? 'disabled' : '' ?>>
        </div>
        <div>
            <label class="block text-xs uppercase tracking-wide font-bold text-slate-500 mb-2">Descripcion</label>
            <input type="text" name="descripcion_esc" class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:border-primary focus:outline-none disabled:bg-slate-100 disabled:text-slate-500" <?= $scaleLocked ? 'disabled' : '' ?>>
        </div>
        <div>
            <label class="block text-xs uppercase tracking-wide font-bold text-slate-500 mb-2">Activa</label>
            <select name="activo_esc" class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:border-primary focus:outline-none disabled:bg-slate-100 disabled:text-slate-500" <?= $scaleLocked ? 'disabled' : '' ?>>
                <option value="SI">SI</option>
                <option value="NO">NO</option>
            </select>
        </div>
        <button type="submit" class="rounded-2xl border border-slate-300 px-5 py-3 text-sm font-bold text-slate-700 hover:bg-slate-100 transition disabled:cursor-not-allowed disabled:bg-slate-100 disabled:text-slate-400" <?= $scaleLocked ? 'disabled' : '' ?>>Agregar opcion</button>
    </form>
</section>

<section class="rounded-[2rem] bg-white border border-slate-100 shadow-sm p-8 mb-8">
    <form method="post">
        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
        <input type="hidden" name="periodo" value="<?= $selectedPeriodId ?>">
        <input type="hidden" name="action" value="save_dimensions">
        <div class="flex items-center justify-between gap-4 mb-6">
            <div>
                <p class="text-xs uppercase tracking-[0.24em] font-extrabold text-primary">Ponderaciones</p>
                <h2 class="mt-2 text-2xl font-extrabold text-slate-900">Dimensiones por area</h2>
            </div>
            <button type="submit" class="rounded-2xl bg-slate-900 px-5 py-3 text-white font-extrabold hover:bg-slate-800 transition">Guardar ponderaciones</button>
        </div>
        <div class="space-y-8">
            <?php foreach ($areas as $area): ?>
            <div class="rounded-3xl border border-slate-200 p-6">
                <div class="flex items-center justify-between gap-4 mb-4">
                    <div>
                        <h3 class="text-xl font-extrabold text-slate-900"><?= htmlspecialchars($area['nombre_area']) ?></h3>
                        <p class="text-sm text-slate-500"><?= htmlspecialchars($area['descripcion_area'] ?? '') ?></p>
                    </div>
                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-bold bg-primary/10 text-primary">
                        <?= count($dimensionsByArea[$area['codigo_area']] ?? []) ?> dimensiones
                    </span>
                </div>
                <div class="grid lg:grid-cols-2 gap-4">
                    <?php foreach ($dimensionsByArea[$area['codigo_area']] ?? [] as $dimension): ?>
                    <div class="rounded-3xl bg-slate-50 border border-slate-200 p-5">
                        <label class="block text-xs uppercase tracking-wide font-bold text-slate-500 mb-2">Nombre</label>
                        <input type="text" name="dimensiones[<?= (int) $dimension['serial_dim'] ?>][nombre_dim]" value="<?= htmlspecialchars($dimension['nombre_dim']) ?>" class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:border-primary focus:outline-none">
                        <div class="mt-4 grid grid-cols-[1fr,1fr] gap-3">
                            <div>
                                <label class="block text-xs uppercase tracking-wide font-bold text-slate-500 mb-2">Peso</label>
                                <input type="number" step="0.01" min="0" max="100" name="dimensiones[<?= (int) $dimension['serial_dim'] ?>][peso_dim]" value="<?= htmlspecialchars((string) $dimension['peso_dim']) ?>" class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:border-primary focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-xs uppercase tracking-wide font-bold text-slate-500 mb-2">Activa</label>
                                <select name="dimensiones[<?= (int) $dimension['serial_dim'] ?>][activo_dim]" class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:border-primary focus:outline-none">
                                    <option value="SI" <?= ($dimension['activo_dim'] ?? 'SI') === 'SI' ? 'selected' : '' ?>>SI</option>
                                    <option value="NO" <?= ($dimension['activo_dim'] ?? '') === 'NO' ? 'selected' : '' ?>>NO</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </form>
</section>

<section class="rounded-[2rem] bg-white border border-slate-100 shadow-sm p-8 mb-8">
    <div class="mb-6">
        <p class="text-xs uppercase tracking-[0.24em] font-extrabold text-primary">Nueva dimension</p>
        <h2 class="mt-2 text-2xl font-extrabold text-slate-900">Agregar dimensiones al periodo</h2>
    </div>
    <div class="grid lg:grid-cols-2 gap-6">
        <?php foreach ($areas as $area): ?>
        <form method="post" class="rounded-3xl border border-slate-200 p-6 grid md:grid-cols-[1fr,120px,auto] gap-3 items-end">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <input type="hidden" name="periodo" value="<?= $selectedPeriodId ?>">
            <input type="hidden" name="action" value="add_dimension">
            <input type="hidden" name="codigo_area" value="<?= htmlspecialchars($area['codigo_area']) ?>">
            <div class="md:col-span-3">
                <p class="text-sm font-extrabold text-slate-900"><?= htmlspecialchars($area['nombre_area']) ?></p>
                <p class="text-xs text-slate-500 mt-1"><?= htmlspecialchars($area['descripcion_area'] ?? '') ?></p>
            </div>
            <div>
                <label class="block text-xs uppercase tracking-wide font-bold text-slate-500 mb-2">Nombre</label>
                <input type="text" name="nombre_dim" class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:border-primary focus:outline-none" placeholder="Nombre de la dimension" required>
            </div>
            <div>
                <label class="block text-xs uppercase tracking-wide font-bold text-slate-500 mb-2">Peso</label>
                <input type="number" step="0.01" min="0" max="100" name="peso_dim" class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:border-primary focus:outline-none" required>
            </div>
            <button type="submit" class="rounded-2xl border border-slate-300 px-5 py-3 text-sm font-bold text-slate-700 hover:bg-slate-100 transition">Agregar</button>
        </form>
        <?php endforeach; ?>
    </div>
</section>

<div class="space-y-8">
    <?php foreach ($areas as $area): ?>
    <section class="rounded-[2rem] bg-white border border-slate-100 shadow-sm p-8">
        <div class="mb-6">
            <p class="text-xs uppercase tracking-[0.24em] font-extrabold text-primary">Banco de preguntas</p>
            <h2 class="mt-2 text-2xl font-extrabold text-slate-900"><?= htmlspecialchars($area['nombre_area']) ?></h2>
        </div>
        <div class="space-y-6">
            <?php foreach ($dimensionsByArea[$area['codigo_area']] ?? [] as $dimension): ?>
            <div class="rounded-3xl border border-slate-200 p-6">
                <div class="flex items-center justify-between gap-4 mb-5">
                    <div>
                        <h3 class="text-xl font-extrabold text-slate-900"><?= htmlspecialchars($dimension['nombre_dim']) ?></h3>
                        <p class="text-sm text-slate-500">Peso configurado: <?= (float) $dimension['peso_dim'] ?>%</p>
                    </div>
                </div>
                <div class="space-y-4">
                    <?php foreach ($dimension['preguntas'] as $question): ?>
                    <form method="post" class="grid xl:grid-cols-[1.7fr,180px,110px,110px,auto,auto] gap-3 items-end">
                        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                        <input type="hidden" name="periodo" value="<?= $selectedPeriodId ?>">
                        <input type="hidden" name="action" value="save_question">
                        <input type="hidden" name="question_id" value="<?= (int) $question['serial_pre'] ?>">
                        <div>
                            <label class="block text-xs uppercase tracking-wide font-bold text-slate-500 mb-2">Pregunta</label>
                            <input type="text" name="enunciado_pre" value="<?= htmlspecialchars($question['enunciado_pre']) ?>" class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:border-primary focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs uppercase tracking-wide font-bold text-slate-500 mb-2">Aplica a</label>
                            <select name="rol_aplica" class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:border-primary focus:outline-none">
                                <?php foreach (['AMBOS', 'AUTO', 'SUPERIOR'] as $role): ?>
                                <option value="<?= $role ?>" <?= ($question['rol_aplica'] ?? 'AMBOS') === $role ? 'selected' : '' ?>><?= $role ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs uppercase tracking-wide font-bold text-slate-500 mb-2">Orden</label>
                            <input type="number" name="orden_pre" value="<?= (int) $question['orden_pre'] ?>" class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:border-primary focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs uppercase tracking-wide font-bold text-slate-500 mb-2">Activa</label>
                            <select name="activo_pre" class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:border-primary focus:outline-none">
                                <option value="SI" <?= ($question['activo_pre'] ?? 'SI') === 'SI' ? 'selected' : '' ?>>SI</option>
                                <option value="NO" <?= ($question['activo_pre'] ?? '') === 'NO' ? 'selected' : '' ?>>NO</option>
                            </select>
                        </div>
                        <button type="submit" class="rounded-2xl bg-slate-900 px-4 py-3 text-white text-sm font-extrabold hover:bg-slate-800 transition">Guardar</button>
                    </form>
                    <form method="post" class="mt-2">
                        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                        <input type="hidden" name="periodo" value="<?= $selectedPeriodId ?>">
                        <input type="hidden" name="action" value="delete_question">
                        <input type="hidden" name="question_id" value="<?= (int) $question['serial_pre'] ?>">
                        <button type="submit" class="text-xs font-bold text-red-600 hover:text-red-700">Eliminar pregunta</button>
                    </form>
                    <?php endforeach; ?>
                </div>
                <form method="post" class="mt-5 grid xl:grid-cols-[1.7fr,180px,auto] gap-3 items-end">
                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                    <input type="hidden" name="periodo" value="<?= $selectedPeriodId ?>">
                    <input type="hidden" name="action" value="add_question">
                    <input type="hidden" name="codigo_area" value="<?= htmlspecialchars($area['codigo_area']) ?>">
                    <input type="hidden" name="serial_dim" value="<?= (int) $dimension['serial_dim'] ?>">
                    <div>
                        <label class="block text-xs uppercase tracking-wide font-bold text-slate-500 mb-2">Nueva pregunta</label>
                        <input type="text" name="enunciado_pre" class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:border-primary focus:outline-none" placeholder="Redacte la pregunta" required>
                    </div>
                    <div>
                        <label class="block text-xs uppercase tracking-wide font-bold text-slate-500 mb-2">Aplica a</label>
                        <select name="rol_aplica" class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:border-primary focus:outline-none">
                            <?php foreach (['AMBOS', 'AUTO', 'SUPERIOR'] as $role): ?>
                            <option value="<?= $role ?>"><?= $role ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="rounded-2xl border border-slate-300 px-5 py-3 text-sm font-bold text-slate-700 hover:bg-slate-100 transition">Agregar pregunta</button>
                </form>
            </div>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endforeach; ?>
</div>
<?php include __DIR__ . '/../templates/admin_footer.php'; ?>
