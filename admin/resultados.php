<?php
require_once __DIR__ . '/../bootstrap.php';

Auth::requireAdmin();

$evaluation = new Evaluation180();
$activeAcademicPeriod = $evaluation->getActiveAcademicPeriod();
$selectedPeriodId = (int) ($_GET['periodo'] ?? ($activeAcademicPeriod['serial_per'] ?? 0));

if ($selectedPeriodId <= 0) {
    throw new RuntimeException('No existe un periodo disponible.');
}

$filters = [
    'search' => $_GET['search'] ?? '',
    'area' => $_GET['area'] ?? '',
    'docente' => $_GET['docente'] ?? '',
];

$evaluation->ensurePeriodConfigured($selectedPeriodId);
$evaluation->syncActiveEmployees($selectedPeriodId);
$period = $evaluation->getConfiguredPeriod($selectedPeriodId);
$periods = $evaluation->getAvailablePeriods();
$areas = $evaluation->getAreas();
$results = $evaluation->getResultsForAdmin($selectedPeriodId, $filters);

$pageTitle = 'Resultados';
$activeNav = 'resultados';
$currentAdmin = Auth::getAdminUser();
include __DIR__ . '/../templates/admin_header.php';
?>
<div class="flex flex-wrap items-center justify-between gap-4 mb-8">
    <div>
        <p class="text-xs uppercase tracking-[0.24em] font-extrabold text-primary">Reporte consolidado</p>
        <h1 class="mt-2 text-3xl font-extrabold text-slate-900">Resultados del periodo</h1>
        <p class="mt-3 text-slate-600">Integracion: 60% jefe inmediato y 40% autoevaluacion. Los resultados se muestran normalizados a 0-100 para comparar periodos con escalas distintas.</p>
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
            <button type="submit" class="rounded-xl bg-primary px-4 py-2 text-white text-sm font-bold">Ver</button>
        </div>
    </form>
</div>

<section class="rounded-[2rem] bg-white border border-slate-100 shadow-sm p-6 mb-8">
    <form method="get" class="grid md:grid-cols-[1fr,0.9fr,0.8fr,auto] gap-3 items-end">
        <input type="hidden" name="periodo" value="<?= $selectedPeriodId ?>">
        <div>
            <label class="block text-xs uppercase tracking-wide font-bold text-slate-500 mb-2">Buscar</label>
            <input type="text" name="search" value="<?= htmlspecialchars((string) $filters['search']) ?>" class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:border-primary focus:outline-none" placeholder="Nombre o cedula">
        </div>
        <div>
            <label class="block text-xs uppercase tracking-wide font-bold text-slate-500 mb-2">Area</label>
            <select name="area" class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:border-primary focus:outline-none">
                <option value="">Todas</option>
                <?php foreach ($areas as $area): ?>
                <option value="<?= htmlspecialchars($area['codigo_area']) ?>" <?= ($filters['area'] ?? '') === $area['codigo_area'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($area['nombre_area']) ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label class="block text-xs uppercase tracking-wide font-bold text-slate-500 mb-2">Docente</label>
            <select name="docente" class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:border-primary focus:outline-none">
                <option value="">Todos</option>
                <option value="SI" <?= ($filters['docente'] ?? '') === 'SI' ? 'selected' : '' ?>>Solo docentes</option>
                <option value="NO" <?= ($filters['docente'] ?? '') === 'NO' ? 'selected' : '' ?>>No docentes</option>
            </select>
        </div>
        <button type="submit" class="rounded-2xl bg-slate-900 px-5 py-3 text-white text-sm font-bold hover:bg-slate-800 transition">Filtrar</button>
    </form>
</section>

<section class="rounded-[2rem] bg-white border border-slate-100 shadow-sm overflow-hidden">
    <div class="px-6 py-5 border-b border-slate-100">
        <p class="text-xs uppercase tracking-[0.24em] font-extrabold text-primary">Periodo seleccionado</p>
        <h2 class="mt-2 text-2xl font-extrabold text-slate-900"><?= htmlspecialchars($period['nombre_per'] ?? '') ?></h2>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-100">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-extrabold uppercase tracking-wide text-slate-500">Colaborador</th>
                    <th class="px-6 py-4 text-left text-xs font-extrabold uppercase tracking-wide text-slate-500">Area</th>
                    <th class="px-6 py-4 text-left text-xs font-extrabold uppercase tracking-wide text-slate-500">Superior</th>
                    <th class="px-6 py-4 text-left text-xs font-extrabold uppercase tracking-wide text-slate-500">Auto</th>
                    <th class="px-6 py-4 text-left text-xs font-extrabold uppercase tracking-wide text-slate-500">Jefe</th>
                    <th class="px-6 py-4 text-left text-xs font-extrabold uppercase tracking-wide text-slate-500">Final</th>
                    <th class="px-6 py-4 text-left text-xs font-extrabold uppercase tracking-wide text-slate-500">Lectura</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
                <?php foreach ($results as $row): ?>
                <tr>
                    <td class="px-6 py-4">
                        <p class="font-bold text-slate-900"><?= htmlspecialchars(employee_full_name($row)) ?></p>
                        <p class="text-sm text-slate-500"><?= htmlspecialchars($row['DOCUMENTOIDENTIDAD_EPL'] ?? '') ?></p>
                    </td>
                    <td class="px-6 py-4 text-sm text-slate-700">
                        <?= htmlspecialchars($evaluation->getAreaName($row['codigo_area'] ?? '')) ?>
                        <p class="mt-2 inline-flex rounded-full px-2.5 py-1 text-xs font-bold <?= ($row['es_docente'] ?? '') === 'SI' ? 'bg-blue-100 text-blue-700' : 'bg-slate-100 text-slate-600' ?>">
                            <?= ($row['es_docente'] ?? '') === 'SI' ? 'Docente' : 'No docente' ?>
                        </p>
                    </td>
                    <td class="px-6 py-4 text-sm text-slate-700"><?= htmlspecialchars(trim((string) (($row['supervisor_apellido'] ?? '') . ' ' . ($row['supervisor_nombre'] ?? '')))) ?: 'Sin asignar' ?></td>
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
                    <td class="px-6 py-4">
                        <p class="text-sm font-bold text-slate-900"><?= htmlspecialchars($row['interpretacion'] ?? 'Pendiente') ?></p>
                        <?php if (!empty($row['diferencia_significativa'])): ?>
                        <p class="mt-1 text-xs text-amber-700 font-bold">Diferencia > 25% de la escala</p>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php include __DIR__ . '/../templates/admin_footer.php'; ?>
