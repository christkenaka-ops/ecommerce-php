<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Vérifie si panier existe
    if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
        header("Location: cart.php");
        exit;
    }

    // Quand le paiement est soumis
    if (isset($_POST['nom'])) {
        unset($_SESSION['cart']); // Vider le panier
        header("Location: merci.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Paiement</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            padding: 50px;
            background-color: #f4f4f4;
        }

        .payment-form {
            background: #fff;
            padding: 30px;
            max-width: 400px;
            margin: auto;
            border-radius: 10px;
            box-shadow: 0 5px 12px rgba(0, 0, 0, 0.1);
        }

        h1 {
            margin-bottom: 25px;
        }

        input[type="text"], input[type="number"] {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        button {
            background-color: #28a745;
            color: white;
            border: none;
            padding: 12px 20px;
            font-weight: bold;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background-color: #218838;
        }

        .emoji {
            font-size: 32px;
        }
    </style>
</head>
<body>

    <div class="payment-form">
        <div class="emoji">💳</div>
        <h1>Paiement sécurisé</h1>
<form method="post">
    <input type="text" name="nom" placeholder="Nom sur la carte" value="Zahra" required>
    <input type="text" name="numero" placeholder="Numéro de carte (XXXX XXXX XXXX XXXX)" value="0101 2004" required>
    <input type="text" name="expiration" placeholder="MM/AA" value="01/25" required>
    <input type="number" name="cvc" placeholder="CVC" value="253" required>
    <button type="submit">💳 Payer maintenant</button>
</form>

    </div>

</body>
</html>

