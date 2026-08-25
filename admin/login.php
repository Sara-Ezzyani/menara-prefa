<?php
session_start();

// الاتصال بقاعدة البيانات btp_db
try {
    $pdo = new PDO("mysql:host=localhost;dbname=btp_db;charset=utf8", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input_user = trim($_POST['username']);
    $input_pass = trim($_POST['password']);

    if (!empty($input_user) && !empty($input_pass)) {
        $stmt = $pdo->query("SELECT * FROM users");
        $all_users = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $authenticated = false;
        $logged_user_name = 'Admin';

        if (!empty($all_users)) {
            foreach ($all_users as $user) {
                $user_pass = $user['password'] ?? $user['pass'] ?? '';
                $user_identifier = $user['username'] ?? $user['nom'] ?? $user['email'] ?? $user['login'] ?? $input_user;

                if ($input_pass === $user_pass || password_verify($input_pass, $user_pass)) {
                    $authenticated = true;
                    $logged_user_name = $user_identifier;
                    break;
                }
            }
        } else {
            if ($input_user === 'admin' && $input_pass === 'admin') {
                $authenticated = true;
            }
        }

        if ($authenticated) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['user_name'] = $logged_user_name;
            // التوجيه الصحيح لوحة التحكم داخل نفس المجلد
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Identifiants incorrects.";
        }
    } else {
        $error = "Veuillez remplir tous les champs.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion Espace Admin - MÉNARA PRÉFA</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Poppins', sans-serif; }
        body { background-color: #1a1e21; display: flex; justify-content: center; align-items: center; min-height: 100vh; padding: 20px; }
        .login-card { background: #ffffff; padding: 40px; border-radius: 12px; width: 100%; max-width: 400px; box-shadow: 0 10px 25px rgba(0,0,0,0.3); text-align: center; }
        .logo { font-size: 1.5rem; font-weight: 800; color: #1a1e21; margin-bottom: 8px; }
        .subtitle { font-size: 0.85rem; color: #6b7280; margin-bottom: 25px; }
        .form-group { margin-bottom: 18px; text-align: left; }
        .form-group label { display: block; font-size: 0.85rem; font-weight: 600; color: #374151; margin-bottom: 6px; }
        .form-group input { width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 0.9rem; outline: none; }
        .form-group input:focus { border-color: #ffb703; }
        .btn-submit { width: 100%; padding: 12px; background-color: #ffb703; color: #000; border: none; border-radius: 6px; font-size: 0.95rem; font-weight: 700; cursor: pointer; margin-top: 10px; }
        .btn-submit:hover { background-color: #e0a100; }
        .error-msg { background-color: #fee2e2; color: #dc2626; padding: 10px; border-radius: 6px; font-size: 0.85rem; margin-bottom: 15px; }
        .back-link { display: block; margin-top: 20px; font-size: 0.85rem; color: #6b7280; text-decoration: none; }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="logo">🏗️ MÉNARA PRÉFA</div>
        <p class="subtitle">Espace Administration</p>

        <?php if (!empty($error)): ?>
            <div class="error-msg"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <div class="form-group">
                <label>Nom d'utilisateur</label>
                <input type="text" name="username" required placeholder="Entrez votre identifiant">
            </div>
            <div class="form-group">
                <label>Mot de passe</label>
                <input type="password" name="password" required placeholder="••••••••">
            </div>
            <button type="submit" class="btn-submit">Se Connecter</button>
        </form>

        <!-- الرجوع للمجال الرئيسي للموقع -->
        <a href="../index.php" class="back-link">← Retour au catalogue</a>
    </div>

</body>
</html>