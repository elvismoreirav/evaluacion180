<?php
require_once __DIR__ . '/../bootstrap.php';

Auth::requireEmployee();

$evaluation = new Evaluation180();
$employeeUser = Auth::getEmployeeUser();
$activePeriod = $evaluation->getActiveAcademicPeriod();

if (!$activePeriod) {
    throw new RuntimeException('No existe un periodo lectivo activo.');
}

$serialPer = (int) $activePeriod['serial_per'];
$type = strtoupper((string) ($_GET['tipo'] ?? $_POST['tipo'] ?? 'AUTO'));
$evaluatedEmployeeId = isset($_GET['evaluado']) || isset($_POST['evaluado'])
    ? (int) ($_GET['evaluado'] ?? $_POST['evaluado'])
    : null;
$error = '';

if (request_method_is('POST')) {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        throw new RuntimeException('Token CSRF invalido.');
    }

    $scores = $_POST['puntajes'] ?? [];
    $observation = (string) ($_POST['observacion_general'] ?? '');

    try {
        $evaluation->submitEvaluation(
            $serialPer,
            (int) $employeeUser['serial_epl'],
            $type,
            $evaluatedEmployeeId,
            is_array($scores) ? $scores : [],
            $observation
        );
        set_flash('success', 'La evaluacion fue enviada correctamente.');
        redirect('dashboard.php');
    } catch (Throwable $throwable) {
        $error = $throwable->getMessage();
    }
}

$context = null;
try {
    $context = $evaluation->getEvaluationFormContext($serialPer, (int) $employeeUser['serial_epl'], $type, $evaluatedEmployeeId);
} catch (Throwable $throwable) {
    set_flash('error', $throwable->getMessage());
    redirect('dashboard.php');
}
$pageTitle = $type === 'AUTO' ? 'Autoevaluacion' : 'Evaluacion como superior';
$currentEmployee = $employeeUser;
include __DIR__ . '/../templates/public_header.php';
?>
<div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <div>
        <p class="text-xs uppercase tracking-[0.24em] font-extrabold text-primary"><?= $type === 'AUTO' ? 'Autoevaluacion' : 'Jefe inmediato' ?></p>
        <h1 class="mt-2 text-3xl font-extrabold text-slate-900">
            <?= $type === 'AUTO' ? 'Evalua su propio desempeno' : 'Evalua a ' . htmlspecialchars(employee_full_name($context['evaluado'])) ?>
        </h1>
        <p class="mt-3 text-slate-600">Area de instrumento: <strong><?= htmlspecialchars($evaluation->getAreaName($context['clasificacion']['codigo_area'] ?? '')) ?></strong>.</p>
    </div>
    <a href="dashboard.php" class="inline-flex items-center justify-center rounded-2xl border border-slate-300 px-5 py-3 text-sm font-bold text-slate-700 hover:bg-slate-100 transition">
        Volver al panel
    </a>
</div>

<?php if ($error): ?>
<div class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-red-700">
    <?= htmlspecialchars($error) ?>
</div>
<?php endif; ?>

<div class="mb-6 rounded-[2rem] bg-slate-900 text-white p-6 shadow-xl">
    <div class="grid md:grid-cols-3 gap-4">
        <div>
            <p class="text-xs uppercase tracking-wide text-white/60 font-bold">Periodo</p>
            <p class="mt-1 text-lg font-extrabold"><?= htmlspecialchars($context['periodo']['nombre_per'] ?? '') ?></p>
        </div>
        <div>
            <p class="text-xs uppercase tracking-wide text-white/60 font-bold">Escala</p>
            <p class="mt-1 text-sm text-white/90"><?= htmlspecialchars($context['escala_resumen'] ?: 'No configurada') ?></p>
        </div>
        <div>
            <p class="text-xs uppercase tracking-wide text-white/60 font-bold">Estado actual</p>
            <p class="mt-1 text-lg font-extrabold"><?= htmlspecialchars($context['evaluacion']['estado_eva'] ?? 'BORRADOR') ?></p>
        </div>
    </div>
