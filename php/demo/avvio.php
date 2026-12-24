<?php
/* Prima riga di ogni pagina di una demo (la chiama il suo install/config.php): ferma le demo scadute,
   tiene separate le sessioni e limita i file caricati. */
declare(strict_types=1);
require_once __DIR__ . '/lib.php';

function gd_avvio(string $codice): void
{
    static $fatto = false;
    if ($fatto) return;
    $fatto = true;
    $s = gd_stato($codice);
    if (!$s || $s['scade'] <= time()) {
        try { gd_elimina($codice); } catch (Throwable $e) { error_log("demo $codice non cancellata: " . $e->getMessage()); }
        require __DIR__ . '/fine.php';
        exit;
    }
    if (session_status() === PHP_SESSION_NONE) session_save_path(gd_dati("sessioni/$codice"));
    /* Gli indirizzi dell'app partono dalla radice del sottodominio, non dalla cartella in cui sta la demo */
    foreach (['SCRIPT_NAME', 'PHP_SELF'] as $k) $_SERVER[$k] = preg_replace('#^/demo-server/istanze/\d{6}#', '', (string)($_SERVER[$k] ?? ''));
    if ($_FILES) {
        $tot = (int)($_SERVER['CONTENT_LENGTH'] ?? 0);
        foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator(GD_ISTANZE . "/$codice/account/uploads", FilesystemIterator::SKIP_DOTS)) as $f) $tot += $f->getSize();
        if ($tot > GD_UPLOAD) { http_response_code(413); exit('Nella demo non si possono caricare altri file.'); }
    }
}
