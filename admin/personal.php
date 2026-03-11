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
        if ($action === 'sync_personal') {
            $result = $evaluation->syncActiveEmployees($selectedPeriodId);
            set_flash('success', "Se sincronizaron {$result['insertados']} registros nuevos de {$result['total_activos']} activos.");
        } elseif ($action === 'bulk_classify') {
            $selected = array_filter(array_map('intval', explode(',', (string) ($_POST['seleccion'] ?? ''))));
            $updated = $evaluation->bulkUpdateClassifications(
                $selectedPeriodId,
                $selected,
                (string) ($_POST['bulk_area'] ?? '') ?: null,
                (string) ($_POST['bulk_docente'] ?? '') ?: null
            );
            set_flash('success', "Se actualizaron {$updated} colaboradores.");
        } elseif ($action === 'bulk_supervisor') {
            $selected = array_filter(array_map('intval', explode(',', (string) ($_POST['seleccion'] ?? ''))));
            $supervisorId = (int) ($_POST['bulk_supervisor_id'] ?? 0);
            $updated = $evaluation->bulkAssignSupervisor($selectedPeriodId, $selected, $supervisorId);
            set_flash('success', "Se asigno el superior a {$updated} colaboradores.");
        } elseif ($action === 'save_employee') {
            $employeeId = (int) ($_POST['employee_id'] ?? 0);
            $evaluation->updateEmployeeClassification(
                $selectedPeriodId,
                $employeeId,
                (string) ($_POST['codigo_area'] ?? Evaluation180::AREA_ADMINISTRATIVO),
                (string) ($_POST['es_docente'] ?? 'NO'),
                (string) ($_POST['observacion'] ?? '')
            );
            $supervisorRaw = (string) ($_POST['serial_epl_superior'] ?? '');
            $evaluation->assignSupervisor($selectedPeriodId, $employeeId, $supervisorRaw === '' ? null : (int) $supervisorRaw);
            set_flash('success', 'Colaborador actualizado correctamente.');
        }
    } catch (Throwable $throwable) {
        set_flash('error', $throwable->getMessage());
    }

    redirect('personal.php?periodo=' . $selectedPeriodId);
}

$evaluation->ensurePeriodConfigured($selectedPeriodId);
$evaluation->syncActiveEmployees($selectedPeriodId);
$period = $evaluation->getConfiguredPeriod($selectedPeriodId);
$periods = $evaluation->getAvailablePeriods();
$areas = $evaluation->getAreas();
$supervisors = $evaluation->getPotentialSupervisors();
$filters = [
    'search' => $_GET['search'] ?? '',
    'area' => $_GET['area'] ?? '',
    'docente' => $_GET['docente'] ?? '',
];
$employees = $evaluation->getEmployeesForAdmin($selectedPeriodId, $filters);

$pageTitle = 'Personal';
$activeNav = 'personal';
$currentAdmin = Auth::getAdminUser();
include __DIR__ . '/../templates/admin_header.php';
?>
<div class="flex flex-wrap items-center justify-between gap-4 mb-8">
    <div>
        <p class="text-xs uppercase tracking-[0.24em] font-extrabold text-primary">Operacion del personal</p>
        <h1 class="mt-2 text-3xl font-extrabold text-slate-900">Clasificacion y asignacion de superiores</h1>
        <p class="mt-3 text-slate-600">Aqui se identifica a docentes de forma masiva o individual y se asigna el jefe inmediato por periodo.</p>
    </div>
    <form method="get" class="rounded-2xl bg-white border border-slate-200 shadow-sm px-4 py-3">
        <label class="block text-xs uppercase tracking-wide font-bold text-slate-500 mb-2">Periodo de trabajo</label>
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

<div class="grid xl:grid-cols-[0.95fr,1.05fr] gap-6 mb-8">
    <section class="rounded-[2rem] bg-white border border-slate-100 shadow-sm p-6">
        <form method="post" class="flex flex-wrap items-end gap-3">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <input type="hidden" name="periodo" value="<?= $selectedPeriodId ?>">
            <input type="hidden" name="action" value="sync_personal">
            <div class="flex-1 min-w-[220px]">
                <p class="text-xs uppercase tracking-[0.24em] font-extrabold text-primary">Sincronizacion</p>
                <p class="mt-2 text-sm text-slate-600">Carga los empleados activos desde la tabla <code>empleado</code> sin perder clasificaciones ya ajustadas.</p>
            </div>
            <button type="submit" class="rounded-2xl bg-primary px-5 py-3 text-white font-extrabold shadow-lg shadow-primary/20 hover:bg-primary/90 transition">
                Sincronizar personal activo
            </button>
        </form>
    </section>
    <section class="rounded-[2rem] bg-white border border-slate-100 shadow-sm p-6">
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
</div>

