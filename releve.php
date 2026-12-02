<?php
require __DIR__ . '/includes/bootstrap.php';
$mat = require_candidat();

$regles = $config['concours'];

$stmt = $cnx->prepare('SELECT * FROM candidats c INNER JOIN notes n ON n.matricule = c.matricule WHERE c.matricule = ?');
$stmt->execute([$mat]);
$data = $stmt->fetch();

if (!$data) {
    redirect('resultat.php');
}

$m = calculer_moyennes($data, $regles);

// Règle du concours : seuls les candidats refusés consultent le détail de leurs notes
if ($m['admis']) {
    redirect('resultat.php');
}

$pageTitle = 'Relevé de notes';
require __DIR__ . '/includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-danger text-white py-3">
                <h1 class="h5 mb-0 fw-bold">Relevé de notes détaillé</h1>
            </div>
            <div class="card-body p-4">
                <dl class="row mb-0">
                    <dt class="col-sm-3">Candidat</dt><dd class="col-sm-9"><?= e($data['nom'] . ' ' . $data['prenoms']) ?></dd>
                    <dt class="col-sm-3">Matricule</dt><dd class="col-sm-9 font-monospace"><?= e($data['matricule']) ?></dd>
                    <dt class="col-sm-3">Filière</dt><dd class="col-sm-9"><?= e($regles['filieres'][$data['filiere']] ?? $data['filiere']) ?></dd>
                </dl>
                <hr>

                <div class="table-responsive">
                    <table class="table table-bordered text-center align-middle">
                        <thead class="table-light">
                            <tr><th>Épreuve</th><th>Coef.</th><th>Écrit</th><th>Oral</th><th>Moyenne /20</th></tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="fw-semibold">Informatique</td>
                                <td><?= (int) $regles['coef_info'] ?></td>
                                <td><?= fmt_note($data['info_ecrit']) ?></td>
                                <td><?= fmt_note($data['info_oral']) ?></td>
                                <td class="table-info fw-semibold"><?= fmt_note($m['info']) ?></td>
                            </tr>
                            <tr>
                                <td class="fw-semibold">Anglais</td>
                                <td><?= (int) $regles['coef_anglais'] ?></td>
                                <td><?= fmt_note($data['anglais_ecrit']) ?></td>
                                <td><?= fmt_note($data['anglais_oral']) ?></td>
                                <td class="table-info fw-semibold"><?= fmt_note($m['anglais']) ?></td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr class="table-dark">
                                <td colspan="4" class="text-end fw-bold">MOYENNE GÉNÉRALE</td>
                                <td class="fw-bold"><?= fmt_note($m['generale']) ?></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <p class="small text-body-secondary">
                    Moyenne générale = (moyenne informatique × <?= (int) $regles['coef_info'] ?> + moyenne anglais × <?= (int) $regles['coef_anglais'] ?>)
                    / <?= (int) ($regles['coef_info'] + $regles['coef_anglais']) ?>. Seuil d'admission : <?= e($regles['seuil_admission']) ?>/20.
                </p>

                <div class="d-flex flex-wrap gap-2 justify-content-center mt-4 no-print">
                    <a href="resultat.php" class="btn btn-outline-secondary">Retour</a>
                    <button type="button" onclick="window.print()" class="btn btn-outline-primary">🖨 Imprimer</button>
                    <form method="post" action="logout.php">
                        <?= csrf_field() ?>
                        <button class="btn btn-outline-danger">Déconnexion</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
