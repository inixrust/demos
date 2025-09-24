<?php
require_once 'classes/cartmanager.php';

if (isset($_POST['ProductId']) && is_numeric($_POST['ProductId']) && 
    isset($_POST['Amount']) && is_numeric($_POST['Amount'])) {
    CartManager::updateCart((int)$_POST['ProductId'], (int)$_POST['Amount']);
    header('Location: cart.php');
} else {
    header('Location: index.php');
}
