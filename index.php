<?php
require __DIR__ . '/includes/bootstrap.php';

// Déjà connecté ? On redirige directement.
if (is_admin()) {
    redirect('admin.php');
}
if (!empty($_SESSION['matricule'])) {
    redirect('resultat.php');
}

$erreur = '';
$mode   = ($_POST['mode'] ?? $_GET['mode'] ?? 'candidat') === 'admin' ? 'admin' : 'candidat';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();

    if ($mode === 'admin') {
        $login = trim((string) ($_POST['login'] ?? ''));
        $mdp   = (string) ($_POST['mdp'] ?? '');

        if ($login === $config['admin']['login'] && password_verify($mdp, $config['admin']['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['admin'] = true;
            redirect('admin.php');
        }
        $erreur = 'Identifiant ou mot de passe administrateur incorrect.';
    } else {
        $matricule = strtoupper(trim((string) ($_POST['matricule'] ?? '')));
        $naissance = (string) ($_POST['date_naissance'] ?? '');

        if ($matricule === '' || $naissance === '') {
            $erreur = 'Veuillez renseigner votre matricule et votre date de naissance.';
        } else {
            // Le candidat s'authentifie avec son matricule + sa date de naissance
            $stmt = $cnx->prepare('SELECT matricule FROM candidats WHERE matricule = ? AND date_naissance = ?');
            $stmt->execute([$matricule, $naissance]);
            if ($stmt->fetchColumn()) {
                session_regenerate_id(true);
                $_SESSION['matricule'] = $matricule;
                redirect('resultat.php');
            }
            $erreur = 'Matricule ou date de naissance incorrect.';
        }
    }
}

$annee = $config['concours']['annee'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion — Concours PIGIER CI</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="login-hero min-vh-100 d-flex align-items-center justify-content-center p-3">

<div class="card shadow-lg border-0 rounded-4 w-100" style="max-width: 440px;">
    <div class="card-body p-4 p-sm-5">
        <div class="text-center mb-4">
            <div class="display-5">🎓</div>
            <h1 class="h4 fw-bold text-brand mb-1">PIGIER CI</h1>
            <p class="text-body-secondary mb-2">Résultats du concours d'entrée</p>
            <span class="badge text-bg-warning">Session <?= e($annee) ?></span>
        </div>

        <?= render_flashes() ?>
        <?php if ($erreur): ?>
            <div class="alert alert-danger" role="alert"><?= e($erreur) ?></div>
        <?php endif; ?>

        <ul class="nav nav-pills nav-fill mb-4" role="tablist">
            <li class="nav-item">
                <a class="nav-link<?= $mode === 'candidat' ? ' active' : '' ?>" href="?mode=candidat">Candidat</a>
            </li>
            <li class="nav-item">
                <a class="nav-link<?= $mode === 'admin' ? ' active' : '' ?>" href="?mode=admin">Administration</a>
            </li>
        </ul>

        <form method="post" novalidate>
            <?= csrf_field() ?>
            <input type="hidden" name="mode" value="<?= e($mode) ?>">

            <?php if ($mode === 'admin'): ?>
                <div class="mb-3">
                    <label for="login" class="form-label fw-semibold">Identifiant</label>
                    <input type="text" class="form-control" id="login" name="login" autocomplete="username"
                           value="<?= e($_POST['login'] ?? '') ?>" required autofocus>
                </div>
                <div class="mb-4">
                    <label for="mdp" class="form-label fw-semibold">Mot de passe</label>
                    <input type="password" class="form-control" id="mdp" name="mdp" autocomplete="current-password" required>
                </div>
            <?php else: ?>
                <div class="mb-3">
                    <label for="matricule" class="form-label fw-semibold">Matricule</label>
                    <input type="text" class="form-control text-uppercase" id="matricule" name="matricule"
                           placeholder="Ex : 2600101" value="<?= e($_POST['matricule'] ?? '') ?>" required autofocus>
                </div>
                <div class="mb-4">
                    <label for="date_naissance" class="form-label fw-semibold">Date de naissance</label>
                    <input type="date" class="form-control" id="date_naissance" name="date_naissance" required>
                    <div class="form-text">Sert de mot de passe pour consulter votre résultat.</div>
                </div>
            <?php endif; ?>

            <button type="submit" class="btn btn-brand w-100 fw-semibold py-2">Se connecter</button>
        </form>

        <details class="mt-4 small text-body-secondary">
            <summary>Comptes de démonstration</summary>
            <ul class="mt-2 mb-0">
                <li>Admin : <code>admin</code> / <code>admin</code></li>
                <li>Candidat admis : <code>2600101</code> — né le 21/07/2004</li>
                <li>Candidat refusé : <code>2600107</code> — né le 09/02/2005</li>
            </ul>
        </details>
    </div>
</div>

</body>
</html>
