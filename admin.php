<?php
require __DIR__ . '/includes/bootstrap.php';
require_admin();

$regles = $config['concours'];
$moy    = sql_moyenne($regles);
$seuil  = (float) $regles['seuil_admission'];

$stats = $cnx->query("
    SELECT
        (SELECT COUNT(*) FROM candidats)                                  AS total,
        (SELECT COUNT(*) FROM notes)                                      AS notes,
        (SELECT COUNT(*) FROM notes n WHERE $moy >= $seuil)               AS admis,
        (SELECT ROUND(AVG($moy), 2) FROM notes n)                         AS moyenne,
        (SELECT ROUND(MAX($moy), 2) FROM notes n)                         AS meilleure
")->fetch();

$total     = (int) $stats['total'];
$avecNotes = (int) $stats['notes'];
$admis     = (int) $stats['admis'];
$refuses   = $avecNotes - $admis;
$sansNotes = $total - $avecNotes;
$taux      = $avecNotes > 0 ? round($admis / $avecNotes * 100) : 0;

// Répartition par filière
$parFiliere = $cnx->query("
    SELECT c.filiere,
           COUNT(*) AS inscrits,
           COUNT(n.matricule) AS notes,
           SUM(CASE WHEN n.matricule IS NOT NULL AND $moy >= $seuil THEN 1 ELSE 0 END) AS admis
    FROM candidats c
    LEFT JOIN notes n ON n.matricule = c.matricule
    GROUP BY c.filiere
    ORDER BY c.filiere
")->fetchAll();

$pageTitle  = 'Tableau de bord';
$activePage = 'admin';
require __DIR__ . '/includes/header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
    <div>
        <h1 class="h3 fw-bold text-brand mb-0">Tableau de bord</h1>
        <p class="text-body-secondary mb-0">Session <?= e($regles['annee']) ?> · seuil d'admission <?= e($seuil) ?>/20</p>
    </div>
    <a href="candidat_form.php" class="btn btn-brand">+ Nouveau candidat</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card stat-card shadow-sm h-100"><div class="card-body">
            <div class="stat-value text-primary"><?= $total ?></div>
            <div class="text-body-secondary fw-semibold">Candidats inscrits</div>
        </div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card stat-card warning shadow-sm h-100"><div class="card-body">
            <div class="stat-value text-warning"><?= $avecNotes ?></div>
            <div class="text-body-secondary fw-semibold">Notes saisies</div>
            <?php if ($sansNotes > 0): ?>
                <a href="notes.php" class="small"><?= $sansNotes ?> en attente →</a>
            <?php endif; ?>
        </div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card stat-card success shadow-sm h-100"><div class="card-body">
            <div class="stat-value text-success"><?= $admis ?></div>
            <div class="text-body-secondary fw-semibold">Admis (<?= $taux ?> %)</div>
        </div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card stat-card danger shadow-sm h-100"><div class="card-body">
            <div class="stat-value text-danger"><?= $refuses ?></div>
            <div class="text-body-secondary fw-semibold">Refusés</div>
        </div></div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-7">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-body fw-semibold">Répartition par filière</div>
            <div class="card-body">
                <?php if (!$parFiliere): ?>
                    <p class="text-body-secondary mb-0">Aucun candidat inscrit pour le moment.</p>
                <?php endif; ?>
                <?php foreach ($parFiliere as $f):
                    $pct = $f['notes'] > 0 ? round($f['admis'] / $f['notes'] * 100) : 0; ?>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="fw-semibold"><?= e($regles['filieres'][$f['filiere']] ?? $f['filiere']) ?></span>
                            <span class="text-body-secondary"><?= (int) $f['admis'] ?> admis / <?= (int) $f['notes'] ?> évalués · <?= (int) $f['inscrits'] ?> inscrits</span>
                        </div>
                        <div class="progress progress-thin" role="progressbar" aria-label="Taux de réussite <?= e($f['filiere']) ?>"
                             aria-valuenow="<?= $pct ?>" aria-valuemin="0" aria-valuemax="100">
                            <div class="progress-bar bg-success" style="width: <?= $pct ?>%"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-body fw-semibold">Indicateurs</div>
            <ul class="list-group list-group-flush">
                <li class="list-group-item d-flex justify-content-between">
                    <span>Moyenne générale du concours</span>
                    <strong><?= $stats['moyenne'] !== null ? fmt_note($stats['moyenne']) : '—' ?></strong>
                </li>
                <li class="list-group-item d-flex justify-content-between">
                    <span>Meilleure moyenne</span>
                    <strong><?= $stats['meilleure'] !== null ? fmt_note($stats['meilleure']) : '—' ?></strong>
                </li>
                <li class="list-group-item d-flex justify-content-between">
                    <span>Coefficients</span>
                    <strong>Info ×<?= (int) $regles['coef_info'] ?> · Anglais ×<?= (int) $regles['coef_anglais'] ?></strong>
                </li>
            </ul>
        </div>
    </div>
</div>

<div class="row g-3">
    <?php
    $actions = [
        ['candidat_form.php', '👤', 'Nouveau candidat', 'Inscrire un candidat au concours'],
        ['notes.php', '📝', 'Saisie des notes', 'Saisir ou corriger les notes d\'informatique et d\'anglais'],
        ['candidats.php', '🗂️', 'Gestion des candidats', 'Rechercher, modifier ou supprimer un candidat'],
        ['resultats.php', '🏆', 'Résultats & classement', 'Classement général, export CSV et impression'],
    ];
    foreach ($actions as [$href, $icon, $title, $desc]): ?>
        <div class="col-sm-6 col-lg-3">
            <a href="<?= $href ?>" class="card action-card shadow-sm border-0 h-100 text-decoration-none text-reset">
                <div class="card-body text-center">
                    <div class="action-icon mb-2"><?= $icon ?></div>
                    <h2 class="h6 fw-bold text-brand"><?= e($title) ?></h2>
                    <p class="small text-body-secondary mb-0"><?= e($desc) ?></p>
                </div>
            </a>
        </div>
    <?php endforeach; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
