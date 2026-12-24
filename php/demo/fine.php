<?php
/* Pagina di una demo terminata (o mai esistita) */
if (!headers_sent()) {
    http_response_code(410);
    header('X-GH-Demo: terminata');
    header('Cache-Control: no-store');
}
if (str_contains((string)($_SERVER['HTTP_ACCEPT'] ?? ''), 'application/json')) { header('Content-Type: application/json'); exit('{"ok":false,"msg":"Demo terminata"}'); }
?>
<!DOCTYPE html>
<html lang="it">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex">
<title>Demo terminata · GestHall Suite</title>
<style>
:root { color-scheme: light dark; --bg: #f4f6f8; --sf: #fff; --tx: #111827; --mu: #5b6675; --bd: #e2e7ec }
@media (prefers-color-scheme: dark) { :root { --bg: #0b0f15; --sf: #141a23; --tx: #e8edf5; --mu: #9aa7b8; --bd: #263041 } }
* { box-sizing: border-box }
body { margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 24px; background: var(--bg); color: var(--tx); font: 16px/1.55 system-ui, -apple-system, "Segoe UI", sans-serif }
main { max-width: 480px; padding: 32px; background: var(--sf); border: 1px solid var(--bd); border-radius: 20px }
h1 { margin: 24px 0 8px; font-size: 28px; line-height: 1.2 }
p { margin: 0 0 24px; color: var(--mu) }
a { display: block; padding: 0 24px; border-radius: 999px; font-weight: 700; line-height: 48px; text-align: center; text-decoration: none; color: inherit; border: 1px solid var(--bd) }
a + a { margin-top: 8px }
.pr { background: #00c391; border-color: #00c391; color: #0b1220 }
</style>
</head>
<body>
<main>
<svg width="48" height="48" viewBox="0 0 256 256" aria-hidden="true"><rect width="256" height="256" rx="56" fill="#00c391"/><g transform="translate(43.5 43.5) scale(.66)"><path fill="rgba(0,0,0,.62)" d="M38 28L218 28A10 10 0 0 1 228 38L228 78A10 10 0 0 1 218 88L98 88A10 10 0 0 0 88 98L88 218A10 10 0 0 1 78 228L38 228A10 10 0 0 1 28 218L28 38A10 10 0 0 1 38 28Z"/><path fill="#fff" d="M228 118L228 218A10 10 0 0 1 218 228L118 228A10 10 0 0 1 108 218L108 178A10 10 0 0 1 118 168L158 168A10 10 0 0 0 168 158L168 118A10 10 0 0 1 178 108L218 108A10 10 0 0 1 228 118Z"/></g></svg>
<h1>Questa demo è terminata</h1>
<p>Ogni demo dura 60 minuti, poi viene cancellata con tutto quello che ci hai scritto. Puoi aprirne un'altra o parlarne con noi.</p>
<a class="pr" href="https://gesthallsuite.it/demo">Apri una nuova demo</a>
<a href="https://gesthallsuite.it/contatti?motivo=demo">Contattaci</a>
<a href="https://gesthallsuite.it/prezzi">Vedi i prezzi</a>
</main>
</body>
</html>
