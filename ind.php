<?php
session_start();
include 'bdd.php';

$success = false;

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $dbusername, $dbpassword);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $stmt = $pdo->query("SELECT * FROM products");
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage();
    exit;
}

if (isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    $_SESSION['cart'][] = $product_id;
    $success = true;
}

if (!isset($_SESSION['favorites'])) {
    $_SESSION['favorites'] = [];
}

if (isset($_POST['toggle_favorite'])) {
    $product_id = $_POST['product_id'];
    if (in_array($product_id, $_SESSION['favorites'])) {
        $_SESSION['favorites'] = array_diff($_SESSION['favorites'], [$product_id]);
    } else {
        $_SESSION['favorites'][] = $product_id;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Catalogue de Produits</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        h1 {
            text-align: center;
            font-size: 38px;
            margin: 20px auto 10px;
            font-weight: bold;
        }

        .product-list {
            display: flex;
            justify-content: center;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 60px;
            padding: 20px;
            margin: 0 auto;
            max-width: 100%;
            box-sizing: border-box;
        }

        .product-item {
            position: relative;
            width: 280px;
            border: 1px solid #ccc;
            border-radius: 10px;
            padding: 0;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            background-color: #fff;
            text-align: center;
            overflow: hidden;
        }

        .product-item video {
            width: 100%;
            height: 340px;
            object-fit: cover;
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
            display: block;
        }

        .product-item h2 {
            font-size: 18px;
            margin: 12px 0 5px;
        }

        .product-item p {
            font-size: 15px;
            margin-bottom: 12px;
        }

        .product-item button {
            padding: 10px 20px;
            background-color: #28a745;
            color: white;
            font-weight: bold;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 15px;
            margin-bottom: 15px;
        }

        .product-item button:hover {
            background-color: #218838;
        }

        .cart-icon {
            position: fixed;
            bottom: 150px;
            right: 25px;
            background-color: #f8f9fa;
            color: #c2185b;
            border-radius: 50%;
            padding: 14px;
            font-size: 24px;
            box-shadow: 0 6px 12px rgba(0,0,0,0.25);
            z-index: 999;
        }

        .cart-badge {
            position: absolute;
            top: -6px;
            right: -6px;
            background-color: #c2185b;
            color: white;
            border-radius: 50%;
            padding: 3px 6px;
            font-size: 11px;
            font-weight: bold;
        }

        .success-message {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            padding: 10px;
            text-align: center;
            margin: 20px auto 0;
            width: fit-content;
            border-radius: 6px;
            font-weight: bold;
            transition: opacity 1s ease;
        }

        .favorites-icon {
            position: fixed;
            bottom: 230px;
            right: 25px;
            background-color: #f8f9fa;
            color: #c2185b;
            border-radius: 50%;
            padding: 14px 16px;
            font-size: 24px;
            box-shadow: 0 6px 12px rgba(0,0,0,0.25);
            z-index: 998;
            transition: transform 0.2s ease, background-color 0.2s ease;
            text-decoration: none;
        }

        .favorites-icon:hover {
            background-color: #ffe6ef;
            transform: scale(1.1);
        }

        .favorite-icon {
            position: absolute;
            top: 10px;
            right: 10px;
            z-index: 10;
        }

        .favorite-icon i {
            font-size: 22px;
            transition: color 0.3s;
        }

    </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<h1>Propositions de bouquets</h1>

<?php if ($success): ?>
    <div class="success-message" id="success-message">Produit ajouté au panier !</div>
<?php endif; ?>

<div class="product-list">
    <?php foreach ($products as $product): ?>
        <div class="product-item">
            <!-- Icône coeur en haut à droite -->
            <div class="favorite-icon">
                <form method="post">
                    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                    <button type="submit" name="toggle_favorite" style="background: none; border: none; cursor: pointer;">
                        <i class="fas fa-heart" style="color: <?= in_array($product['id'], $_SESSION['favorites']) ? '#c2185b' : '#ddd' ?>;"></i>
                    </button>
                </form>
            </div>

            <video controls>
                <source src="<?= htmlspecialchars($product['video']) ?>" type="video/mp4">
            </video>
            <h2><?= htmlspecialchars($product['name']) ?></h2>
            <p>Prix: €<?= htmlspecialchars($product['price']) ?></p>
            <form method="post">
                <input type="hidden" name="product_id" value="<?= htmlspecialchars($product['id']) ?>">
                <button type="submit" name="add_to_cart">Ajouter au Panier</button>
            </form>
        </div>
    <?php endforeach; ?>
</div>

<?php $cart_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?>

<a href="favoris.php" class="favorites-icon" title="Voir les favoris">
    <i class="far fa-heart"></i>
</a>

<a href="cart.php" class="cart-icon" title="Voir le panier">
    <i class="fas fa-shopping-cart"></i>
    <?php if ($cart_count > 0): ?>
        <span class="cart-badge"><?= $cart_count ?></span>
    <?php endif; ?>
</a>

<?php include 'footer.php'; ?>

<script>
    setTimeout(function() {
        const msg = document.getElementById("success-message");
        if (msg) {
            msg.style.opacity = '0';
            setTimeout(() => msg.remove(), 1000);
        }
    }, 2000);
</script>

</body>
</html>








