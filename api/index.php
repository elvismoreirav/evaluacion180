<?php
require_once __DIR__ . '/../bootstrap.php';

$evaluation = new Evaluation180();
$period = $evaluation->getActiveAcademicPeriod();

json_response([
    'app' => APP_NAME,
    'version' => APP_VERSION,
    'periodo_activo' => $period,
]);
