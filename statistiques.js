function formaterMontant(montant) {
    return Number(montant).toLocaleString("fr-FR") + " FCFA";
}

// Actualiser les statistiques
function afficherStatistiques() {

    const donnees = window.budgetData;

    if (!donnees) return;

    const revenus = donnees.revenus;
    const depenses = donnees.depenses;
    const solde = donnees.solde;
    const nombre = donnees.transactions.length;

    // Afficher les revenus
    const elementRevenus = document.getElementById("total-revenus");

    if (elementRevenus) {
        elementRevenus.textContent = formaterMontant(revenus);
    }

    // Afficher les dépenses
    const elementDepenses = document.getElementById("total-depenses");

    if (elementDepenses) {
        elementDepenses.textContent = formaterMontant(depenses);
    }

    // Afficher le solde
    const elementSolde = document.getElementById("solde-total");

    if (elementSolde) {
        elementSolde.textContent = formaterMontant(solde);
    }

    // Afficher le nombre de transactions
    const elementNombre = document.getElementById("nombre-transactions");

    if (elementNombre) {
        elementNombre.textContent = nombre;
    }

    // Afficher le résultat du budget
    const elementEtat = document.getElementById("etat-budget");

    if (elementEtat) {

        if (solde > 0) {
            elementEtat.textContent = "Budget positif";
        } else if (solde < 0) {
            elementEtat.textContent = "Dépenses supérieures aux revenus";
        } else {
            elementEtat.textContent = "Budget équilibré";
        }
    }
}

// Actualisation automatique
window.addEventListener("budget:updated", afficherStatistiques);

// Initialisation
document.addEventListener("DOMContentLoaded", afficherStatistiques);