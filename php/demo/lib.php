<?php
/* Demo temporanee: una copia di GestHall Suite su demo123456.gesthallsuite.it, con dati di esempio, che dopo
   GD_DURATA si blocca e si cancella (database, file, sessioni). Istruzioni in README.md.
   Dati fuori dalla cartella pubblica, in ../../demo-dati/ (mai toccata dalla pubblicazione):
     config.php              segreto condiviso con l'hub e database a disposizione (uno per demo contemporanea)
     modello/                ultimo rilascio della suite, preso dall'hub
     stato/<codice>.json     demo esistenti {codice, slot, scade}
     sessioni/<codice>/      sessioni PHP di quella demo */
declare(strict_types=1);

const GD_DURATA   = 3600;
const GD_UPLOAD   = 50 * 1048576;   // file caricati da una demo, in tutto
const GD_ISTANZE  = __DIR__ . '/istanze';

function gd_dati(string $p = ''): string { return dirname(__DIR__, 2) . '/demo-dati' . ($p === '' ? '' : '/' . $p); }

function gd_cfg(): ?array
{
    static $c = false;
    if ($c === false) $c = is_file(gd_dati('config.php')) ? (array)require gd_dati('config.php') : null;
    return $c && strlen((string)($c['segreto'] ?? '')) >= 32 && !empty($c['db']) ? $c : null;
}

function gd_firma(string $corpo, string $segreto, int $ts): string { return $ts . '.' . hash_hmac('sha256', $ts . '|' . $corpo, $segreto); }

function gd_firma_ok(string $corpo, string $firma, string $segreto): bool
{
    $ts = (int)strtok($firma, '.');
    return abs(time() - $ts) <= 120 && hash_equals(gd_firma($corpo, $segreto, $ts), $firma);
}

/** Una sola operazione alla volta su database e cartelle delle demo; il blocco si libera a fine richiesta. */
function gd_blocca(): void
{
    static $f = null;
    if ($f) return;
    foreach (['', 'stato', 'sessioni'] as $d) if (!is_dir(gd_dati($d))) mkdir(gd_dati($d), 0700, true);
    if (!is_dir(GD_ISTANZE)) mkdir(GD_ISTANZE, 0755, true);
    $f = fopen(gd_dati('blocco'), 'c');
    if (!$f || !flock($f, LOCK_EX)) throw new RuntimeException('blocco non disponibile');
}

function gd_stato(string $codice): ?array
{
    $s = json_decode((string)@file_get_contents(gd_dati("stato/$codice.json")), true);
    return is_array($s) ? $s : null;
}

/** @return array<string, array{codice: string, slot: string, scade: int}> */
function gd_elenco(): array
{
    $e = [];
    foreach (glob(gd_dati('stato/*.json')) ?: [] as $f) {
        $c = basename($f, '.json');
        if ($s = gd_stato($c)) $e[$c] = $s;
    }
    return $e;
}

function gd_db(array $d): PDO
{
    return new PDO('mysql:host=' . ($d['host'] ?? 'localhost') . ";dbname={$d['name']};charset=utf8mb4", $d['user'], $d['pass'],
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_TIMEOUT => 5]);
}

function gd_slot(string $nome): ?array
{
    foreach (gd_cfg()['db'] ?? [] as $d) if ($d['name'] === $nome) return $d;
    return null;
}

function gd_svuota_db(array $d): void
{
    $pdo = gd_db($d);
    $pdo->exec('SET FOREIGN_KEY_CHECKS = 0');
    foreach ($pdo->query('SHOW FULL TABLES')->fetchAll(PDO::FETCH_NUM) as [$t, $tipo])
        $pdo->exec(($tipo === 'VIEW' ? 'DROP VIEW' : 'DROP TABLE') . ' `' . str_replace('`', '``', $t) . '`');
}

function gd_svuota_cartella(string $dir): void
{
    if (!is_dir($dir)) return;
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::CHILD_FIRST);
    foreach ($it as $f) $f->isDir() && !$f->isLink() ? rmdir($f->getPathname()) : unlink($f->getPathname());
    rmdir($dir);
}

/** Cancella una demo. Il file di stato va via per ultimo: se qualcosa non riesce, la pulizia seguente ci riprova. */
function gd_elimina(string $codice): void
{
    gd_blocca();
    $s = gd_stato($codice);
    if ($s && ($d = gd_slot($s['slot']))) gd_svuota_db($d);
    gd_svuota_cartella(GD_ISTANZE . "/$codice");
    gd_svuota_cartella(gd_dati("sessioni/$codice"));
    @unlink(gd_dati("stato/$codice.json"));
}

