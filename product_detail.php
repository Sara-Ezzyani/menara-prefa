<?php
// الاتصال بقاعدة البيانات btp_db
try {
    $pdo = new PDO("mysql:host=localhost;dbname=btp_db;charset=utf8", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

// 1. استقبال الـ ID من الرابط
$product_id = $_GET['id'] ?? null;
$type = $_GET['type'] ?? '';

$current_product = null;

// إذا تم التمرير بـ ID جلب المنتج المباشر
if ($product_id) {
    $stmt = $pdo->prepare("SELECT p.*, c.nom as cat_nom FROM produits p LEFT JOIN categories c ON p.category_id = c.id WHERE p.id = :id");
    $stmt->execute(['id' => $product_id]);
    $current_product = $stmt->fetch(PDO::FETCH_ASSOC);
}

// تحديد الفئة بناءً على المنتج أو المعامل
if ($current_product) {
    $nom = strtolower($current_product['nom']);
    if (strpos($nom, 'pav') !== false) {
        $type = 'pave';
    } elseif (strpos($nom, 'dalle') !== false) {
        $type = 'dalle';
    } else {
        $type = 'agglo';
    }
}

if (empty($type)) {
    $type = 'agglo';
}

// 2. جلب المنتجات التابعة لنفس الفئة
$keyword = ($type == 'pave') ? '%Pav%' : (($type == 'dalle') ? '%Dalle%' : '%Agglo%');
$stmt = $pdo->prepare("SELECT * FROM produits WHERE nom LIKE :kw");
$stmt->execute(['kw' => $keyword]);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// معلومات الفئة
$categories_info = [
    'agglo' => [
        'title' => 'Gamme Agglos',
        'badge' => 'Blocs en Béton',
        'desc' => 'Solutions de maçonnerie en béton haute résistance (ISO 14025) répondant aux normes BTP.'
    ],
    'pave' => [
        'title' => 'Gamme Pavés',
        'badge' => 'Aménagement Extérieur',
        'desc' => 'Pavés haute résistance conçus pour supporter des charges lourdes et embellir vos espaces.'
    ],
    'dalle' => [
        'title' => 'Gamme Dalles',
        'badge' => 'Revêtement de Sol',
        'desc' => 'Solutions de dallage préfabriquées pour terrasses, voies piétonnes et espaces urbains.'
    ]
];

$current_cat = $categories_info[$type];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $current_product ? htmlspecialchars($current_product['nom']) : htmlspecialchars($current_cat['title']) ?> - MÉNARA PRÉFA</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #f26522;
            --dark-bg: #0f172a;
            --card-bg: #ffffff;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --border-color: #e2e8f0;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Plus Jakarta Sans', sans-serif; }
        body { background: #f8fafc; color: var(--text-main); padding: 40px 20px; }
        .container { max-width: 1200px; margin: 0 auto; }

        .category-nav { display: flex; justify-content: center; gap: 12px; margin-bottom: 35px; }
        .nav-btn {
            padding: 12px 24px;
            border-radius: 50px;
            background: #fff;
            color: var(--text-muted);
            text-decoration: none;
            font-weight: 600;
            border: 1px solid var(--border-color);
            transition: all 0.3s;
        }
        .nav-btn:hover, .nav-btn.active { background: var(--primary); color: #fff; border-color: var(--primary); }

        /* Highlight Card للمنتج المحدد */
        .selected-card {
            background: #fff;
            border: 2px solid var(--primary);
            border-radius: 20px;
            padding: 30px;
            display: flex;
            gap: 30px;
            align-items: center;
            margin-bottom: 40px;
            box-shadow: 0 10px 25px rgba(242, 101, 34, 0.1);
        }
        .selected-card img { width: 250px; height: 180px; object-fit: contain; background: #f8fafc; border-radius: 12px; padding: 10px; }
        .selected-info h2 { font-size: 1.8rem; font-weight: 800; margin-bottom: 10px; }
        .selected-info .dim { color: var(--primary); font-weight: 700; margin-bottom: 12px; font-size: 1.1rem; }
        .selected-info p { color: var(--text-muted); margin-bottom: 20px; line-height: 1.6; }
        .btn-devis-main { display: inline-block; padding: 12px 28px; background: var(--primary); color: #fff; border-radius: 8px; font-weight: 700; text-decoration: none; }

        .hero-banner { background: var(--dark-bg); border-radius: 20px; padding: 30px; color: #fff; margin-bottom: 35px; }
        .badge { display: inline-block; background: rgba(242, 101, 34, 0.2); color: var(--primary); padding: 4px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 700; margin-bottom: 8px; }

        .products-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 25px; }
        .product-card { background: #fff; border-radius: 16px; padding: 20px; border: 1px solid var(--border-color); display: flex; flex-direction: column; justify-content: space-between; }
        .img-box { height: 150px; display: flex; align-items: center; justify-content: center; background: #f8fafc; border-radius: 12px; margin-bottom: 15px; }
        .img-box img { max-width: 100%; max-height: 100%; object-fit: contain; }
        .product-title { font-weight: 700; font-size: 1rem; margin-bottom: 8px; }
        .product-dim { font-size: 0.85rem; color: var(--primary); font-weight: 700; margin-bottom: 15px; }
        .btn-devis { width: 100%; padding: 10px; background: var(--dark-bg); color: #fff; border-radius: 8px; font-weight: 600; text-align: center; text-decoration: none; display: block; }
        .btn-devis:hover { background: var(--primary); }
    </style>
</head>
<body>

<div class="container">

    <!-- Navbar des Catégories -->
    <div class="category-nav">
        <a href="product_detail.php?type=agglo" class="nav-btn <?= $type == 'agglo' ? 'active' : '' ?>">Gamme Agglos</a>
        <a href="product_detail.php?type=pave" class="nav-btn <?= $type == 'pave' ? 'active' : '' ?>">Gamme Pavés</a>
        <a href="product_detail.php?type=dalle" class="nav-btn <?= $type == 'dalle' ? 'active' : '' ?>">Gamme Dalles</a>
    </div>

    <!-- عرض المنتج المحدد بوضوح إذا تم النقر عليه -->
    <?php if ($current_product): ?>
        <?php 
            $selectedImg = $current_product['image'];
            if (!str_starts_with($selectedImg, 'http') && !str_contains($selectedImg, 'agglos/') && str_contains($selectedImg, 'images/')) {
                $selectedImg = str_replace('images/', 'images/agglos/', $selectedImg);
            }
        ?>
        <div class="selected-card">
            <img src="<?= htmlspecialchars($selectedImg) ?>" alt="<?= htmlspecialchars($current_product['nom']) ?>" onerror="this.src='https://via.placeholder.com/250x180?text=Produit';">
            <div class="selected-info">
                <h2><?= htmlspecialchars($current_product['nom']) ?></h2>
                <div class="dim">Dimensions: <?= htmlspecialchars($current_product['dimensions']) ?></div>
                <p><?= htmlspecialchars($current_product['description'] ?? 'Produit en béton préfabriqué de haute qualité pour le BTP.') ?></p>
                <a href="devis.php?product_id=<?= $current_product['id'] ?>" class="btn-devis-main">Demander un Devis</a>
            </div>
        </div>
    <?php endif; ?>

    <!-- Banner Catégorie -->
    <div class="hero-banner">
        <span class="badge"><?= htmlspecialchars($current_cat['badge']) ?></span>
        <h1><?= htmlspecialchars($current_cat['title']) ?></h1>
        <p><?= htmlspecialchars($current_cat['desc']) ?></p>
    </div>

    <!-- Produits Similaires -->
    <div class="products-grid">
        <?php foreach ($products as $item): ?>
            <?php 
                $imgPath = $item['image'];
                if (!str_starts_with($imgPath, 'http') && !str_contains($imgPath, 'agglos/') && str_contains($imgPath, 'images/')) {
                    $imgPath = str_replace('images/', 'images/agglos/', $imgPath);
                }
            ?>
            <div class="product-card">
                <div>
                    <div class="img-box">
                        <img src="<?= htmlspecialchars($imgPath) ?>" alt="<?= htmlspecialchars($item['nom']) ?>" onerror="this.src='https://via.placeholder.com/200x150?text=Produit';">
                    </div>
                    <div class="product-title"><?= htmlspecialchars($item['nom']) ?></div>
                    <div class="product-dim"><?= htmlspecialchars($item['dimensions']) ?></div>
                </div>
                <a href="product_detail.php?id=<?= $item['id'] ?>" class="btn-devis">Voir Détails</a>
            </div>
        <?php endforeach; ?>
    </div>

</div>

</body>
</html>