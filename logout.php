<?php
session_start();
include 'bdd.php';

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $dbusername, $dbpassword);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if (isset($_SESSION['email']) && isset($_SESSION['cart'])) {
        $email = $_SESSION['email'];
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user) {
            $user_id = $user['id'];

            // Enregistre le panier AVANT de détruire quoi que ce soit
            $pdo->prepare("DELETE FROM cart_items WHERE user_id = ?")->execute([$user_id]);

            foreach ($_SESSION['cart'] as $product_id => $quantity) {
                $stmt = $pdo->prepare("INSERT INTO cart_items (user_id, product_id, quantity) VALUES (?, ?, ?)");
                $stmt->execute([$user_id, $product_id, $quantity]);
            }
        }
    }

    // ❌ On ne détruit plus toute la session : on supprime uniquement les infos de connexion
    unset($_SESSION['username']);
    unset($_SESSION['email']);
    // ✅ NE PAS faire : session_destroy();

} catch (PDOException $e) {
    echo "Erreur PDO : " . $e->getMessage();
}

header('Location: connexion.php?logout=1');
exit;




