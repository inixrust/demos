<?php
require_once 'classes/cartmanager.php';

if (isset($_POST['ProductId']) && is_numeric($_POST['ProductId'])) {
    $cart = CartManager::addToCart((int)$_POST['ProductId'], 1);
    header('Location: cart.php');
} else {
    header('Location: index.php');
}
