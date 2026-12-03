
<?php
// ======================================
// BUDGET FLOW
// Fichier principal : index.php
// ======================================

$dateJour = date("d/m/Y");
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Budget ETUDIANT | Gestion de budget</title>

    <meta name="description"
          content="Application de gestion de budget étudiant">

    <!-- FICHIERS CSS -->
    <link rel="stylesheet" href="interface.css">
    <link rel="stylesheet" href="transactions.css">
    <link rel="stylesheet" href="statistiques.css">

</head>

<body>

    <!-- EN-TETE -->
    <header>

        <div class="logo">
            Budget Flow
        </div>

        <p>Votre budget, votre contrôle.</p>

    </header>

    <!-- NAVIGATION -->
    <nav>

        <a href="#" class="nav-link active"
           data-page="accueil">
            Accueil
        </a>

        <a href="#" class="nav-link"
           data-page="transactions">
            Transactions
        </a>

        <a href="#" class="nav-link"
           data-page="statistiques">
            Statistiques
        </a>

    </nav>

    <!-- CONTENU PRINCIPAL -->
    <main>

        <!-- ACCUEIL -->
        <section id="accueil" class="page-section active">

            <h1>Tableau de bord</h1>

            <p id="date-jour">
                <?php echo htmlspecialchars($dateJour); ?>
            </p>

            <div class="cards-container">

                <div class="card">
                    <h3>Solde disponible</h3>
                    <p id="solde-total">0 FCFA</p>
                </div>

                <div class="card">
                    <h3>Total des revenus</h3>
                    <p id="total-revenus">0 FCFA</p>
                </div>

                <div class="card">
                    <h3>Total des dépenses</h3>
                    <p id="total-depenses">0 FCFA</p>
                </div>

            </div>

            <h2>Bienvenue sur Budget Flow</h2>

            <p>
                Gérez facilement vos revenus et vos dépenses
                grâce à notre application.
            </p>

        </section>

        <!-- TRANSACTIONS -->
        <section id="transactions" class="page-section">

            <h1>Gestion des transactions</h1>

            <h2>Ajouter une transaction</h2>

            <form id="transaction-form">

                <label for="description">Description</label>

                <input
                    type="text"
                    id="description"
                    placeholder="Ex : Achat de fournitures"
                    required
                >

                <label for="montant">Montant (FCFA)</label>

                <input
                    type="number"
                    id="montant"
                    min="1"
                    placeholder="Ex : 5000"
                    required
                >

                <label for="type">Type de transaction</label>

                <select id="type" required>

                    <option value="revenu">Revenu</option>

                    <option value="depense">Dépense</option>

                </select>

                <label for="date">Date</label>

                <input
                    type="date"
                    id="date"
                    required
                >

                <button type="submit">
                    Enregistrer
                </button>

            </form>

            <h2>Historique des transactions</h2>

            <div id="liste-transactions"></div>

        </section>

        <!-- STATISTIQUES -->
        <section id="statistiques" class="page-section">

            <h1>Mes statistiques</h1>

            <div class="stats-container">

                <div class="stat-card">
                    <h3>Total des revenus</h3>
                    <p id="stats-revenus">0 FCFA</p>
                </div>

                <div class="stat-card">
                    <h3>Total des dépenses</h3>
                    <p id="stats-depenses">0 FCFA</p>
                </div>

                <div class="stat-card">
                    <h3>Solde disponible</h3>
                    <p id="stats-solde">0 FCFA</p>
                </div>

                <div class="stat-card">
                    <h3>Nombre de transactions</h3>
                    <p id="nombre-transactions">0</p>
                </div>

            </div>

            <h2>État du budget</h2>

            <p id="etat-budget">
                Aucune donnée disponible
            </p>

        </section>

    </main>

    <!-- PIED DE PAGE -->
    <footer>

        <p>
            &copy; <?php echo date("Y"); ?>
            Budget Flow - Tous droits réservés.
        </p>

    </footer>

    <!-- FICHIERS JAVASCRIPT -->
    <script src="interface.js"></script>
    <script src="transactions.js"></script>
    <script src="statistiques.js"></script>

</body>

</html>