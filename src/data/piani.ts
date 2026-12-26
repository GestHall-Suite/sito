// Prezzi e contenuto dei piani: unica fonte per home, prezzi e rivenditori.
// Deve restare allineato a piano_features() della suite (includes/lib/parte-2.php)
// e a hub_piano_features() / hub_prezzo() dell'hub.

export type PianoId = 'essenziale' | 'pro' | 'suite' | 'multisala';

export interface Piano {
  id: PianoId;
  nome: string;
  mese: number;
  anno: number | null;
  per: string;
  nota: string;
  evidenza?: boolean;
  include: string[];
}

export const PROVA_GIORNI = 14;
/** Demo temporanee (/demo): stessa durata di GD_DURATA in php/demo/lib.php. Con DEMO_ONLINE i pulsanti «Richiedi una demo» aprono /demo:
    accenderlo solo dopo i passi di php/demo/README.md. */
export const DEMO_MINUTI = 60;
export const DEMO_ONLINE = true;
export const DEMO = DEMO_ONLINE ? { url: '/demo', testo: 'Prova la demo' } : { url: '/contatti?motivo=demo', testo: 'Richiedi una demo' };
export const SALA_EXTRA = 49;
/** Spazio per documenti, foto e allegati (GB per sala) e pacchetto extra: allineati a PIANO_SPAZIO_GB (suite) e HUB_SPAZIO_GB (hub) */
export const SPAZIO_GB: Record<PianoId, number> = { essenziale: 2, pro: 5, suite: 10, multisala: 10 };
export const SPAZIO_PACCHETTO = { gb: 10, mese: 5 };

export const piani: Piano[] = [
  {
    id: 'essenziale', nome: 'Essenziale', mese: 39, anno: 390,
    per: 'La sala singola che vuole chiudere la cassa senza fogli Excel.',
    nota: 'Fino a 4 utenti attivi',
    include: ['Cassa giornaliera per turni', 'Scassettamenti VLT e refill AWP', 'Chiusure guidate con riepilogo in PDF', 'Calendario turni e ore effettive', 'Report settimanali, mensili e annuali', 'Bet/Win e archivio borderò', 'Export per il commercialista', 'Versamenti: chi versa e chi conferma', 'Note e cose da fare della giornata', 'Funziona anche offline', 'Backup e aggiornamenti automatici'],
  },
  {
    id: 'pro', nome: 'Pro', mese: 69, anno: 690, evidenza: true,
    per: 'La sala con bar, clienti abituali e più operatori.',
    nota: 'Utenti illimitati',
    include: ['Tutto Essenziale', 'Firma digitale del ritiro', 'Bar: banco, magazzino, ordini e report', 'Menu del bar da stampare e online con QR', 'Assistenze macchine con foto e solleciti', 'Clienti e prestiti', 'Documenti della sala e di ogni persona, con condivisione', 'Contatti della sala', 'Email della sala nell\'app', 'Notifiche push e avvisi automatici', 'Confronto tra periodi'],
  },
  {
    id: 'suite', nome: 'Suite', mese: 99, anno: 990,
    per: 'La sala strutturata che vuole il proprio marchio e meno carta.',
    nota: 'Utenti illimitati',
    include: ['Tutto Pro', 'Il tuo logo e i tuoi colori', 'Colori e copertina personali per ognuno', 'Chat interna con foto, vocali e file', 'LUL e buste paga digitali', 'Giornaliero personalizzabile', 'Musica: Web Radio e SONOS', 'Supporto prioritario'],
  },
  {
    id: 'multisala', nome: 'Multi-sala', mese: 149, anno: null,
    per: 'Chi gestisce due o più sale e vuole un solo accesso.',
    nota: `2 sale incluse · +€${SALA_EXTRA}/mese per sala`,
    include: ['Tutto Suite', 'Panoramica di tutte le sale', 'Cambio sala con un tocco', 'Operatori abilitati per sala', 'Impostazioni, turni e macchine per sala', 'Un solo abbonamento, un solo accesso'],
  },
];

export const inclusi = [
  'Installazione e configurazione iniziale',
  'Migrazione dei dati da Excel o da un altro gestionale',
  'Aggiornamenti e nuove funzionalità',
  'Assistenza in italiano via email',
  'Disdetta quando vuoi, senza penali',
  `${PROVA_GIORNI} giorni di prova, senza carta di credito`,
];

