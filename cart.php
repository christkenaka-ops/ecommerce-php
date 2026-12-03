

<?php
session_start();
include 'bdd.php';

$products = [];
$total = 0;

// Initialisation du panier avec quantités si vide
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Supprimer tous les produits
if (isset($_POST['clear_cart'])) {
    unset($_SESSION['cart']);
    header("Location: cart.php");
    exit;
}

// Supprimer un article (via ?remove=id) [optionnel si tu veux garder ce lien direct]
if (isset($_GET['remove'])) {
    $remove_id = $_GET['remove'];
    unset($_SESSION['cart'][$remove_id]);
    header("Location: cart.php");
    exit;
}

// Récupération des produits
if (!empty($_SESSION['cart'])) {
    try {
        $pdo = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $dbusername, $dbpassword);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $ids = implode(',', array_map('intval', array_keys($_SESSION['cart'])));
        $stmt = $pdo->query("SELECT * FROM products WHERE id IN ($ids)");
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($products as &$product) {
            $id = $product['id'];
            $quantite = $_SESSION['cart'][$id];
            $product['quantite'] = $quantite;
            $total += $product['price'] * $quantite;
        }
    } catch (PDOException $e) {
        echo "Erreur : " . $e->getMessage();
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Panier</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            padding: 30px;
        }

        h1, h2 {
            text-align: center;
        }

        table {
            width: 90%;
            margin: 30px auto;
            border-collapse: collapse;
            background: #fff;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        th, td {
            padding: 15px;
            border: 1px solid #ccc;
            text-align: center;
        }

        th {
            background-color: #f8f8f8;
            font-weight: bold;
        }

        td video {
            width: 150px;
            border-radius: 8px;
        }

        .btn-retour {
            margin-top: 20px;
            display: inline-block;
            padding: 10px 20px;
            background-color: #007BFF;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .btn-retour:hover {
            background-color: #0056b3;
        }

        button {
            padding: 6px 10px;
            margin: 2px;
            font-size: 16px;
        }

        form button[name="action"][value="supprimer"] {
            background: none;
            border: none;
            font-size: 20px;
            cursor: pointer;
        }
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<h1>Votre Panier</h1>

<?php if (empty($products)): ?>
    <p>Votre panier est vide.</p>
<?php else: ?>
    <table>
        <tr>
            <th>Nom</th>
            <th>Vidéo</th>
            <th>Prix</th>
            <th>Action</th>
        </tr>
        <?php foreach ($products as $product): ?>
            <tr>
                <td><?php echo htmlspecialchars($product['name']); ?></td>
                <td>
                    <video width="150" controls>
                        <source src="<?php echo htmlspecialchars($product['video']); ?>" type="video/mp4">
                    </video>
                </td>
                <td>€<?php echo number_format($product['price'], 2); ?></td>
                <td>
                    <form method="post" action="modifier_quantite.php">
                        <input type="hidden" name="produit_id" value="<?= $product['id'] ?>">
                        <button type="submit" name="action" value="decrement">−</button>
                        <span><?= $product['quantite'] ?></span>
                        <button type="submit" name="action" value="increment">+</button>
                        <br><br>
                        <button type="submit" name="action" value="supprimer">🗑</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

    <h2>Total : €<?php echo number_format($total, 2); ?></h2>

    <a class="btn-retour" href="ind.php">Retourner au Catalogue</a>

    <form method="post" style="margin-top: 10px;">
        <button type="submit" name="clear_cart" style="
            background-color: #dc3545;
            color: white;
            padding: 10px 20px;
            font-weight: bold;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        ">Vider le Panier</button>
    </form>

    <form action="confirmation.php" method="post" style="margin-top: 15px;">
        <button type="submit" style="
            background-color: #007bff;
            color: white;
            padding: 12px 25px;
            font-size: 16px;
            font-weight: bold;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        ">Finaliser la commande</button>
    </form>
<?php endif; ?>

</body>
</html>
