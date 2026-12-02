<?php
session_start();
require('connexion.php');
// Style Prof : On récupère tout pour l'affichage
$req = $cnx->query("SELECT * FROM candidtas"); 
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="bootstrap.min.css">
    <title>Liste des Candidats</title>
</head>
<body class="container mt-5">
    <h3 class="text-primary">Liste des Candidats</h3>
    <table class="table table-bordered table-striped">
        <tr class="bg-primary text-white">
            <th>Matricule</th> <th>Nom</th> <th>Prénoms</th> <th>Action</th>
        </tr>
        <?php while($res = $req->fetch()): ?>
        <tr>
            <td><?= $res[0] ?></td>
            <td><?= $res[1] ?></td>
            <td><?= $res[2] ?></td>
            <td>
                <!-- On passe le matricule dans l'URL -->
                <a href="modification.php?mat=<?= $res[0] ?>" class="btn btn-warning btn-sm">Modifier</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
    <a href="admin.php" class="btn btn-secondary">Retour</a>
</body>
</html>