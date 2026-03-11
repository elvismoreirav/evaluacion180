<?php
require_once __DIR__ . '/../bootstrap.php';

Auth::requireAdmin();

$evaluation = new Evaluation180();
$activeAcademicPeriod = $evaluation->getActiveAcademicPeriod();
$selectedPeriodId = (int) ($_GET['periodo'] ?? ($activeAcademicPeriod['serial_per'] ?? 0));

if ($selectedPeriodId <= 0) {
    throw new RuntimeException('No existe un periodo disponible.');
}

$evaluation->ensurePeriodConfigured($selectedPeriodId);
$evaluation->syncActiveEmployees($selectedPeriodId);
$period = $evaluation->getConfiguredPeriod($selectedPeriodId);
$periods = $evaluation->getAvailablePeriods();
$stats = $evaluation->getDashboardStats($selectedPeriodId);
$results = array_slice($evaluation->getResultsForAdmin($selectedPeriodId), 0, 8);

$pageTitle = 'Dashboard';
$activeNav = 'dashboard';
$currentAdmin = Auth::getAdminUser();
include __DIR__ . '/../templates/admin_header.php';
?>
<div class="flex flex-wrap items-center justify-between gap-4 mb-8">
    <div>
        <p class="text-xs uppercase tracking-[0.24em] font-extrabold text-primary">Resumen institucional</p>
        <h1 class="mt-2 text-3xl font-extrabold text-slate-900">Dashboard de evaluacion 180</h1>
        <p class="mt-3 text-slate-600">Control del periodo, personal activo, evaluaciones completadas y resultados integrados.</p>
    </div>
    <form method="get" class="rounded-2xl bg-white border border-slate-200 shadow-sm px-4 py-3">
        <label class="block text-xs uppercase tracking-wide font-bold text-slate-500 mb-2">Cambiar periodo</label>
        <div class="flex items-center gap-3">
            <select name="periodo" class="rounded-xl border border-slate-200 px-4 py-2 text-sm focus:border-primary focus:outline-none">
                <?php foreach ($periods as $periodOption): ?>
                <option value="<?= (int) $periodOption['serial_per'] ?>" <?= (int) $periodOption['serial_per'] === $selectedPeriodId ? 'selected' : '' ?>>
                    <?= htmlspecialchars($periodOption['nombre_per']) ?>
                </option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="rounded-xl bg-primary px-4 py-2 text-white text-sm font-bold">Ver</button>
        </div>
    </form>
</div>

<div class="grid sm:grid-cols-2 xl:grid-cols-6 gap-4 mb-8">
    <?php
    $cards = [
        ['label' => 'Activos', 'value' => $stats['activos'], 'class' => 'text-slate-900'],
        ['label' => 'Clasificados', 'value' => $stats['clasificados'], 'class' => 'text-blue-700'],
        ['label' => 'Con superior', 'value' => $stats['asignados'], 'class' => 'text-violet-700'],
        ['label' => 'Autoevaluaciones', 'value' => $stats['autoevaluaciones'], 'class' => 'text-emerald-700'],
        ['label' => 'Evaluaciones jefe', 'value' => $stats['supervisor'], 'class' => 'text-amber-700'],
        ['label' => 'Completadas', 'value' => $stats['completadas'], 'class' => 'text-primary'],
    ];
    foreach ($cards as $card):
    ?>
    <div class="rounded-[1.75rem] bg-white border border-slate-100 shadow-sm p-5">
        <p class="text-sm font-semibold text-slate-500"><?= $card['label'] ?></p>
        <p class="mt-3 text-3xl font-extrabold <?= $card['class'] ?>"><?= $card['value'] ?></p>
    </div>
    <?php endforeach; ?>
</div>

