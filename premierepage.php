<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Concours PIGIER CI — Connexion</title>
    <link rel="stylesheet" href="bootstrap.min.css" type="text/css">
</head>
<body class="bg-light min-vh-100 d-flex align-items-center justify-content-center">

<div class="card shadow-lg border-0 rounded-4" style="width:100%;max-width:420px;">

    <div class="card-header bg-primary text-white text-center py-4">
        <div class="fs-1 mb-2">🎓</div>
        <h4 class="fw-bold mb-0">PIGIER CI</h4>
        <small class="opacity-75">Résultats de Concours</small><br>
        <span class="badge bg-warning text-dark mt-2">Année 2025–2026</span>
    </div>

    <div class="card-body p-4">

        <?php if (!empty($erreur)): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($erreur) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">

            <div class="mb-3">
                <label class="form-label fw-semibold">Identifiant / Matricule</label>
                <input type="text"
                       class="form-control"
                       name="login"
                       placeholder="Entrez votre identifiant"
                       value="<?= htmlspecialchars($_POST['login'] ?? '') ?>"
                       required>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Mot de passe</label>
                <input type="password"
                       class="form-control"
                       name="mdp"
                       placeholder="Entrez votre mot de passe"
                       required>
            </div>

            <button type="submit" class="btn btn-primary w-100 fw-semibold">
                Se connecter
            </button>

        </form>

        <div class="alert alert-info mt-4 mb-0 small">
            <strong>Admin :</strong> login <code>admin</code> / mdp <code>admin</code><br>
            <strong>Candidat :</strong> entrez votre matricule
        </div>

    </div>
</div>
<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login']);
    $mdp   = trim($_POST['mdp']);

    if ($login === 'admin' && $mdp === 'admin') {
        $_SESSION['admin'] = true;
        header('Location: admin.php');
        exit;
    } elseif ($login !== '' && $mdp !== '') {
        $_SESSION['matricule'] = strtoupper($login);
        header('Location: resultat.php');
        exit;
    } else {
        $erreur = "Veuillez remplir tous les champs.";
    }
}