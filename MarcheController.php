<?php
header('Content-Type: application/json; charset=utf-8');
include(__DIR__ . '/../Model/MarcheModel.php');

$model = new MarcheModel();

$action = isset($_POST['action']) ? $_POST['action'] : '';

if (empty($action)) {
    echo json_encode(["IsErreur" => 1, "message" => "Aucune action demandée"]);
    exit;
}

$f = function($key) use ($model) {
    return isset($_POST[$key]) ? $model->filter->filterAndConvertInput($_POST[$key]) : "";
};

function val($k){
    return trim($_POST[$k] ?? '');
}

switch ($action) {

    case 'get_frappe_predictive_sur_contrat':
        $term = $f('term');
        $type = $f('type');
        echo json_encode($model->get_frappe_predictive_sur_contrat($term, $type));
        break;

    case 'get_contrat_par_id':
        $id = (int)($_POST['id'] ?? 0);
        echo json_encode($model->get_contrat_par_id($id));
        break;

    case 'get_contrat_par_numero':
        $numero = $f('numero');
        echo json_encode($model->get_contrat_par_numero($numero));
        break;

    case 'ajouterContrat':
        echo json_encode($model->ajouterContrat([
            'type' => $f('type'),
            'numero' => $f('numero'),
            'Fournisseur' => $f('Fournisseur'),
            'Intitule' => $f('Intitule'),
            'Nomenclature' => $f('Nomenclature'),
            'dt_deb' => $f('dt_deb'),
            'dt_recond' => $f('dt_recond'),
            'duree' => $f('duree'),
            'statut' => $f('statut'),
            'Avenant' => $f('Avenant'),
            'procedure' => $f('procedure'),
            'seuil' => $f('seuil'),
            'reconduction' => $f('reconduction'),
            'nb_rec' => $f('nb_rec'),
            'info_recond' => $f('info_recond'),
            'revisable' => $f('revisable'),
            'formule' => $f('formule'),
            'num_tier' => $f('num_tier'),
            'siret' => $f('siret'),
            'contacts' => $f('contacts'),
            'referent' => $f('referent'),
            'fichier' => $f('fichier'),
            'commentaire' => $f('commentaire'),
            'demande_attestation' => $f('demande_attestation'),
            'etat_alerte' => $f('etat_alerte')
        ]));
        break;

    case "modifierContrat":
        echo json_encode(
            $model->modifierContrat(
                val("id"), val("Fournisseur"), val("type"), val("numero"),
                val("Intitule"), val("Nomenclature"), val("dt_deb"), val("dt_recond"),
                val("duree"), val("statut"), val("Avenant"), val("procedure"),
                val("seuil"), val("reconduction"), val("info_recond"),val("nb_rec"), val("revisable"),
                val("formule"), val("num_tier"), val("siret"), val("contacts"),
                val("referent"), val("commentaire")
            )
        );
        break;

    case 'supprimerContrat':
        echo json_encode($model->supprimerContrat((int)($_POST['id'] ?? 0)));
        break;

    case 'get_fin_contrat':
        echo json_encode($model->get_fin_contrat());
        break;

    case 'enregistrerDecisionAlerte':
        echo json_encode($model->enregistrerDecisionAlerte([
            'id' => (int)($_POST['id'] ?? 0),
            'decision' => $f('decision'),
            'type_decision' => $f('type_decision')
        ]));
        break;

    case 'modifierSuiviManuel':
    case 'modifierEtatAlerte': 
        echo json_encode($model->modifierSuiviManuel([
            'id' => (int)($_POST['id'] ?? 0),
            'valeur' => $f('valeur'),
            'type_suivi' => $f('type_suivi')
        ]));
        break;

    case 'get_suivi_financier':
        echo json_encode($model->get_suivi_financier((int)($_POST['id'] ?? 0)));
        break;

    default:
        echo json_encode(["IsErreur" => 1, "message" => "Action inconnue : " . $action]);
        break;
}