<div class="grid lg:grid-cols-[1.05fr,0.95fr] gap-6 mb-8">
    <section class="rounded-[2rem] bg-white border border-slate-100 shadow-sm p-8">
        <div class="flex items-center justify-between gap-4">
            <div>
                <p class="text-xs uppercase tracking-[0.24em] font-extrabold text-primary">Configuracion del periodo</p>
                <h2 class="mt-2 text-2xl font-extrabold text-slate-900"><?= htmlspecialchars($period['nombre_per'] ?? '') ?></h2>
            </div>
            <span class="inline-flex rounded-full px-4 py-2 text-xs font-extrabold <?= ($period['estado_cfg'] ?? 'BORRADOR') === 'ACTIVO' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600' ?>">
                <?= htmlspecialchars($period['estado_cfg'] ?? 'BORRADOR') ?>
            </span>
        </div>
        <div class="mt-6 grid md:grid-cols-2 gap-4">
            <div class="rounded-3xl bg-slate-50 border border-slate-200 p-5">
                <p class="text-xs uppercase tracking-wide font-bold text-slate-500">Autoevaluacion</p>
                <p class="mt-3 text-sm text-slate-700"><?= format_datetime($period['fecha_inicio_autoevaluacion'] ?? null) ?> a <?= format_datetime($period['fecha_fin_autoevaluacion'] ?? null) ?></p>
            </div>
            <div class="rounded-3xl bg-slate-50 border border-slate-200 p-5">
                <p class="text-xs uppercase tracking-wide font-bold text-slate-500">Jefe inmediato</p>
                <p class="mt-3 text-sm text-slate-700"><?= format_datetime($period['fecha_inicio_supervisor'] ?? null) ?> a <?= format_datetime($period['fecha_fin_supervisor'] ?? null) ?></p>
            </div>
        </div>
        <div class="mt-6 flex flex-wrap gap-3">
            <a href="personal.php?periodo=<?= $selectedPeriodId ?>" class="inline-flex items-center justify-center rounded-2xl bg-primary px-5 py-3 text-white font-extrabold shadow-lg shadow-primary/20 hover:bg-primary/90 transition">Administrar personal</a>
            <a href="configuracion.php?periodo=<?= $selectedPeriodId ?>" class="inline-flex items-center justify-center rounded-2xl border border-slate-300 px-5 py-3 font-bold text-slate-700 hover:bg-slate-100 transition">Configurar instrumento</a>
        </div>
    </section>
    <section class="rounded-[2rem] bg-slate-900 text-white shadow-xl p-8">
        <p class="text-xs uppercase tracking-[0.24em] font-extrabold text-accent">Regla institucional</p>
        <h2 class="mt-2 text-2xl font-extrabold">Modelo 180 con integracion ponderada</h2>
        <div class="mt-6 grid grid-cols-2 gap-4">
            <div class="rounded-3xl bg-white/10 p-5">
                <p class="text-xs uppercase tracking-wide font-bold text-white/60">Superior</p>
                <p class="mt-3 text-4xl font-extrabold">60%</p>
            </div>
            <div class="rounded-3xl bg-white/10 p-5">
                <p class="text-xs uppercase tracking-wide font-bold text-white/60">Autoevaluacion</p>
                <p class="mt-3 text-4xl font-extrabold">40%</p>
            </div>
        </div>
        <p class="mt-6 text-sm text-white/80">Si la diferencia entre ambas evaluaciones supera el 25% del rango de la escala activa, el resultado debe revisarse con evidencia objetiva.</p>
    </section>
</div>

<section class="rounded-[2rem] bg-white border border-slate-100 shadow-sm overflow-hidden">
    <div class="px-8 py-6 border-b border-slate-100 flex items-center justify-between gap-4">
        <div>
            <p class="text-xs uppercase tracking-[0.24em] font-extrabold text-primary">Resultados recientes</p>
            <h2 class="mt-2 text-2xl font-extrabold text-slate-900">Estado actual del personal</h2>
        </div>
        <a href="resultados.php?periodo=<?= $selectedPeriodId ?>" class="text-sm font-bold text-primary hover:underline">Ver reporte completo</a>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-100">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-extrabold uppercase tracking-wide text-slate-500">Colaborador</th>
                    <th class="px-6 py-4 text-left text-xs font-extrabold uppercase tracking-wide text-slate-500">Area</th>
                    <th class="px-6 py-4 text-left text-xs font-extrabold uppercase tracking-wide text-slate-500">Auto</th>
                    <th class="px-6 py-4 text-left text-xs font-extrabold uppercase tracking-wide text-slate-500">Superior</th>
                    <th class="px-6 py-4 text-left text-xs font-extrabold uppercase tracking-wide text-slate-500">Final</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
                <?php foreach ($results as $row): ?>
                <tr>
                    <td class="px-6 py-4">
                        <p class="font-bold text-slate-900"><?= htmlspecialchars(employee_full_name($row)) ?></p>
                        <p class="text-sm text-slate-500"><?= htmlspecialchars($row['DOCUMENTOIDENTIDAD_EPL'] ?? '') ?></p>
                    </td>
                    <td class="px-6 py-4 text-sm text-slate-700"><?= htmlspecialchars($evaluation->getAreaName($row['codigo_area'] ?? '')) ?></td>
                    <td class="px-6 py-4 text-sm text-slate-700">
                        <p><?= format_percentage(isset($row['puntaje_auto_normalizado']) ? (float) $row['puntaje_auto_normalizado'] : null) ?></p>
                        <p class="text-xs text-slate-400">Base: <?= format_score(isset($row['puntaje_auto']) ? (float) $row['puntaje_auto'] : null) ?></p>
                    </td>
                    <td class="px-6 py-4 text-sm text-slate-700">
                        <p><?= format_percentage(isset($row['puntaje_superior_normalizado']) ? (float) $row['puntaje_superior_normalizado'] : null) ?></p>
                        <p class="text-xs text-slate-400">Base: <?= format_score(isset($row['puntaje_superior']) ? (float) $row['puntaje_superior'] : null) ?></p>
                    </td>
                    <td class="px-6 py-4">
                        <span class="inline-flex rounded-full px-3 py-1 text-xs font-bold <?= score_badge_class(isset($row['puntaje_institucional_normalizado']) ? (float) $row['puntaje_institucional_normalizado'] : null) ?>">
                            <?= format_percentage(isset($row['puntaje_institucional_normalizado']) ? (float) $row['puntaje_institucional_normalizado'] : null) ?>
                        </span>
                        <p class="mt-1 text-xs text-slate-400">Base: <?= format_score(isset($row['puntaje_institucional']) ? (float) $row['puntaje_institucional'] : null) ?></p>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php include __DIR__ . '/../templates/admin_footer.php'; ?>
