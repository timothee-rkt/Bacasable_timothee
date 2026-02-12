<!DOCTYPE html>
<html lang="fr"> 
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Historique de Contrats - Conventions - Marchés</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="../Css/style.css">
</head>

<body>
  <!-- BARRE DU HAUT -->
  <div class="tete">

    <!-- BOUTON AJOUTER -->
    <button type="button" class="btn-ajouter"  id="btn-open-modal">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3" stroke-linecap="round">
        <line x1="12" y1="5" x2="12" y2="19"></line>
        <line x1="5" y1="12" x2="19" y2="12"></line>
      </svg>
      Ajouter
    </button>
    
    <!-- BARRE DE RECHERCHE -->
    <form class="search-container" id="form-recherche" onsubmit="return false;">
    <label for="query" class="label-recherche">Recherche :</label>
      <input 
        type="text" 
        id="query"
        name="query" 
        placeholder="R20-005:RESAH/ORANGE:Outil de gestion parc mobile"
        autofocus
        autocomplete="off"
        onkeyup="window.rechercheContrat(this.value)">
      <div id="suggestions" class="suggestions-list"></div>
      <button type="button" class="btn-rechercher" onclick="chercherContratExact(document.getElementById('query').value)">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3" stroke-linecap="round">
          <circle cx="11" cy="11" r="7"></circle>
          <line x1="16" y1="16" x2="22" y2="22"></line>
        </svg>
        Rechercher
      </button>

      <label for="type" class="label-filtre">Filtrer par type :</label>
      <select id="filtre-type">
        <option value="">-- Tous --</option>
        <option value="contrat">Contrat</option>
        <option value="convention">Convention</option>
        <option value="hors-marche">Hors Marché</option>
        <option value="marche">Marché</option>
      </select>
    </form>
  </div>
 <!-- BLOC ALERTE -->
  <section class="bloc-alerte">
  <h3 class="alert-title">
    <svg class="icon-alerte" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#d9534f" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
      <path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
      <line x1="12" y1="9" x2="12" y2="13"></line>
      <circle cx="12" cy="17" r="1"></circle>
    </svg>
    Alerte :
    <button id="toggle-alertes" class="btn-toggle-alertes">+</button>
  </h3>

  <div id="alertes-content" style="display:none;">
    
    <div class="bloc-interne">
      <h4 class="sous-titre-alerte">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-calendar-x" viewBox="0 0 16 16">
          <path d="M4 .5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5V1h4V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v1H1V3a2 2 0 0 1 2-2h1V.5z"/>
          <path d="M1 14V5h14v9a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2zm8.146-5.854a.5.5 0 0 0-.708-.708L8 8.293 6.854 7.146a.5.5 0 1 0-.708.708L7.293 9-1.147 1.146a.5.5 0 0 0 .708.708L8 9.707l1.146 1.147a.5.5 0 0 0 .708-.708L8.707 9l1.147-1.146z"/>
        </svg>
        Fin de Contrat/Convention/Marché :
      </h4>
      <table class="table-alerte" cellspacing="0" cellpadding="6">
        <thead>
          <tr>
            <th>Date de Fin</th>
            <th>Type</th>
            <th>N°</th>
            <th>Titulaire</th>
            <th>À Renouveler ?</th>
          </tr>
        </thead>
        <tbody id="alertes_fin_contrat"></tbody>
      </table>
    </div>

    <div class="bloc-interne">
      <h4 class="sous-titre-alerte">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-clock-history" viewBox="0 0 16 16">
          <path d="M8.515 1.019A7 7 0 1 0 15 8h-1a6 6 0 1 1-6-6V1l2 2-2 2V3a5 5 0 1 0 5 5h1a6 6 0 1 1-6-6z"/>
          <path d="M7.5 3a.5.5 0 0 1 1 0v5h3a.5.5 0 0 1 0 1H8a.5.5 0 0 1-.5-.5V3z"/>
        </svg>
        Fin de période de reconduction :
      </h4>
      <table class="table-alerte" cellspacing="0" cellpadding="6">
        <thead>
          <tr>
            <th>Date de Fin</th>
            <th>Type</th>
            <th>N°</th>
            <th>Titulaire</th>
            <th>À Reconduire ?</th>
          </tr>
        </thead>
        <tbody id="alertes_fin_reconduction"></tbody>
      </table>
    </div>

    <div class="bloc-interne">
      <h4 class="sous-titre-alerte">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-arrow-clockwise" viewBox="0 0 16 16">
          <path fill-rule="evenodd" d="M8 3a5 5 0 1 1-4.546 2.914.5.5 0 1 1 .908-.418A4 4 0 1 0 8 4v1.5a.5.5 0 0 1-1 0V3h1z"/>
          <path d="M8 1a.5.5 0 0 1 .5.5v3.793l1.146-1.147a.5.5 0 0 1 .708.708L8.5 6.707 6.646 4.854a.5.5 0 1 1 .708-.708L7.5 5.293V1.5A.5.5 0 0 1 8 1z"/>
        </svg>
        À renouveler :
      </h4>
      <table class="table-alerte" cellspacing="0" cellpadding="6">
        <thead>
          <tr>
            <th>Date de Fin</th>
             <th>Type</th>
            <th>N°</th>
            <th>Titulaire</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody id="alertes_a_renouveler"></tbody>
      </table>
    </div>
  </div>
