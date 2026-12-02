

document.addEventListener("DOMContentLoaded", () => {

    
    const liens = document.querySelectorAll(".nav-link");
    const sections = document.querySelectorAll(".page-section");

    liens.forEach(lien => {
        lien.addEventListener("click", (event) => {
            event.preventDefault();

            const cible = lien.dataset.page;

            liens.forEach(item => item.classList.remove("active"));
            lien.classList.add("active");

            sections.forEach(section => {
                section.classList.remove("active");

                if (section.id === cible) {
                    section.classList.add("active");
                }
            });
        });
    });

    
    const dateElement = document.getElementById("date-jour");

    if (dateElement) {
        dateElement.textContent =
            new Date().toLocaleDateString("fr-FR", {
                weekday: "long",
                day: "numeric",
                month: "long",
                year: "numeric"
            });
    }

    
    window.afficherSolde = function(solde) {
        const element = document.getElementById("solde-total");

        if (element) {
            element.textContent =
                Number(solde).toLocaleString("fr-FR") + " FCFA";
        }
    };

});