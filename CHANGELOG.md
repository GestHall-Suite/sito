# Changelog del sito

Modifiche al sito gesthallsuite.it (le novità del prodotto sono in `src/data/changelog.json`).

## 2026-12-26

- Changelog: voce 4.42.0; guida e area interna alla versione 4.42. Documenti personali, condivisione e cartella Chiusure in guida, piani, pagine Sala, Multi-sala e Sicurezza, con una schermata nuova.

## 2026-12-25

- Changelog: voce 4.41.0; guida e area interna alla versione 4.41. Documenti a gruppi e copertina con sfumature in guida, piani e pagina Sala. Schermate di Turni e Mensile rifatte.
- Changelog: voce 4.40.0; guida e area interna alla versione 4.40. «Personalizza» al posto di «Studio di stile» in guida, piani e pagina Sala. Schermate rifatte con la nuova grafica, tranne quella dell'email.
- Changelog: voce 4.39.0; guida e area interna alla versione 4.39.
- Area interna: il codice dell'app di autenticazione vale una volta sola da qualsiasi browser (ultimo intervallo usato in `dati/totp_ultimo`); prima il controllo stava nella sessione e lo stesso codice si poteva riusare altrove per circa un minuto.
- Guida: Quadra risponde a tutte le domande sui dati della sala, scritte come si parla, scrive i report di sala e bar e si apre da «Analizza» nei Report.
- Changelog: voce 4.38.0; guida e area interna alla versione 4.38.

## 2026-12-24