</section>


 <!-- BOUTONS ACTIONS ALIGNÉS -->
<div class="actions-boutons">
  <h2 class="title">Synthèse du dossier contractuel: <a id="FournisseurTitre" class="lien-fournisseur"></a>
  </h2>
  <div class="actions-droite">
     <button id="btn-suivi-financier" class="btn-suivi-financier" style="display:none;">
    <i class="bi bi-graph-up"></i> Suivi financier
   </button>
   </button>
    <button type="button" id="btn-edit" class="btn-edit"style="display:none;">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M12 20h9"></path>
        <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4Z"></path>
      </svg>
      Modifier
    </button>

    <button type="button" id="btn-save" class="btn-save" style="display:none;">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M5 13l4 4L19 7"></path>
      </svg>
      Enregistrer
    </button>

    <button type="button" id="btn-cancel" class="btn-cancel" style="display:none;">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <line x1="18" y1="6" x2="6" y2="18"></line>
        <line x1="6" y1="6" x2="18" y2="18"></line>
      </svg>
      Annuler
    </button>

    <button type="button" id="btn-delete" class="btn-delete" data-id="<?= $contrat['id'] ?>"style="display:none;">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <line x1="18" y1="6" x2="6" y2="18"></line>
        <line x1="6" y1="6" x2="18" y2="18"></line>
      </svg>
      Supprimer
    </button>
  </div>
</div>

