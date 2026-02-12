<?php
require_once __DIR__ . '/Filter_Model.php.';
include(__DIR__ . '/../Bdd/Connexion.php');

class MarcheModel
{
    public $filter;

    public function __construct()
    {
        $this->filter = new Filter();
    }

    public function get_frappe_predictive_sur_contrat($term, $type = '')
    {
        if (!$term || trim($term) === '') {
            return ["IsErreur" => 0, "suggestions" => []];
        }

        $term = strtolower(trim($term));
        $type = strtolower(trim($type));
        $tableau = $this->getTableau();
        $suggestions = [];

        foreach ($tableau as $contrat) {

            if ($type !== '' && strtolower($contrat['type']) !== $type) {
                continue;
            }

            $numero      = strtolower(trim($contrat['numero'] ?? ''));
            $fournisseur = strtolower(trim($contrat['Fournisseur'] ?? ''));
            $intitule    = strtolower(trim($contrat['Intitule'] ?? ''));

            if (
                strpos($numero, $term) !== false ||
                strpos($fournisseur, $term) !== false ||
                strpos($intitule, $term) !== false
            ) {
                $suggestions[] = [
                    "id"          => $contrat['id'],
                    "numero"      => $contrat['numero'],
                    "Fournisseur" => $contrat['Fournisseur'],
                    "Intitule"    => $contrat['Intitule'],
                    "type"        => $contrat['type']
                ];
            }
        }

        return ["IsErreur" => 0, "suggestions" => $suggestions];
    }

  public function getTableau()
{
    try {
        $sql = "  SELECT DISTINCT NUMERo ,  sf.*, m.MA_NBREC 
                FROM [BSI].[dbo].[suivi_finance_marche_test] sf
                LEFT OUTER JOIN [SID_RE7].[dbo].[REF_FINA_W77_MARCHE_LOT] m 
                ON sf.numero = m.MA_NUMMAR
                WHERE 
				--NUMERo like '%R20%'
				--And
				sf.flag = 0 OR sf.flag IS NULL";

        $req = odbc_prepare(odbc_sidre7_prod(), $sql);

        if (!$req || !odbc_execute($req)) {
            return ["IsErreur" => 1, "message" => odbc_errormsg()];
        }

        $MarcheData = [];

        while ($row = odbc_fetch_array($req)) {
            $MarcheData[] = [
                'id' => $this->filter->convertOutput($row['id']),
                'type' => $this->filter->convertOutput($row['type']),
                'numero' => $this->filter->convertOutput($row['numero']),
                'Fournisseur' => $this->filter->convertOutput($row['Fournisseur']),
                'Intitule' => $this->filter->convertOutput($row['Intitule']),
                'Nomenclature' => $this->filter->convertOutput($row['Nomenclature']),
                'dt_deb' => $this->filter->convertOutput($row['dt_deb']),
                'dt_recond' => $this->filter->convertOutput($row['dt_recond']),
                'dt_fin' => $this->filter->convertOutput($row['dt_fin']),
                'duree' => $this->filter->convertOutput($row['duree']),
                'statut' => $this->filter->convertOutput($row['statut']),
                'Avenant'=> $this->filter->convertOutput($row['Avenant']),
                'procedure' => $this->filter->convertOutput($row['procedure']),
                'seuil' => $this->filter->convertOutput($row['seuil']),
                'reconduction' => $this->filter->convertOutput($row['reconduction']),
                'info_recond' => $this->filter->convertOutput($row['info_recond']),
                'nb_rec' => $this->filter->convertOutput($row['nb_rec']),
                'revisable' => $this->filter->convertOutput($row['revisable']),
                'formule' => $this->filter->convertOutput($row['formule']),
                'num_tier' => $this->filter->convertOutput($row['num_tier']),
                'siret' => $this->filter->convertOutput($row['siret']),
                'contacts' => $this->filter->convertOutput($row['contacts']),
                'referent' => $this->filter->convertOutput($row['referent']),
                'fichier' => $this->filter->convertOutput($row['fichier']),
                'commentaire' => $this->filter->convertOutput($row['commentaire']),
                'demande_attestation' => $this->filter->convertOutput($row['demande_attestation']),
                'etat_alerte' => $this->filter->convertOutput($row['etat_alerte']),
                'ma_nbrec' => $this->filter->convertOutput($row['MA_NBREC']), 
                'a_recond' => $this->filter->convertOutput($row['a_recond']), 
                'statut_doss' => $this->filter->convertOutput($row['statut_doss']), 
                'a_renouv' => $this->filter->convertOutput($row['a_renouv']), 
            ];
        }

        return $MarcheData;

    } catch (Exception $e) {
        return ["IsErreur" => 1, "message" => $e->getMessage()];
    }
}

