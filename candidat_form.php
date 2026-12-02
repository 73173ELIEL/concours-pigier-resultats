<?php
require __DIR__ . '/includes/bootstrap.php';
require_admin();

$filieres = $config['concours']['filieres'];

// Mode édition si un matricule est passé en paramètre
$matEdit = isset($_GET['mat']) ? (string) $_GET['mat'] : null;
$edition = false;
$c = ['matricule' => '', 'nom' => '', 'prenoms' => '', 'date_naissance' => '', 'filiere' => array_key_first($filieres)];

if ($matEdit !== null) {
    $stmt = $cnx->prepare('SELECT * FROM candidats WHERE matricule = ?');
    $stmt->execute([$matEdit]);
    $existant = $stmt->fetch();
    if (!$existant) {
        flash('danger', 'Candidat introuvable.');
        redirect('candidats.php');
    }
    $c = $existant;
    $edition = true;
}

$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();

    $c['nom']            = mb_strtoupper(trim((string) ($_POST['nom'] ?? '')));
    $c['prenoms']        = trim((string) ($_POST['prenoms'] ?? ''));
    $c['date_naissance'] = (string) ($_POST['date_naissance'] ?? '');
    $c['filiere']        = (string) ($_POST['filiere'] ?? '');
    if (!$edition) {
        $c['matricule'] = strtoupper(trim((string) ($_POST['matricule'] ?? '')));
    }

    // Validation
    if (!preg_match('/^[A-Z0-9-]{3,15}$/', $c['matricule'])) {
        $erreurs['matricule'] = 'Matricule invalide (3 à 15 caractères : lettres, chiffres, tiret).';
    }
    if ($c['nom'] === '' || mb_strlen($c['nom']) > 50) {
        $erreurs['nom'] = 'Le nom est obligatoire (50 caractères max).';
    }
    if ($c['prenoms'] === '' || mb_strlen($c['prenoms']) > 80) {
        $erreurs['prenoms'] = 'Les prénoms sont obligatoires (80 caractères max).';
    }
    $d = DateTime::createFromFormat('Y-m-d', $c['date_naissance']);
    if (!$d || $d->format('Y-m-d') !== $c['date_naissance']) {
        $erreurs['date_naissance'] = 'Date de naissance invalide.';
    } else {
        $age = $d->diff(new DateTime())->y;
        if ($age < 14 || $age > 70) {
            $erreurs['date_naissance'] = 'La date de naissance semble incorrecte (âge entre 14 et 70 ans attendu).';
        }
    }
    if (!isset($filieres[$c['filiere']])) {
        $erreurs['filiere'] = 'Filière inconnue.';
    }

    if (!$erreurs) {
        try {
            if ($edition) {
                $stmt = $cnx->prepare('UPDATE candidats SET nom = ?, prenoms = ?, date_naissance = ?, filiere = ? WHERE matricule = ?');
                $stmt->execute([$c['nom'], $c['prenoms'], $c['date_naissance'], $c['filiere'], $c['matricule']]);
                flash('success', 'Candidat ' . $c['matricule'] . ' mis à jour.');
                redirect('candidats.php');
            } else {
                $stmt = $cnx->prepare('INSERT INTO candidats (matricule, nom, prenoms, date_naissance, filiere) VALUES (?, ?, ?, ?, ?)');
                $stmt->execute([$c['matricule'], $c['nom'], $c['prenoms'], $c['date_naissance'], $c['filiere']]);
                flash('success', 'Candidat ' . $c['matricule'] . ' enregistré. Vous pouvez saisir ses notes.');
                redirect('notes.php?mat=' . urlencode($c['matricule']));
            }
        } catch (PDOException $e) {
            if ((int) ($e->errorInfo[1] ?? 0) === 1062) {
                $erreurs['matricule'] = 'Ce matricule existe déjà.';
            } else {
                error_log($e->getMessage());
                $erreurs['global'] = 'Erreur lors de l\'enregistrement. Réessayez.';
            }
        }
    }
}

function invalid(array $erreurs, string $champ): string
{
    return isset($erreurs[$champ]) ? ' is-invalid' : '';
}

$pageTitle  = $edition ? 'Modifier un candidat' : 'Nouveau candidat';
$activePage = 'candidats';
require __DIR__ . '/includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <nav aria-label="Fil d'Ariane" class="mb-2">
            <ol class="breadcrumb small mb-0">
                <li class="breadcrumb-item"><a href="candidats.php">Candidats</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?= $edition ? e($c['matricule']) : 'Nouveau' ?></li>
            </ol>
        </nav>

        <div class="card shadow-sm border-0">
            <div class="card-header bg-body py-3">
                <h1 class="h5 mb-0 fw-bold text-brand"><?= e($pageTitle) ?></h1>
            </div>
            <div class="card-body p-4">
                <?php if (isset($erreurs['global'])): ?>
                    <div class="alert alert-danger"><?= e($erreurs['global']) ?></div>
                <?php endif; ?>

                <form method="post" novalidate>
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label for="matricule" class="form-label fw-semibold">Matricule</label>
                        <input type="text" id="matricule" name="matricule" value="<?= e($c['matricule']) ?>"
                               class="form-control font-monospace text-uppercase<?= invalid($erreurs, 'matricule') ?>"
                               placeholder="Ex : 2600111" maxlength="15" <?= $edition ? 'readonly' : 'required autofocus' ?>>
                        <?php if ($edition): ?><div class="form-text">Le matricule n'est pas modifiable.</div><?php endif; ?>
                        <div class="invalid-feedback"><?= e($erreurs['matricule'] ?? '') ?></div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nom" class="form-label fw-semibold">Nom</label>
                            <input type="text" id="nom" name="nom" value="<?= e($c['nom']) ?>" maxlength="50"
                                   class="form-control text-uppercase<?= invalid($erreurs, 'nom') ?>" required>
                            <div class="invalid-feedback"><?= e($erreurs['nom'] ?? '') ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="prenoms" class="form-label fw-semibold">Prénoms</label>
                            <input type="text" id="prenoms" name="prenoms" value="<?= e($c['prenoms']) ?>" maxlength="80"
                                   class="form-control<?= invalid($erreurs, 'prenoms') ?>" required>
                            <div class="invalid-feedback"><?= e($erreurs['prenoms'] ?? '') ?></div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="date_naissance" class="form-label fw-semibold">Date de naissance</label>
                            <input type="date" id="date_naissance" name="date_naissance" value="<?= e($c['date_naissance']) ?>"
                                   class="form-control<?= invalid($erreurs, 'date_naissance') ?>" required>
                            <div class="invalid-feedback"><?= e($erreurs['date_naissance'] ?? '') ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="filiere" class="form-label fw-semibold">Filière</label>
                            <select id="filiere" name="filiere" class="form-select<?= invalid($erreurs, 'filiere') ?>">
                                <?php foreach ($filieres as $code => $label): ?>
                                    <option value="<?= e($code) ?>"<?= $c['filiere'] === $code ? ' selected' : '' ?>><?= e($label) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback"><?= e($erreurs['filiere'] ?? '') ?></div>
                        </div>
                    </div>

                    <div class="d-flex gap-2 justify-content-end mt-3">
                        <a href="candidats.php" class="btn btn-outline-secondary">Annuler</a>
                        <button type="submit" class="btn btn-brand px-4"><?= $edition ? 'Enregistrer les modifications' : 'Enregistrer le candidat' ?></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
