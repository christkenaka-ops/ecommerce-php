<?php
session_start();

$id = (int)$_POST['produit_id'];
$action = $_POST['action'];

if (!isset($_SESSION['cart'][$id])) {
    $_SESSION['cart'][$id] = 1;
}

switch ($action) {
    case 'increment':
        $_SESSION['cart'][$id]++;
        break;
    case 'decrement':
        if ($_SESSION['cart'][$id] > 1) {
            $_SESSION['cart'][$id]--;
        }
        break;
    case 'supprimer':
        unset($_SESSION['cart'][$id]);
        break;
}

header('Location: cart.php');
exit;
