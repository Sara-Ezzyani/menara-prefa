<?php
include 'db.php';

$message = '';
$produit_id = isset($_GET['id']) ? $_GET['id'] : '';

// Récupération dyal les infos dyal le produit
$product = null;
if (!empty($produit_id)) {
    $stmt = $pdo->prepare("SELECT * FROM produits WHERE id = ?");
    $stmt->execute([$produit_id]);
    $product = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nom = $_POST['nom_client'];
    $email = $_POST['email_client'];
    $telephone = $_POST['telephone'];
    $p_id = $_POST['produit_id'];
    $quantite = $_POST['quantite'];

    if (!empty($nom) && !empty($email) && !empty($quantite)) {
        $stmt = $pdo->prepare("INSERT INTO devis (nom_client, email_client, telephone, produit_id, quantite) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$nom, $email, $telephone, $p_id, $quantite]);
        
        $message = "<div class='alert alert-success'>Votre demande de devis a été envoyée avec succès ! Un email de confirmation vous sera envoyé.</div>";
    } else {
        $message = "<div class='alert alert-danger'>Veuillez remplir tous les champs obligatoires.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Demande de Devis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">BTP Matériaux</a>
    <a class="btn btn-outline-light btn-sm" href="index.php">Retour au Catalogue</a>
  </div>
</nav>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Demande de Devis</h4>
                </div>
                <div class="card-body">
                    <?= $message ?>

                    <form method="POST">
                        <input type="hidden" name="produit_id" value="<?= $product ? $product['id'] : '' ?>">

                        <?php if($product): ?>
                            <div class="alert alert-info">
                                Produit sélectionné : <strong><?= htmlspecialchars($product['nom']) ?></strong>
                            </div>
                        <?php endif; ?>

                        <div class="mb-3">
                            <label class="form-label">Nom complet *</label>
                            <input type="text" name="nom_client" class="form-control" required placeholder="Votre nom">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email *</label>
                            <input type="email" name="email_client" class="form-control" required placeholder="nom@example.com">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Téléphone</label>
                            <input type="text" name="telephone" class="form-control" placeholder="06XXXXXXXX">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Quantité souhaitée *</label>
                            <input type="number" name="quantite" class="form-control" required min="1" value="10">
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Envoyer la demande</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>