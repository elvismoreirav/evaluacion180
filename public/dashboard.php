<?php
require_once __DIR__ . '/../bootstrap.php';

Auth::requireEmployee();

$evaluation = new Evaluation180();
$employeeUser = Auth::getEmployeeUser();
$activePeriod = $evaluation->getActiveAcademicPeriod();

if (!$activePeriod) {
    throw new RuntimeException('No existe un periodo lectivo activo.');
}

$evaluation->ensurePeriodConfigured((int) $activePeriod['serial_per']);
$dashboard = $evaluation->getCollaboratorDashboard((int) $employeeUser['serial_epl'], (int) $activePeriod['serial_per']);
$period = $dashboard['periodo'];
$now = time();
$autoWindowOpen = ($period['estado_cfg'] ?? '') === 'ACTIVO'
    && (!$period['fecha_inicio_autoevaluacion'] || strtotime((string) $period['fecha_inicio_autoevaluacion']) <= $now)
    && (!$period['fecha_fin_autoevaluacion'] || strtotime((string) $period['fecha_fin_autoevaluacion']) >= $now);
$supervisorWindowOpen = ($period['estado_cfg'] ?? '') === 'ACTIVO'
    && (!$period['fecha_inicio_supervisor'] || strtotime((string) $period['fecha_inicio_supervisor']) <= $now)
    && (!$period['fecha_fin_supervisor'] || strtotime((string) $period['fecha_fin_supervisor']) >= $now);

$pageTitle = 'Panel del colaborador';
$currentEmployee = $employeeUser;
include __DIR__ . '/../templates/public_header.php';
?>
<div class="mb-8 grid lg:grid-cols-[1.2fr,0.8fr] gap-6 items-start">
    <section class="rounded-[2rem] bg-white shadow-sm border border-slate-100 p-8">
        <p class="text-xs uppercase tracking-[0.24em] font-extrabold text-primary">Panel personal</p>
        <h1 class="mt-3 text-3xl font-extrabold text-slate-900"><?= htmlspecialchars($dashboard['empleado'] ? employee_full_name($dashboard['empleado']) : ($employeeUser['name'] ?? '')) ?></h1>
        <p class="mt-3 text-slate-600">
            Periodo configurado: <strong><?= htmlspecialchars($period['nombre_per'] ?? '') ?></strong>.
            Su clasificacion actual es <strong><?= htmlspecialchars($evaluation->getAreaName($dashboard['clasificacion']['codigo_area'] ?? '')) ?></strong>.
        </p>
        <?php if (($period['estado_cfg'] ?? '') !== 'ACTIVO'): ?>
        <div class="mt-5 rounded-2xl border border-amber-200 bg-amber-50 px-5 py-4 text-amber-800 text-sm">
            El periodo esta configurado en estado <?= htmlspecialchars($period['estado_cfg'] ?? 'BORRADOR') ?>. Las evaluaciones no se encuentran habilitadas.
        </div>
        <?php endif; ?>
    </section>
    <section class="rounded-[2rem] bg-slate-900 text-white shadow-xl p-8">
        <p class="text-xs uppercase tracking-[0.24em] font-extrabold text-accent">Resultado 180</p>
        <div class="mt-5 grid grid-cols-3 gap-3">
            <div class="rounded-2xl bg-white/10 p-4">
                <p class="text-xs text-white/70">Auto</p>
                <p class="mt-2 text-2xl font-extrabold"><?= format_percentage(isset($dashboard['resultado']['autoevaluacion']['puntaje_normalizado']) ? (float) $dashboard['resultado']['autoevaluacion']['puntaje_normalizado'] : null) ?></p>
                <p class="mt-1 text-xs text-white/60">Base: <?= format_score(isset($dashboard['resultado']['autoevaluacion']['puntaje_final']) ? (float) $dashboard['resultado']['autoevaluacion']['puntaje_final'] : null) ?></p>
            </div>
            <div class="rounded-2xl bg-white/10 p-4">
                <p class="text-xs text-white/70">Superior</p>
                <p class="mt-2 text-2xl font-extrabold"><?= format_percentage(isset($dashboard['resultado']['supervisor']['puntaje_normalizado']) ? (float) $dashboard['resultado']['supervisor']['puntaje_normalizado'] : null) ?></p>
                <p class="mt-1 text-xs text-white/60">Base: <?= format_score(isset($dashboard['resultado']['supervisor']['puntaje_final']) ? (float) $dashboard['resultado']['supervisor']['puntaje_final'] : null) ?></p>
            </div>
            <div class="rounded-2xl bg-accent text-slate-900 p-4">
                <p class="text-xs font-bold">Final</p>
                <p class="mt-2 text-2xl font-extrabold"><?= format_percentage(isset($dashboard['resultado']['puntaje_institucional_normalizado']) ? (float) $dashboard['resultado']['puntaje_institucional_normalizado'] : null) ?></p>
                <p class="mt-1 text-xs text-slate-700">Base: <?= format_score(isset($dashboard['resultado']['puntaje_institucional']) ? (float) $dashboard['resultado']['puntaje_institucional'] : null) ?></p>
            </div>
        </div>
        <p class="mt-4 text-sm text-white/80"><?= htmlspecialchars($dashboard['resultado']['interpretacion'] ?? 'Pendiente') ?></p>
        <?php if (!empty($dashboard['resultado']['escala_resumen'])): ?>
        <p class="mt-2 text-xs text-white/60">Escala activa: <?= htmlspecialchars($dashboard['resultado']['escala_resumen']) ?></p>
        <?php endif; ?>
        <?php if (!empty($dashboard['resultado']['diferencia_significativa'])): ?>
        <div class="mt-4 rounded-2xl bg-white/10 px-4 py-3 text-sm text-white/90">
            Existe una diferencia mayor al 25% del rango de la escala entre la autoevaluacion y la evaluacion del superior.
        </div>
        <?php endif; ?>
    </section>
