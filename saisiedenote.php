<?php
session_start();
if (!isset($_SESSION['admin'])) { header('Location: premierepage.php'); exit; }

require('connexion.php');
$message = "";

// 1. Récupérer la liste des candidats
$req_liste = $cnx->query("SELECT MatCandidat, NomCandidat, PrenCandidat FROM candidtas");

// 2. Traitement du formulaire après clic sur "Enregistrer les notes"
if (isset($_POST["enregistrer"])) { 
    $mat = $_POST['mat'];
    $io  = $_POST['infooral'];
    $ie  = $_POST['infoecrit'];
    $ae  = $_POST['angecrit'];
    $ao  = $_POST['angoral'];

    // Sécurité A : On vérifie que les champs ne sont pas vides
    if ($mat <> "" AND $ie <> "" AND $io <> "" AND $ae <> "" AND $ao <> "") {
        
        // Sécurité B : On bloque en PHP si une note est < 0 ou > 20
        if ($ie >= 0 AND $ie <= 20 AND $io >= 0 AND $io <= 20 AND $ae >= 0 AND $ae <= 20 AND $ao >= 0 AND $ao <= 20) {
            
            try {
                $req = $cnx->prepare("INSERT INTO note (infooralNote, infoecritNote, AnglecritNote, AngloralNote, MatCandidat) 
                                     VALUES (:io, :ie, :ae, :ao, :mat)");
                
                $req->execute(array(
                    ":io"  => $io,
                    ":ie"  => $ie,
                    ":ae"  => $ae,
                    ":ao"  => $ao,
                    ":mat" => $mat
                )) or die(print_r($req->errorInfo()));

                if ($req->rowCount()) {
                    $message = '<div class="alert alert-success"> Opération réussie avec succès ! </div>';
                } else {
                    $message = '<div class="alert alert-danger"> Échec de l\'opération. </div>';
                }
            } catch (PDOException $e) {
                $message = '<div class="alert alert-danger"> Erreur : ' . $e->getMessage() . '</div>';
            }

        } else {
            // Message d'erreur si la sécurité PHP détecte une note tricheuse
            $message = '<div class="alert alert-danger"> Échec : Les notes doivent obligatoirement être comprises entre 0 et 20 ! </div>';
        }

    } else {
        $message = '<div class="alert alert-danger"> Veuillez remplir tous les champs. </div>';
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Saisie des Notes — Pigier CI</title>
    <link rel="stylesheet" href="bootstrap.min.css" type="text/css">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row">
        <div class="col-2"></div>
        
        <div class="col-8">
            <div class="card shadow">
                <div class="card-header text-center bg-primary text-white">
                    <h3>SAISIE DES NOTES</h3>
                </div>
                <div class="card-body">
                    
                    <?= $message ?>
                    
                    <form method="POST">
                        <label class="fw-bold">Choisir le candidat :</label>
                        <select name="mat" class="form-select form-control-sm mb-3" required>
                            <option value="">-- Sélectionner --</option>
                            <?php while($res = $req_liste->fetch()): ?>
                                <option value="<?= $res[0] ?>">
                                    <?= $res[0] ?> - <?= $res[1] ?> <?= $res[2] ?>
                                </option>
                            <?php endwhile; ?>
                        </select>

                        <div class="row">
                            <div class="col-6">
                                <h5 class="text-secondary border-bottom pb-1">💻 Informatique</h5>
                                <label>Note Écrit :</label>
                                <input type="number" name="infoecrit" min="0" max="20" step="0.01" class="form-control form-control-sm mb-2" required>
                                
                                <label>Note Oral :</label>
                                <input type="number" name="infooral" min="0" max="20" step="0.01" class="form-control form-control-sm mb-2" required>
                            </div>
                            
                            <div class="col-6">
                                <h5 class="text-secondary border-bottom pb-1">🇬🇧 Anglais</h5>
                                <label>Note Écrit :</label>
                                <input type="number" name="angecrit" min="0" max="20" step="0.01" class="form-control form-control-sm mb-2" required>
                                
                                <label>Note Oral :</label>
                                <input type="number" name="angoral" min="0" max="20" step="0.01" class="form-control form-control-sm mb-2" required>
                            </div>
                        </div>

                        <div class="text-center mt-4">
                            <input value="Enregistrer les notes" type="submit" name="enregistrer" class="btn btn-primary btn-sm px-4">
                            <a href="admin.php" class="btn btn-secondary btn-sm">Retour</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-2"></div>
    </div>
</div>

</body>
</html>