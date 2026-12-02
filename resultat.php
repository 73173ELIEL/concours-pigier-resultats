<?php
session_start();
require('connexion.php');

// Sécurité : Vérifier si le candidat est bien passé par la page de connexion
if (!isset($_SESSION['matricule'])) {
    header('Location: admin.php');
    exit;
}

$mat = $_SESSION['matricule'];

// Récupération des infos du candidat et de ses notes
// On fait une jointure entre 'candidtas' et 'note' sur MatCandidat
$sql = "SELECT * FROM candidtas 
        INNER JOIN note ON candidtas.MatCandidat = note.MatCandidat 
        WHERE candidtas.MatCandidat = ?";
$stmt = $cnx->prepare($sql);
$stmt->execute([$mat]);
$data = $stmt->fetch();

if (!$data) {
    echo "<div style='text-align:center; margin-top:50px;'>
            <h3>Aucun résultat trouvé pour le matricule : " . htmlspecialchars($mat) . "</h3>
            <a href='premierepage.php'>Retour</a>
          </div>";
    exit;
}

// --- LOGIQUE DE CALCUL (Selon document 334397.jpg) ---

// 1. Moyenne Informatique = (Ecrit + Oral) / 2
$moyInfo = ($data['infoecritNote'] + $data['infooralNote']) / 2;

// 2. Moyenne Anglais = (Ecrit + Oral) / 2
$moyAng  = ($data['AnglecritNote'] + $data['AngloralNote']) / 2;

// 3. Moyenne Générale = (Moyenne Info * 2 + Moyenne Anglais) / 3
$moyenneGenerale = (($moyInfo * 2) + $moyAng) / 3;

// Détermination du statut
$estAdmis = ($moyenneGenerale >= 10);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon Résultat — Pigier CI</title>
    <link rel="stylesheet" href="bootstrap.min.css" type="text/css">
</head>
<body class="bg-light d-flex align-items-center justify-content-center min-vh-100">

<div class="card shadow-lg border-0 rounded-4" style="width:100%; max-width:500px;">
    <div class="card-header bg-white border-0 pt-4 text-center">
        <h5 class="text-muted mb-1">Candidat : <?= htmlspecialchars($data['MatCandidat']) ?></h5>
        <h4 class="fw-bold text-primary"><?= htmlspecialchars($data['NomCandidat'] . ' ' . $data['PrenCandidat']) ?></h4>
    </div>

    <div class="card-body p-5 text-center">
        <div class="mb-4">
            <?php if ($estAdmis): ?>
                <!-- Cas d'admission : On ne montre pas les notes -->
                <div class="display-1 mb-3">🎉</div>
                <h2 class="text-success fw-bold">ADMIS(E)</h2>
                <p class="text-muted">Félicitations ! Vous avez réussi le concours.</p>
            <?php else: ?>
                <!-- Cas de refus : Un lien devient visible pour voir les notes -->
                <div class="display-1 mb-3">😞</div>
                <h2 class="text-danger fw-bold">REFUSÉ(E)</h2>
                <p class="text-muted">Malheureusement, votre moyenne est insuffisante.</p>
                
                <div class="mt-4">
                    <a href="detailsnote.php" class="btn btn-outline-danger px-4">
                        Consulter mes notes
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="card-footer bg-light border-0 py-3 text-center">
        <a href="sortie.php" class="text-decoration-none text-secondary small">
            Quitter la session
        </a>
    </div>
</div>

</body>
</html>