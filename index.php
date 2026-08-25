<?php
// الاتصال بقاعدة البيانات btp_db
try {
    $pdo = new PDO("mysql:host=localhost;dbname=btp_db;charset=utf8", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // جلب جميع المنتجات من جدول produits
    $stmt = $pdo->query("SELECT * FROM produits ORDER BY id ASC");
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // في حالة وجود مشكلة في الاتصال، جلب كود الخطأ
    $products = [];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MÉNARA PRÉFA - Catalogue</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Poppins', sans-serif; }
        body { background-color: #f3f4f6; color: #1f2937; }

        .navbar {
            background-color: #1a1e21;
            padding: 15px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        .logo { color: #ffb703; font-size: 1.4rem; font-weight: 800; text-decoration: none; }
        .nav-links { display: flex; gap: 12px; }

        .btn-nav {
            padding: 8px 18px;
            border-radius: 6px;
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            transition: 0.2s ease;
        }

        .btn-outline { border: 1px solid #6b7280; color: #ffffff; }
        .btn-yellow { background-color: #ffb703; color: #000000; }
        .btn-dark { background-color: #2b3035; color: #9ca3af; }

        .main-container { max-width: 1250px; margin: 40px auto; padding: 0 20px; }

        .grid-products {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        @media (max-width: 992px) { .grid-products { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 640px) { .grid-products { grid-template-columns: 1fr; } }

        .card {
            background: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .card:hover { transform: translateY(-4px); box-shadow: 0 8px 20px rgba(0,0,0,0.1); }
        .card-img { width: 100%; height: 200px; object-fit: cover; background-color: #e5e7eb; }
        .card-body { padding: 20px; flex-grow: 1; }

        .badge-cat {
            display: inline-block;
            background-color: #6c757d;
            color: #ffffff;
            font-size: 0.75rem;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 6px;
            margin-bottom: 10px;
        }

        .card-title { font-size: 1.2rem; font-weight: 700; color: #111827; margin-bottom: 8px; }
        .card-desc { font-size: 0.88rem; color: #6b7280; line-height: 1.5; margin-bottom: 15px; }
        .card-dim { font-size: 0.95rem; font-weight: 700; color: #0284c7; margin-bottom: 20px; }

        .card-actions { display: flex; gap: 10px; padding: 0 20px 20px 20px; }
        .btn-action { flex: 1; padding: 10px 0; text-align: center; border-radius: 6px; font-weight: 600; font-size: 0.9rem; text-decoration: none; }
        .btn-details { background-color: #ffffff; border: 1px solid #d1d5db; color: #374151; }
        .btn-details:hover { background-color: #f3f4f6; }
        .btn-devis-card { background-color: #ffb703; color: #000000; }
        .btn-devis-card:hover { background-color: #e0a100; }
    </style>
</head>
<body>

    <header class="navbar">
        <a href="index.php" class="logo">🏗️ MÉNARA PRÉFA</a>
        <div class="nav-links">
            <a href="index.php" class="btn-nav btn-outline">Catalogue</a>
            <a href="devis.php" class="btn-nav btn-yellow">Demander un Devis</a>
           <a href="login.php" class="nav-btn">Espace Admin</a>
        </div>
    </header>

    <main class="main-container">
        <div class="grid-products">
            <?php if (!empty($products)): ?>
                <?php foreach ($products as $row): ?>
                    <div class="card">
                        <img src="<?= htmlspecialchars($row['image']) ?>" 
                             alt="<?= htmlspecialchars($row['nom']) ?>" 
                             class="card-img"
                             onerror="this.src='https://via.placeholder.com/400x200?text=Image+Non+Disponible';">
                        
                        <div class="card-body">
                            <span class="badge-cat"><?= htmlspecialchars($row['categorie'] ?? 'BTP') ?></span>
                            <h3 class="card-title"><?= htmlspecialchars($row['nom']) ?></h3>
                            <p class="card-desc"><?= htmlspecialchars($row['description']) ?></p>
                            <div class="card-dim">Dimensions: <?= htmlspecialchars($row['dimensions']) ?></div>
                        </div>

                        <div class="card-actions">
                            <a href="product_detail.php?id=<?= $row['id'] ?>" class="btn-action btn-details">Détails</a>
                            <a href="devis.php?product_id=<?= $row['id'] ?>" class="btn-action btn-devis-card">Devis</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="grid-column: 1/-1; text-align: center; padding: 40px; color: #6b7280;">
                    Impossible de charger les produits. Vérifiez la connexion à la base de données.
                </p>
            <?php endif; ?>
        </div>
    </main>

</body>
</html>