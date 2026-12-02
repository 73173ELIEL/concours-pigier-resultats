<?php
require __DIR__ . '/includes/bootstrap.php';
require_admin();

$regles = $config['concours'];
$champs = [
    'info_ecrit'    => 'Informatique — écrit',
    'info_oral'     => 'Informatique — oral',
    'anglais_ecrit' => 'Anglais — écrit',
    'anglais_oral'  => 'Anglais — oral',
];

$mat     = (string) ($_POST['matricule'] ?? $_GET['mat'] ?? '');
$valeurs = array_fill_keys(array_keys($champs), '');
$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();

    $existe = $cnx->prepare('SELECT 1 FROM candidats WHERE matricule = ?');
    $existe->execute([$mat]);
    if (!$existe->fetchColumn()) {
        $erreurs['matricule'] = 'Veuillez choisir un candidat valide.';
    }

    $notes = [];
    foreach ($champs as $champ => $label) {
        $valeurs[$champ] = (string) ($_POST[$champ] ?? '');
        $n = valider_note($valeurs[$champ]);
        if ($n === null) {
            $erreurs[$champ] = 'Note comprise entre 0 et 20 obligatoire.';
        }
        $notes[$champ] = $n;
    }

    if (!$erreurs) {
        // Une seule ligne de notes par candidat : insertion ou mise à jour
        $stmt = $cnx->prepare('
            INSERT INTO notes (matricule, info_ecrit, info_oral, anglais_ecrit, anglais_oral)
            VALUES (:m, :ie, :io, :ae, :ao)
            ON DUPLICATE KEY UPDATE
                info_ecrit = VALUES(info_ecrit), info_oral = VALUES(info_oral),
                anglais_ecrit = VALUES(anglais_ecrit), anglais_oral = VALUES(anglais_oral)
        ');
        $stmt->execute([
            ':m'  => $mat,
            ':ie' => $notes['info_ecrit'],
            ':io' => $notes['info_oral'],
            ':ae' => $notes['anglais_ecrit'],
            ':ao' => $notes['anglais_oral'],
        ]);

        $m = calculer_moyennes($notes, $regles);
        flash('success', sprintf('Notes de %s enregistrées — moyenne générale %s/20 (%s).',
            $mat, fmt_note($m['generale']), $m['admis'] ? 'admis' : 'refusé'));
        redirect('notes.php?mat=' . urlencode($mat));
    }
} elseif ($mat !== '') {
    // Pré-remplissage si des notes existent déjà
    $stmt = $cnx->prepare('SELECT * FROM notes WHERE matricule = ?');
    $stmt->execute([$mat]);
    if ($exist = $stmt->fetch()) {
        foreach ($champs as $champ => $_) {
            $valeurs[$champ] = $exist[$champ];
        }
    }
}

