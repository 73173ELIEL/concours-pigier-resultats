<?php
require __DIR__ . '/includes/bootstrap.php';
$mat = require_candidat();

$regles = $config['concours'];

$stmt = $cnx->prepare('SELECT c.*, n.info_ecrit, n.info_oral, n.anglais_ecrit, n.anglais_oral, n.matricule AS a_notes
                       FROM candidats c LEFT JOIN notes n ON n.matricule = c.matricule
                       WHERE c.matricule = ?');
$stmt->execute([$mat]);
$data = $stmt->fetch();

if (!$data) {
    // Le candidat a été supprimé entre-temps
    redirect('logout.php');
}

$m = $data['a_notes'] ? calculer_moyennes($data, $regles) : null;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mon résultat — Concours PIGIER CI</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="login-hero min-vh-100 d-flex align-items-center justify-content-center p-3">

<div class="card shadow-lg border-0 rounded-4 w-100" style="max-width: 500px;">
    <div class="card-header bg-body border-0 pt-4 text-center">
        <p class="text-body-secondary mb-1 font-monospace"><?= e($data['matricule']) ?> · <?= e($data['filiere']) ?></p>
        <h1 class="h4 fw-bold text-brand mb-0"><?= e($data['nom'] . ' ' . $data['prenoms']) ?></h1>
    </div>

    <div class="card-body p-4 p-sm-5 text-center">
        <?php if ($m === null): ?>
            <div class="result-emoji mb-3">⏳</div>
            <h2 class="h3 fw-bold text-warning">Résultat en attente</h2>
            <p class="text-body-secondary mb-0">Vos notes n'ont pas encore été publiées. Revenez plus tard.</p>
        <?php elseif ($m['admis']): ?>
            <div class="result-emoji mb-3">🎉</div>
            <h2 class="h2 fw-bold text-success">ADMIS(E)</h2>
            <p class="text-body-secondary mb-0">Félicitations ! Vous avez réussi le concours d'entrée.</p>
        <?php else: ?>
            <div class="result-emoji mb-3">😞</div>
            <h2 class="h2 fw-bold text-danger">REFUSÉ(E)</h2>
            <p class="text-body-secondary">Votre moyenne est inférieure à <?= e($regles['seuil_admission']) ?>/20.</p>
            <a href="releve.php" class="btn btn-outline-danger px-4 mt-2">Consulter mon relevé de notes</a>
        <?php endif; ?>
    </div>

    <div class="card-footer bg-body-tertiary border-0 py-3 text-center">
        <form method="post" action="logout.php" class="d-inline">
            <?= csrf_field() ?>
            <button class="btn btn-link btn-sm text-secondary text-decoration-none">Quitter la session</button>
        </form>
    </div>
</div>

</body>
</html>
