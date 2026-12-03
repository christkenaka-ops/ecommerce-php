<?php
session_start();

if (!isset($_SESSION['favorites'])) {
    $_SESSION['favorites'] = [];
}

if (isset($_POST['product_id'])) {
    $product_id = $_POST['product_id'];

    if (in_array($product_id, $_SESSION['favorites'])) {
        $_SESSION['favorites'] = array_diff($_SESSION['favorites'], [$product_id]);
    } else {
        $_SESSION['favorites'][] = $product_id;
    }
}

// Redirection vers la page précédente
header('Location: ' . $_SERVER['HTTP_REFERER']);
exit;