/** Cancella le demo scadute e le cartelle rimaste senza stato. Restituisce i codici cancellati. */
function gd_pulisci(): array
{
    gd_blocca();
    $via = [];
    $vive = gd_elenco();
    foreach ($vive as $c => $s) if ($s['scade'] <= time()) $via[] = (string)$c;
    foreach ([GD_ISTANZE, gd_dati('sessioni')] as $d)
        foreach (glob("$d/*", GLOB_ONLYDIR) ?: [] as $x) if (!isset($vive[basename($x)])) $via[] = basename($x);
    $fatte = [];
    foreach (array_unique($via) as $c) {
        try { gd_elimina($c); $fatte[] = $c; } catch (Throwable $e) { error_log("demo $c non cancellata: " . $e->getMessage()); }
    }
    return $fatte;
}

function gd_modello_versione(): string
{
    return (string)(json_decode((string)@file_get_contents(gd_dati('modello/install/file_attesi.json')), true)['versione'] ?? '');
}

/** Porta il modello all'ultimo rilascio pubblicato, se è cambiato. Restituisce la versione in uso; eccezione se non ce n'è una usabile. */
function gd_modello(): string
{
    gd_blocca();
    $ha = gd_modello_versione();
    $corpo = json_encode(['az' => 'modello', 'ha' => $ha]);
    $zip = gd_dati('rilascio.zip');
    $f = fopen($zip, 'w');
    $sha = '';
    $ch = curl_init(rtrim(gd_cfg()['hub'] ?? 'https://hub.gesthallsuite.it', '/') . '/api/demo.php');
    curl_setopt_array($ch, [
        CURLOPT_POST => true, CURLOPT_POSTFIELDS => $corpo, CURLOPT_FILE => $f, CURLOPT_CONNECTTIMEOUT => 5, CURLOPT_TIMEOUT => 120,
        CURLOPT_HTTPHEADER => ['Content-Type: application/json', 'X-GH-Firma: ' . gd_firma($corpo, gd_cfg()['segreto'], time())],
        CURLOPT_HEADERFUNCTION => function ($ch, $h) use (&$sha) {
            if (preg_match('/^X-Content-SHA256:\s*([0-9a-f]{64})/i', $h, $m)) $sha = $m[1];
            return strlen($h);
        },
    ]);
    curl_exec($ch);
    $code = (int)curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    curl_close($ch);
    fclose($f);
    try {
        if ($code === 204 && $ha !== '') return $ha;
        if ($code !== 200 || $sha === '' || !hash_equals($sha, hash_file('sha256', $zip))) throw new RuntimeException("rilascio della suite non scaricato dall'hub (HTTP $code)");
        $nuovo = gd_dati('modello.nuovo');
        gd_svuota_cartella($nuovo);
        $z = new ZipArchive();
        if ($z->open($zip) !== true || !$z->extractTo($nuovo)) throw new RuntimeException('rilascio della suite non leggibile');
        $z->close();
        if (!is_file("$nuovo/includes/demo_semina.php")) {
            gd_svuota_cartella($nuovo);
            throw new RuntimeException("l'ultimo rilascio della suite non ha ancora i dati delle demo");
        }
        /* Le demo usano gli stessi file (collegamenti fisici): in sola lettura, così nessuna può cambiarli per le altre */
        foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($nuovo, FilesystemIterator::SKIP_DOTS)) as $x) chmod($x->getPathname(), 0444);
        gd_svuota_cartella(gd_dati('modello'));
        rename($nuovo, gd_dati('modello'));
        return gd_modello_versione();
    } catch (Throwable $e) {
        if ($ha !== '') { error_log('demo, modello: ' . $e->getMessage()); return $ha; }
        throw $e;
    } finally {
        @unlink($zip);
    }
}

function gd_copia_modello(string $dest): void
{
    $da = gd_dati('modello');
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($da, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::SELF_FIRST);
    mkdir($dest, 0755);
    foreach ($it as $f) {
        $rel = substr($f->getPathname(), strlen($da) + 1);
        if ($f->isDir()) { mkdir("$dest/$rel", 0755); continue; }
        if (str_starts_with($rel, 'install/')) continue;
        if (!@link($f->getPathname(), "$dest/$rel")) copy($f->getPathname(), "$dest/$rel");
    }
}

