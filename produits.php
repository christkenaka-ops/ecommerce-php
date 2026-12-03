<?php
include 'bdd.php';
include 'navbar.php';

// Traitement de la recherche
$search = isset($_GET['q']) ? trim($_GET['q']) : '';
$sql = "SELECT * FROM produits WHERE nom LIKE :search OR description LIKE :search";
$stmt = $conn->prepare($sql);
$stmt->execute(['search' => "%$search%"]);
$produits = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Carte de Produits</title>
    <style>
        .search-container {
            text-align: center;
            margin-top: 40px;
        }

        .search-container input[type="text"] {
            padding: 10px;
            width: 300px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        .search-container button {
            padding: 10px 20px;
            border: none;
            background-color: #8e24aa;
            color: white;
            border-radius: 6px;
            cursor: pointer;
        }

        .bouquet-gallery {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 30px;
            margin: 40px auto;
            max-width: 1200px;
        }

        .bouquet-card {
            background-color: #fff;
            width: 260px;
            border-radius: 10px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
            overflow: hidden;
            text-align: center;
            transition: transform 0.3s ease;
        }

        .bouquet-card:hover {
            transform: scale(1.03);
        }

        .bouquet-card img {
            width: 100%;
            height: 220px;
            object-fit: cover;
        }

        .bouquet-card h3 {
            margin: 15px 0 5px;
            color: #c2185b;
        }

        .bouquet-card p {
            font-size: 14px;
            color: #555;
            padding: 0 10px 15px;
        }
    </style>
</head>
<body>

<div class="bouquet-gallery">
    <?php if ($produits): ?>
        <?php foreach ($produits as $p): ?>
            <div class="bouquet-card">
                <img src="<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['nom']) ?>">
                <h3><?= htmlspecialchars($p['nom']) ?></h3>
                <p><?= htmlspecialchars($p['description']) ?></p>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p style="text-align:center; font-size:18px;">Aucun produit trouvé.</p>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>
</body>
</html>