</div>

<form method="post" class="space-y-6">
    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
    <input type="hidden" name="tipo" value="<?= htmlspecialchars($type) ?>">
    <input type="hidden" name="evaluado" value="<?= (int) ($context['evaluado']['SERIAL_EPL'] ?? 0) ?>">

    <?php foreach ($context['dimensiones'] as $index => $dimension): ?>
    <section class="rounded-[2rem] bg-white shadow-sm border border-slate-100 overflow-hidden">
        <div class="bg-primary px-6 py-5 text-white">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <p class="text-xs uppercase tracking-[0.24em] font-bold text-white/70">Dimension <?= $index + 1 ?></p>
                    <h2 class="mt-1 text-2xl font-extrabold"><?= htmlspecialchars($dimension['nombre_dim']) ?></h2>
                </div>
                <div class="rounded-2xl bg-white/15 px-4 py-3 text-center">
                    <p class="text-xs uppercase tracking-wide text-white/70 font-bold">Peso</p>
                    <p class="text-xl font-extrabold"><?= (float) $dimension['peso_dim'] ?>%</p>
                </div>
            </div>
        </div>
        <div class="p-6 space-y-5">
            <?php foreach ($dimension['preguntas'] as $question): ?>
            <div class="rounded-3xl border border-slate-200 p-5">
                <p class="text-base font-bold text-slate-900"><?= htmlspecialchars($question['enunciado_pre']) ?></p>
                <div class="mt-4 grid sm:grid-cols-2 xl:grid-cols-4 gap-3">
                    <?php foreach ($context['escala'] as $scaleOption): ?>
                    <label class="relative">
                        <?php $optionValue = (string) $scaleOption['valor_esc']; ?>
                        <input type="radio" name="puntajes[<?= (int) $question['serial_pre'] ?>]" value="<?= htmlspecialchars($optionValue) ?>" class="peer sr-only" <?= same_numeric_value($question['puntaje_actual'] ?? null, $scaleOption['valor_esc']) ? 'checked' : '' ?> required>
                        <span class="flex h-full items-center justify-between rounded-2xl border-2 border-slate-200 px-4 py-4 text-sm font-bold text-slate-700 transition peer-checked:border-primary peer-checked:bg-primary/5 peer-checked:text-primary">
                            <span><?= format_score((float) $scaleOption['valor_esc'], 2) ?></span>
                            <span class="text-right">
                                <?= htmlspecialchars($scaleOption['etiqueta_esc']) ?>
                                <?php if (!empty($scaleOption['descripcion_esc'])): ?>
                                <span class="block text-[11px] font-semibold text-slate-500 peer-checked:text-primary/80"><?= htmlspecialchars($scaleOption['descripcion_esc']) ?></span>
                                <?php endif; ?>
                            </span>
                        </span>
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endforeach; ?>

    <section class="rounded-[2rem] bg-white shadow-sm border border-slate-100 p-6">
        <label class="block text-sm font-bold text-slate-700 mb-2">Observacion general</label>
        <textarea name="observacion_general" rows="4" class="w-full rounded-2xl border-2 border-slate-200 px-4 py-3 focus:border-primary focus:outline-none" placeholder="Ingrese observaciones generales si corresponden"><?= htmlspecialchars($context['evaluacion']['observacion_general'] ?? '') ?></textarea>
        <div class="mt-6 flex flex-wrap gap-3">
            <button type="submit" class="inline-flex items-center justify-center rounded-2xl bg-primary px-6 py-3 text-white font-extrabold shadow-lg shadow-primary/30 hover:bg-primary/90 transition">
                Enviar evaluacion
            </button>
            <a href="dashboard.php" class="inline-flex items-center justify-center rounded-2xl border border-slate-300 px-6 py-3 font-bold text-slate-700 hover:bg-slate-100 transition">
                Cancelar
            </a>
        </div>
    </section>
</form>
<?php include __DIR__ . '/../templates/public_footer.php'; ?>
