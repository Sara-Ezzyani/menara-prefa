<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit();
}
include '../db.php';

$message = '';

// Récupération dyal les catégories
$cat_stmt = $pdo->query("SELECT * FROM categories");
$categories = $cat_stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nom = $_POST['nom'];
    $description = $_POST['description'];
    $dimensions = $_POST['dimensions'];
    $category_id = $_POST['category_id'];
    $image = $_POST['image'];

    if(!empty($nom) && !empty($category_id)) {
        $stmt = $pdo->prepare("INSERT INTO produits (nom, description, dimensions, image, category_id) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$nom, $description, $dimensions, $image, $category_id]);
        
        header('Location: dashboard.php');
        exit();
    } else {
        $message = "Veuillez remplir tous les champs obligatoires !";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un Produit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../style.css">
</head>
<body class="bg-light">

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0">Ajouter un nouveau produit</h4>
                </div>
                <div class="card-body">
                    <?php if($message): ?>
                        <div class="alert alert-danger"><?= $message ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Nom du produit *</label>
                            <input type="text" name="nom" class="form-control" required placeholder="Ex: Dalle en Béton">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Catégorie *</label>
                            <select name="category_id" class="form-select" required>
                                <option value="">Choisir une catégorie</option>
                                <?php foreach($categories as $cat): ?>
                                    <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['nom']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Dimensions</label>
                            <input type="text" name="dimensions" class="form-control" placeholder="Ex: 40x40x5 cm">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Lien de l'image (URL)</label>
                            <input type="text" name="image" class="form-control" placeholder="https://via.placeholder.com/300">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="3" placeholder="Caractéristiques techniques..."></textarea>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="dashboard.php" class="btn btn-secondary">Annuler</a>
                            <button type="submit" class="btn btn-success">Enregistrer le produit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>