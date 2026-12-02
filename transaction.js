const API_URL = "php/sauvegarde.php";

let transactions = [];

// Charger les transactions
async function chargerTransactions() {
    try {
        const reponse = await fetch(API_URL);
        if (!reponse.ok) throw new Error("Erreur de chargement");

        const donnees = await reponse.json();

        transactions = Array.isArray(donnees)
            ? donnees
            : (donnees.transactions || []);

        afficherTransactions();
        actualiserBudget();

    } catch (erreur) {
        console.error("Erreur :", erreur);
    }
}

// Enregistrer les transactions dans le JSON
async function sauvegarderTransactions() {
    try {
        const reponse = await fetch(API_URL, {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify(transactions)
        });

        if (!reponse.ok) {
            throw new Error("Échec de sauvegarde");
        }

        actualiserBudget();

    } catch (erreur) {
        console.error("Erreur de sauvegarde :", erreur);
        alert("Impossible de sauvegarder les données.");
    }
}

// Ajouter une transaction
async function ajouterTransaction(description, montant, type, date) {

    const nouvelleTransaction = {
        id: Date.now(),
        description: description,
        montant: Number(montant),
        type: type,
        date: date
    };

    transactions.push(nouvelleTransaction);

    await sauvegarderTransactions();
    afficherTransactions();
}

// Afficher les transactions
function afficherTransactions() {

    const liste = document.getElementById("liste-transactions");

    if (!liste) return;

    liste.innerHTML = "";

    transactions.forEach(transaction => {

        const ligne = document.createElement("div");
        ligne.className = "transaction-item";

        const couleur = transaction.type === "revenu"
            ? "green"
            : "red";

        ligne.innerHTML = `
            <div>
                <strong>${echapperHTML(transaction.description)}</strong>
                <small>${echapperHTML(transaction.date)}</small>
            </div>

            <div>
                <span style="color:${couleur}">
                    ${transaction.type === "revenu" ? "+" : "-"}
                    ${Number(transaction.montant).toLocaleString("fr-FR")}
                    FCFA
                </span>

                <button onclick="modifierTransaction(${transaction.id})">
                    Modifier
                </button>

                <button onclick="supprimerTransaction(${transaction.id})">
                    Supprimer
                </button>
            </div>
        `;

        liste.appendChild(ligne);
    });
}

// Protection de l'affichage HTML
function echapperHTML(texte) {
    return String(texte).replace(/[&<>"']/g, caractere => ({
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#039;"
    })[caractere]);
}

// Modifier une transaction
async function modifierTransaction(id) {

    const transaction = transactions.find(t => t.id === id);

    if (!transaction) return;

    const description = prompt(
        "Nouvelle description :",
        transaction.description
    );

    if (description === null || !description.trim()) return;

    const montant = prompt(
        "Nouveau montant :",
        transaction.montant
    );

    if (montant === null) return;

    const nouveauMontant = Number(montant);

    if (!Number.isFinite(nouveauMontant) || nouveauMontant <= 0) {
        alert("Montant invalide.");
        return;
    }

    transaction.description = description.trim();
    transaction.montant = nouveauMontant;

    await sauvegarderTransactions();
    afficherTransactions();
}

// Supprimer une transaction
async function supprimerTransaction(id) {

    if (!confirm("Voulez-vous supprimer cette transaction ?")) {
        return;
    }

    transactions = transactions.filter(t => t.id !== id);

    await sauvegarderTransactions();
    afficherTransactions();
}

// Calculer le budget
function actualiserBudget() {

    const revenus = transactions
        .filter(t => t.type === "revenu")
        .reduce((total, t) => total + Number(t.montant), 0);

    const depenses = transactions
        .filter(t => t.type === "depense")
        .reduce((total, t) => total + Number(t.montant), 0);

    const solde = revenus - depenses;

    window.budgetData = {
        transactions,
        revenus,
        depenses,
        solde
    };

    window.dispatchEvent(new Event("budget:updated"));
}

// Gestion du formulaire
document.addEventListener("DOMContentLoaded", () => {

    const formulaire = document.getElementById("transaction-form");

    if (formulaire) {

        formulaire.addEventListener("submit", async (event) => {

            event.preventDefault();

            const description =
                document.getElementById("description").value.trim();

            const montant =
                Number(document.getElementById("montant").value);

            const type =
                document.getElementById("type").value;

            const date =
                document.getElementById("date").value;

            if (!description || !Number.isFinite(montant) ||
                montant <= 0 || !date ||
                !["revenu", "depense"].includes(type)) {

                alert("Veuillez remplir correctement tous les champs.");
                return;
            }

            await ajouterTransaction(
                description,
                montant,
                type,
                date
            );

            formulaire.reset();

            alert("Transaction enregistrée !");
        });
    }

    chargerTransactions();
});