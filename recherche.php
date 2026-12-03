<?php
include 'bdd.php';

$search = isset($_GET['q']) ? trim($_GET['q']) : '';
$query = "SELECT * FROM produits WHERE nom LIKE :search";
$stmt = $conn->prepare($query);
$stmt->execute([':search' => "%$search%"]);
$resultats = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Résultats pour "<?= htmlspecialchars($search) ?>"</h2>
<div class="bouquet-gallery">
<?php foreach ($resultats as $produit): ?>
    <div class="bouquet-card">
        <img src="<?= $produit['image'] ?>" alt="produit">
        <h3><?= htmlspecialchars($produit['nom']) ?></h3>
        <p><?= htmlspecialchars($produit['description']) ?></p>
    </div>
<?php endforeach; ?>
</div>
