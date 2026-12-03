<?php

require_once __DIR__ . '/../includes/functions.php';

echo "===== BUDGET FLOW : TESTS UNITAIRES =====\n";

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

// Données de test
$transactions = [
    [
        'id' => 1,
        'type' => 'revenu',
        'montant' => 100000,
        'categorie' => 'Bourse',
        'date' => '2026-12-01'
    ],
    [
        'id' => 2,
        'type' => 'depense',
        'montant' => 25000,
        'categorie' => 'Transport',
        'date' => '2026-12-02'
    ],
    [
        'id' => 3,
        'type' => 'depense',
        'montant' => 15000,
        'categorie' => 'Alimentation',
        'date' => '2026-12-03'
    ]
];

// Vérification des revenus
verifier(
    'Calcul des revenus',
    totalTransactions($transactions, 'revenu') === 100000
);

// Vérification des dépenses
verifier(
    'Calcul des dépenses',
    totalTransactions($transactions, 'depense') === 40000
);

// Vérification du solde
verifier(
    'Calcul du solde disponible',
    soldeDisponible($transactions) === 60000
);

// Vérification du nombre de transactions
verifier(
    'Nombre de transactions',
    count($transactions) === 3
);

// Vérification des types
verifier(
    'Identification des revenus',
    $transactions[0]['type'] === 'revenu'
);

verifier(
    'Identification des dépenses',
    $transactions[1]['type'] === 'depense'
);

// ---------- Nouveaux tests ----------

// Solde négatif et liste vide
verifier(
    'Solde négatif quand les dépenses dépassent les revenus',
    soldeDisponible([
        ['type' => 'revenu', 'montant' => 1000],
        ['type' => 'depense', 'montant' => 3000],
    ]) === -2000
);

verifier('Solde nul pour une liste vide', soldeDisponible([]) === 0);

verifier(
    'Les types inconnus sont ignorés dans les totaux',
    totalTransactions([['type' => 'autre', 'montant' => 500]], 'revenu') === 0
);

// Validation
$valide = [
    'id' => 1764758000000,
    'description' => '  Achat de fournitures ',
    'montant' => 5000,
    'type' => 'depense',
    'date' => '2026-12-03',
];

$resultat = normaliserTransactions([$valide]);

verifier(
    'Transaction valide acceptée et description nettoyée',
    $resultat !== null && $resultat[0]['description'] === 'Achat de fournitures'
);

verifier('Liste vide acceptée', normaliserTransactions([]) === []);

verifier(
    'Refus : données non listées',
    normaliserTransactions(['a' => $valide]) === null
);

verifier(
    'Refus : montant négatif',
    normaliserTransactions([array_merge($valide, ['montant' => -5])]) === null
);

verifier(
    'Refus : montant nul',
    normaliserTransactions([array_merge($valide, ['montant' => 0])]) === null
);

verifier(
    'Refus : montant en texte',
    normaliserTransactions([array_merge($valide, ['montant' => '5000'])]) === null
);

verifier(
    'Refus : type inconnu',
    normaliserTransactions([array_merge($valide, ['type' => 'cadeau'])]) === null
);

verifier(
    'Refus : date invalide',
    normaliserTransactions([array_merge($valide, ['date' => '2026-02-31'])]) === null
);

verifier(
    'Refus : description vide',
    normaliserTransactions([array_merge($valide, ['description' => '   '])]) === null
);

// Stockage JSON
$fichierTest = sys_get_temp_dir() . '/budget_test_' . getmypid() . '.json';
@unlink($fichierTest);

verifier('Lecture d\'un fichier absent => liste vide', lireTransactions($fichierTest) === []);

verifier(
    'Écriture des transactions',
    ecrireTransactions($fichierTest, [$valide]) === true
);

$relu = lireTransactions($fichierTest);

verifier(
    'Relecture identique à l\'écriture',
    count($relu) === 1 && $relu[0]['description'] === $valide['description']
);

file_put_contents($fichierTest, '{ceci n\'est pas du json');

verifier('Fichier corrompu => liste vide', lireTransactions($fichierTest) === []);

@unlink($fichierTest);

// Résultat
echo "\n===============================\n";
echo ($total - $echecs) . "/$total tests réussis\n";
echo "$echecs erreur(s)\n";

exit($echecs > 0 ? 1 : 0);