type Cella = boolean | string;
export interface Riga { voce: string; v: [Cella, Cella, Cella, Cella] }
export interface Gruppo { titolo: string; righe: Riga[] }

export const confronto: Gruppo[] = [
  { titolo: 'Cassa e incassi', righe: [
    { voce: 'Cassa giornaliera con turni flessibili', v: [true, true, true, true] },
    { voce: 'Scassettamenti VLT, refill AWP, ticket e bancomat', v: [true, true, true, true] },
    { voce: 'Cassaforte, monete e altri metodi di pagamento', v: [true, true, true, true] },
    { voce: 'Chiusure guidate con riepilogo in PDF via email', v: [true, true, true, true] },
    { voce: 'Cronologia di ogni turno con ripristino', v: [true, true, true, true] },
    { voce: 'Versamenti registrati da chi versa e confermati da chi controlla', v: [true, true, true, true] },
    { voce: 'Note e cose da fare della giornata, con liste ricorrenti', v: [true, true, true, true] },
    { voce: 'Bet/Win dichiarato e archivio borderò', v: [true, true, true, true] },
    { voce: 'Firma digitale del ritiro', v: [false, true, true, true] },
    { voce: 'Giornaliero personalizzabile', v: [false, false, true, true] },
  ]},
  { titolo: 'Report', righe: [
    { voce: 'Dashboard, settimanale, mensile, annuale', v: [true, true, true, true] },
    { voce: 'Export Excel e per il commercialista', v: [true, true, true, true] },
    { voce: 'Storico per macchina', v: [true, true, true, true] },
    { voce: 'Confronto tra periodi', v: [false, true, true, true] },
  ]},
  { titolo: 'Personale', righe: [
    { voce: 'Calendario turni, ore effettive e utenti con ruoli', v: [true, true, true, true] },
    { voce: 'Utenti attivi', v: ['4', 'Illimitati', 'Illimitati', 'Illimitati'] },
    { voce: 'Chat interna', v: [false, false, true, true] },
    { voce: 'LUL e buste paga con presa visione', v: [false, false, true, true] },
  ]},
  { titolo: 'Sala', righe: [
    { voce: 'Mappa della sala in 2D e 3D', v: [true, true, true, true] },
    { voce: 'Assistenze macchine con QR, foto e solleciti', v: [false, true, true, true] },
    { voce: 'Bar: banco, magazzino, spese, ordini, report', v: [false, true, true, true] },
    { voce: 'Menu del bar da stampare e online con QR', v: [false, true, true, true] },
    { voce: 'Clienti e prestiti', v: [false, true, true, true] },
    { voce: 'Documenti e contatti', v: [false, true, true, true] },
    { voce: 'Email della sala (Gmail, Aruba, PEC…)', v: [false, true, true, true] },
    { voce: 'Documenti: spazio personale, condivisione con persone e ruoli, documenti riservati', v: [false, true, true, true] },
    { voce: 'Documenti condivisi tra sale', v: [false, false, false, true] },
    { voce: 'Documenti: cartelle intere, più file insieme, testi da scrivere e visore PDF', v: [false, true, true, true] },
    { voce: 'Web Radio e SONOS', v: [false, false, true, true] },
  ]},
  { titolo: 'Sistema', righe: [
    { voce: 'Quadra, l\'assistente: numeri della sala e aiuto sull\'app', v: [true, true, true, true] },
    { voce: 'App installabile su telefono, anche offline', v: [true, true, true, true] },
    { voce: 'Backup settimanale e aggiornamenti con un clic', v: [true, true, true, true] },
    { voce: 'Spazio per documenti, foto e allegati (sul nostro hosting)', v: ['2 GB', '5 GB', '10 GB', '10 GB per sala'] },
    { voce: 'Verifica in due passaggi e registro attività', v: [true, true, true, true] },
    { voce: 'Notifiche push e avvisi automatici', v: [false, true, true, true] },
    { voce: 'Logo e colori della sala', v: [false, false, true, true] },
    { voce: 'Colore, carattere e copertina (sfumature, mesh o foto) scelti da ogni persona', v: [false, false, true, true] },
    { voce: 'Stile della sala e pagina di accesso personalizzata', v: [false, false, true, true] },
    { voce: 'Più sale con un solo accesso', v: [false, false, false, true] },
    { voce: 'Supporto prioritario', v: [false, false, true, true] },
  ]},
];

export const eur = (n: number) => '€' + n.toLocaleString('it-IT');
