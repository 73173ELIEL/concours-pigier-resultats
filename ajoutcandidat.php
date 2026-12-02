<?php
session_start();
if (!isset($_SESSION['admin'])) { header('Location: index.php'); exit; }

require('connexion.php');
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CORRECTION : Les noms dans $_POST doivent correspondre EXACTEMENT aux 'name' du formulaire plus bas
    $mat   = strtoupper(trim($_POST['matricule'])); // correspond à name="matricule"
    $nom   = strtoupper(trim($_POST['nom']));       // correspond à name="nom"
    $pren  = trim($_POST['prenoms']);               // correspond à name="prenoms"
    $date  = $_POST['date_naiss'];                  // correspond à name="date_naiss"
    $fil   = $_POST['filiere'];                     // correspond à name="filiere"

    try {
        // On insère dans la table 'candidtas' (avec ta faute de frappe d'origine)
        $sql = "INSERT INTO candidtas (MatCandidat, NomCandidat, PrenCandidat, DateNaissCandidat, FiliereCandidat) 
                VALUES (?, ?, ?, ?, ?)";
        $stmt = $cnx->prepare($sql);
        $stmt->execute([$mat, $nom, $pren, $date, $fil]);
        $message = "<div class='alert alert-success fw-bold'>✅ Candidat ajouté avec succès !</div>";
    } catch (PDOException $e) {
        $message = "<div class='alert alert-danger'>❌ Erreur SQL : " . $e->getMessage() . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajout Candidat — Admin</title>
    <link rel="stylesheet" href="bootstrap.min.css" type="text/css">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary mb-4 shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="admin.php">⬅ Retour au Tableau de bord</a>
    </div>
</nav>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card shadow border-0 rounded-3">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold text-primary">Enregistrer un nouveau candidat</h5>
                </div>
                <div class="card-body p-4">
                    <?= $message ?>
                    
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Matricule</label>
                            <input type="text" name="matricule" class="form-control" placeholder="Ex: PIG-2026-001" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Nom</label>
                                <input type="text" name="nom" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Prénoms</label>
                                <input type="text" name="prenoms" class="form-control" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Date de naissance</label>
                            <input type="date" name="date_naiss" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Filière</label>
                            <select name="filiere" class="form-select">
                                <option value="RGL">RGL (Génie Logiciel)</option>
                                <option value="IDA">IDA</option>
                                <option value="RHCOM">RHCOM</option>
                            </select>
                        </div>

                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-primary btn-lg">Enregistrer le candidat</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>