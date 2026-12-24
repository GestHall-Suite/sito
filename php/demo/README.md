# Demo temporanee (`demo123456.gesthallsuite.it`)

Chi compila `https://gesthallsuite.it/demo` riceve in pochi secondi una sala di esempio tutta sua. Dopo 60 minuti la demo si blocca e si cancella (file, database, sessioni). I contatti restano nell'hub, pagina **Demo**.

## Come funziona

1. Il modulo del sito scrive a `hub/api/demo.php`, che salva subito il contatto e poi chiama `demo-server/api.php` con una richiesta firmata (HMAC, 2 minuti).
2. `gd_crea()` prende un database libero tra quelli di `config.php`, lo riempie con `demo_semina()` della suite e crea `istanze/<codice>/` con collegamenti fisici alla copia della suite (in sola lettura: ogni demo occupa pochi MB).
3. Il `.htaccess` del sito porta `demo<codice>.gesthallsuite.it` in quella cartella; `avvio.php` gira prima di ogni pagina della demo.
4. **Fine**: al minuto 60 la demo non risponde più (410, «Questa demo è terminata»). Si cancella alla prima richiesta che riceve (una pagina rimasta aperta ne manda una ogni 20 secondi), quando ne viene creata un'altra, oppure con il cron. Se nessuno la tocca, la cancellazione arriva quindi al massimo 30 minuti dopo il blocco.

La copia della suite è l'ultimo rilascio, scaricato dall'hub: serve una versione che contenga `includes/demo_semina.php`.

## Preparazione su SiteGround (una volta)

1. **Site Tools → Domain → Subdomains**: attivare il sottodominio wildcard `*.gesthallsuite.it`, con la stessa cartella del sito. I sottodomini che esistono già (hub…) restano come sono.
2. **Site Tools → Security → SSL Manager**: installare il certificato Let's Encrypt **Wildcard** per gesthallsuite.it.
3. **Site Tools → Site → MySQL**: creare 5 database, ognuno con il suo utente e tutti i permessi su quel database. Il loro numero è quello delle demo aperte insieme. **Devono essere vuoti e usati solo per le demo: vengono svuotati ogni volta.**
4. **Hub → Demo → Scarica config.php**: riempire i cinque database e caricarlo in `demo-dati/config.php`, accanto a `public_html` (non dentro).
5. **Site Tools → Devs → Cron Jobs**, ogni 30 minuti (il minimo di SiteGround):
   `php <percorso di public_html>/demo-server/pulisci.php`
6. **Hub → Demo → Controlla**: tutto deve essere «A posto» (la pulizia dopo il primo giro del cron). Poi aprire una demo da `/demo`, che esiste già ma non è collegata.
7. In `src/data/piani.ts` mettere `DEMO_ONLINE = true`: i pulsanti «Richiedi una demo» del sito portano a `/demo`.

Se il wildcard di SiteGround non usasse la cartella del sito, il controllo «Sottodomini» dell'hub lo segnala.

## Limiti e sicurezza

- 3 demo al giorno e 12 tentativi per indirizzo IP, 3 demo per email; 50 MB di file per demo.
- Dalla demo non partono email né notifiche, non si collega una casella e non si ripristinano backup.
- Ogni demo ha database, sessioni e cookie propri. `demo-server/` risponde solo all'hub.
- `demo-dati/` contiene le password dei database: mai in `public_html`, mai su git.