<div id="contrat" data-id="">
<!-- GRILLE 2 COLONNES -->
<div class="grille-2-colonnes">
  <!-- IDENTIFICATION GÉNÉRALE -->
  <section class="bloc-identification">
    <h3 class="section-title">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#438EB9" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <circle cx="12" cy="12" r="10"></circle>
        <line x1="12" y1="16" x2="12" y2="12"></line>
        <circle cx="12" cy="8" r="1"></circle>
      </svg>
      Identification Générale : 
    </h3>

    <div class="ligne-internes" id="identification-generale">

      <!-- BLOC GAUCHE -->
      <div class="bloc-interne">

       <div class="puce">
          <span class="label"><i class="bi bi-building"></i> Fournisseur :</span>
          <span id="Fournisseur" class="view-field"></span>
          <input type="text" id="edit-Fournisseur" class="edit-field input-form" style="display:none;">
          <br>
        </div>

        <div class="puce">
          <span class="label"><i class="bi bi-file-text"></i> Type :</span>
          <span id="type" class="view-field"></span>
          <select id="edit-type" class="edit-field input-form" style="display:none;">
            <option value="">Sélectionner…</option>
            <option value="contrat">Contrat</option> 
            <option value="convention">Convention</option>
            <option value="hors_marche">Hors Marché</option>
            <option value="marche">Marché</option> 
          </select>
          <br>
        </div>

        <div class="puce">
          <span class="label"><i class="bi bi-hash"></i> N°:</span>
          <span id="numero" class="view-field"></span>
          <input type="text" id="edit-numero" class="edit-field input-form" style="display:none;">
          <br>
        </div>

        <div class="puce">
          <span class="label"><i class="bi bi-card-text"></i> Intitulé :</span>
          <span id="Intitule" class="view-field"></span>
          <input type="text" id="edit-Intitule" class="edit-field input-form" style="display:none;">
        </div>

        <div class="puce">
          <span class="label"><i class="bi bi-list-ul"></i> Nomenclature :</span>
          <span id="Nomenclature" class="view-field"></span>
          <input type="text" id="edit-Nomenclature" class="edit-field input-form" style="display:none;">
          <br>
        </div>
      </div>

      <!-- BLOC DROIT -->
      <div class="bloc-interne">
        <div class="puce">
          <span class="label"><i class="bi bi-calendar-plus"></i> Date de Début :</span>
          <span id="dt_deb" class="view-field"></span>
          <input type="date" id="edit-dt_deb" class="edit-field input-form" style="display:none;">
          <br>
        </div>

        <div class="puce">
          <span class="label"><i class="bi bi-calendar-x"></i> Date de Fin :</span>
          <span id="dt_recond" class="view-field"></span>
          <input type="date" id="edit-dt_recond" class="edit-field input-form" style="display:none;">
          <br>
        </div>
        <div class="puce">
          <span class="label"><i class="bi bi-clock-history"></i> Durée :</span>
          <span id="duree" class="view-field"></span>
          <input type="text" id="edit-duree" class="edit-field input-form" style="display:none;">
          <br>
        </div>
        <div class="puce">
          <span class="label"><i class="bi bi-flag"></i> Statut :</span>
          <span id="statut" class="view-field"></span>
          <select id="edit-statut" class="edit-field input-form" style="display:none;">
            <option value="">Sélectionner…</option>
            <option value="En cours">En cours</option>
            <option value="Actif">Actif</option>
            <option value="Terminé">Terminé</option>
            <option value="Résilié">Résilié</option> 
          </select>
          <div class="puce" id="bloc-etape">
          <select id="edit-etape-statut" class="edit-field input-form" style="display:none;">
          <span id="etape-statut" class="view-field"></span> 
           <option value="">Sélectionner…</option>
           <option value="DCE">DCE</option>
           <option value="mise_en_ligne_profil_acheteur">Mise en ligne profil acheteur</option>
           <option value="echanges_candidats">Échanges candidats</option>
           <option value="reception_offres">Réception offres</option>
           <option value="analyse">Analyse</option>
           <option value="negociation">Négociation</option>
           <option value="signature">Signature</option>
           <option value="notification">Notification</option>
           <option value="publication">Publication</option>
            </select>
          </div>
          <br>
        </div>
        <div class="puce">
          <span class="label"><i class="bi bi-node-plus"></i> Avenant :</span>
          <span id="Avenant" class="view-field"></span>
          <input type="text" id="edit-Avenant" class="edit-field input-form" style="display:none;">
          <br>
        </div>
        <div class="puce">
         <span class="label"><i class="bi bi-upload"></i> Fichier :</span>
         <span id="fichier" class="view-field"></span>
         <span id="remove-file" style="display:none; margin-left:8px; cursor:pointer; color:red;">✖</span>
         <input type="file" id="edit-fichier" class="edit-field input-form" style="display:none;">
         <br>
        </div>

      </div>
    </div>
  </section>
  <!-- COLONNE GAUCHE -->
  <section class="bloc-section">
    <h3 class="section-title">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#438EB9" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <rect x="3" y="4" width="18" height="14" rx="2"></rect>
        <line x1="3" y1="10" x2="21" y2="10"></line>
      </svg>
      Nature et Caractéristiques : 
    </h3>
    <div class="bloc-interne">
      <div class="puce">
        <span class="label"><i class="bi bi-diagram-3"></i> Procédure :</span>
        <span id="procedure" class="view-field"></span>
        <select id="edit-procedure" class="edit-field input-form" style="display:none;">
       <option value="">Sélectionner…</option>
       <option value="MAPA">MAPA</option> 
       <option value="Gré à Gré">Gré à Gré</option>
       </select>
        <br>
      </div>

      <div class="puce">
        <span class="label"><i class="bi bi-cash-stack"></i> Seuil (&lt; 60 000 €) :</span>
        <span id="seuil" class="view-field"></span>
        <input type="text" id="edit-seuil" class="edit-field input-form" style="display:none;">
        <br>
      </div>
    </div>
  </section>
  <!-- COLONNE DROITE -->
  <section class="bloc-section">
    <h3 class="section-title">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#438EB9" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <polyline points="1 4 1 10 7 10"></polyline>
        <polyline points="23 20 23 14 17 14"></polyline>
        <path d="M20.49 9A9 9 0 0 0 5.64 5.64L1 10"></path>
        <path d="M3.51 15A9 9 0 0 0 18.36 18.36L23 14"></path>
      </svg>
      Reconduction et Révision : 
    </h3>
    <div class="bloc-interne">
      <div class="puce">
        <span class="label"><i class="bi bi-arrow-repeat"></i>Reconduction :</span>
        <span id="reconduction" class="view-field"></span>
       <select id="edit-reconduction" class="edit-field input-form" style="display:none;">
        <option value="">Sélectionner…</option>
        <option value="Oui">Oui</option> 
        <option value="Non">Non</option> 
      </select>
        <br>
      </div>

      <div class="puce">
        <span class="label"><i class="bi bi-clock"></i>Durée Max de reconduction :</span>
        <span id="info_recond" class="view-field"></span>
        <input type="text" id="edit-info_recond" class="edit-field input-form" style="display:none;">
        <br>
      </div>
      <div class="puce">
        <span class="label"><i class="bi bi-hash"></i>Nombre de reconduction :</span>
        <span id="nb_rec" class="view-field"></span>
        <input type="number" id="edit-nb_rec" class="edit-field input-form" style="display:none;">
        <br>
      </div>
      <div class="puce">
        <span class="label"><i class="bi bi-arrow-up-right-circle"></i>Révisable :</span>
        <span id="revisable" class="view-field"></span>
        <select id="edit-revisable" class="edit-field input-form" style="display:none;">
          <option value="">Sélectionner…</option>
           <option value="oui">oui</option>
           <option value="non">non</option>
        </select>
        <br>
      </div>
      
      <div class="puce">
        <span class="label"><i class="bi bi-calculator"></i>Formule :</span>
        <span id="formule" class="view-field"></span>
        <input type="text" id="edit-formule" class="edit-field input-form" style="display:none;">
        <br>
      </div>
    </div>
  </section>
  <!-- COLONNE GAUCHE -->
  <section class="bloc-section">
    <h3 class="section-title">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#438EB9" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <circle cx="12" cy="7" r="4"></circle>
        <path d="M5.5 21a6.5 6.5 0 0 1 13 0"></path>
      </svg>
      Titulaire : 
    </h3>
    <div class="bloc-interne">
      <div class="puce">
        <span class="label"><i class="bi bi-hash"></i>N°Tiers :</span>
        <span id="num_tier" class="view-field"></span>
        <input type="text" id="edit-num_tier" class="edit-field input-form" style="display:none;">
        <br>
      </div>
      <div class="puce">
        <span class="label"><i class="bi bi-building"></i>SIRET :</span>
        <span id="siret" class="view-field"></span>
        <input type="text" id="edit-siret" class="edit-field input-form" style="display:none;">
        <br>
      </div>
      <div class="puce">
        <span class="label"><i class="bi bi-telephone"></i>Contact :</span>
        <span id="contacts" class="view-field"></span>
        <input type="text" id="edit-contacts" class="edit-field input-form" style="display:none;">
        <br>
      </div>
      <div class="puce">
        <span class="label"><i class="bi bi-person-lines-fill"></i>Référent :</span>
        <span id="referent" class="view-field"></span>
        <input type="text" id="edit-referent" class="edit-field input-form" style="display:none;">
        <br>
      </div> 
    </div>
  </section>
    <!-- COLONNE DROITE -->
  <section class="bloc-section-ciril">
    <div class="bloc-header-engagement">
  <h3 class="section-title-ciril"><i class="bi bi-patch-check" style="font-size: 10px;color: #006400;"></i>
    Dernier Engagement : <a href="#" id="lien-historique" class="lien-secondaire" style="display:none;">
        <i class="bi bi-graph-up-arrow"></i> Historique
    </a>
  </h3>
  </div>
  <div class="bloc-interne">
    <table class="tableau-engagement"> 
      <thead> 
        <tr> 
          <th><i class="bi bi-calendar"></i>&nbsp;Année</th>
          <th><i class="bi bi-journal-check"></i>&nbsp;Numéro d'Engagement</th> 
        </tr> 
      </thead> 
      <tbody id="corps-historique-engagement">
          </tbody> 
    </table>
  </div>
