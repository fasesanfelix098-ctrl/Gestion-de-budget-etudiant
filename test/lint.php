<?php

echo "===== BUDGET FLOW : LINT =====\n";

$racine = dirname(__DIR__);
$erreurs = 0;
$total = 0;

$exclusions = ['vendor', '.git'];

$iterator = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator(
        $racine,
        FilesystemIterator::SKIP_DOTS
    )
);

foreach ($iterator as $fichier) {

    if ($fichier->getExtension() !== 'php') {
        continue;
    }

    $chemin = $fichier->getPathname();

    $relatif = str_replace($racine . DIRECTORY_SEPARATOR, '', $chemin);

    foreach ($exclusions as $exclusion) {
        if (str_starts_with($relatif, $exclusion . DIRECTORY_SEPARATOR)) {
            continue 2;
        }
    }

    $total++;

    exec(
        escapeshellarg(PHP_BINARY) . ' -l ' .
        escapeshellarg($chemin) . ' 2>&1',
        $sortie,
        $code
    );

    if ($code === 0) {
        echo "[ OK ] $relatif\n";
    } else {
        $erreurs++;
        echo "[ ECHEC ] $relatif\n";
        echo implode("\n", $sortie) . "\n";
    }

    $sortie = [];
}

echo "-----------------------------\n";
echo "$total fichier(s) vérifié(s)\n";
echo "$erreurs erreur(s)\n";

exit($erreurs > 0 ? 1 : 0);