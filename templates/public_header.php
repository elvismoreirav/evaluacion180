<?php
$pageTitle = $pageTitle ?? APP_NAME;
$currentEmployee = $currentEmployee ?? Auth::getEmployeeUser();
$flash = pull_flash();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> - <?= APP_NAME ?></title>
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
<body class="bg-gradient-to-br from-slate-50 via-white to-blue-50 min-h-screen font-sans">
    <header class="bg-white/90 backdrop-blur-sm shadow-sm border-b border-gray-100 sticky top-0 z-40">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 gap-4">
                <div class="flex items-center gap-4 min-w-0">
                    <img src="<?= INSTITUTION_LOGO ?>" alt="UECR" class="w-11 h-11 rounded-full bg-white shadow">
                    <div class="min-w-0">
                        <p class="text-lg font-extrabold text-primary truncate"><?= APP_NAME ?></p>
                        <p class="text-xs text-gray-500 truncate">Evaluacion de desempeno del personal</p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <?php if ($currentEmployee): ?>
                    <div class="hidden sm:block text-right">
                        <p class="text-sm font-bold text-gray-800"><?= htmlspecialchars($currentEmployee['name'] ?? '') ?></p>
                        <p class="text-xs text-gray-500"><?= htmlspecialchars($currentEmployee['cedula'] ?? '') ?></p>
                    </div>
                    <a href="dashboard.php" class="px-4 py-2 rounded-lg text-sm font-bold text-gray-600 hover:text-primary hover:bg-primary/5 transition">Panel</a>
                    <a href="logout.php" class="px-4 py-2 rounded-lg text-sm font-bold text-red-600 hover:bg-red-50 transition">Salir</a>
                    <?php else: ?>
                    <a href="index.php" class="px-4 py-2 rounded-lg text-sm font-bold text-primary hover:bg-primary/5 transition">Ingreso</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </header>
    <main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <?php if ($flash): ?>
        <div class="mb-6 rounded-2xl border px-5 py-4 <?= $flash['type'] === 'success' ? 'bg-emerald-50 border-emerald-200 text-emerald-700' : 'bg-red-50 border-red-200 text-red-700' ?>">
            <?= htmlspecialchars($flash['message']) ?>
        </div>
        <?php endif; ?>
