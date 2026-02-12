/**
 * 1. UTILITAIRES
 */
function formaterDateFr(dateSql) {
    if (!dateSql || dateSql === "0000-00-00") return "";
    const parts = dateSql.split('-');
    if (parts.length !== 3) return dateSql;
    return `${parts[2]}/${parts[1]}/${parts[0]}`;
}

const fields = [
    "Fournisseur", "type", "numero", "Intitule", "Nomenclature",
    "dt_deb", "dt_recond","dt_fin", "duree", "statut", "Avenant",
    "procedure", "seuil", "reconduction", "info_recond","nb_rec",
    "revisable", "formule", "num_tier", "siret", "contacts", "referent", "commentaire","fichier"
];

/**
 * 2. INITIALISATION ET GESTION DES ÉVÉNEMENTS
 */
document.addEventListener("DOMContentLoaded", function () {
    
    // Éléments du DOM
    const modal = document.getElementById("modal");
    const btnOpen = document.getElementById("btn-open-modal");
    const btnClose = document.getElementById("btn-fermer");
    const btnValiderAjout = document.getElementById("btn-ajouter");
    const btnDelete = document.getElementById("btn-delete");
    const btnEdit = document.getElementById("btn-edit");
    const btnSave = document.getElementById("btn-save");
    const btnCancel = document.getElementById("btn-cancel");
    const btnToggle = document.getElementById("toggle-alertes");
    const panneauAlertes = document.getElementById("alertes-content");
    const btnSuivi = document.getElementById("btn-suivi-financier");
     const lienHisto = document.getElementById("lien-historique");

    // Modal Ajout
    if (btnOpen) btnOpen.onclick = () => modal.style.display = "block";
    if (btnClose) btnClose.onclick = () => modal.style.display = "none";
    if (btnValiderAjout) btnValiderAjout.onclick = window.ajouterContrat;
    

    window.onclick = (e) => { if (e.target == modal) modal.style.display = "none"; };

    // Toggle Alertes
    if (btnToggle && panneauAlertes) {
        btnToggle.onclick = function() {
            const displayActuel = window.getComputedStyle(panneauAlertes).display;
            if (displayActuel === "none") {
                panneauAlertes.style.setProperty("display", "block", "important");
                this.textContent = "−";
            } else {
                panneauAlertes.style.setProperty("display", "none", "important");
                this.textContent = "+";
            }
        };
    }

    // Bouton Supprimer
    if (btnDelete) {
        btnDelete.onclick = function() {
            const id = document.getElementById("contrat").dataset.id;
            if (!id) return alert("Aucun contrat sélectionné.");
            if (confirm("Voulez-vous vraiment supprimer ce contrat ?")) {
                const fd = new FormData();
                fd.append("action", "supprimerContrat");
                fd.append("id", id);
                fetch("../Controller/MarcheController.php", { method: "POST", body: fd })
                .then(r => r.json()).then(res => {
                    if (res.IsErreur) alert(res.message);
                    else { alert("Supprimé !"); location.reload(); }
                });
            }
        };
    }

    // Bouton Annuler Edition
    if (btnCancel) {
        btnCancel.onclick = function() {
            fields.forEach(id => {
                const span = document.getElementById(id);
                const input = document.getElementById("edit-" + id);
                if (span && input) {
                    span.style.display = "inline-block";
                    input.style.display = "none";
                }
            });
            btnEdit.style.display = "inline-block";
            btnSave.style.display = "none";
            btnCancel.style.display = "none";
        };
    }

    // Bouton Suivi Financier
    if (btnSuivi) {
        btnSuivi.onclick = function() {
            const id = document.getElementById("contrat").dataset.id;
            if (!id) return alert("Sélectionnez un contrat.");
            const form = document.createElement('form');
            form.method = 'POST'; form.action = 'suivi-financier.php';
            form.target = '_blank';
            const hidden = document.createElement('input');
            hidden.type = 'hidden'; hidden.name = 'id'; hidden.value = id;
            form.appendChild(hidden); document.body.appendChild(form);
            form.submit();
        };
    }
    // Lien historique 
    if (lienHisto) {
        lienHisto.onclick = function(e) {
            const id = document.getElementById("contrat").dataset.id;
            if (!id) return alert("Sélectionnez un contrat.");
            const form = document.createElement('form');
            form.method = 'POST'; 
            form.action = 'suivi-financier.php'; 
            form.target = '_blank';
            const hidden = document.createElement('input');
            hidden.type = 'hidden'; 
            hidden.name = 'id'; 
            hidden.value = id;

            form.appendChild(hidden); 
            document.body.appendChild(form);
            form.submit();
            document.body.removeChild(form);
        };
    }

    // Chargement initial des alertes
    if (typeof window.chargerAlertes === "function") window.chargerAlertes();
});

