<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include 'bdd.php';

$erreur = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = htmlspecialchars(trim($_POST['email']));
    $password = trim($_POST['password']);

    try {
        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $dbusername, $dbpassword);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $conn->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            if (password_verify($password, $user['password'])) {
                $_SESSION['username'] = $user['username'];
                $_SESSION['email'] = $user['email'];
               // 🔁 Recharge du panier depuis la BDD
               $_SESSION['cart'] = []; // vide d'abord la session cart
               $user_id = $user['id']; // Assure-toi que la table users a bien une colonne `id`
               
               $stmtCart = $conn->prepare("SELECT product_id, quantity FROM cart_items WHERE user_id = ?");
               $stmtCart->execute([$user_id]);
               $cart_items = $stmtCart->fetchAll(PDO::FETCH_ASSOC);
               $_SESSION['cart'] = [];
               foreach ($cart_items as $item) {
                   $_SESSION['cart'][$item['product_id']] = $item['quantity'];
               }





                // ✅ Redirection immédiate propre
                header("Location: accueil2.php");
                exit();
            } else {
                $erreur = "Mot de passe incorrect.";
            }
        } else {
            $erreur = "Email non trouvé.";
        }

    } catch (PDOException $e) {
        $erreur = "Erreur de connexion : " . htmlspecialchars($e->getMessage());
    }

    $conn = null;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .success-message {
            background-color: #e6ffe6;
            color: #2e7d32;
            border: 1px solid #66bb6a;
            padding: 15px;
            margin: 20px auto;
            width: 60%;
            text-align: center;
            font-weight: bold;
            font-size: 18px;
            border-radius: 8px;
            animation: fadeIn 0.5s ease-in-out;
        }

        .error-message {
            background-color: #ffe6e6;
            color: #c62828;
            border: 1px solid #ef5350;
            padding: 15px;
            margin: 20px auto;
            width: 60%;
            text-align: center;
            font-weight: bold;
            font-size: 18px;
            border-radius: 8px;
            animation: fadeIn 0.5s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>
    <div class="login-container">
        <h2>Connexion</h2>

        <?php if ($erreur): ?>
            <div class="error-message"><?= htmlspecialchars($erreur); ?></div>
        <?php endif; ?>

        <form action="connexion.php" method="POST">
            <label for="email">Email :</label>
            <input type="email" id="email" name="email" required>

            <label for="password">Mot de passe :</label>
            <input type="password" id="password" name="password" required>

            <input type="submit" value="Se connecter">
        </form>

        <p>Pas encore inscrit ? <a href="inscription.php" class="register-link">Inscrivez-vous ici</a></p>
    </div>
    <?php include 'footer.php'; ?>
</body>
</html>




  