<?php
session_start();

// Déconnexion uniquement si on est connecté
if (isset($_POST['logout'])) {
    session_destroy();
    header("Location: accueil2.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accueil</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #fdfdfd;
        }

        .logout-btn {
            background-color: #d32f2f;
            color: white;
            border: none;
            padding: 6px 12px;
            font-size: 12px;
            border-radius: 6px;
            cursor: pointer;
        }

        .logout-btn:hover {
            background-color: #b71c1c;
        }

        .bouquet-gallery {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 40px;
            padding: 20px;
        }

        .bouquet-card {
            background-color: white;
            width: 280px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            text-align: center;
            padding-bottom: 20px;
        }

        .bouquet-card:hover {
            transform: scale(1.04);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }

        .bouquet-card img {
            width: 100%;
            height: 240px;
            object-fit: cover;
            border-radius: 10px 10px 0 0;
        }

        .bouquet-card h3 {
            margin: 15px 0 5px;
            color: #c2185b;
            font-size: 18px;
        }

        .bouquet-card p {
            font-size: 14px;
            color: #555;
            margin: 0 15px 15px;
        }

        .welcome-header {
            text-align: center;
            margin-top: 40px;
            margin-bottom: 30px;
        }

        .welcome-header h1 {
            font-size: 32px;
            color: #333;
            margin-bottom: 10px;
            font-weight: bold;
        }

        .welcome-header p {
            font-size: 18px;
            color: #555;
        }
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<!-- Message de bienvenue centré -->
<div class="welcome-header">
    <h1>
        🌸 Bienvenue 
        <?= isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'cher visiteur'; ?> !
    </h1>
    <p>Voici une sélection de nos plus beaux bouquets :</p>
</div>

<!-- Galerie de bouquets -->
<div class="bouquet-gallery">
    <div class="bouquet-card">
        <img src="images/fleurs1.jpg.webp" alt="Bouquet 1">
        <h3>Élégance Rouge</h3>
        <p>Un somptueux bouquet de roses rouges parfait pour les grandes occasions.</p>
    </div>

    <div class="bouquet-card">
        <img src="images/fleurs2.jpg.webp" alt="Bouquet 2">
        <h3>Charme Intense</h3>
        <p>Un bouquet vibrant, symbole de passion et d’amour éternel.</p>
    </div>

    <div class="bouquet-card">
        <img src="images/fleurs3.jpg.webp" alt="Bouquet 3">
        <h3>Délice Naturel</h3>
        <p>Des roses fraîches et éclatantes à offrir sans modération.</p>
    </div>
</div>

<!-- Bouton Se déconnecter en bas à droite (visible seulement si connecté) -->
<?php if (isset($_SESSION['username'])): ?>
<div style="position: fixed; bottom: 70px; right: 20px; z-index: 900;">
    
</div>
<?php endif; ?>

<?php include 'footer.php'; ?>
</body>
</html>