/**
 * 3. FONCTIONS GLOBALES (RECHERCHE ET AFFICHAGE)
 */

document.querySelector(".btn-rechercher").onclick = function() {
    let input = document.getElementById("query");
    let term = input.value.trim();
    if (term !== "") chercherContratExact(term);
};

window.rechercheContrat = function(term) {
    if (term.length < 2) {
        document.getElementById("suggestions").innerHTML = "";
        return;
    }
    const type = document.getElementById("filtre-type").value;
    const fd = new FormData();
    fd.append("action", "get_frappe_predictive_sur_contrat");
    fd.append("term", term);
    fd.append("type", type);

    fetch("../Controller/MarcheController.php", { method: "POST", body: fd })
    .then(r => r.json()).then(data => {
        let html = "";
        if (!data.IsErreur) {
            data.suggestions.forEach(s => {
                html += `<div class="suggestion-item" onclick="chargerContrat(${s.id})">
                            <strong>${s.numero}</strong> — ${s.Fournisseur}
                            <br><small>${s.type} — ${s.Intitule}</small>
                        </div>`;
            });
        }
        document.getElementById("suggestions").innerHTML = html;
    });
};

window.chargerContrat = function(id) {
    const fd = new FormData();
    fd.append("action", "get_contrat_par_id");
    fd.append("id", id);
    fetch("../Controller/MarcheController.php", { method: "POST", body: fd })
    .then(r => r.json()).then(data => {
        if (data.contrat) {
            document.getElementById("contrat").dataset.id = data.contrat.id;
            remplirChampsAuto(data.contrat);
            remplirHistoriqueEngagement(id);
            gererVisibiliteActions(true);
            document.getElementById("suggestions").innerHTML = "";
        }
    });
};

function chercherContratExact(term) {
    const type = document.getElementById("filtre-type").value;
    const fd = new FormData();
    fd.append("action", "get_contrat_par_numero");
    fd.append("numero", term);
    fd.append("type", type);
    fetch("../Controller/MarcheController.php", { method: "POST", body: fd })
    .then(r => r.json()).then(data => {
        if (data.contrat) chargerContrat(data.contrat.id);
        else alert("Aucun document trouvé");
    });
}

/**
 * 4. AJOUT ET EDITION
 */

window.ajouterContrat = function() {
    const inputs = document.querySelectorAll("[id^='add-']");
    const fd = new FormData();
    fd.append("action", "ajouterContrat");
    inputs.forEach(i => fd.append(i.id.replace("add-", ""), i.value || ""));

    fetch("../Controller/MarcheController.php", { method: "POST", body: fd })
    .then(r => r.json()).then(res => {
        if (res.IsErreur) alert(res.message);
        else { alert("Ajouté !"); location.reload(); }
    });
};

const btnEdit = document.getElementById("btn-edit");
if (btnEdit) {
    btnEdit.addEventListener("click", () => {
        fields.forEach(id => {
            const span = document.getElementById(id);
            const input = document.getElementById("edit-" + id);
            if (span && input) {
                let val = span.textContent.trim();
                if ((id === "dt_deb" || id === "dt_recond") && val.includes('/')) {
                    const p = val.split('/');
                    val = `${p[2]}-${p[1]}-${p[0]}`;
                }
                input.value = val;
                span.style.display = "none";
                input.style.display = "inline-block";
            }
        });
        btnEdit.style.display = "none";
        document.getElementById("btn-save").style.display = "inline-block";
        document.getElementById("btn-cancel").style.display = "inline-block";
    });
}

document.getElementById("btn-save").onclick = function() {
    const id = document.getElementById("contrat").dataset.id;
    const fd = new FormData();
    fd.append("action", "modifierContrat");
    fd.append("id", id);
    fields.forEach(id => {
        const input = document.getElementById("edit-" + id);
        if (input) fd.append(id, input.value || "");
    });
    fetch("../Controller/MarcheController.php", { method: "POST", body: fd })
    .then(r => r.json()).then(res => {
        if (res.IsErreur) alert(res.message);
        else { alert("Modifié !"); window.chargerContrat(id); 

            // On repasse l'affichage en mode "lecture"
            fields.forEach(idField => {
                const span = document.getElementById(idField);
                const input = document.getElementById("edit-" + idField);
                if (span && input) {
                    span.style.display = "inline-block";
                    input.style.display = "none";
                }
            });

            document.getElementById("btn-edit").style.display = "inline-block";
            document.getElementById("btn-save").style.display = "none";
            document.getElementById("btn-cancel").style.display = "none";
        }
    })
    .catch(err => {
        // En cas d'erreur (comme ton warning SQL), on reste aussi sur la page
        console.error("Erreur de sauvegarde :", err);
    });
}
   



