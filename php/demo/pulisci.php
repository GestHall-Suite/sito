<?php
/* Cron ogni 30 minuti (il minimo su SiteGround): cancella le demo scadute che nessuno ha più aperto e tiene aggiornata la copia della suite */
declare(strict_types=1);
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require __DIR__ . '/lib.php';
date_default_timezone_set('Europe/Rome');
if (!gd_cfg()) { fwrite(STDERR, "Manca demo-dati/config.php\n"); exit(1); }
$via = gd_pulisci();
touch(gd_dati('ultima_pulizia'));
echo count($via), " demo cancellate, suite ", gd_modello(), "\n";