/** Crea una demo. Restituisce {codice, url, scade, utenti, password}, oppure null se i database sono tutti occupati. */
function gd_crea(string $sala): ?array
{
    gd_blocca();
    gd_pulisci();
    if (gd_modello_versione() === '') gd_modello();
    $usati = array_column(gd_elenco(), 'slot');
    $slot = null;
    foreach (gd_cfg()['db'] as $d) if (!in_array($d['name'], $usati, true)) { $slot = $d; break; }
    if (!$slot) return null;
    do { $codice = (string)random_int(100000, 999999); } while (gd_stato($codice) || is_dir(GD_ISTANZE . "/$codice"));
    $scade = time() + GD_DURATA;
    file_put_contents(gd_dati("stato/$codice.json"), json_encode(['codice' => $codice, 'slot' => $slot['name'], 'scade' => $scade]), LOCK_EX);
    try {
        gd_svuota_db($slot);
        $pdo = gd_db($slot);
        $sql = preg_replace('/^--[^\n]*$/m', '', (string)file_get_contents(gd_dati('modello/install/schema.sql')));
        foreach (array_filter(array_map('trim', explode(';', $sql)), 'strlen') as $q) $pdo->exec($q);
        require_once gd_dati('modello/includes/demo_semina.php');
        $pwd = 'demo-' . bin2hex(random_bytes(4));
        demo_semina($pdo, ['nome_sala' => $sala, 'password' => $pwd]);
        $imp = $pdo->prepare('INSERT INTO impostazioni (chiave, valore) VALUES (?, ?) ON DUPLICATE KEY UPDATE valore = VALUES(valore)');
        foreach (['demo' => '1', 'demo_scade' => date('Y-m-d H:i:s', $scade), 'demo_link' => 'https://gesthallsuite.it/contatti?motivo=info'] as $k => $v) $imp->execute([$k, $v]);

        $dir = GD_ISTANZE . "/$codice";
        gd_copia_modello($dir);
        if (!is_dir("$dir/account/uploads")) mkdir("$dir/account/uploads", 0755);
        $cfg = ['db' => ['host' => $slot['host'] ?? 'localhost', 'name' => $slot['name'], 'user' => $slot['user'], 'pass' => $slot['pass'], 'charset' => 'utf8mb4'],
                'nome_sala' => $sala ?: 'Sala Demo', 'timezone' => 'Europe/Rome', 'demo' => true];
        file_put_contents("$dir/install/config.php", "<?php\nrequire_once " . var_export(__DIR__ . '/avvio.php', true) . ";\ngd_avvio('$codice');\nreturn " . var_export($cfg, true) . ";\n");
        mkdir(gd_dati("sessioni/$codice"), 0700);
    } catch (Throwable $e) {
        try { gd_elimina($codice); } catch (Throwable) {}
        throw $e;
    }
    return ['codice' => $codice, 'url' => "https://demo$codice.gesthallsuite.it", 'scade' => $scade, 'password' => $pwd,
            'utenti' => ['titolare', 'operatore', 'contabile']];
}

/** Controlli di configurazione, mostrati nell'hub (Demo → Controlla). */
function gd_controlli(): array
{
    $c = ['PHP con cURL, ZIP e MySQL' => extension_loaded('curl') && extension_loaded('zip') && extension_loaded('pdo_mysql') ? '' : 'mancano estensioni di PHP'];
    foreach (gd_cfg()['db'] as $d) {
        try { gd_db($d)->query('SELECT 1'); $c['Database ' . $d['name']] = ''; }
        catch (Throwable $e) { $c['Database ' . $d['name']] = 'non si collega: nome, utente o password sbagliati, o utente senza permessi'; }
    }
    try { gd_modello(); $c['Suite ' . gd_modello_versione()] = ''; } catch (Throwable $e) { $c['Copia della suite'] = $e->getMessage(); }
    /* Il sottodominio jolly arriva davvero qui? fine.php risponde con questa intestazione */
    $ch = curl_init('https://demo000000.gesthallsuite.it/');
    curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_HEADER => true, CURLOPT_CONNECTTIMEOUT => 5, CURLOPT_TIMEOUT => 10]);
    $r = (string)curl_exec($ch);
    $err = curl_error($ch);
    curl_close($ch);
    $c['Sottodomini demo*.gesthallsuite.it con certificato'] = stripos($r, 'X-GH-Demo:') !== false ? '' : ($err !== '' ? $err : 'il sottodominio jolly non porta alla cartella del sito');
    $ult = (int)@filemtime(gd_dati('ultima_pulizia'));
    $c['Pulizia automatica ogni 30 minuti'] = $ult > time() - 2700 ? '' : ($ult ? 'ultima il ' . date('d/m H:i', $ult) : 'cron mai partito');
    return $c;
}
