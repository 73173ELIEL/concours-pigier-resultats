<?php
session_start();
require('connexion.php');

// Sécurité : Vérifier si le matricule est en session
if (!isset($_SESSION['matricule'])) {
    header('Location: admin.php');
    exit;
}

$mat = $_SESSION['matricule'];

// Requête SQL corrigée
// On utilise 'candidtas' et 'note' comme tu l'as précisé
$sql = "SELECT * FROM candidtas 
        INNER JOIN note ON candidtas.MatCandidat = note.MatCandidat 
        WHERE candidtas.MatCandidat = ?";

$stmt = $cnx->prepare($sql);
$stmt->execute([$mat]);
$data = $stmt->fetch();

if (!$data) {
    // Si aucune note n'est trouvée pour ce matricule dans la table 'note'
    die("Aucun résultat disponible pour ce matricule. Vérifiez que les notes ont été saisies.");
}

// Calcul des moyennes
$moyInfo = ($data['infoecritNote'] + $data['infooralNote']) / 2;

$moyAng = ($data['AnglecritNote'] + $data['AngloralNote']) / 2;

$moyenneGenerale = (($moyInfo * 2) + $moyAng) / 3;

// Sécurité supplémentaire
if ($moyenneGenerale >= 10) {
    header('Location: resultat.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Détails des notes — Pigier CI</title>
    <link rel="stylesheet" href="bootstrap.min.css" type="text/css">
</head>
<body class="bg-light p-5">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow border-0 rounded-4">
                <div class="card-header bg-danger text-white py-3">
                    <h5 class="mb-0 fw-bold">Relevé de notes détaillé</h5>
                </div>
                <div class="card-body p-4">
                    <p><strong>Candidat :</strong> <?= htmlspecialchars($data['NomCandidat'] . " " . $data['PrenCandidat']) ?></p>
                    <p><strong>Matricule :</strong> <?= htmlspecialchars($data['MatCandidat']) ?></p>
                    <hr>

                    <table class="table table-bordered text-center">
                        <thead class="table-secondary">
                            <tr>
                                <th>Épreuve</th>
                                <th>Note Écrit</th>
                                <th>Note Oral</th>
                                <th>Moyenne /20</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="fw-bold">Informatique</td>
                                <td><?= number_format($data['infoecritNote'], 2) ?></td>
                                <td><?= number_format($data['infooralNote'], 2) ?></td>
                                <td class="table-info"><?= number_format($moyInfo, 2) ?></td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Anglais</td>
                                <td><?= number_format($data['AnglecritNote'], 2) ?></td>
                                <td><?= number_format($data['AngloralNote'], 2) ?></td>
                                <td class="table-info"><?= number_format($moyAng, 2) ?></td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr class="table-dark">
                                <td colspan="3" class="text-end fw-bold">MOYENNE GÉNÉRALE</td>
                                <td class="fw-bold"><?= number_format($moyenneGenerale, 2) ?></td>
                            </tr>
                        </tfoot>
                    </table>

                    <div class="alert alert-warning mt-4">
                        <strong>Note :</strong> La moyenne générale est calculée avec un coefficient 2 pour l'informatique.
                    </div>

                    <div class="text-center mt-4">
                        <a href="resultat.php" class="btn btn-secondary">Retour au statut</a>
                        <a href="sortie.php" class="btn btn-outline-danger">Déconnexion</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>