<?php
/* Copiare in demo-dati/config.php, accanto a public_html (mai dentro) */
return [
    'segreto' => '',   // dall'hub: Demo → Scarica config.php
    'db' => [          // un database per ogni demo contemporanea, ognuno con il suo utente
        ['name' => '', 'user' => '', 'pass' => ''],
        ['name' => '', 'user' => '', 'pass' => ''],
    ],
];