$candidats = $cnx->query('
    SELECT c.matricule, c.nom, c.prenoms, n.matricule AS a_notes
    FROM candidats c LEFT JOIN notes n ON n.matricule = c.matricule
    ORDER BY (n.matricule IS NOT NULL), c.nom
')->fetchAll();

$dejaNote = false;
foreach ($candidats as $c) {
    if ($c['matricule'] === $mat && $c['a_notes']) {
        $dejaNote = true;
    }
}

$pageTitle  = 'Saisie des notes';
$activePage = 'notes';
require __DIR__ . '/includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-body py-3 d-flex justify-content-between align-items-center">
                <h1 class="h5 mb-0 fw-bold text-brand">Saisie des notes</h1>
                <span class="small text-body-secondary">Info ×<?= (int) $regles['coef_info'] ?> · Anglais ×<?= (int) $regles['coef_anglais'] ?></span>
            </div>
            <div class="card-body p-4">
                <?php if (!$candidats): ?>
                    <div class="alert alert-info mb-0">Aucun candidat inscrit. <a href="candidat_form.php">Ajouter un candidat</a>.</div>
                <?php else: ?>

                <!-- Sélection du candidat : recharge la page pour pré-remplir les notes existantes -->
                <form method="get" class="mb-4">
                    <label for="mat" class="form-label fw-semibold">Candidat</label>
                    <select id="mat" name="mat" class="form-select<?= isset($erreurs['matricule']) ? ' is-invalid' : '' ?>"
                            onchange="this.form.submit()">
                        <option value="">— Sélectionner un candidat —</option>
                        <?php foreach ($candidats as $c): ?>
                            <option value="<?= e($c['matricule']) ?>"<?= $c['matricule'] === $mat ? ' selected' : '' ?>>
                                <?= e($c['matricule'] . ' — ' . $c['nom'] . ' ' . $c['prenoms']) ?><?= $c['a_notes'] ? ' ✓' : '' ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback"><?= e($erreurs['matricule'] ?? '') ?></div>
                    <noscript><button class="btn btn-sm btn-outline-secondary mt-2">Charger</button></noscript>
                    <div class="form-text">Les candidats marqués ✓ ont déjà des notes : elles seront mises à jour.</div>
                </form>

                <?php if ($mat !== ''): ?>
                <form method="post" novalidate>
                    <?= csrf_field() ?>
                    <input type="hidden" name="matricule" value="<?= e($mat) ?>">

                    <?php if ($dejaNote): ?>
                        <div class="alert alert-warning py-2 small">Ce candidat a déjà des notes. Vous êtes en mode <strong>correction</strong>.</div>
                    <?php endif; ?>

                    <div class="row g-4">
                        <?php foreach ([['info', '💻 Informatique'], ['anglais', '🌍 Anglais']] as [$prefix, $titre]): ?>
                            <div class="col-md-6">
                                <h2 class="h6 text-body-secondary border-bottom pb-2"><?= $titre ?></h2>
                                <?php foreach (['ecrit' => 'Écrit', 'oral' => 'Oral'] as $type => $lib):
                                    $champ = $prefix . '_' . $type; ?>
                                    <label for="<?= $champ ?>" class="form-label mt-2"><?= $lib ?> <span class="text-body-secondary">/20</span></label>
                                    <input type="number" id="<?= $champ ?>" name="<?= $champ ?>" min="0" max="20" step="0.25"
                                           value="<?= e($valeurs[$champ]) ?>" required
                                           class="form-control note-input<?= isset($erreurs[$champ]) ? ' is-invalid' : '' ?>">
                                    <div class="invalid-feedback"><?= e($erreurs[$champ] ?? '') ?></div>
                                <?php endforeach; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="alert alert-light border mt-4 mb-0 d-flex justify-content-between align-items-center">
                        <span>Moyenne générale estimée</span>
                        <strong id="apercu" class="fs-5">—</strong>
                    </div>

                    <div class="d-flex gap-2 justify-content-end mt-4">
                        <a href="admin.php" class="btn btn-outline-secondary">Retour</a>
                        <button type="submit" class="btn btn-brand px-4"><?= $dejaNote ? 'Mettre à jour les notes' : 'Enregistrer les notes' ?></button>
                    </div>
                </form>
                <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
// Aperçu en direct de la moyenne générale (même formule que côté serveur)
(function () {
    const out = document.getElementById('apercu');
    if (!out) return;
    const ci = <?= (int) $regles['coef_info'] ?>, ca = <?= (int) $regles['coef_anglais'] ?>, seuil = <?= (float) $regles['seuil_admission'] ?>;
    const val = id => parseFloat(document.getElementById(id).value);
    function maj() {
        const v = ['info_ecrit', 'info_oral', 'anglais_ecrit', 'anglais_oral'].map(val);
        if (v.some(n => isNaN(n) || n < 0 || n > 20)) { out.textContent = '—'; out.className = 'fs-5'; return; }
        const g = (((v[0] + v[1]) / 2) * ci + ((v[2] + v[3]) / 2) * ca) / (ci + ca);
        out.textContent = g.toFixed(2).replace('.', ',') + ' / 20 · ' + (g >= seuil ? 'Admis' : 'Refusé');
        out.className = 'fs-5 ' + (g >= seuil ? 'text-success' : 'text-danger');
    }
    document.querySelectorAll('.note-input').forEach(i => i.addEventListener('input', maj));
    maj();
})();
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
