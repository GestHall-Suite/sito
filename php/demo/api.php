<?php
/* Comandi dell'hub (POST JSON firmato con il segreto condiviso): crea | elimina | stato | controlla */
declare(strict_types=1);
require __DIR__ . '/lib.php';
date_default_timezone_set('Europe/Rome');
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

$esci = function (int $code, array $d): never { http_response_code($code); exit(json_encode($d, JSON_UNESCAPED_UNICODE)); };
$corpo = (string)file_get_contents('php://input');
if (!gd_cfg()) $esci(503, ['ok' => false, 'errore' => 'non_configurato']);
if (!gd_firma_ok($corpo, (string)($_SERVER['HTTP_X_GH_FIRMA'] ?? ''), gd_cfg()['segreto'])) $esci(403, ['ok' => false, 'errore' => 'firma']);
$p = (array)json_decode($corpo, true);
@set_time_limit(180);
ignore_user_abort(true);

try {
    switch ($p['az'] ?? '') {
        case 'crea':
            $d = gd_crea(mb_substr(trim((string)($p['sala'] ?? '')), 0, 80));
            $esci($d ? 200 : 409, $d ? ['ok' => true] + $d : ['ok' => false, 'errore' => 'pieno']);
        case 'elimina':
            if (!preg_match('/^\d{6}$/', (string)($p['codice'] ?? ''))) $esci(400, ['ok' => false, 'errore' => 'codice']);
            gd_elimina((string)$p['codice']);
            $esci(200, ['ok' => true]);
        case 'stato':
            $esci(200, ['ok' => true, 'posti' => count(gd_cfg()['db']), 'demo' => array_column(gd_elenco(), 'scade', 'codice')]);
        case 'controlla':
            $esci(200, ['ok' => true, 'controlli' => gd_controlli()]);
    }
    $esci(400, ['ok' => false, 'errore' => 'comando']);
} catch (Throwable $e) {
    error_log('demo-server: ' . $e->getMessage());
    $esci(500, ['ok' => false, 'errore' => $e->getMessage()]);
}
