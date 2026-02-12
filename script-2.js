document.addEventListener("DOMContentLoaded", () => {
    console.log("Script chargé avec succès !");

    // 1. Récupération de l'ID du contrat
    const id = (typeof ID_CONTRAT !== 'undefined') ? ID_CONTRAT : null;
    console.log("ID Contrat détecté :", id);

    /* ---------------------------------------------------------
       1. CHARGEMENT DES DONNÉES (HEADER + TABLEAU)
    --------------------------------------------------------- */
    if (id && id !== 0) {
        // En-tête
        const formDataContrat = new FormData();
        formDataContrat.append("action", "get_contrat_par_id");
        formDataContrat.append("id", id);

        fetch("../Controller/MarcheController.php", { method: "POST", body: formDataContrat })
            .then(r => r.json())
            .then(data => {
                if (!data.IsErreur && data.contrat) {
                    document.getElementById("Fournisseur").textContent = data.contrat.Fournisseur;
                    document.getElementById("renouvellement").textContent = data.contrat.dt_recond;
                    document.title = "Suivi — " + data.contrat.Fournisseur;
                }
            }).catch(err => console.error("Erreur Header:", err));

        // Tableau
        const tbody = document.querySelector(".table-suivi-financier tbody");
        if (tbody) {
            const formDataFinance = new FormData();
            formDataFinance.append("action", "get_suivi_financier");
            formDataFinance.append("id", id);

            fetch("../Controller/MarcheController.php", { method: "POST", body: formDataFinance })
                .then(r => r.json())
                .then(data => {
                    tbody.innerHTML = ""; 
                    if (!data || data.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="6" style="text-align:center;">Aucune facture trouvée.</td></tr>';
                        return;
                    }
                    data.forEach(ligne => {
                        const mtBrut = parseFloat(ligne.montant_ttc).toFixed(2);
                        tbody.innerHTML += `
                            <tr>
                                <td style="text-align:center;">${ligne.periode}</td>
                                <td>${ligne.num_engagement}</td>
                                <td>${ligne.num_facture}</td>
                                <td style="text-align:right; font-weight:bold;">${mtBrut}</td>
                                <td>${ligne.commentaires || ''}</td>
                                <td style="text-align:center;"><i class="bi bi-dash"></i></td>
                            </tr>`;
                    });
                }).catch(err => console.error("Erreur Tableau:", err));
        }
    }

    /* ---------------------------------------------------------
       2. GESTION DE LA MODALE (POP-UP)
    --------------------------------------------------------- */
    const modal = document.getElementById("modal-ajout");
    const btnOpen = document.getElementById("btn-open-modal");
    const closeElements = document.querySelectorAll(".close-modal");

    if (btnOpen && modal) {
        // OUVERTURE
        btnOpen.addEventListener("click", (e) => {
            e.preventDefault();
            console.log("Ouverture de la modale...");
            modal.style.display = "flex"; // "flex" pour que le centrage CSS fonctionne
        });

        // FERMETURE (Croix et bouton Annuler)
        closeElements.forEach(el => {
            el.addEventListener("click", () => {
                modal.style.display = "none";
            });
        });

        // FERMETURE AU CLIC SUR LE FOND
        window.addEventListener("click", (event) => {
            if (event.target === modal) {
                modal.style.display = "none";
            }
        });
    } else {
        console.error("Éléments manquants : Bouton =", btnOpen, "Modale =", modal);
    }

    /* ---------------------------------------------------------
       3. ENVOI DU FORMULAIRE
    --------------------------------------------------------- */
    const formAjout = document.getElementById("form-ajout-facture");
    if (formAjout) {
        formAjout.addEventListener("submit", function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            formData.append("action", "ajouter_facture_manuelle");
            formData.append("id_contrat", id);

            fetch("../Controller/MarcheController.php", { method: "POST", body: formData })
                .then(r => r.json())
                .then(data => {
                    if(data.success) {
                        alert("Ligne ajoutée !");
                        location.reload(); 
                    } else {
                        alert("Erreur : " + (data.message || "Erreur inconnue"));
                    }
                }).catch(err => console.error("Erreur envoi:", err));
        });
    }
});