<?php
/**
 * En-tête HTML commun.
 * Variables attendues : $pageTitle (string), $activePage (string, optionnel)
 */
$pageTitle  = $pageTitle ?? 'Concours PIGIER CI';
$activePage = $activePage ?? '';
$navItems = [
    'admin'     => ['admin.php', 'Tableau de bord'],
    'candidats' => ['candidats.php', 'Candidats'],
    'notes'     => ['notes.php', 'Saisie des notes'],
    'resultats' => ['resultats.php', 'Résultats'],
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> — Concours PIGIER CI</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-body-tertiary d-flex flex-column min-vh-100">

<?php if (is_admin()): ?>
<nav class="navbar navbar-expand-md navbar-dark bg-brand shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="admin.php">🎓 PIGIER CI <span class="fw-light opacity-75">· Admin</span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                aria-controls="mainNav" aria-expanded="false" aria-label="Menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto">
                <?php foreach ($navItems as $key => [$href, $label]): ?>
                    <li class="nav-item">
                        <a class="nav-link<?= $activePage === $key ? ' active' : '' ?>" href="<?= $href ?>"
                           <?= $activePage === $key ? 'aria-current="page"' : '' ?>><?= e($label) ?></a>
                    </li>
                <?php endforeach; ?>
            </ul>
            <form method="post" action="logout.php" class="d-flex">
                <?= csrf_field() ?>
                <button class="btn btn-outline-light btn-sm">Déconnexion</button>
            </form>
        </div>
    </div>
</nav>
<?php endif; ?>

<main class="flex-grow-1 py-4">
    <div class="container">
        <?= render_flashes() ?>
