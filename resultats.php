<?php
require __DIR__ . '/includes/bootstrap.php';
require_admin();

$regles = $config['concours'];
$seuil  = (float) $regles['seuil_admission'];
$moy    = sql_moyenne($regles);

$filiere = (string) ($_GET['filiere'] ?? '');
$statut  = (string) ($_GET['statut'] ?? '');

$where  = [];
$params = [];
if (isset($regles['filieres'][$filiere])) {
    $where[]  = 'c.filiere = ?';
    $params[] = $filiere;
}
if ($statut === 'admis') {
    $where[] = "$moy >= $seuil";
} elseif ($statut === 'refuses') {
    $where[] = "$moy < $seuil";
}

$sql = "SELECT c.matricule, c.nom, c.prenoms, c.filiere,
               n.info_ecrit, n.info_oral, n.anglais_ecrit, n.anglais_oral,
               $moy AS moyenne
        FROM candidats c
        INNER JOIN notes n ON n.matricule = c.matricule"
    . ($where ? ' WHERE ' . implode(' AND ', $where) : '')
    . ' ORDER BY moyenne DESC, c.nom';
$stmt = $cnx->prepare($sql);
$stmt->execute($params);
$lignes = $stmt->fetchAll();

// Export CSV (séparateur « ; » pour ouverture directe dans Excel FR)
if (($_GET['export'] ?? '') === 'csv') {
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="resultats-concours-' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    fwrite($out, "\xEF\xBB\xBF"); // BOM UTF-8 pour Excel
    fputcsv($out, ['Rang', 'Matricule', 'Nom', 'Prénoms', 'Filière', 'Info écrit', 'Info oral',
        'Anglais écrit', 'Anglais oral', 'Moy. info', 'Moy. anglais', 'Moy. générale', 'Décision'], ';');
    foreach ($lignes as $i => $l) {
        $m = calculer_moyennes($l, $regles);
        fputcsv($out, [
            $i + 1, $l['matricule'], $l['nom'], $l['prenoms'], $l['filiere'],
            fmt_note($l['info_ecrit']), fmt_note($l['info_oral']), fmt_note($l['anglais_ecrit']), fmt_note($l['anglais_oral']),
            fmt_note($m['info']), fmt_note($m['anglais']), fmt_note($m['generale']),
            $m['admis'] ? 'ADMIS' : 'REFUSÉ',
        ], ';');
    }
    fclose($out);
    exit;
}

$pageTitle  = 'Résultats';
$activePage = 'resultats';
require __DIR__ . '/includes/header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
        <h1 class="h3 fw-bold text-brand mb-0">Résultats & classement</h1>
        <p class="text-body-secondary mb-0">Session <?= e($regles['annee']) ?> · <?= count($lignes) ?> candidat(s) classé(s)</p>
    </div>
    <div class="d-flex gap-2 no-print">
        <a href="?<?= e(http_build_query(['filiere' => $filiere, 'statut' => $statut, 'export' => 'csv'])) ?>" class="btn btn-outline-success">⬇ Export CSV</a>
        <button type="button" onclick="window.print()" class="btn btn-outline-secondary">🖨 Imprimer</button>
    </div>
</div>

<form class="row g-2 mb-3 no-print" method="get">
    <div class="col-6 col-md-4">
        <select name="filiere" class="form-select" aria-label="Filière" onchange="this.form.submit()">
            <option value="">Toutes les filières</option>
            <?php foreach ($regles['filieres'] as $code => $label): ?>
                <option value="<?= e($code) ?>"<?= $filiere === $code ? ' selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-6 col-md-3">
        <select name="statut" class="form-select" aria-label="Décision" onchange="this.form.submit()">
            <option value="">Toutes décisions</option>
            <option value="admis"<?= $statut === 'admis' ? ' selected' : '' ?>>Admis</option>
            <option value="refuses"<?= $statut === 'refuses' ? ' selected' : '' ?>>Refusés</option>
        </select>
    </div>
    <noscript><div class="col-md-2"><button class="btn btn-outline-primary">Filtrer</button></div></noscript>
</form>

<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover mb-0 text-nowrap">
            <thead class="table-light">
                <tr>
                    <th class="text-center">Rang</th>
                    <th>Candidat</th>
                    <th>Filière</th>
                    <th class="text-center">Moy. info <small class="text-body-secondary">×<?= (int) $regles['coef_info'] ?></small></th>
                    <th class="text-center">Moy. anglais <small class="text-body-secondary">×<?= (int) $regles['coef_anglais'] ?></small></th>
                    <th class="text-center">Moy. générale</th>
                    <th class="text-center">Décision</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$lignes): ?>
                <tr><td colspan="7" class="text-center text-body-secondary py-4">Aucun résultat pour ces critères.</td></tr>
            <?php endif; ?>
            <?php foreach ($lignes as $i => $l):
                $m = calculer_moyennes($l, $regles); ?>
                <tr>
                    <td class="text-center fw-bold"><?= $i < 3 ? ['🥇', '🥈', '🥉'][$i] : $i + 1 ?></td>
                    <td>
                        <div class="fw-semibold"><?= e($l['nom'] . ' ' . $l['prenoms']) ?></div>
                        <div class="small text-body-secondary font-monospace"><?= e($l['matricule']) ?></div>
                    </td>
                    <td><?= e($l['filiere']) ?></td>
                    <td class="text-center"><?= fmt_note($m['info']) ?></td>
                    <td class="text-center"><?= fmt_note($m['anglais']) ?></td>
                    <td class="text-center fw-bold"><?= fmt_note($m['generale']) ?></td>
                    <td class="text-center">
                        <span class="badge <?= $m['admis'] ? 'text-bg-success' : 'text-bg-danger' ?>"><?= $m['admis'] ? 'ADMIS' : 'REFUSÉ' ?></span>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