/**
 * 5. ALERTES 
 */
window.chargerAlertes = function () {
    const tbodyFin = document.getElementById("alertes_fin_contrat");
    const tbodyRecond = document.getElementById("alertes_fin_reconduction");
    const tbodyRenouv = document.getElementById("alertes_a_renouveler");
    
    if (!tbodyFin || !tbodyRecond || !tbodyRenouv) return;

    const formData = new FormData();
    formData.append("action", "get_fin_contrat");

    fetch("../Controller/MarcheController.php", { method: "POST", body: formData })
    .then(r => r.json())
    .then(data => {
        tbodyFin.innerHTML = "";
        tbodyRecond.innerHTML = "";
        tbodyRenouv.innerHTML = "";

        if (data.IsErreur) return console.error(data.message);

        // On traite les données
        const contrats = [...(data.fin_contrat || []), ...(data.fin_reconduction || []), ...(data.a_renouveler || [])];

       contrats.forEach(c => {
    // --- PRÉPARATION DES DONNÉES ---
    let dateTerminus = new Date(c.dt_deb);
    let nbRecondMax = parseInt(c.ma_nbrec) || 0;
    dateTerminus.setFullYear(dateTerminus.getFullYear() + (1 + nbRecondMax));
    let dateRecondActuelle = new Date(c.dt_recond);

    // --- 1. BLOC : FIN DE CONTRAT ---
    // S'affiche si : Terminus atteint OU Renouvellement dit 'Non' OU Reconduction refusée au bloc 2
    if (dateRecondActuelle >= dateTerminus || c.a_renouv === 'Non' || c.a_recond === 'Non') {
        if (c.statut_doss !== 'traite') {
            tbodyFin.innerHTML += `
                <tr>
                    <td>${formaterDateFr(c.dt_recond)}</td>
                    <td>${c.type || ''}</td>
                    <td><strong>${c.numero}</strong></td>
                    <td>${c.Fournisseur}</td>
                    <td>
                        <select onchange="validerDecision(${c.id}, this.value, 'renouv')">
                            <option value="Non" ${c.a_renouv !== 'Oui' ? 'selected' : ''}>NON</option>
                            <option value="Oui" ${c.a_renouv === 'Oui' ? 'selected' : ''}>OUI</option>
                        </select>
                    </td>
                </tr>`;
        }
    }

    // --- 2. BLOC : FIN DE PÉRIODE DE RECONDUCTION ---
    // S'affiche si : Pas encore au terminus ET n'a pas encore été refusé
    else if (dateRecondActuelle < dateTerminus && c.a_recond !== 'Non') {
        if (c.statut_doss !== 'traite') {
            tbodyRecond.innerHTML += `
                <tr>
                    <td>${formaterDateFr(c.dt_recond)}</td>
                    <td>${c.type || ''}</td>
                    <td><strong>${c.numero}</strong></td>
                    <td>${c.Fournisseur}</td>
                    <td>
                        <select onchange="validerDecision(${c.id}, this.value, 'recond')">
                            
                            <option value="Oui" ${c.a_recond === 'Oui' ? 'selected' : ''}>OUI </option>
                            <option value="Non" ${c.a_recond === 'Non' ? 'selected' : ''}>NON </option>
                        </select>
                    </td>
                </tr>`;
        }
    }

    // --- 3. BLOC : À RENOUVELER (SUIVI) ---
    // S'affiche UNIQUEMENT si le Bloc 1 a été validé sur OUI
    if (c.a_renouv === 'Oui' && c.statut_doss !== 'traite') {
        tbodyRenouv.innerHTML += `
            <tr>
                <td>${formaterDateFr(c.dt_recond)}</td>
                <td>${c.type || ''}</td>
                <td><strong>${c.numero}</strong></td>
                <td>${c.Fournisseur}</td>
                <td>
                    <select onchange="modifierEtatAlerte(${c.id}, this.value, 'suivi')">
                        <option value="non traite" ${c.statut_doss !== 'traite' ? 'selected' : ''}>Non traité</option>
                        <option value="traite">Traité</option>
                    </select>
                </td>
            </tr>`;
    }
    document.addEventListener("click", function(e) {
    const suggestions = document.getElementById("suggestions");
    if (e.target.id !== "query" && suggestions) {
        suggestions.innerHTML = "";
    }
});
});
    })
    .catch(err => console.error("Erreur fetch alertes:", err));
    
};
/**
 * 6. ACTIONS SUR ALERTES 
 */

