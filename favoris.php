<?php
session_start();
include 'bdd.php';

if (!isset($_SESSION['favorites'])) {
    $_SESSION['favorites'] = [];
}

$favorite_ids = $_SESSION['favorites'];

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $dbusername, $dbpassword);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if (count($favorite_ids) > 0) {
        $placeholders = implode(',', array_fill(0, count($favorite_ids), '?'));
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
        $stmt->execute($favorite_ids);
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } else {
        $products = [];
    }
} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage();
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes Favoris</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f9f9f9;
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
            max-width: 1200px;
            margin: auto;
        }

        .product-item {
            width: 280px;
            border: 1px solid #ccc;
            border-radius: 10px;
            padding: 0;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            background-color: #fff;
            text-align: center;
            overflow: hidden;
            position: relative;
        }

        .product-item video {
            width: 100%;
            height: 340px;
            object-fit: cover;
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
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

        .heart-icon {
            position: absolute;
            top: 10px;
            right: 10px;
            background: white;
            border: none;
            cursor: pointer;
            border-radius: 50%;
            padding: 6px;
            font-size: 18px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }

        .heart-icon i {
            color: #c2185b;
        }
        .empty-message {
    text-align: center;
    font-size: 22px;
    margin-top: 50px;
    color: black;
    font-weight: normal;
}

    </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<?php if (count($products) > 0): ?>
    <h1>Mes produits favoris</h1>
<?php endif; ?>


<div class="product-list">
    <?php if (count($products) > 0): ?>
        <?php foreach ($products as $product): ?>
            <div class="product-item">
                <video controls>
                    <source src="<?= htmlspecialchars($product['video']) ?>" type="video/mp4">
                </video>
                <form method="post" action="toggle_favorite.php" class="heart-icon">
                    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                    <button type="submit" name="toggle_favorite" style="background:none; border:none;">
                        <i class="fas fa-heart"></i>
                    </button>
                </form>
                <h2><?= htmlspecialchars($product['name']) ?></h2>
                <p>Prix: €<?= htmlspecialchars($product['price']) ?></p>
            </div>
        <?php endforeach; ?>
        <?php else: ?>
    <h2 class="empty-message">Aucun favori pour l'instant 😢</h2>
<?php endif; ?>

</div>

<?php include 'footer.php'; ?>

</body>
</html>

