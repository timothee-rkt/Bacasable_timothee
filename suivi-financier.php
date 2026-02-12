<?php
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Suivi Financier</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="../Css/style-2.css">
</head>
<body>
<div class="conteneur-page" id="page-suivi" data-id="<?php echo $id; ?>">
<!-- BLOC SUIVI FINANCIER -->
<section class="bloc-suivi-financier">
  <!-- Titre -->
  <h3 class="suivi-financier-title">
    <i class="bi bi-graph-up"></i>
    SUIVI FINANCIER : 
    <span id="Fournisseur" class="nom-fournisseur"></span>
  </h3>
  <div class="bloc-renouvellement">
    <div class ="bloc-gauche-renouvellement">
    <h4 class="sous-titre-alerte">
      <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-calendar-event" viewBox="0 0 16 16">
        <path d="M4 .5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5V1h4V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v1H1V3a2 2 0 0 1 2-2h1V.5z"/>
        <path d="M1 14V5h14v9a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2zm11-7H4v2h8V7z"/>
      </svg>
     Renouvellement à faire le : 
     </h4>
    </div>
     <div class ="bloc-droite-renouvellement">
     <span id="renouvellement" class="id-renouvellement"></span> 
     </div>
</div>
  </div>
</div>
<div class="boutons">
  <!-- BOUTON AJOUTER -->
    <button type="button" class="btn-ajouter"  id="btn-open-modal">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3" stroke-linecap="round">
        <line x1="12" y1="5" x2="12" y2="19"></line>
        <line x1="5" y1="12" x2="19" y2="12"></line>
      </svg>
      Ajouter
    </button></div>
  <!-- Tableau historique -->
  <div class="bloc-interne">
    <table class="table-suivi-financier" cellspacing="0" cellpadding="6">
      <thead>
        <tr>
          <th><i class="bi bi-calendar-range"></i>Période :</th>
          <th><i class="bi bi-journal-check"> N°Engagement :</th>
          <th><i class="bi bi-receipt"></i> N° Facture :</th>
          <th><i class="bi bi-cash-stack"></i> Montant TTC :</th>
          <th><i class="bi bi-chat"></i> Commentaires :</th>
          <th><i class="bi bi-file-check"></i></i> Attestation :</th>
        </tr>
      </thead>
      <tbody>
      <tr>
        <td></td>
        <td></td>
        <td></td>   
        <td></td>
        <td></td>
        <td></td>
       </tr>
</tbody>
    </table>
  </div>
</section>
 
 <script>
    const ID_CONTRAT = <?php echo json_encode($id); ?>;
</script>
<div id="modal-ajout" class="modal">
  <div class="modal-content">
    <div class="modal-header">
      <h3><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3" stroke-linecap="round">
          <line x1="12" y1="5" x2="12" y2="19"></line>
          <line x1="5" y1="12" x2="19" y2="12"></line>
        </svg> Ajout d'une nouvelle ligne</h3>
    </div>
    
    <form id="form-ajout-facture">
      <div class="modal-body">
        <div class="field-row">
          <div class="field-group">
            <label><i class="bi bi-calendar3"></i> Période :</label>
            <input type="text" name="periode" required>
          </div>
          <div class="field-group">
            <label><i class="bi bi-journal-text"></i> N° Engagement :</label>
            <input type="text" name="num_engagement">
          </div>
        </div>

        <div class="field-row">
          <div class="field-group">
            <label><i class="bi bi-receipt"></i> N°Facture :</label>
            <input type="text" name="num_facture"  required>
          </div>
          <div class="field-group">
            <label><i class="bi bi-currency-euro"></i> Montant TTC :</label>
            <input type="number" name="montant_ttc"  required>
          </div>
        </div>
        <div class="field-group full-width">
          <label><i class="bi bi-chat-left-text"></i> Commentaires :</label>
          <textarea name="commentaires" rows="3" ></textarea>
        </div>
             <div class="field-row">
    <div class="field-group">
        <label>Attestation :</label>
        <input type="file" name="attestation_file" id="attestation_file" >
    </div>
    </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn-annuler close-modal">Annuler</button>
        <button type="submit" class="btn-valider">Enregistrer</button>
      </div>
    </form>
  </div>
</div>
<script src="../Js/script-2.js"></script>

</body>
</html>