- Novità del prodotto raccolte in tappe: ogni versione del changelog è un tema, con dentro le versioni intermedie (i vecchi collegamenti funzionano ancora).
- Guida: chi vede il bar, chi carica ed elimina i documenti, accesso anche con l'email.
- Area interna aggiornata alla suite 4.37 (ruoli, moduli, cassa, chiusure, versamenti, chiavi, rilasci); tolta la pagina «stato», ferma a luglio e doppia della documentazione.
- Demo temporanee collegate: i pulsanti «Richiedi una demo» sono ora «Prova la demo» e aprono `/demo` (`DEMO_ONLINE = true`), che entra anche nella mappa del sito.
- Changelog: voce 4.37.0; guida alla versione 4.37.
- **Demo temporanee**: pagina `/demo` (modulo, informativa e consenso facoltativo al ricontatto) e server delle demo in `php/demo/`: `demo123456.gesthallsuite.it` pronta in pochi secondi, bloccata dopo 60 minuti e cancellata con tutti i dati. Aggiornate privacy e pagine interne.
- Guida e Sicurezza: Quadra risponde dentro l'app, l'AI esterna è facoltativa e la configura la sala.
- Guida: menu senza «Personale» e «Ufficio» (Email, Chat e Turni in cima, Documenti e Contatti in Sala).
- Guida e pagine interne: nuovo menu della suite (Conti, Sala, Personale, Ufficio) con Report, Macchine e Clienti a schede. Changelog: voce 4.36.0.
- Telefono: nuova barra in basso (Menu con la foto, Quadra, azione principale sopra la barra) in home e guida; tutte le schermate del telefono rifatte, `m-menu` al posto di `m-azioni`.
- Changelog: voce 4.35.1 (la cassaforte non va più sotto zero). Guida: cosa succede se la cassaforte del bar non basta.
- Changelog: voce 4.35.0 (Cassa, Turni e Dashboard più semplici). Guida: Entrate e Uscite dietro la freccia nella cassa, «Mostra altri riquadri» nella dashboard. Schermate di dashboard, cassa, turni e tasto Azioni rifatte (computer e telefono).
- Changelog: voci 4.34.0 (Quadra saluta e reagisce) e 4.33.0 (Quadra, l'assistente della sala). Home, confronto dei piani e guida: Quadra risponde anche sui numeri della sala, con la schermata della chat; dashboard chiara e scura rifatte con il nuovo volto.
- Corretto: dopo una pubblicazione alcune pagine restavano quelle di prima per la cache del server; ora le pagine non vengono più tenute in cache (`public/.htaccess`) e ogni pubblicazione la svuota (`pubblica.yml`).
- Sito allineato alla suite 4.32: home, pagine del prodotto, sicurezza, inclusi e confronto dei piani riscritti con le funzioni attuali (chiusure guidate, cassaforte, versamenti confermati, email, mappa, menu online con QR, ricette, report semplificati, pannello laterale, tasto delle azioni sul telefono). Prezzi invariati.
- Aspetto: la grafica della suite anche sul sito (pulsanti e menu a pillola, riquadri senza bordi, icone tonde), chiaro e scuro.
- Schermate dal computer rifatte con la 4.32 e nuove: chiusure, versamenti, email, mappa, menu e ricette del bar, pannello laterale, tema scuro. Quelle del telefono hanno la nuova testata dell'app; in home anche il tasto delle azioni.
- Guida riscritta, con i capitoli Chiusure, Versamenti ed Email; è anche la fonte di Quadra.
- Corretto: il link dell'assistenza dura 5 minuti e vale una volta sola (il sito diceva 15 minuti).
- Inglese aggiornato; tolte dal dizionario 208 frasi che non compaiono più.

## 2026-12-23

- Changelog: voce 4.32.0 (le azioni nella barra in basso). Pagina Sala e personale e guida: sul telefono il profilo è in alto a destra.
- Changelog: voce 4.31.0 (lo stile dell'Email in tutta l'app).
- Changelog: voce 4.30.0 (pannelli laterali e sezioni a blocchi).
- Changelog: voce 4.29.1 (Paloma tra le ricette del bar).

## 2026-12-22

- Changelog: voce 4.29.0 (procedimento nelle ricette del bar). Pagina Bar e clienti e guida: procedimento in breve.
- Changelog: voce 4.28.1 (contanti della sala completi nei Versamenti).
- Changelog: voce 4.28.0 (ricette da stampare a scelta). Pagina Bar e clienti: stampa delle ricette scelte.
- Changelog: voce 4.27.0 (versamenti a importo). Pagina Cassa e turni e guida: versamenti con contanti di sala e bar.
- Changelog: voce 4.26.0 (Banco come una cassa e cassa giornaliera rifinita). Pagine Bar e clienti e Cassa e turni, guida e schermate del Banco e del giornaliero.
- Changelog: voce 4.25.0 (chiusure a step). Pagina Cassa e turni e guida: chiusure a step ed email con il PDF allegato.
- Changelog: voci 4.24.0 (email della sala e nuova grafica) e 4.24.1 (firma HTML e ritocchi della grafica).
- Email della sala nel piano Pro: pagina Sala e personale, inclusi e confronto dei piani, traduzioni.

## 2026-12-18

- Changelog: voce 4.23.2 (pagina del ticket e solleciti delle assistenze).
- Changelog: voce 4.23.1 (il sollecito delle assistenze manda di nuovo l'email al tecnico).

## 2026-12-11

- Changelog: voce 4.23.0 (nuovi stili e impaginazioni del menu del bar, menu online nello stesso stile).
- Changelog: voce 4.22.0 (menu del bar con elenco e varianti, senza offerte, pagina veloce).

## 2026-12-10

- Changelog: voce 4.21.0 (ricette per tipo, drink senza marca, menu online con il logo). Pagina Bar e clienti: ricette per tipo e per sezione.
- Changelog: voce 4.20.0 (menu del bar leggibile, menu online con QR, ricette). Pagina Bar e clienti: menu stampabile e online, ricette.

## 2026-12-08

- Changelog: voce 4.18.5 (Report Cassa Bar come il foglio della sala).

## 2026-12-02

- Changelog: voce 4.18.4 (versamenti su una riga nel riepilogo).

## 2026-12-01

- Changelog: voce 4.18.3 (cassetto di apertura bloccato per gli operatori).
- Changelog: voce 4.18.2 (campo nascosto con il fondo che segue il cassetto).
- Changelog: voce 4.18.1 (fondo cassa salvato giusto).

## 2026-11-30

- Changelog: voce 4.18.0 (versamenti a cifra).
- Changelog: voce 4.17.1 (chiusure che seguono la cassa).

## 2026-11-27

- Changelog: voce 4.17.0 (Chiusure in una tabella, presenze disattivabili).
- Changelog: voce 4.16.4 (una parte in cassaforte con il fondo che segue il cassetto).
- Changelog: voce 4.16.3 (il fondo segue il cassetto).
- Changelog: voce 4.16.2 (monete contate a ogni turno).
- Changelog: voce 4.16.1 («Una parte» in cassaforte alla chiusura).

## 2026-11-26

- Changelog: voce 4.16.0 (dati personali più protetti).
- Changelog: voce 4.15.0 (presenze semplici, chiusura «Una parte», cronologia del turno unica).
- Sala e personale e guida: Inizia / Termina turno con un solo riquadro e «Le mie ore».

## 2026-11-23

- Menu su iPad: il foglio del menu (`nav-sheet`) è fuori dalla barra in alto, che con `backdrop-filter` in Safari ne diventava il contenitore e lo schiacciava; «Prodotto» si apre al passaggio solo col mouse (`pointerenter` con `pointerType`), così un tocco non lo apre e richiude subito.
- Schermate più leggibili: solo il contenuto dell'app senza barra laterale, a 2× e più grande nel riquadro; presentate su un fondo tenue del colore principale con la trama a puntini (`.stage` in `Shot.astro`, anche per il riquadro di Quadra).
- Grafica allineata all'app 4.12+: pesi 400/700, niente maiuscolo né spaziatura tra le lettere, pulsanti e riquadri a tinta unita senza sfumature né ingrandimenti, ombre più piccole, etichette a pillola.
- Nuove schermate dalla sala dimostrativa (dashboard con Quadra, giornaliero, turni, mensile, banco e report del bar, chat, ticket, backup e telefono) e nuovo video della home con Quadra e la correzione dell'orario del turno.
- Home: sezione «Quadra, l'assistente»; turno effettivo e riquadri a tema in home, Sala e personale, Report e guida; foto del guasto nei ticket.
- Changelog: voce 4.14.2 (titolo di Quadra leggibile).
- Changelog: voce 4.14.1 (foto delle segnalazioni dal QR).
- Changelog: voce 4.14.0 (riquadri a tema e tempo del turno).
- Changelog: voce 4.13.1 (dashboard che scorre e «Inizia turno»).
- Changelog: voce 4.13.0 (turno effettivo e Quadra).

## 2026-11-22

- Changelog: voce 4.12.0 (grafica più sobria).

## 2026-11-20

- Changelog: voce 4.11.1 (note del turno nel riepilogo Excel BNRD).

## 2026-11-18

- Changelog: voce 4.11.0 (cassetto del bar contato nel Banco).
- Changelog: voce 4.10.1 (turni da Excel e giorni senza cassa).
- Changelog: voce 4.10.0 (turni da Excel).

## 2026-11-17

- Changelog: voce 4.9.0 (spese del bar pagate con la carta personale).
- Changelog: voce 4.8.6 (spese dalla cassaforte del bar nel riepilogo).
- Changelog: voce 4.8.5 (spese del bar pagate con la cassaforte).

## 2026-11-15

- Changelog: voce 4.8.4 (cassaforte del bar separata).
- Changelog: voce 4.8.3 (Report Cassa Bar come quello delle VLT).
- Changelog: voce 4.8.2 (report del bar dal cassetto contato).
- Changelog: voce 4.8.1 (fondo del bar dalla chiusura precedente).
- Changelog: voce 4.8.0 (bar: vendite non battute e registratore automatico).
- Changelog: voce 4.7.0 (cronologia dei salvataggi del turno).

## 2026-11-13

- Changelog: voce 4.6.1 (ticket avanzo nel risultato della giornata).
- Changelog: voce 4.6.0 (offerte del bar nel riepilogo).
- Changelog: voce 4.5.1 (anteprima del bar con i valori scritti).
- Changelog: voci 4.4.0 (ticket avanzo in cassaforte) e 4.5.0 (contanti del bar a scelta).

## 2026-11-11

- Changelog: voce 4.3.2 (riepilogo PDF sempre con i documenti).
- Changelog: voce 4.3.1 (riepilogo PDF con i documenti).
- Changelog: voce 4.3.0 (riepilogo con le voci giuste e un solo PDF).
- Changelog: voce 4.2.1 (anteprima PDF delle giornate chiuse senza il bar).
- Changelog: voce 4.2.0 (email delle giornate chiuse).
- Changelog: voce 4.1.0 (chiusure più semplici).
- Changelog: voce 4.0.1 (fatture del bar nel riepilogo di chiusura).

## 2026-11-10

- Home: parte alta sulla linea del marchio, a tutta larghezza su fondo inchiostro con i due pezzi «In quadra» agli angoli, titolo grande al centro e il video (o le schermate, in inglese) grande sotto, che scende sulla sezione dopo.
- Home: nella parte alta (versione italiana) il video di 20 secondi di GestHall Suite (`public/video/gesthall-suite.mp4` + copertina `.jpg`), senza audio finché non si preme «Attiva l'audio», fermo con «riduci movimento»; la versione inglese tiene le schermate.
- Changelog: voce 4.0.0 (nuovo marchio e «Chiedi all'AI»). Tolti i video brevi da Risorse (`docs.astro`) e la cartella `public/video/`: nell'app li sostituisce «Chiedi all'AI»; guida aggiornata (benvenuto, «?» e Cerca).
- Nuovo marchio «In quadra»: logo, favicon, icona per iOS (`apple-touch-icon`), immagine di condivisione `og.png`, pagine interne e guida; kit del marchio con guida all'uso in `public/brand/`.

- Changelog: voce 3.99.2 (cassaforte delle giornate chiuse insieme).
- Changelog: voce 3.99.1 (il «cosa fare» nella testata).
- Changelog: voce 3.99.0 (una sola regola per cassetto e cassaforte).
- Changelog: voce 3.98.2 (correzione di «Inizia turno»).
- Changelog: voce 3.98.1 (correzione della testata del giornaliero).
- Changelog: voce 3.98.0 (cassaforte più semplice).

## 2026-11-09

- Changelog: voce 3.97.1 (correzione del salvataggio del modello del riepilogo di chiusura).

## 2026-10-30

- Changelog: voce 3.97.0 (chiusure più chiare e modello Excel); pagina Cassa e turni: i due modelli del riepilogo; skill Ponytail in .claude/skills e regola in AGENTS.md.
- Changelog: voce 3.96.0 (report che partono dal semplice).
- Changelog: voce 3.95.0 (App più veloce).
- Changelog: voce 3.94.0 (Report semplificati e anteprima dei reinvii).
- Changelog: voce 3.93.0 (Settimanale semplificato).
- Changelog: voce 3.92.0 (Banco a passi).
- Changelog: voce 3.91.0 (Banco e Ordini più semplici).
- Changelog: voce 3.90.0 (Bar: Banco e Premium).
- Changelog: voce 3.89.1 (cassa del bar nel Report).
- Changelog: voce 3.89.0 (contanti del bar: cassetto e cassaforte).
- Changelog: voce 3.88.0 (menu del bar: tre impaginazioni e nomi generali).
- Changelog: voce 3.87.12 (menu del bar su una pagina).
- Changelog: voce 3.87.11 (documenti delle chiusure, eliminazione multipla).
- Changelog: voce 3.87.10 (foto in PDF a scelta).
- Changelog: voce 3.87.9 (documenti delle chiusure).
- Changelog: voce 3.87.8 (riepilogo in due righe).
- Changelog: voce 3.87.7 (documenti delle giornate chiuse).
- Changelog: voce 3.87.6 (testata o resoconto a lato).
- Changelog: voce 3.87.5 (giornaliero senza spazi vuoti).
- Changelog: voce 3.87.4 (riepilogo: prima la cassa precedente).
- Changelog: voce 3.87.3 (turno notturno dopo mezzanotte).
- Changelog: voce 3.87.2 (ticket residui in un riquadro).
- Changelog: voce 3.87.1 (cassaforte per tagli).
- Changelog: voce 3.87.0 (un giornaliero su misura); piani, guida e pagina Cassa: giornaliero personalizzabile al posto dei layout Classico/Avanzato.
- Changelog: voce 3.86.1 (uscite dalla cassaforte).
- Changelog: voce 3.86.0 (cassa precedente e cassaforte); guida, pagine Cassa e Bar e clienti, piani: uscite/entrate, Prestiti, cassa precedente.
- Changelog: voce 3.85.5 (orari dei turni anche a cassa iniziata).
- Changelog: voce 3.85.4 (turni gestiti anche dagli operatori).
- Changelog: voce 3.85.3 (riepilogo di chiusura più chiaro).
- Changelog: voce 3.85.2 (dashboard più viva e giornaliero in sezioni).
- Changelog: voce 3.85.1 (angoli, animazioni dei grafici e menu utente).
- Changelog: voce 3.85.0 (una dashboard che dice cosa guardare).
- Changelog: voce 3.84.4 (testata del giornaliero: rispetto al fondo).
- Changelog: voce 3.84.3 (movimenti della cassaforte nel loro turno).
- Changelog: voce 3.84.2 (da versare nel cassetto mai negativo).
- Changelog: voce 3.84.1 (pesi più netti e correzioni grafiche).
- Changelog: voce 3.84.0 (un sistema visivo più pulito).

## 2026-10-29

- Changelog: voce 3.83.5 (cassaforte alla chiusura).
- Changelog: voce 3.83.4 (cassaforte con i movimenti del giorno).
- Changelog: voce 3.83.3 (ripristino del fondo fuori dalle entrate).

- Changelog: voce 3.83.2 (risultato della giornata e testi interi).

- Changelog: voce 3.83.1 (contante preso dalla cassaforte nel riepilogo).

- Changelog: voce 3.83.0 (monete, arrotondamenti e riepilogo per il titolare).

## 2026-10-27

- Changelog: voce 3.82.0 (dettagli che si sentono).

- Changelog: voce 3.81.17 (tabelle nuove in tutta l'app).

- Changelog: voce 3.81.16 (testata più bassa e più chiara).

## 2026-10-26

- Changelog: voce 3.81.15 (da versare che dice cosa fare).

- Changelog: voce 3.81.14 (da versare nella testata).

- Changelog: voce 3.81.13 (giornate chiuse bloccate e bar ai soli gestori).

- Changelog: voce 3.81.12 (testata del giornaliero come il riepilogo).

- Changelog: voce 3.81.11 (versamento, differenze e note in chiaro).

## 2026-10-25

- Changelog: voce 3.81.10 (chiusure più ordinate).

- Changelog: voce 3.81.9 (scassettamenti per piattaforma nella testata).

- Changelog: voce 3.81.8 (testata leggibile su schermi più piccoli).

- Changelog: versione 3.81.7 della suite (testata del giornaliero).
- Changelog: versione 3.81.6 della suite (da versare nel cassetto).
- Changelog: versione 3.81.5 della suite (riporto al turno dopo).
- Changelog: versione 3.81.4 della suite (giornaliero «Tutto in vista»).
- Changelog: versione 3.81.3 della suite (contante in cassaforte e parole della cassa).
- Changelog: versione 3.81.2 della suite (giro macchine e riquadri richiudibili).
- Changelog: versione 3.81.1 della suite (popup e note del turno).
- Changelog: tappa 3.81.0 della suite (documenti ed email dopo la chiusura).
- Changelog: tappa 3.80.0 della suite (chiusure in un punto solo).
- Changelog: tappa 3.79.0 della suite (cassetto, cassaforte e distinta).
- Changelog: tappa 3.78.0 della suite (fondo cassa e non versato).

## 2026-10-24

- Changelog: tappa 3.77.0 della suite (Amministratore e Responsabile, menu a tendina nel modello Excel del bar).
- Changelog: tappa 3.76.0 della suite (magazzino del bar da Excel). Prodotto → Bar e clienti: importazione da Excel.
- Changelog: tappa 3.75.0 della suite (banco del bar per il tablet). Prodotto → Bar e clienti: banco per il tablet.

## 2026-10-23

- Changelog: tappa 3.74.0 della suite (fondo cassa che si aggiorna da solo).
- Changelog: tappa 3.73.0 della suite (condividi in chat e menu contestuale). Prodotto → Sala: chat con file e «Invia in chat»; piani: chat con file.
- Changelog: tappa 3.72.0 della suite (permessi in un posto solo).
- Changelog: tappa 3.71.0 della suite (fondo cassa fisso o progressivo). Prodotto → Cassa e turni: fondo progressivo.
- Changelog: tappa 3.70.0 della suite (il bar ha il suo gestore). Prodotto → Bar e clienti: gestore bar e ordini dal banco.
- Changelog: tappa 3.69.0 della suite (il riepilogo come il foglio cassa). Prodotto → Cassa e turni: riepilogo di chiusura.

## 2026-10-22

- Changelog: tappa 3.68.0 della suite (il bar diventa un gestionale).
- Prodotto → Bar e clienti: uscita di cassa al banco, nuova sezione «Spese, fornitori e ordini» e opzione Solo bar.
- Changelog: tappa 3.67.0 della suite (chiusura completa e impostazioni in ordine). Guida: nuova struttura delle Impostazioni.
- Changelog: correzione 3.66.3 della suite (Sonos: si capisce cosa manca).
- Changelog: correzione 3.66.2 della suite (Collega Sonos con il modulo spento).
- Changelog: correzione 3.66.1 della suite (Collega Sonos senza errori).

## 2026-10-21

- Changelog: tappa 3.66.0 della suite (testate in ordine).
- Changelog: tappa 3.65.0 della suite (Sonos ovunque). Pagina Sala: Sonos con l'account Sonos e i preferiti.
- Changelog: tappa 3.64.0 della suite (versamenti, cose da fare e documenti). Piani e pagine prodotto: versamenti, note e cose da fare (al posto del passaggio consegne, in tutti i piani), documenti da scrivere e visore PDF.
- Changelog: tappa 3.63.0 della suite (cassa giornaliera su misura).
- Changelog: tappa 3.62.0 della suite (cassa avanzata, icone e movimenti fluidi).
- Changelog raggruppato in 15 tappe (una per tema, con le versioni intermedie dentro): titolo, highlights e testo in italiano e inglese per ogni tappa; la pagina mostra l'intervallo di versioni e tiene le ancore delle versioni vecchie. Regola in AGENTS.md: una voce per tappa rilasciata.
- Changelog: versione 3.61.0 della suite (avanzamento dei caricamenti).

## 2026-10-20

- Changelog: versione 3.60.3 della suite (icone ridisegnate in un solo stile).
- Changelog: versione 3.60.2 della suite (icone di Dashboard e Cassa giornaliera).
- Changelog: versione 3.60.1 della suite (Menu nel cerchio a destra della barra del telefono).
- Changelog: versione 3.60.0 della suite (barra del telefono a pillola, giro macchine che salva sempre, Dashboard con la casa).
- Changelog: versione 3.59.0 della suite (pistola per codici a barre); prodotto → Cassa e turni e Bar e clienti: lettura dei ticket e del codice fiscale.
- Changelog: versione 3.58.0 della suite (mappa della sala in 2D e 3D); prodotto → Sala: card «Mappa della sala».
- Changelog: versione 3.57.1 della suite (nuova grafica dello spazio usato).
- Changelog: versione 3.57.0 della suite (più accessi per i revisori); prodotto → Sala: il revisore consulta documenti, contatti e, se attivato, macchine.

## 2026-10-19

- Changelog: versione 3.56.3 della suite (caricamenti chiari in tutta l'app).
- Changelog: versione 3.56.2 della suite (limiti di caricamento del server).
- Changelog: versione 3.56.1 della suite (menu degli utenti non più tagliato).
- Changelog: versione 3.56.0 della suite (spazio usato nel riquadro del piano).
- Changelog: versione 3.55.1 della suite (spazio usato comprimibile).
- Changelog: versioni 3.55.0 (spazio usato nella barra laterale e per persona) e 3.54.1 (spazio con l'hosting del cliente) della suite; pagina interna Spazio e costi aggiornata.
- Hosting flessibile: home, prezzi (prova, server, spazio, disdetta, costi), contatti, sicurezza, prodotto, report e rivenditori dicono che la sala può stare sullo spazio web del cliente o sul nostro; riga dello spazio nel confronto «(sul nostro hosting)»; pagina interna Spazio e costi con il campo «Dove è ospitata» dell'hub. Traduzioni aggiornate.
- Changelog: versione 3.54.0 della suite (spazio usato, spazio incluso nei piani).
- Prezzi: spazio per documenti, foto e allegati nella tabella di confronto (`SPAZIO_GB`, `SPAZIO_PACCHETTO` in `piani.ts`) e domanda «Quanto spazio mi serve?».
- Area interna: nuova pagina «Spazio e costi di archiviazione» (`php/interno/pagine/spazio.html`), voce nell'indice e riga nei costi del business plan.
- Changelog: versione 3.53.1 della suite (documenti cliccabili nell'email di chiusura).
- Changelog: versione 3.53.0 della suite (chiusura con documenti, documenti personali, Bet/Win per i revisori, giro somma/totale); Cassa e turni e Sala aggiornate.
- Changelog: versione 3.52.0 della suite (giro macchine con salvataggio automatico e riquadro di pausa); Cassa e turni: scheda Scassettamenti VLT aggiornata.
- Changelog: versione 3.51.2 della suite (giro macchine che si riapriva da solo).
- Changelog: versione 3.51.1 della suite (giro macchine avviato dal computer con un QR, salvataggio dal giro).
- Changelog: versione 3.51.0 della suite (Giro macchine dal telefono); Cassa e turni: scheda Scassettamenti VLT aggiornata.
- Changelog: versione 3.50.0 della suite (micro suoni disattivabili).

## 2026-10-18

- Pubblicazione: il .com può avere credenziali SSH proprie (`COM_SSH_*`, ogni sito SiteGround ha il suo utente); prima di copiare si controlla che la cartella esista, e un errore su un dominio non blocca l'altro.
- Pubblicazione automatica su SiteGround a ogni push su `main` (`.github/workflows/pubblica.yml`: build, `rsync` via SSH di `dist/`, `dist-com/` e `php/interno/`, `config.php` dell'area interna dai segreti `INTERNO_PASSWORD`/`INTERNO_TOTP`). Istruzioni nel README.
- Area interna: se `password_hash` in `config.php` non è un hash valido (tipico: incollato tra virgolette doppie, che fanno sparire i `$`) la pagina di accesso lo dice invece di rispondere «password non corretta»; `config.esempio.php` spiega come generarlo senza errori.

## 2026-10-17

- Istruzioni di lavoro spostate in `AGENTS.md` (`CLAUDE.md` lo importa), come nella suite.

- Changelog: versione 3.49.0 della suite (accessi attivi, verifica in due passaggi con app, password robuste, correzioni di sicurezza); pagina Sicurezza aggiornata (app di autenticazione, accessi attivi, tentativi).

- Sicurezza: l'area riservata non è più fatta di pagine HTML pubbliche protette da uno script nel browser (il contenuto si leggeva dal sorgente). Le pagine sono in `php/interno/pagine/` e le serve `php/interno/index.php` solo dopo l'accesso: password con hash in `config.php` (fuori da git), codice dell'app di autenticazione (TOTP), 5 tentativi per IP in 15 minuti con attesa crescente, registro degli accessi, sessione HttpOnly/SameSite=Strict con scadenza, CSRF. Tolti `public/interno/*`; `.gitignore` con `php/interno/config.php`, `php/interno/dati/`, `.astro/`, `.impeccable/`.
- Area clienti: niente cache, `Referrer-Policy: no-referrer`, niente iframe; il link firmato viene tolto dalla barra degli indirizzi dopo l'apertura; email e piano validati prima di inviare la richiesta all'hub.

## 2026-10-15

- Changelog: versione 3.48.0 della suite (vista a griglia, cartelle nel colore principale).
- Changelog: versione 3.47.1 della suite (notifiche ed email in una sola tabella).
- Changelog: versione 3.47.0 della suite (sottocartelle nei Documenti, email disattivabili, menu ⋯ corretto).
- Changelog: versione 3.46.0 della suite (Documenti file manager, notifiche, contatti sincronizzati, Refill AWP).
- Changelog: versione 3.45.0 della suite (scheda «Barre» nello Studio di stile).
- Changelog: versione 3.44.1 della suite (centro notifiche, intestazioni su una riga, dashboard dell'operatore).
- Changelog: versione 3.44.0 della suite (dashboard senza scorrimenti inutili, barra in alto sempre visibile, intestazioni uniformi).

## 2026-10-14

- Changelog: versione 3.43.0 della suite (barra in alto o barra laterale, guida sempre presente).
- Changelog: versione 3.42.0 della suite (dashboard da app, barra utente con la copertina, indicatori per gli operatori).
- Changelog: versione 3.41.0 della suite (turni a mano libera, orari in un solo posto); Cassa e turni: testo aggiornato.
- Changelog: versione 3.40.0 della suite (orari dei turni per periodo e giornate tipo); Cassa e turni: testo sui turni flessibili aggiornato.
- Changelog: versione 3.39.0 della suite (dashboard bento con formati fissi).

- Changelog: versione 3.38.1 della suite (dashboard più ordinata, menu utente sul telefono).

- Changelog: versione 3.38.0 della suite (dashboard bento, nuovi grafici, Verifica VLT in Bet/Win, menu utente sul telefono).

## 2026-10-12

- Changelog: versione 3.37.1 della suite (arrotondamento del versamento in Cassa giornaliera).

- Changelog: versione 3.37.0 della suite (calcoli dal telefono, sezione Cassa giornaliera, turno in corso).

- Changelog: versione 3.36.1 della suite (testata della cassa giornaliera rifinita).

- Changelog: versione 3.36.0 della suite (grafici in stile pannello finanziario).

- Changelog: versione 3.35.3 della suite (testata della cassa giornaliera).

- Changelog: versione 3.35.2 della suite (vista Settimana, navigazione del calendario).

- Changelog: versione 3.35.1 della suite (calendario Giorno · Mese · Anno, avatar nei turni).

- Changelog: versione 3.35.0 della suite (calendario dei turni a colori, grafici uniformi, note e cose da fare, intestazioni come riquadri).

- Changelog: versione 3.34.0 della suite (intestazioni uniformi, giornaliero, Buste paga).
- Changelog: versione 3.33.0 della suite (tutta l'app in inglese, lingua per persona, video con voce). Risorse: quattro video nuovi (report, bar, chat, lingua), video con voce narrante e musica. Guida: lingua per profilo.

## 2026-10-11

- Corretto `scripts/lingue.mjs`: la copia verso `dist-com/` escludeva anche le sottocartelle `video/en` e `video/it` (il .com restava senza video); ora esclude solo `/en/` e `/it/` alla radice.
- **Video brevi**: `public/video/{it,en}/*.mp4` + copertine `.webp` (sei video registrati dalla sala demo con `suite/tools/video/registra.js`), letti dalla guida della suite (gesthallsuite.it per l'italiano, gesthallsuite.com per l'inglese) e mostrati in Risorse (sezione «Video brevi», blocchi `data-solo`).
- Changelog: versione 3.32.0 della suite (guida rifatta, video). Guida: «Benvenuto e guida» al posto del vecchio tour.
- **Sito in due lingue**: `scripts/lingue.mjs` (dopo `astro build`) crea `dist/` per gesthallsuite.it (italiano, inglese in `/en/`) e `dist-com/` per gesthallsuite.com (inglese, italiano in `/it/`) traducendo l'HTML con il dizionario `i18n/en.json`; hreflang, canonical, selettore di lingua nel menu (`data-lang-sw`), sitemap del .com. Blocchi di una sola lingua con `data-solo="it|en"`. Privacy e termini restano in italiano (versione vincolante) con una nota in inglese. Il modulo contatti torna alla pagina della lingua da cui si è scritto.
- Changelog: versione 3.31.0 della suite (app in inglese); campo `en` delle release (titolo, highlights, gruppi) per la pagina inglese e per il riquadro Novità della suite in inglese; tradotte le release 3.29.0–3.31.0.

## 2026-10-10

- Changelog: versione 3.30.0 della suite (giornaliero da telefono e computer insieme). Guida: «Telefono e computer insieme». Prodotto → Cassa e turni: riquadro aggiornato.

## 2026-10-07

- Changelog: versione 3.29.1 della suite (Sala e aspetto in un'unica pagina). Guida: percorso «Impostazioni → Sala e aspetto».
- Changelog: versione 3.29.0 della suite (stile della sala, pagina di accesso personalizzata). Guida: Stile della sala. Prodotto → Sala e piani: stile della sala.

## 2026-10-06

- Changelog: versione 3.28.0 della suite (vetro liquido sul computer, barra laterale fluttuante). Guida: Studio di stile.
- Changelog: versione 3.27.1 della suite (stile della barra laterale, notifiche, magazzino bar).

## 2026-10-05

- Changelog: versione 3.27.0 della suite (movimento, calendario turni con colonna Oggi/In arrivo, chat rinnovata). Guida: turni e chat.
- Changelog: versione 3.26.0 della suite (widget Chat in dashboard). Guida: riquadro Chat della dashboard.
- Changelog: versione 3.25.1 della suite (accesso dopo l'uscita senza errori).

## 2026-10-04

- Changelog: versione 3.25.0 della suite (modalità Pianifica, trascinamento, foglio del giorno a salvataggio immediato). Guida turni: Pianifica e salvataggio immediato. Prodotto → Sala: voce «Pianifica».

- Changelog: versione 3.24.0 della suite (turni in ordine di orario, sovrapposizioni, permesso di eliminazione, foto di copertina). Guida: eliminazione dei turni, ordine, avvisi e «Altro turno».

- Changelog: versione 3.23.0 della suite (Studio di stile completo nei piani Suite e Multi-sala). Piani: riga «Studio di stile completo» nella tabella e tra le voci di Suite. Prodotto → Sala e personale e guida: cosa è libero e cosa è del piano Suite.

- Changelog: versione 3.22.0 della suite (copertine mesh, sfondi Velo e Mesh). Guida: Studio di stile aggiornato.

- Changelog: versione 3.21.0 della suite (foto di copertina, sfondi con motivi, fogli in vetro, Menu che si chiude trascinando). Guida: Studio di stile con foto di copertina e nuovi sfondi.

## 2026-10-03

- Changelog: versione 3.20.2 della suite (parte alta nitida su iPhone, titolo aggiornato con la radio attiva).

- Changelog: versione 3.20.1 della suite (barra in alto nitida su iPhone, titolo centrato, logo largo).

- Changelog: versione 3.20.0 della suite (voce attiva che scorre nella barra in basso, barra in alto con il nome della sala, pulizia).

- Changelog: versione 3.18.0 della suite (vetro liquido su iPhone, Turni a tutta larghezza). Guida: «Barre sul telefono» nello Studio di stile.

- Changelog: versione 3.17.0 della suite (Studio di stile ovunque, personalizzazione in un punto solo, testo sui colori chiari). Guida: Studio con pagina iniziale e barra in basso, tolta la riga «Preferenze».

- Changelog: versione 3.16.0 della suite (tema scuro con qualsiasi colore, tavolozza unica).

- Changelog: versione 3.15.0 della suite (Studio di stile, dashboard personale). Guida: riga «Studio di stile» in Il mio spazio. Prodotto → Sala e personale: Studio di stile e dashboard personale.

- Changelog: versione 3.14.1 della suite (menu scuro leggibile, linee divisorie facoltative).

- Changelog: versione 3.14.0 della suite (bar con articoli e ricette). Prodotto → Bar e clienti: ricette e margine reale. Guida: «Articoli e ricette» nella sezione Bar.

- Changelog: versione 3.13.0 della suite (dashboard viva, «Il mese a colpo d'occhio», permesso turni degli operatori, compenso facoltativo, motivo sulla copertina). Guida: dashboard, turni degli operatori, compenso dei turni, Preferenze → Aspetto.

## 2026-10-02

- Changelog: versione 3.12.0 della suite (turni con un solo salvataggio, giornaliero sul primo turno, profilo rinnovato, aspetto personale). Guida: giornaliero, foglio del giorno dei turni, Il mio spazio (Profilo e Preferenze → Aspetto).
- Area riservata aggiornata da capo allo stato attuale (suite 3.11): nuova guida `/interno/vendita.html` «Vendita, pagamenti e documenti» (percorso demo → prova → abbonamento, server demo, attivazione e rinnovi, morosità e disdetta, opzioni di pagamento da decidere, fatturazione elettronica, contratti e approvazione delle clausole, privacy e GDPR con ruoli e DPA, cookie, conservazione dei dati, violazioni, cosa manca, routine); `docs.html` riscritta (stato, versioni, repository e regole, accesso, ruoli, cassa e turni, report, moduli e piani dal codice, Il mio spazio, multi-sala, licenza e sola lettura, offline, hub e License API, assistenza remota, installare una sala, architettura, test, roadmap); `manutenzione.html` con riparazione dei file, demo, pulizia automatica, sola lettura; business plan 1.2 (quattro piani, prova e demo, costi, roadmap, parte legale; dati di mercato da verificare); indice con stato e accessi rapidi nuovi; `php/interno` con stato, procedura di attivazione corretta (setup, `install/config.php`), migrazione dominio, roadmap e piani. Pagine interne senza scorrimento orizzontale su telefono.
- Privacy: sezione «Demo online» (dati raccolti dal modulo della demo e cancellazione alla scadenza).
- Changelog: versione 3.11.0 della suite (Il mio spazio come contenitore unico). Guida: sezione «Il mio spazio e preferenze» con le schede; Prodotto → Sala e personale aggiornato; schermata `m-mio.webp` rifatta.

- Changelog: versione 3.10.0 della suite (Il mio spazio, preferenze personali). Prodotto → Sala e personale: sezione «Il mio spazio» con schermata `m-mio.webp`. Guida: sezione Preferenze e Il mio spazio, barra in basso personalizzabile.

- Changelog: versione 3.9.0 della suite (prova gratuita, sola lettura, riparazione dei file). Prezzi: domande frequenti su prova e disdetta aggiornate alla sola lettura. Sicurezza: passo «Riparazione» negli aggiornamenti. Termini (versione 1.1): prova gratuita e sola lettura al posto della sospensione.

- Changelog: versione 3.8.3 della suite (conflitti di salvataggio, prestazioni, pulizia automatica).

- Changelog: versione 3.8.2 della suite (giornaliero più leggibile). Schermate del prodotto rifatte con la nuova grafica del giornaliero.

- Area clienti: aperta senza collegamento firmato non mostra più «Link non valido» ma spiega come entrare (dall'app: Impostazioni → Piano e licenza → «Gestisci piano online») con i link a supporto, guida e prezzi. Colori e caratteri del nuovo sito.
- L'area clienti passa da `php/cliente/` a `public/cliente/`: è inclusa nel build e nello zip, non va più caricata a parte.
- Area interna: tolti i Google Fonts (caratteri di sistema).

## 2026-10-01

- **Nuovo sito.** Sistema grafico unico (`src/styles/site.css`) con i token della suite, tema chiaro/scuro, font di sistema (rimossi i Google Fonts), menu con tendina Prodotto e foglio su telefono, piè di pagina nuovo.
- Schermate reali della suite (`public/img/prodotto/`, sala dimostrativa) al posto dei mockup disegnati; anteprima social `og.png`.
- Pagine nuove: `/prodotto` con cinque aree (cassa e turni, report, sala e personale, bar e clienti, multi-sala), `/sicurezza`, `/prezzi` (selettore mensile/annuale, confronto completo, domande frequenti). Rifatte home, rivenditori (aggiornamenti dall'app, pannello), contatti, risorse e novità; privacy aggiornata (modulo, nessun cookie).
- Prezzi e piani in un solo file (`src/data/piani.ts`); rimossi `features.ts`, `FeatureLayout.astro` e le pagine `/funzionalita/*`, che ora reindirizzano alle nuove pagine (`redirects` di Astro + `.htaccess` 301).
- Modulo contatti funzionante: `public/api/contatto.php` (email a info@, campo trappola, limite di invii, consenso privacy), precompilato da `?motivo=` e `&piano=`.

- Changelog: versione 3.8.1 della suite. Area riservata: la guida Aggiornamenti e backup descrive il nuovo flusso (GitHub Actions → GitHub Releases → hub → sale), il collegamento GitHub dell'hub, la checklist e i problemi comuni; aggiornati changelog interno e sezione Deploy.

- Area riservata: nuova guida `/interno/manutenzione.html` (creazione e pubblicazione dei rilasci, come le sale scoprono e installano gli aggiornamenti, backup e ripristino del database, cartelle e file, accesso e avvisi, aggiornamento a mano dal File Manager, checklist, problemi comuni); collegata da `/interno/` e dalla documentazione interna (sezione Deploy e changelog aggiornati). Pagine interne senza scorrimento orizzontale su telefono.

- Changelog: versione 3.8.0 della suite (aggiornamenti dall'app, backup, verifica in due passaggi, avvisi automatici, export per il commercialista).
- Nuova pagina funzionalità «Backup e aggiornamenti» (`/funzionalita/sicurezza-aggiornamenti`) e voce in `features.ts`; report: export per il commercialista.
- Guida utente aggiornata alla 3.8: sicurezza, backup, aggiornamenti dall'app, avvisi automatici.

## 2026-09-30

- Changelog: hotfix 3.7.1 e 3.7.2 della suite.

- Changelog come dati: `src/data/changelog.json` alimenta la pagina `/changelog`, il nuovo feed `/changelog.json` (letto dalla suite per il riquadro Novità) e il riquadro «Ultima release» della Documentazione.
- Novità 3.1 → 3.7 nel changelog: layout del giornaliero, ticket per piattaforma, turni riprogettati, clienti, prezzo al banco, menu PDF, nuovo aspetto, dashboard personalizzabile, chat, tabelle su telefono, novità dinamiche.
- Pagine funzionalità aggiornate: turni, cassa giornaliera, bar, app mobile, chat, report, clienti e prestiti, white-label; «Giocatori» diventa «Clienti» in home, rivenditori e termini.
- Guida utente aggiornata alla 3.7: uso da telefono, dashboard personalizzabile, turni, bar, impostazioni per gruppi, chat.