    public function get_contrat_par_numero($numero)
    {
        $tous = $this->getTableau();

        foreach ($tous as $c) {
            if (trim($c['numero']) === trim($numero)) {
                return ["IsErreur" => 0, "contrat" => $c];
            }
        }

        return ["IsErreur" => 1, "message" => "Aucun document trouvé pour ce numéro"];
    }

  
    public function get_contrat_par_id($id)
    {
        $tous = $this->getTableau();

        foreach ($tous as $c) {
            if ((int)$c['id'] === (int)$id) {
                return ["IsErreur" => 0, "contrat" => $c];
            }
        }

        return ["IsErreur" => 1, "message" => "Contrat introuvable"];
    }

  
public function ajouterContrat($data)
{
    try {
        $sql = "INSERT INTO [BSI].[dbo].[suivi_finance_marche_test] (
                    type, numero, Fournisseur, Intitule, Nomenclature,
                    dt_deb, dt_recond, duree, statut, Avenant,
                    [procedure], seuil, reconduction, info_recond,nb_rec, revisable,
                    formule, num_tier, siret, contacts, referent,
                    fichier, commentaire, demande_attestation, etat_alerte, flag
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 0)";
        
        $params = [
            $this->filter->filterAndConvertInput($data['type'] ?? ''),
            $this->filter->filterAndConvertInput($data['numero'] ?? ''),
            $this->filter->filterAndConvertInput($data['Fournisseur'] ?? ''),
            $this->filter->filterAndConvertInput($data['Intitule'] ?? ''),
            $this->filter->filterAndConvertInput($data['Nomenclature'] ?? ''),
            $this->filter->filterAndConvertInput($data['dt_deb'] ?? ''),
            $this->filter->filterAndConvertInput($data['dt_recond'] ?? ''),
            $this->filter->filterAndConvertInput($data['duree'] ?? ''),
            $this->filter->filterAndConvertInput($data['statut'] ?? ''),
            $this->filter->filterAndConvertInput($data['Avenant'] ?? ''),
            $this->filter->filterAndConvertInput($data['procedure'] ?? ''),
            $this->filter->filterAndConvertInput($data['seuil'] ?? ''),
            $this->filter->filterAndConvertInput($data['reconduction'] ?? ''),
            $this->filter->filterAndConvertInput($data['info_recond'] ?? ''),
            $this->filter->filterAndConvertInput($data['nb_rec'] ?? ''),
            $this->filter->filterAndConvertInput($data['revisable'] ?? ''),
            $this->filter->filterAndConvertInput($data['formule'] ?? ''),
            $this->filter->filterAndConvertInput($data['num_tier'] ?? ''),
            $this->filter->filterAndConvertInput($data['siret'] ?? ''),
            $this->filter->filterAndConvertInput($data['contacts'] ?? ''),
            $this->filter->filterAndConvertInput($data['referent'] ?? ''),
            $this->filter->filterAndConvertInput($data['fichier'] ?? ''),
            $this->filter->filterAndConvertInput($data['commentaire'] ?? ''),
            $this->filter->filterAndConvertInput($data['demande_attestation'] ?? ''),
            $this->filter->filterAndConvertInput($data['etat_alerte'] ?? 'non_traite')
        ];

        $stmt = odbc_prepare(odbc_sidre7_prod(), $sql);
        if (!$stmt || !odbc_execute($stmt, $params)) {
            return ["IsErreur" => 1, "message" => odbc_errormsg()];
        }

        return ["IsErreur" => 0, "message" => "Contrat ajouté avec succès"];

    } catch (Exception $e) {
        return ["IsErreur" => 1, "message" => $e->getMessage()];
    }
}
    public function supprimerContrat($id)
    {
        try {
            if (!$id) return ["IsErreur" => 1, "message" => "ID manquant"];

            $sql = "UPDATE [BSI].[dbo].[suivi_finance_marche_test] SET flag = 1 WHERE id = ?";
            $req = odbc_prepare(odbc_sidre7_prod(), $sql);

            if (!odbc_execute($req, [$id])) {
                return ["IsErreur" => 1, "message" => odbc_errormsg()];
            }

            return ["IsErreur" => 0, "message" => "Contrat archivé avec succès"];

        } catch (Exception $e) {
            return ["IsErreur" => 1, "message" => $e->getMessage()];
        }
    }

