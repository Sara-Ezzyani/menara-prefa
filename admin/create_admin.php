<?php
require_once '../db.php';

try {
    // مسح المستخدمين القدام
    $pdo->exec("DELETE FROM users");

    // تشفير كلمة السر 123
    $login = "admin";
    $password = "123";
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // إدخال الأدمن الجديد
    $stmt = $pdo->prepare("INSERT INTO users (login, password) VALUES (?, ?)");
    $stmt->execute([$login, $hashed_password]);

    echo "<div style='font-family:sans-serif; text-align:center; margin-top:50px;'>";
    echo "<h2 style='color:green;'>✅ Admin créé avec succès !</h2>";
    echo "<p>Login : <b>admin</b></p>";
    echo "<p>Mot de passe : <b>123</b></p>";
    echo "<a href='login.php' style='padding:10px 20px; background:#d32f2f; color:white; text-decoration:none; border-radius:5px;'>Retour au Login</a>";
    echo "</div>";

} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage();
}
?>