<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<style>
    .navbar {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        display: flex;
        align-items: center;
        background-color: black;
        padding: 10px 30px;
        z-index: 1000;
    }

    .navbar-left img {
        height: 55px;
        margin-right: 30px;
    }

    .navbar-search {
        flex: 1;
        display: flex;
        justify-content: center;
    }

    .navbar-search input[type="text"] {
        padding: 6px 15px;
        width: 200px;
        border-radius: 20px;
        border: none;
        outline: none;
        font-size: 14px;
    }

    .navbar-search button {
        background: none;
        border: none;
        margin-left: 10px;
        font-size: 20px;
        color: white;
        cursor: pointer;
        transition: transform 0.2s ease;
    }

    .navbar-search button:hover {
        transform: scale(1.2);
    }

    .navbar-right {
        display: flex;
        gap: 25px;
        margin-left: auto;
        align-items: center;
    }

    .navbar-right a, .navbar-right form button {
        color: white;
        background: none;
        border: none;
        text-decoration: none;
        font-family: Arial, sans-serif;
        font-size: 16px;
        cursor: pointer;
    }

    .navbar-right a:hover, .navbar-right form button:hover {
        text-decoration: underline;
    }

    .navbar-right form {
        margin: 0;
        padding: 0;
    }

    body {
        margin-top: 80px;
    }
</style>

<div class="navbar">
    <div class="navbar-left">
        <img src="css/Capture d’écran 2025-02-15 à 21.33.39.png" alt="Logo">
    </div>

    <div class="navbar-search">
        <form action="produits.php" method="GET" style="display: flex; align-items: center;">
            <input type="text" name="q" placeholder="Rechercher un bouquet..." value="<?= isset($_GET['q']) ? htmlspecialchars($_GET['q']) : '' ?>">
            <button type="submit">🔍</button>
        </form>
    </div>

    <div class="navbar-right">
        <a href="accueil2.php">Accueil</a>
        <a href="ind.php">Carte de produit</a>

        <?php if (isset($_SESSION['username'])): ?>
            <a href="compte.php">Profil</a>
            <form method="post" action="logout.php">
                <button type="submit">Se déconnecter</button>
            </form>
        <?php else: ?>
            <a href="connexion.php">Se connecter</a>
            <a href="inscription.php">S'inscrire</a>
        <?php endif; ?>

        <a href="contact.php">Contact</a>
    </div>
</div>