public function modifierContrat(
        $id,$Fournisseur,$type,$numero,$Intitule,$Nomenclature,
        $dt_deb,$dt_recond,$duree,$statut,$Avenant,$procedure,
        $seuil,$reconduction,$info_recond,$nb_rec,$revisable,$formule,
        $num_tier,$siret,$contacts,$referent,$commentaire
        ){

        $conn = odbc_sidre7_prod();
        $Fournisseur   = $this->filter->filterAndConvertInput($Fournisseur);
        $type          = $this->filter->filterAndConvertInput($type);
        $numero        = $this->filter->filterAndConvertInput($numero);
        $Intitule      = $this->filter->filterAndConvertInput($Intitule);
        $Nomenclature  = $this->filter->filterAndConvertInput($Nomenclature);
        $statut        = $this->filter->filterAndConvertInput($statut);
        $Avenant       = $this->filter->filterAndConvertInput($Avenant);
        $procedure     = $this->filter->filterAndConvertInput($procedure);
        $reconduction  = $this->filter->filterAndConvertInput($reconduction);
        $info_recond   = $this->filter->filterAndConvertInput($info_recond);
        $nb_rec        = $this->filter->filterAndConvertInput($nb_rec);
        $revisable     = $this->filter->filterAndConvertInput($revisable);
        $formule       = $this->filter->filterAndConvertInput($formule);
        $contacts      = $this->filter->filterAndConvertInput($contacts);
        $referent      = $this->filter->filterAndConvertInput($referent);
        $commentaire   = $this->filter->filterAndConvertInput($commentaire);
        $sql = "
        UPDATE [BSI].[dbo].[suivi_finance_marche_test] SET
        Fournisseur = '$Fournisseur',
        type = '$type',
        numero = '$numero',
        Intitule = '$Intitule',
        Nomenclature = '$Nomenclature',
        dt_deb = '$dt_deb',
        dt_recond = '$dt_recond',
        duree = '$duree',
        statut = '$statut',
        Avenant = '$Avenant',
        [procedure] = '$procedure',
        seuil = '$seuil',
        reconduction = '$reconduction',
        info_recond = '$info_recond',
        nb_rec = '$nb_rec',
        revisable = '$revisable',
        formule = '$formule',
        num_tier = '$num_tier',
        siret = '$siret',
        contacts = '$contacts',
        referent = '$referent',
        commentaire = '$commentaire'
        WHERE id = $id
        ";

        $res = odbc_exec($conn,$sql);

        if(!$res){
            return ["IsErreur"=>1,"message"=>odbc_errormsg($conn)];
        }

        return ["IsErreur"=>0,"message"=>"Contrat modifié"];
        }