// A. Gestion des boutons OUI / NON
window.validerDecision = function(id, decision, type) {
    const fd = new FormData();
    // On s'assure que l'action est bien celle attendue par le switch du Controller
    fd.append('action', 'enregistrerDecisionAlerte'); 
    fd.append('id', id);
    fd.append('decision', decision);
    fd.append('type_decision', type);

    fetch("../Controller/MarcheController.php", { method: "POST", body: fd })
    .then(r => r.json())
    .then(res => {
        if (res.IsErreur) alert(res.message);
        else window.chargerAlertes(); // Recharge le tableau
    })
    .catch(err => console.error("Erreur validation décision:", err));
};

// B. Gestion des menus déroulants (Statut)
window.modifierEtatAlerte = function(id, valeur, typeSuivi) {
    const fd = new FormData();
    fd.append('action', 'modifierSuiviManuel'); // Doit matcher le case PHP
    fd.append('id', id);
    fd.append('valeur', valeur);
    fd.append('type_suivi', typeSuivi);

    fetch("../Controller/MarcheController.php", { method: "POST", body: fd })
    .then(r => {
        if (!r.ok) throw new Error('Erreur réseau');
        return r.json();
    })
    .then(res => {
        if (res.IsErreur) alert(res.message);
        else window.chargerAlertes(); 
    })
    .catch(err => console.error("Erreur modification statut:", err));
};
/**
 * 7. UTILITAIRES INTERFACE
 */

function remplirChampsAuto(c) {
    const titre = document.getElementById("FournisseurTitre");
   if (titre) {
        const nom = c.Fournisseur || "Fournisseur inconnu";
        const num = c.numero; 

        titre.textContent = num ? `${num} - ${nom}` : nom;

        titre.style.cursor = "default";
        titre.style.textDecoration = "none";
        titre.onclick = null;
    }

    const conteneurContrat = document.getElementById("contrat");
    if (conteneurContrat) {
        conteneurContrat.dataset.id = c.id; 
    }
    const btnSuivi = document.getElementById("btn-suivi-financier");
    const lienHisto = document.getElementById("lien-historique");

    if (btnSuivi) btnSuivi.style.display = "inline-block";
    if (lienHisto) lienHisto.style.display = "inline-block";

    fields.forEach(champ => {
        const el = document.getElementById(champ);
        const input = document.getElementById("edit-" + champ);
        if (el) el.textContent = (champ === "dt_deb" || champ === "dt_recond") ? formaterDateFr(c[champ]) : (c[champ] ?? "");
        if (input) input.value = c[champ] ?? "";
    });
}

function gererVisibiliteActions(sel) {
    const d = sel ? "inline-block" : "none";
    ["btn-edit", "btn-delete", "btn-suivi-financier"].forEach(id => {
        if(document.getElementById(id)) document.getElementById(id).style.display = d;
    });
}

function remplirHistoriqueEngagement(id) {
    const tbody = document.getElementById("corps-historique-engagement");
    if (!tbody) return;

    const fd = new FormData();
    fd.append("action", "get_suivi_financier");
    fd.append("id", id);

    fetch("../Controller/MarcheController.php", { method: "POST", body: fd })
        .then(response => response.json())
        .then(data => {
            tbody.innerHTML = ""; 

            if (!data || data.length === 0) {
                tbody.innerHTML = '<tr><td colspan="2" style="text-align:center;">Aucun engagement</td></tr>';
                return;
            }

            // 1. On récupère l'année la plus récente (grâce au ORDER BY DESC du PHP)
            const derniereAnnee = data[0].periode;

            // 2. On filtre pour ne garder que cette année-là
            const engagementsRecents = data.filter(l => l.periode === derniereAnnee);

            // 3. On affiche uniquement ces numéros d'engagement
            engagementsRecents.forEach(ligne => {
                const tr = document.createElement("tr");
                tr.innerHTML = `
                    <td><strong>${ligne.periode}</strong></td>
                    <td>${ligne.num_engagement}</td>
                `;
                tbody.appendChild(tr);
            });
        })
        .catch(error => console.error("Erreur historique:", error));
}