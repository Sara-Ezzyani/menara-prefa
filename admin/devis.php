<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit();
}
include '../db.php';

// Changement dyal statut
if (isset($_GET['action']) && $_GET['action'] == 'update_statut') {
    $id = $_GET['id'];
    $statut = $_GET['statut'];
    $stmt = $pdo->prepare("UPDATE devis SET statut = ? WHERE id = ?");
    $stmt->execute([$statut, $id]);
    header('Location: devis.php');
    exit();
}

// Récupération dyal les devis
$sql = "SELECT d.*, p.nom as produit_nom 
        FROM devis d 
        LEFT JOIN produits p ON d.produit_id = p.id 
        ORDER BY d.date_demande DESC";
$stmt = $pdo->query($sql);
$devis_list = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Devis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../style.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <span class="navbar-brand">Espace Admin - BTP</span>
        <div>
            <a href="dashboard.php" class="btn btn-outline-light btn-sm me-2">Produits</a>
            <a href="devis.php" class="btn btn-primary btn-sm me-2">Gestion des Devis</a>
            <a href="logout.php" class="btn btn-outline-danger btn-sm">Déconnexion</a>
        </div>
    </div>
</nav>

<div class="container my-5">
    <h2 class="mb-4">Demandes de Devis Reçues</h2>

    <div class="table-responsive bg-white shadow-sm rounded">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Client</th>
                    <th>Contact</th>
                    <th>Produit</th>
                    <th>Quantité</th>
                    <th>Statut</th>
                    <th>Date</th>
                    <th>Changer Statut</th>
                </tr>
            </thead>
            <tbody>
                <?php if(count($devis_list) > 0): ?>
                    <?php foreach($devis_list as $d): ?>
                    <tr>
                        <td><?= $d['id'] ?></td>
                        <td><strong><?= htmlspecialchars($d['nom_client']) ?></strong></td>
                        <td>
                            <?= htmlspecialchars($d['email_client']) ?><br>
                            <small class="text-muted"><?= htmlspecialchars($d['telephone']) ?></small>
                        </td>
                        <td><?= htmlspecialchars($d['produit_nom']) ?></td>
                        <td><span class="badge bg-secondary"><?= $d['quantite'] ?></span></td>
                        <td>
                            <?php 
                                $badge = 'bg-warning text-dark';
                                if($d['statut'] == 'En cours') $badge = 'bg-info text-dark';
                                if($d['statut'] == 'Traité') $badge = 'bg-success';
                            ?>
                            <span class="badge <?= $badge ?>"><?= $d['statut'] ?></span>
                        </td>
                        <td><small><?= $d['date_demande'] ?></small></td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="devis.php?action=update_statut&id=<?= $d['id'] ?>&statut=En cours" class="btn btn-outline-info">En cours</a>
                                <a href="devis.php?action=update_statut&id=<?= $d['id'] ?>&statut=Traité" class="btn btn-outline-success">Traité</a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="8" class="text-center p-3">Aucune demande de devis reçue.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>