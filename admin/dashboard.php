<?php
session_start();

// التحقق من تسجيل الدخول
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: ../login.php");
    exit;
}

// الاتصال بقاعدة البيانات
try {
    $pdo = new PDO("mysql:host=localhost;dbname=btp_db;charset=utf8", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

// جلب المنتجات مع اسم الفئة
$stmt = $pdo->query("SELECT p.*, c.nom as category_name FROM produits p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.id DESC");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// حساب الإحصائيات
$total_products = count($products);
$total_devis = 0;
try {
    $stmt_devis = $pdo->query("SELECT COUNT(*) FROM devis");
    $total_devis = $stmt_devis->fetchColumn();
} catch (Exception $e) {
    $total_devis = 0;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de Bord Admin - MÉNARA PRÉFA</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #f26522;
            --dark-bg: #0f172a;
            --sidebar-bg: #1e293b;
            --card-bg: #ffffff;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --border-color: #e2e8f0;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Plus Jakarta Sans', sans-serif; }
        body { background: #f8fafc; color: var(--text-main); display: flex; min-height: 100vh; }

        /* Sidebar */
        .sidebar {
            width: 260px;
            background: var(--sidebar-bg);
            color: #fff;
            padding: 24px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .brand { font-size: 1.3rem; font-weight: 800; color: #fff; margin-bottom: 40px; }
        .brand span { color: var(--primary); }
        .menu { list-style: none; }
        .menu li { margin-bottom: 10px; }
        .menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            color: #94a3b8;
            text-decoration: none;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.2s;
        }
        .menu a:hover, .menu a.active { background: rgba(242, 101, 34, 0.15); color: var(--primary); }
        .logout-btn {
            background: #ef4444;
            color: #fff;
            text-decoration: none;
            padding: 12px;
            text-align: center;
            border-radius: 8px;
            font-weight: 600;
        }

        /* Main Content */
        .main-content { flex: 1; padding: 35px; overflow-y: auto; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .header h1 { font-size: 1.8rem; font-weight: 800; }
        
        .btn-add {
            background: var(--primary);
            color: #fff;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 700;
            box-shadow: 0 4px 12px rgba(242, 101, 34, 0.3);
        }

        /* Stats Cards */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 35px; }
        .stat-card { background: #fff; padding: 20px; border-radius: 12px; border: 1px solid var(--border-color); }
        .stat-card h3 { font-size: 0.85rem; color: var(--text-muted); font-weight: 600; text-transform: uppercase; margin-bottom: 8px; }
        .stat-card .number { font-size: 1.8rem; font-weight: 800; color: var(--text-main); }

        /* Products Table */
        .table-container { background: #fff; border-radius: 16px; border: 1px solid var(--border-color); overflow: hidden; }
        .table-title { padding: 20px 24px; font-size: 1.1rem; font-weight: 700; border-bottom: 1px solid var(--border-color); }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th { background: #f8fafc; padding: 14px 24px; font-size: 0.8rem; font-weight: 700; color: var(--text-muted); text-transform: uppercase; }
        td { padding: 16px 24px; border-bottom: 1px solid var(--border-color); font-size: 0.9rem; vertical-align: middle; }
        tr:last-child td { border-bottom: none; }
        
        .product-img {
            width: 48px;
            height: 48px;
            border-radius: 8px;
            object-fit: cover;
            background: #f1f5f9;
            border: 1px solid var(--border-color);
        }
        
        .actions { display: flex; gap: 10px; }
        .btn-edit { color: #3b82f6; text-decoration: none; font-weight: 600; }
        .btn-delete { color: #ef4444; text-decoration: none; font-weight: 600; }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <div>
            <div class="brand">🏗️ MÉNARA <span>PRÉFA</span></div>
            <ul class="menu">
                <li><a href="dashboard.php" class="active">📊 Produits</a></li>
                <li><a href="devis.php">📋 Demandes Devis</a></li>
                <li><a href="../index.php" target="_blank">🌐 Voir le site</a></li>
            </ul>
        </div>
        <a href="logout.php" class="logout-btn">Déconnexion</a>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="header">
            <h1>Gestion des Produits</h1>
            <a href="add_product.php" class="btn-add">+ Ajouter un Produit</a>
        </div>

        <!-- Stats -->
        <div class="stats-grid">
            <div class="stat-card">
                <h3>Total Produits</h3>
                <div class="number"><?= $total_products ?></div>
            </div>
            <div class="stat-card">
                <h3>Demandes de Devis</h3>
                <div class="number"><?= $total_devis ?></div>
            </div>
        </div>

        <!-- Table -->
        <div class="table-container">
            <div class="table-title">Liste des Produits</div>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Aperçu</th>
                        <th>Nom du produit</th>
                        <th>Dimensions</th>
                        <th>Catégorie</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                        <?php 
                            // معالجة مسار الصورة لتعمل من داخل مجلد admin
                            $imgSrc = $product['image'];
                            if (!str_starts_with($imgSrc, 'http')) {
                                // إذا لم يكتشف وجود agglos/ نضيفها تلقائياً للمسارات المحلية
                                if (!str_contains($imgSrc, 'agglos/') && str_contains($imgSrc, 'images/')) {
                                    $imgSrc = str_replace('images/', 'images/agglos/', $imgSrc);
                                }
                                $imgSrc = '../' . $imgSrc;
                            }
                        ?>
                        <tr>
                            <td><strong>#<?= $product['id'] ?></strong></td>
                            <td>
                                <img src="<?= htmlspecialchars($imgSrc) ?>" 
                                     alt="<?= htmlspecialchars($product['nom']) ?>" 
                                     class="product-img"
                                     onerror="this.onerror=null; this.src='https://via.placeholder.com/48?text=Image';">
                            </td>
                            <td><strong><?= htmlspecialchars($product['nom']) ?></strong></td>
                            <td><?= htmlspecialchars($product['dimensions'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($product['category_name'] ?? 'BTP') ?></td>
                            <td class="actions">
                                <a href="edit_product.php?id=<?= $product['id'] ?>" class="btn-edit">Modifier</a>
                                <a href="delete_product.php?id=<?= $product['id'] ?>" class="btn-delete" onclick="return confirm('Voulez-vous vraiment supprimer ce produit ?');">Supprimer</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>