<section class="rounded-[2rem] bg-white border border-slate-100 shadow-sm p-6 mb-8">
    <form id="bulk-form" method="post" class="grid xl:grid-cols-[1fr,1fr,1fr,auto,auto] gap-3 items-end">
        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
        <input type="hidden" name="periodo" value="<?= $selectedPeriodId ?>">
        <input type="hidden" name="seleccion" id="bulk-selection">
        <div>
            <label class="block text-xs uppercase tracking-wide font-bold text-slate-500 mb-2">Area masiva</label>
            <select name="bulk_area" class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:border-primary focus:outline-none">
                <option value="">No cambiar area</option>
                <?php foreach ($areas as $area): ?>
                <option value="<?= htmlspecialchars($area['codigo_area']) ?>"><?= htmlspecialchars($area['nombre_area']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label class="block text-xs uppercase tracking-wide font-bold text-slate-500 mb-2">Identificar docentes</label>
            <select name="bulk_docente" class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:border-primary focus:outline-none">
                <option value="">No cambiar</option>
                <option value="SI">Marcar como docentes</option>
                <option value="NO">Marcar como no docentes</option>
            </select>
        </div>
        <div>
            <label class="block text-xs uppercase tracking-wide font-bold text-slate-500 mb-2">Superior masivo</label>
            <select name="bulk_supervisor_id" class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:border-primary focus:outline-none">
                <option value="">Seleccione superior</option>
                <?php foreach ($supervisors as $supervisor): ?>
                <option value="<?= (int) $supervisor['SERIAL_EPL'] ?>"><?= htmlspecialchars(employee_full_name($supervisor)) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" name="action" value="bulk_classify" class="rounded-2xl bg-primary px-5 py-3 text-white font-extrabold hover:bg-primary/90 transition" onclick="return collectSelectedEmployees();">
            Aplicar clasificacion
        </button>
        <button type="submit" name="action" value="bulk_supervisor" class="rounded-2xl bg-slate-900 px-5 py-3 text-white font-extrabold hover:bg-slate-800 transition" onclick="return collectSelectedEmployees();">
            Asignar superior
        </button>
    </form>
</section>

<section class="rounded-[2rem] bg-white border border-slate-100 shadow-sm overflow-hidden">
    <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between gap-4">
        <div>
            <p class="text-xs uppercase tracking-[0.24em] font-extrabold text-primary">Colaboradores</p>
            <h2 class="mt-2 text-2xl font-extrabold text-slate-900"><?= count($employees) ?> registros</h2>
        </div>
        <label class="inline-flex items-center gap-3 text-sm font-bold text-slate-600">
            <input type="checkbox" class="rounded border-slate-300 text-primary focus:ring-primary" onclick="toggleAllEmployees(this.checked)">
            Seleccionar todos
        </label>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-100">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-4 py-4 text-left text-xs font-extrabold uppercase tracking-wide text-slate-500"></th>
                    <th class="px-4 py-4 text-left text-xs font-extrabold uppercase tracking-wide text-slate-500">Colaborador</th>
                    <th class="px-4 py-4 text-left text-xs font-extrabold uppercase tracking-wide text-slate-500">Departamento</th>
                    <th class="px-4 py-4 text-left text-xs font-extrabold uppercase tracking-wide text-slate-500">Area</th>
                    <th class="px-4 py-4 text-left text-xs font-extrabold uppercase tracking-wide text-slate-500">Docente</th>
                    <th class="px-4 py-4 text-left text-xs font-extrabold uppercase tracking-wide text-slate-500">Superior</th>
                    <th class="px-4 py-4 text-left text-xs font-extrabold uppercase tracking-wide text-slate-500">Accion</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
                <?php foreach ($employees as $employee): ?>
                <tr>
                    <td class="px-4 py-4 align-top">
                        <input type="checkbox" class="employee-checkbox rounded border-slate-300 text-primary focus:ring-primary" value="<?= (int) $employee['serial_epl'] ?>">
                    </td>
                    <td class="px-4 py-4 align-top">
                        <p class="font-bold text-slate-900"><?= htmlspecialchars(employee_full_name($employee)) ?></p>
                        <p class="text-sm text-slate-500"><?= htmlspecialchars($employee['DOCUMENTOIDENTIDAD_EPL'] ?? '') ?></p>
                        <p class="mt-2 inline-flex rounded-full px-2.5 py-1 text-xs font-bold <?= !empty($employee['puntaje_auto']) ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' ?>">
                            Auto: <?= $employee['puntaje_auto'] ?? 'pendiente' ?>
                        </p>
                    </td>
                    <td class="px-4 py-4 align-top text-sm text-slate-700">
                        <?= htmlspecialchars($employee['DESCRIPCION_DEP'] ?? 'Sin departamento') ?>
                        <p class="mt-2 text-xs text-slate-400">Sugerencia: <?= htmlspecialchars($employee['fuente_sugerida'] ?? '') ?></p>
                    </td>
                    <td class="px-4 py-4 align-top" colspan="4">
                        <form method="post" class="grid xl:grid-cols-[1.1fr,0.8fr,1.2fr,1fr,auto] gap-3 items-start">
                            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                            <input type="hidden" name="periodo" value="<?= $selectedPeriodId ?>">
                            <input type="hidden" name="action" value="save_employee">
                            <input type="hidden" name="employee_id" value="<?= (int) $employee['serial_epl'] ?>">
                            <div>
                                <label class="block text-xs uppercase tracking-wide font-bold text-slate-500 mb-2">Area</label>
                                <select name="codigo_area" class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:border-primary focus:outline-none">
                                    <?php foreach ($areas as $area): ?>
                                    <option value="<?= htmlspecialchars($area['codigo_area']) ?>" <?= ($employee['codigo_area'] ?? '') === $area['codigo_area'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($area['nombre_area']) ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs uppercase tracking-wide font-bold text-slate-500 mb-2">Docente</label>
                                <select name="es_docente" class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:border-primary focus:outline-none">
                                    <option value="SI" <?= ($employee['es_docente'] ?? '') === 'SI' ? 'selected' : '' ?>>SI</option>
                                    <option value="NO" <?= ($employee['es_docente'] ?? '') === 'NO' ? 'selected' : '' ?>>NO</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs uppercase tracking-wide font-bold text-slate-500 mb-2">Superior</label>
                                <select name="serial_epl_superior" class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:border-primary focus:outline-none">
                                    <option value="">Sin asignar</option>
                                    <?php foreach ($supervisors as $supervisor): ?>
                                    <option value="<?= (int) $supervisor['SERIAL_EPL'] ?>" <?= (int) ($employee['serial_epl_superior'] ?? 0) === (int) $supervisor['SERIAL_EPL'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars(employee_full_name($supervisor)) ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs uppercase tracking-wide font-bold text-slate-500 mb-2">Observacion</label>
                                <input type="text" name="observacion" value="<?= htmlspecialchars($employee['observacion'] ?? '') ?>" class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:border-primary focus:outline-none" placeholder="Opcional">
                            </div>
                            <div class="pt-7">
                                <button type="submit" class="w-full rounded-2xl bg-slate-900 px-4 py-3 text-white text-sm font-extrabold hover:bg-slate-800 transition">
                                    Guardar
                                </button>
                            </div>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<script>
function toggleAllEmployees(checked) {
    document.querySelectorAll('.employee-checkbox').forEach((checkbox) => {
        checkbox.checked = checked;
    });
}

function collectSelectedEmployees() {
    const selected = Array.from(document.querySelectorAll('.employee-checkbox:checked')).map((checkbox) => checkbox.value);
    if (selected.length === 0) {
        alert('Seleccione al menos un colaborador.');
        return false;
    }
    document.getElementById('bulk-selection').value = selected.join(',');
    return true;
}
</script>
<?php include __DIR__ . '/../templates/admin_footer.php'; ?>