public function enregistrerDecisionAlerte($params) {
        $id = $params['id'];
        $decision = $params['decision']; 
        $type = $params['type_decision']; 

        if ($type === 'recond') {
            if ($decision === 'Oui') {
                $sql = "UPDATE [BSI].[dbo].[suivi_finance_marche_test] 
                        SET a_recond = 'Oui', 
                            dt_recond = DATEADD(year, 1, dt_recond),
                            etat_alerte = 'non traite' 
                        WHERE id = ?";
                $args = [$id];
            } else {
                $sql = "UPDATE [BSI].[dbo].[suivi_finance_marche_test] SET a_recond = 'Non' WHERE id = ?";
                $args = [$id];
            }
        } else {
            $sql = "UPDATE [BSI].[dbo].[suivi_finance_marche_test] SET a_renouv = ?, statut_doss = 'non traite' WHERE id = ?";
            $args = [$decision, $id];
        }

        $req = odbc_prepare(odbc_sidre7_prod(), $sql);
        return odbc_execute($req, $args) ? ["IsErreur" => 0] : ["IsErreur" => 1];
    }       
    
   public function modifierSuiviManuel($data) {
    try {
        $id = (int)$data['id'];
        $valeur = $data['valeur'];
        $type = $data['type_suivi'];

        // On détermine quelle colonne SQL modifier
        $colonne = ($type === 'recond') ? 'etat_alerte' : 'statut_doss';

        $sql = "UPDATE [BSI].[dbo].[suivi_finance_marche_test] SET $colonne = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$valeur, $id]);

        return ["IsErreur" => false, "message" => "Mise à jour réussie"];
    } catch (Exception $e) {
        return ["IsErreur" => true, "message" => $e->getMessage()];
    }
}

public function get_fin_contrat()
{
    $tableau = $this->getTableau(); 
    $finContratSimple = []; $finPeriodeReconduction = []; $aRenouveler = []; 
    $today = new DateTime(); $today->setTime(0, 0, 0); 
    $limiteAlerte = (new DateTime())->modify('+4 months');

   foreach ($tableau as $contrat) {
    if (empty($contrat['dt_recond'])) continue;
    
    $dateRecond = new DateTime($contrat['dt_recond']);
    $dateDeb = new DateTime($contrat['dt_deb']);
    $nbMax = (int)$contrat['ma_nbrec']; 

    $dateTerminus = !empty($contrat['dt_fin']) 
        ? new DateTime($contrat['dt_fin']) 
        : (clone $dateDeb)->modify("+" . (1 + $nbMax) . " years");

    // --- CONDITION 1 : ÇA PASSE EN FIN DE CONTRAT ---
    // Si la date est atteinte OU si on a dit "Non" à la reconduction
    if ($dateRecond >= $dateTerminus || $contrat['a_recond'] === 'Non') {
        
        // On ne l'affiche que si on est dans la période d'alerte
        if ($dateRecond >= $today && $dateRecond <= $limiteAlerte) {
            $finContratSimple[] = $contrat;
        }
    } 
    // --- CONDITION 2 : RECONDUCTION (Même si c'est déjà "Oui") ---
    else {
        // Ça reste dans le tableau "Reconduction" tant que la date n'est pas passée
        if ($dateRecond >= $today && $dateRecond <= $limiteAlerte) {
            $finPeriodeReconduction[] = $contrat;
        }
    }
}
    return [
        "IsErreur" => 0, 
        "fin_contrat" => $finContratSimple, 
        "fin_reconduction" => $finPeriodeReconduction, 
        "a_renouveler" => $aRenouveler
    ];
}

    public function get_suivi_financier($id) {
        $conn = odbc_sidre7_prod();
        $sqlNum = "SELECT numero FROM [BSI].[dbo].[suivi_finance_marche_test] WHERE id = " . (int)$id;
        $resNum = odbc_exec($conn, $sqlNum);
        $dataNum = odbc_fetch_array($resNum);
        $numMarche = $dataNum['numero'] ?? null;
        if (!$numMarche) return [];

        $sql = "SELECT [VM_NUMEXE], [VM_NUMENG], [VM_NUMFAC], [VM_MONTTCDEG]
                FROM [SID_RE7].[dbo].[REF_FINA_W77_MARCHE_LOT]
                WHERE [MA_NUMMAR] = '$numMarche' AND [VM_NUMFAC] IS NOT NULL AND [VM_NUMFAC] <> ''
                ORDER BY [VM_NUMEXE] DESC, [VM_NUMFAC] DESC";

        $res = odbc_exec($conn, $sql);
        $lignes = [];
        while($row = odbc_fetch_array($res)) {
            $lignes[] = [
                'periode' => $this->filter->convertOutput($row['VM_NUMEXE']),
                'num_engagement' => $this->filter->convertOutput($row['VM_NUMENG']),
                'num_facture' => $this->filter->convertOutput($row['VM_NUMFAC']),
                'montant_ttc' => (float)$row['VM_MONTTCDEG']
            ];
        }
        return $lignes;
    }
}
?>
