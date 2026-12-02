<?php
session_start();
if (!isset($_SESSION['admin'])) { 
    header('Location: premierepage.php'); 
    exit; 
}

require('connexion.php');

$donnees = array("", "", "", "", ""); 
$afficher_confirmation = false; 

if(isset($_GET['mat'])) {
    $mat_a_modifier = $_GET['mat'];
    $req = $cnx->prepare("SELECT * FROM candidtas WHERE MatCandidat = :m");
    $req->execute(array(":m" => $mat_a_modifier));
    
    $resultat_fetch = $req->fetch();
    if($resultat_fetch) {
        $donnees = $resultat_fetch;
    }
}

if(isset($_POST['clic_supprimer'])) {
    $afficher_confirmation = true; 
}

if(isset($_POST['confirmer_suppression'])) {
    $m = $_POST['mat'];
    if($m != "") {
        $del_notes = $cnx->prepare("DELETE FROM note WHERE MatCandidat = :ma");
        $del_notes->execute(array(":ma" => $m));
        
        $del_candidat = $cnx->prepare("DELETE FROM candidtas WHERE MatCandidat = :ma");
        $del_candidat->execute(array(":ma" => $m)) or die(print_r($del_candidat->errorInfo()));
        
        if($del_candidat->rowCount()) {
            header("Location: listecandidats.php"); 
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="bootstrap.min.css" type="text/css">
    <title>Gestion Candidat</title>
</head>
<body class="container mt-5">
    <div class="row">
        <div class="col-3"></div>
        
        <div class="col-6">
            
            <?php if($afficher_confirmation == true): ?>
                <div class="alert alert-danger shadow text-center mb-4">
                    <h5 class="fw-bold">⚠️ ATTENTION</h5>
                    <p>Voulez-vous vraiment supprimer le candidat <strong><?= htmlspecialchars($donnees[1])." ".htmlspecialchars($donnees[2]) ?></strong> ?</p>
                    <form method="POST">
                        <input type="hidden" name="mat" value="<?= htmlspecialchars($donnees[0]) ?>">
                        <input type="submit" name="confirmer_suppression" value="Oui, Supprimer" class="btn btn-danger btn-sm me-2">
                        <a href="modification.php?mat=<?= htmlspecialchars($donnees[0]) ?>" class="btn btn-secondary btn-sm">Annuler</a>
                    </form>
                </div>
            <?php endif; ?>

            <div class="card shadow">
                <div class="card-header bg-warning text-dark fw-bold text-center">
                    <h3>GESTION DU CANDIDAT</h3>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <label>Matricule (non modifiable) :</label>
                        <input type="text" name="mat" value="<?php echo htmlspecialchars($donnees[0]); ?>" class="form-control form-control-sm mb-2" readonly>
                        
                        <label>Nom :</label>
                        <input type="text" name="nom" value="<?php echo htmlspecialchars($donnees[1]); ?>" class="form-control form-control-sm mb-2">
                        
                        <label>Prénoms :</label>
                        <input type="text" name="pre" value="<?php echo htmlspecialchars($donnees[2]); ?>" class="form-control form-control-sm mb-3">
                        
                        <div class="d-flex justify-content-between">
                            <input type="submit" name="modifier" value="Modifier" class="btn btn-success btn-sm w-45">
                            <input type="submit" name="clic_supprimer" value="Supprimer" class="btn btn-danger btn-sm w-45">
                        </div>
                        
                        <div class="text-center mt-3">
                            <a href="listecandidats.php" class="btn btn-secondary btn-sm w-100">Retour à la liste</a>
                        </div>
                    </form>
                </div>
            </div>

            <?php
            if(isset($_POST['modifier'])) {
                $m = $_POST['mat'];
                $n = $_POST['nom'];
                $p = $_POST['pre'];

                if($m != "" && $n != "") {
                    $upd = $cnx->prepare("UPDATE candidtas SET NomCandidat = :no, PrenCandidat = :pr WHERE MatCandidat = :ma");
                    $upd->execute(array(":no" => $n, ":pr" => $p, ":ma" => $m)) or die(print_r($upd->errorInfo()));
                    
                    if($upd->rowCount()) {
                        echo '<div class="alert alert-success mt-2">Modification réussie !</div>';
                    }
                }
            }
            ?>
        </div>
        
        <div class="col-3"></div>
    </div>
</body>
</html>