</div>

<div class="grid lg:grid-cols-[0.95fr,1.05fr] gap-6">
    <section class="rounded-[2rem] bg-white shadow-sm border border-slate-100 p-8">
        <div class="flex items-center justify-between gap-4">
            <div>
                <p class="text-xs uppercase tracking-[0.24em] font-extrabold text-primary">Autoevaluacion</p>
                <h2 class="mt-2 text-2xl font-extrabold text-slate-900">Su evaluacion personal</h2>
            </div>
            <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold <?= !empty($dashboard['autoevaluacion']['puntaje_final']) ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' ?>">
                <?= !empty($dashboard['autoevaluacion']['puntaje_final']) ? 'Enviada' : 'Pendiente' ?>
            </span>
        </div>
        <p class="mt-4 text-slate-600">Complete su autoevaluacion con la escala activa configurada para este periodo.</p>
        <div class="mt-6 rounded-3xl bg-slate-50 border border-slate-200 p-5">
            <p class="text-sm text-slate-600">Area de evaluacion</p>
            <p class="mt-1 text-lg font-extrabold text-slate-900"><?= htmlspecialchars($evaluation->getAreaName($dashboard['clasificacion']['codigo_area'] ?? '')) ?></p>
            <p class="mt-4 text-sm text-slate-600">Estado actual</p>
            <p class="mt-1 text-lg font-bold text-slate-900"><?= !empty($dashboard['autoevaluacion']['puntaje_final']) ? 'Enviada el ' . format_datetime($dashboard['autoevaluacion']['fecha_envio'] ?? null) : 'Todavia no enviada' ?></p>
        </div>
        <div class="mt-6">
            <?php if ($autoWindowOpen): ?>
            <a href="evaluacion.php?tipo=AUTO" class="inline-flex items-center justify-center rounded-2xl bg-primary px-6 py-3 text-white font-extrabold shadow-lg shadow-primary/30 hover:bg-primary/90 transition">
                <?= !empty($dashboard['autoevaluacion']['puntaje_final']) ? 'Editar autoevaluacion' : 'Iniciar autoevaluacion' ?>
            </a>
            <?php else: ?>
            <span class="inline-flex items-center justify-center rounded-2xl bg-gray-200 px-6 py-3 text-gray-500 font-extrabold">
                Ventana no disponible
            </span>
            <?php endif; ?>
        </div>
    </section>

    <section class="rounded-[2rem] bg-white shadow-sm border border-slate-100 p-8">
        <div class="flex items-center justify-between gap-4">
            <div>
                <p class="text-xs uppercase tracking-[0.24em] font-extrabold text-primary">Como jefe inmediato</p>
                <h2 class="mt-2 text-2xl font-extrabold text-slate-900">Evaluaciones pendientes</h2>
            </div>
            <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-700">
                <?= count($dashboard['tareas_supervisor']) ?> asignadas
            </span>
        </div>
        <?php if (empty($dashboard['tareas_supervisor'])): ?>
        <div class="mt-6 rounded-3xl bg-slate-50 border border-slate-200 p-6 text-slate-600">
            No tiene colaboradores asignados como superior en este periodo.
        </div>
        <?php else: ?>
        <div class="mt-6 space-y-4">
            <?php foreach ($dashboard['tareas_supervisor'] as $task): ?>
            <div class="rounded-3xl border border-slate-200 p-5">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                    <div>
                        <p class="text-lg font-extrabold text-slate-900"><?= htmlspecialchars(employee_full_name($task)) ?></p>
                        <p class="text-sm text-slate-500"><?= htmlspecialchars($task['DOCUMENTOIDENTIDAD_EPL'] ?? '') ?> · <?= htmlspecialchars($evaluation->getAreaName($task['codigo_area'] ?? '')) ?></p>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold <?= !empty($task['puntaje_final']) ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' ?>">
                            <?= !empty($task['puntaje_final']) ? 'Enviada' : 'Pendiente' ?>
                        </span>
                        <?php if ($supervisorWindowOpen): ?>
                        <a href="evaluacion.php?tipo=SUPERIOR&evaluado=<?= (int) $task['serial_epl_subordinado'] ?>" class="inline-flex items-center justify-center rounded-2xl bg-slate-900 px-5 py-3 text-white font-bold hover:bg-slate-800 transition">
                            <?= !empty($task['puntaje_final']) ? 'Editar' : 'Evaluar' ?>
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </section>
</div>
<?php include __DIR__ . '/../templates/public_footer.php'; ?>
