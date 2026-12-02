<?php
session_start();
// Sécurité obligatoire tout en haut
if (!isset($_SESSION['admin'])) { 
    header('Location: premierepage.php'); 
    exit; 
}

require('connexion.php');

// Candidats enregistrés
$req1 = $cnx->query("SELECT * FROM candidtas");
$total_candidats = $req1->rowCount();

// Notes saisies = nombre de CANDIDATS distincts ayant au moins une note
$req2 = $cnx->query("SELECT COUNT(DISTINCT MatCandidat) AS nb FROM note");
$row2 = $req2->fetch(PDO::FETCH_ASSOC);
$total_notes = $row2['nb'];

// Admis : candidats distincts avec moyenne >= 10
$req3 = $cnx->query("
    SELECT COUNT(DISTINCT MatCandidat) AS nb FROM note
    WHERE (
        ((infoecritNote + infooralNote) / 2 * 2)
        +
        ((AnglecritNote + AngloralNote) / 2)
    ) / 3 >= 10
");
$row3 = $req3->fetch(PDO::FETCH_ASSOC);
$total_admis = $row3['nb'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tableau de bord — Admin</title>
    <link rel="stylesheet" href="bootstrap.min.css" type="text/css">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary px-4 shadow-sm">
    <span class="navbar-brand fw-bold fs-5">🎓 PIGIER CI — Administration</span>
    <a href="sortie.php" class="btn btn-outline-light btn-sm">Déconnexion</a>
</nav>

<div class="container mt-5">

    <div class="mb-4">
        <h4 class="fw-bold text-primary">Tableau de bord</h4>
        <p class="text-muted">Bienvenue, Administrateur</p>
    </div>

    <div class="row text-center mb-5">
        <div class="col-4">
            <div class="card p-3 shadow-sm">
                <div class="fs-1 fw-bold text-primary"><?= $total_candidats ?></div>
                <p class="text-muted mb-0 fw-semibold">Candidats enregistrés</p>
            </div>
        </div>
        <div class="col-4">
            <div class="card p-3 shadow-sm">
                <div class="fs-1 fw-bold text-warning"><?= $total_notes ?></div>
                <p class="text-muted mb-0 fw-semibold">Notes saisies</p>
            </div>
        </div>
        <div class="col-4">
            <div class="card p-3 shadow-sm">
                <div class="fs-1 fw-bold text-success"><?= $total_admis ?></div>
                <p class="text-muted mb-0 fw-semibold">Admis (moy ≥ 10)</p>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-center p-4">
                <div class="fs-1 mb-2">👤</div>
                <h5 class="fw-bold text-primary">Nouveau Candidat</h5>
                <p class="text-muted small">Enregistrer un candidat au concours</p>
                <a href="ajoutcandidat.php" class="btn btn-primary btn-sm">Accéder</a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-center p-4">
                <div class="fs-1 mb-2">📝</div>
                <h5 class="fw-bold text-primary">Saisie des Notes</h5>
                <p class="text-muted small">Saisir les notes d'informatique et d'anglais</p>
                <a href="saisiedenote.php" class="btn btn-primary btn-sm">Accéder</a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-center p-4">
                <div class="fs-1 mb-2">⚙️</div>
                <h5 class="fw-bold text-primary">Gestion Candidats</h5>
                <p class="text-muted small">Modifier ou supprimer un candidat inscrit</p>
                <a href="listecandidats.php" class="btn btn-warning btn-sm text-dark fw-bold">Modifier / Supprimer</a>
            </div>
        </div>
    </div>

</div>

</body>
</html>