<?php

declare(strict_types=1);

/**
 * Test de fumée.
 *  - Toujours : vérifie la structure du projet.
 *  - Si SMOKE_URL (ou argument 1) est défini : vérifie aussi le site en ligne.
 *    Ex : php test/smoke.php http://localhost:8080
 */

echo "===== BUDGET FLOW : SMOKE TEST =====\n";

$racine = dirname(__DIR__);
$total = 0;
$echecs = 0;

function verifier(string $nom, bool $condition): void
{
    global $total, $echecs;
    $total++;

    if ($condition) {
        echo "[ OK ] $nom\n";
    } else {
        $echecs++;
        echo "[ ECHEC ] $nom\n";
    }
}

// 1. Fichiers indispensables
foreach ([
    'index.php', 'interface.css', 'transactions.css', 'statistiques.css',
    'interface.js', 'transactions.js', 'statistiques.js',
    'php/sauvegarde.php', 'includes/functions.php',
] as $fichier) {
    verifier("Fichier présent : $fichier", is_file("$racine/$fichier"));
}

verifier(
    'index.html absent (le PHP doit être dans index.php)',
    !is_file("$racine/index.html")
);

// 2. Les identifiants utilisés par les scripts existent dans la page
$page = (string) file_get_contents("$racine/index.php");

foreach ([
    'solde-total', 'total-revenus', 'total-depenses',
    'stats-revenus', 'stats-depenses', 'stats-solde',
    'nombre-transactions', 'etat-budget',
    'transaction-form', 'liste-transactions',
] as $id) {
    verifier("Identifiant HTML : #$id", str_contains($page, "id=\"$id\""));
}

// 3. Test HTTP facultatif
$url = getenv('SMOKE_URL') ?: ($argv[1] ?? '');

if ($url !== '') {
    $url = rtrim($url, '/');
    $contexte = stream_context_create(['http' => ['timeout' => 10, 'ignore_errors' => true]]);

    $codeHttp = function (array $entetes): int {
        return isset($entetes[0]) && preg_match('/\s(\d{3})\s/', $entetes[0], $m)
            ? (int) $m[1]
            : 0;
    };

    $accueil = @file_get_contents("$url/", false, $contexte);
    verifier(
        "GET $url/ => 200",
        $accueil !== false && $codeHttp($http_response_header ?? []) === 200
    );
    verifier(
        'La page est bien interprétée par PHP (pas de code <?php visible)',
        is_string($accueil) && str_contains($accueil, 'Budget Flow') && !str_contains($accueil, '<?php')
    );

    $api = @file_get_contents("$url/php/sauvegarde.php", false, $contexte);
    verifier(
        "GET $url/php/sauvegarde.php => 200 et JSON (liste)",
        $api !== false
            && $codeHttp($http_response_header ?? []) === 200
            && is_array(json_decode($api, true))
    );

    @file_get_contents("$url/includes/functions.php", false, $contexte);
    verifier(
        'includes/ n\'est pas accessible depuis le navigateur',
        $codeHttp($http_response_header ?? []) === 403
    );
} else {
    echo "(SMOKE_URL non défini : tests HTTP ignorés)\n";
}

echo "\n===============================\n";
echo ($total - $echecs) . "/$total vérifications réussies\n";

exit($echecs > 0 ? 1 : 0);
