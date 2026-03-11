<?php
require_once __DIR__ . '/../bootstrap.php';

if (Auth::isEmployeeLoggedIn()) {
    redirect('dashboard.php');
}

$evaluation = new Evaluation180();
$activePeriod = $evaluation->getActiveAcademicPeriod();
$error = '';

if (request_method_is('POST')) {
    $cedula = (string) ($_POST['cedula'] ?? '');
    $password = (string) ($_POST['password'] ?? '');

    if (Auth::loginEmployee($cedula, $password)) {
        redirect('dashboard.php');
    }

    $error = 'No fue posible iniciar sesion. Recuerde que debe ingresar su cedula como usuario y contrasena.';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= APP_NAME ?></title>
    <link rel="icon" href="<?= INSTITUTION_LOGO ?>" type="image/png">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '<?= PRIMARY_COLOR ?>',
                        accent: '<?= ACCENT_COLOR ?>'
                    },
                    fontFamily: {
                        sans: ['Nunito', 'ui-sans-serif', 'system-ui']
                    }
                }
            }
        };
    </script>
</head>
<body class="min-h-screen font-sans bg-[radial-gradient(circle_at_top_left,_rgba(255,204,0,0.18),_transparent_32%),linear-gradient(145deg,_#eff6ff_0%,_#ffffff_40%,_#f8fafc_100%)]">
    <main class="min-h-screen flex items-center justify-center px-4 py-8">
        <div class="grid lg:grid-cols-[1.1fr,0.9fr] gap-8 w-full max-w-6xl items-center">
            <section class="hidden lg:block text-gray-800">
                <div class="max-w-xl">
                    <div class="inline-flex items-center gap-3 px-4 py-2 rounded-full bg-primary/10 text-primary font-bold text-sm">
                        <img src="<?= INSTITUTION_LOGO ?>" alt="UECR" class="h-8 w-8 rounded-full">
                        Unidad Educativa Particular Cristo Rey
                    </div>
                    <h1 class="mt-6 text-5xl leading-tight font-extrabold text-slate-900">Evaluacion 180 del personal institucional.</h1>
                    <p class="mt-5 text-lg text-slate-600">
                        El sistema integra autoevaluacion y evaluacion del jefe inmediato con ponderacion institucional de 40% y 60%.
                    </p>
                    <div class="mt-8 grid sm:grid-cols-2 gap-4">
                        <div class="rounded-3xl bg-white p-5 border border-slate-200 shadow-sm">
                            <p class="text-xs uppercase tracking-[0.2em] font-bold text-primary">Modelo 180</p>
                            <p class="mt-3 text-sm text-slate-700">Autoevaluacion del colaborador y valoracion del jefe inmediato con integracion institucional.</p>
                        </div>
                        <div class="rounded-3xl bg-white p-5 border border-slate-200 shadow-sm">
                            <p class="text-xs uppercase tracking-[0.2em] font-bold text-primary">Periodo activo</p>
                            <p class="mt-3 text-sm text-slate-700"><?= htmlspecialchars($activePeriod['nombre_per'] ?? 'Sin periodo activo') ?></p>
                        </div>
                    </div>
                </div>
            </section>
            <section class="bg-white/95 backdrop-blur-sm rounded-[2rem] shadow-2xl border border-slate-100 overflow-hidden">
                <div class="bg-primary px-8 py-8 text-white text-center">
                    <img src="<?= INSTITUTION_LOGO ?>" alt="UECR" class="mx-auto h-20 w-20 rounded-full bg-white p-2 shadow-lg">
                    <h2 class="mt-4 text-3xl font-extrabold"><?= APP_NAME ?></h2>
                    <p class="mt-2 text-sm text-white/80">Ingreso del colaborador</p>
                </div>
                <div class="p-8">
                    <?php if ($error): ?>
                    <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                        <?= htmlspecialchars($error) ?>
                    </div>
                    <?php endif; ?>
                    <form method="post" class="space-y-5">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Cedula</label>
                            <input type="text" name="cedula" maxlength="15" required class="w-full rounded-2xl border-2 border-gray-200 px-4 py-3 focus:border-primary focus:outline-none" placeholder="Ingrese su cedula">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Contrasena</label>
                            <input type="password" name="password" maxlength="15" required class="w-full rounded-2xl border-2 border-gray-200 px-4 py-3 focus:border-primary focus:outline-none" placeholder="Use su misma cedula">
                        </div>
                        <button type="submit" class="w-full rounded-2xl bg-primary py-3.5 text-white font-extrabold shadow-lg shadow-primary/30 hover:bg-primary/90 transition">
                            Ingresar al sistema
                        </button>
                    </form>
                    <div class="mt-6 rounded-2xl bg-slate-50 border border-slate-200 p-5">
                        <p class="text-sm font-bold text-slate-700">Acceso definido para esta fase</p>
                        <p class="mt-2 text-sm text-slate-600">Usuario: cedula. Contrasena: la misma cedula del colaborador activo.</p>
                        <p class="mt-3 text-xs text-slate-500">Los criterios y la escala aplicable se muestran dentro de la evaluacion segun la configuracion del periodo.</p>
                    </div>
                    <div class="mt-6 text-center">
                        <a href="../admin/login.php" class="text-sm text-gray-500 hover:text-primary transition">Ir al panel administrativo</a>
                    </div>
                </div>
            </section>
        </div>
    </main>
</body>
</html>