</section>
 </div>  
 </div>
</div>   
  <!-- MODAL -->
  <div id="modal" class="modal">

    <div class="modal-content">

      <h3 class="modal-title">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3" stroke-linecap="round">
          <line x1="12" y1="5" x2="12" y2="19"></line>
          <line x1="5" y1="12" x2="19" y2="12"></line>
        </svg>
        Formulaire d'ajout : 
      </h3>
      <!-- IDENTIFICATION GÉNÉRALE -->
      <h3 class="section-title">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#438EB9" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="12" cy="12" r="10"></circle>
          <line x1="12" y1="16" x2="12" y2="12"></line>
          <circle cx="12" cy="8" r="1"></circle>
        </svg>
        Identification Générale :
      </h3>
      <div class="bloc-section">
        <div class="bloc-interne">
       <div class="puce">
       <span class="label">
        <i class="bi bi-building"></i> Fournisseur :<span style="color:red">*</span> :
        </span>
        <input type="text" id="add-Fournisseur" class="input-form" required>
        <br>
      </div>

       <div class="puce">
        <span class="label">
        <i class="bi bi-file-text"></i> Type :<span style="color:red">*</span> :
         </span>
      <select id="add-type" required class="input-form">
        <option value="">Sélectionner…</option>
        <option value="contrat">Contrat</option>
        <option value="convention">Convention</option>
        <option value="hors_marche">Hors Marché</option>
        <option value="marche">Marché</option>
      </select>
       <br>
       </div>
      <div class="puce">
        <span class="label"><i class="bi bi-hash"></i> N°:</span>
        <input type="text" id="add-numero" class="input-form" ><br>
      </div>

      <div class="puce">
        <span class="label"><i class="bi bi-card-text"></i> Intitulé :</span>
        <input type="text" id="add-Intitule" class="input-form" ><br>
      </div>

      <div class="puce">
        <span class="label"><i class="bi bi-list-ul"></i> Nomenclature :</span>
         <input type="text" id="add-Nomenclature" class="input-form" ><br>
      </div>
        </div>        
        <div class="bloc-interne">
       <div class="puce">
        <span class="label"><i class="bi bi-calendar-plus"></i> Date de Début :</span>
         <input type="date" id="add-dt_deb" class="input-form" ><br>
        </div>
      <div class="puce">
        <span class="label"><i class="bi bi-calendar-x"></i> Date de Fin :</span>
        <input type="date" id="add-dt_recond" class="input-form" ><br>
      </div>
      <div class="puce">
        <span class="label"><i class="bi bi-clock-history"></i> Durée :</span>
        <input type="text" id="add-duree" class="input-form" ><br>
      </div>
      
    <div class="puce">
   <label class="label"><i class="bi bi-flag"></i> Statut :</label>
     <select id="add-statut" class="input-form" >
    <option value="">Sélectionner…</option>
    <option value="en_cours">En cours</option>
    <option value="actif">Actif</option>
    <option value="termine">Terminé</option>
    <option value="resilie">Résilié</option>
  </select>
    </div>
    <div class="puce">
        <span class="label"><i class="bi bi-node-plus"></i> Avenant :</span>
        <select id="add-Avenant" class="input-form" >
        <option value="">Sélectionner…</option>
        <option value="Oui">Oui</option>
        <option value="Non">Non</option>
      </select><br>
    </div>
       <div class="puce">
        <span class="label"><i class="bi bi-upload"></i> Fichier :</span>
        <span id="remove-fichier">✖</span>
        <input type="file" id="add-fichier" class="input-form">
         <br>
      </div>
   </div>
  </div>
    <!-- NATURE ET CARACTÉRISTIQUES -->
      <h3 class="section-title">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#438EB9" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <rect x="3" y="4" width="18" height="14" rx="2"></rect>
          <line x1="3" y1="10" x2="21" y2="10"></line>
        </svg>
        Nature et Caractéristiques : 
      </h3>
    <div class="bloc-section">
    <div class="bloc-interne">
    <div class="puce">
        <span class="label"><i class="bi bi-diagram-3"></i> Procédure :</span>
        <select id="add-procedure" class="input-form" >
        <option value="">Sélectionner…</option>
        <option value="MAPA">MAPA</option>
        <option value="Gré à Gré">Gré à Gré</option>
      </select>
    </div>
     <div class="puce">
         <div class="puce">
        <span class="label"><i class="bi bi-cash-stack"></i> Seuil (< 60 000 €) :</span>
        <input type="text" id="add-seuil" class="input-form" >
        </div>
        </div>
        </div>
        </div>
      <!-- RECONDUCTION ET RÉVISION -->
      <h3 class="section-title">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#438EB9" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <polyline points="1 4 1 10 7 10"></polyline>
          <polyline points="23 20 23 14 17 14"></polyline>
          <path d="M20.49 9A9 9 0 0 0 5.64 5.64L1 10"></path>
          <path d="M3.51 15A9 9 0 0 0 18.36 18.36L23 14"></path>
        </svg>
        Reconduction et Révision : 
      </h3>
      <div class="bloc-section">
        <div class="bloc-interne">
          <div class="puce">
        <span class="label"><i class="bi bi-arrow-repeat"></i>Reconduction :</span>
        <select id="add-reconduction" class="input-form">
        <option value="">Sélectionner…</option>
        <option value="Oui">Oui</option>
        <option value="Non">Non</option>
      </select><br>
        </div>
        <div class="puce">
        <span class="label"><i class="bi bi-clock"></i>Durée Max de reconduction :</span>
        <input type="text" id="add-info_recond" class="input-form" ><br>
        </div>
        <div class="puce">
        <span class="label"><i class="bi bi-clock"></i>Nombre de reconduction :</span>
        <input type="number" id="add-nb_rec" class="input-form" ><br>
        </div>
        <div class="puce">
        <span class="label"><i class="bi bi-arrow-up-right-circle"></i>Révisable :</span>
        <select id="add-revisable" class="input-form" >
        <option value="">Sélectionner…</option>
        <option value="en_cours">Oui</option>
        <option value="actif">Non</option>
      </select><br>
        </div>
        <div class="puce">
        <span class="label"><i class="bi bi-calculator"></i>Formule :</span>
         <input type="text" id="add-formule" class="input-form" ><br>
        </div>
      </div>
      </div>
      <!-- TITULAIRE -->
      <h3 class="section-title">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#438EB9" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="12" cy="7" r="4"></circle>
          <path d="M5.5 21a6.5 6.5 0 0 1 13 0"></path>
        </svg>
        Titulaire :
      </h3>
      <div class="bloc-section">
        <div class="bloc-interne"><div class="puce">
        <span class="label"><i class="bi bi-hash"></i>N°Tiers :</span>
        <input type="text" id="add-num_tier" class="input-form" ><br>
        </div>
        <div class="puce">
        <span class="label"><i class="bi bi-building"></i>SIRET :</span>
         <input type="text" id="add-siret" class="input-form" ><br> 
        </div>
        <div class="puce">
        <span class="label"><i class="bi bi-telephone"></i>Contact :</span>
         <input type="text" id="add-contacts" class="input-form"><br>
        </div>
        <div class="puce">
        <span class="label"><i class="bi bi-person-lines-fill"></i>Référent :</span>
        <input type="text" id="add-referent" class="input-form"><br>
        </div>
      </div>
    </div>
      <!-- BOUTONS MODAL -->
      <div class="modal-buttons">

        <button id="btn-ajouter" class="btn-submit">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="20 6 9 17 4 12"></polyline>
          </svg>
          Valider
        </button>
        <button id="btn-fermer" class="btn-fermer">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
            <line x1="18" y1="6" x2="6" y2="18"></line>
            <line x1="6" y1="6" x2="18" y2="18"></line>
          </svg>
          Fermer
        </button>
      </div>
      </div>
  </div>
  <!-- SCRIPT -->
  <script src="../Js/script.js"></script>
</body>
</html>
