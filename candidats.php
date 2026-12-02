<?php
require __DIR__ . '/includes/bootstrap.php';
require_admin();

$regles = $config['concours'];

// Suppression (POST + CSRF). Les notes sont supprimées en cascade (clé étrangère).
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['supprimer'])) {
    check_csrf();
    $stmt = $cnx->prepare('DELETE FROM candidats WHERE matricule = ?');
    $stmt->execute([(string) $_POST['supprimer']]);
    flash($stmt->rowCount() ? 'success' : 'danger',
        $stmt->rowCount() ? 'Candidat supprimé.' : 'Candidat introuvable.');
    redirect('candidats.php');
}

// Recherche et filtre
$q       = trim((string) ($_GET['q'] ?? ''));
$filiere = (string) ($_GET['filiere'] ?? '');

$where  = [];
$params = [];
if ($q !== '') {
    $where[]  = '(c.matricule LIKE ? OR c.nom LIKE ? OR c.prenoms LIKE ?)';
    $like     = '%' . $q . '%';
    array_push($params, $like, $like, $like);
}
if (isset($regles['filieres'][$filiere])) {
    $where[]  = 'c.filiere = ?';
    $params[] = $filiere;
}

$moy = sql_moyenne($regles);
$sql = "SELECT c.*, n.matricule AS a_notes, $moy AS moyenne
        FROM candidats c
        LEFT JOIN notes n ON n.matricule = c.matricule"
    . ($where ? ' WHERE ' . implode(' AND ', $where) : '')
    . ' ORDER BY c.nom, c.prenoms';
$stmt = $cnx->prepare($sql);
$stmt->execute($params);
$candidats = $stmt->fetchAll();

$pageTitle  = 'Candidats';
$activePage = 'candidats';
require __DIR__ . '/includes/header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
        <h1 class="h3 fw-bold text-brand mb-0">Candidats</h1>
        <p class="text-body-secondary mb-0"><?= count($candidats) ?> résultat(s)</p>
    </div>
    <a href="candidat_form.php" class="btn btn-brand">+ Nouveau candidat</a>
</div>

<form class="row g-2 mb-3" method="get" role="search">
    <div class="col-md-6">
        <input type="search" name="q" value="<?= e($q) ?>" class="form-control" placeholder="Rechercher par matricule, nom ou prénoms…" aria-label="Rechercher">
    </div>
    <div class="col-8 col-md-4">
        <select name="filiere" class="form-select" aria-label="Filière">
            <option value="">Toutes les filières</option>
            <?php foreach ($regles['filieres'] as $code => $label): ?>
                <option value="<?= e($code) ?>"<?= $filiere === $code ? ' selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-4 col-md-2 d-grid">
        <button class="btn btn-outline-primary">Filtrer</button>
    </div>
</form>

<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Matricule</th>
                    <th>Nom & prénoms</th>
                    <th class="d-none d-md-table-cell">Naissance</th>
                    <th>Filière</th>
                    <th>Statut</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$candidats): ?>
                <tr><td colspan="6" class="text-center text-body-secondary py-4">Aucun candidat trouvé.</td></tr>
            <?php endif; ?>
            <?php foreach ($candidats as $c): ?>
                <tr>
                    <td class="font-monospace"><?= e($c['matricule']) ?></td>
                    <td><span class="fw-semibold"><?= e($c['nom']) ?></span> <?= e($c['prenoms']) ?></td>
                    <td class="d-none d-md-table-cell"><?= e(date('d/m/Y', strtotime($c['date_naissance']))) ?></td>
                    <td><span class="badge text-bg-light border"><?= e($c['filiere']) ?></span></td>
                    <td>
                        <?php if (!$c['a_notes']): ?>
                            <a href="notes.php?mat=<?= urlencode($c['matricule']) ?>" class="badge text-bg-secondary text-decoration-none">Notes à saisir</a>
                        <?php elseif ($c['moyenne'] >= $regles['seuil_admission']): ?>
                            <span class="badge text-bg-success">Admis · <?= fmt_note($c['moyenne']) ?></span>
                        <?php else: ?>
                            <span class="badge text-bg-danger">Refusé · <?= fmt_note($c['moyenne']) ?></span>
                        <?php endif; ?>
                    </td>
                    <td class="text-end text-nowrap">
                        <a href="notes.php?mat=<?= urlencode($c['matricule']) ?>" class="btn btn-sm btn-outline-primary" title="Notes">📝</a>
                        <a href="candidat_form.php?mat=<?= urlencode($c['matricule']) ?>" class="btn btn-sm btn-outline-warning" title="Modifier">✏️</a>
                        <form method="post" class="d-inline"
                              onsubmit="return confirm('Supprimer <?= e(addslashes($c['nom'] . ' ' . $c['prenoms'])) ?> et ses notes ? Cette action est irréversible.');">
                            <?= csrf_field() ?>
                            <button name="supprimer" value="<?= e($c['matricule']) ?>" class="btn btn-sm btn-outline-danger" title="Supprimer">🗑️</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
