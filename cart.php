<?php

require_once 'classes/authmanager.php';
require_once 'classes/cartmanager.php';

$username = AuthManager::getUserName();

$cart = CartManager::getCart();
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Globoticket</title>
    <link rel="shortcut icon" type="image/x-icon" href="images/favicon.ico">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        input[type='number'] {
            width: 50px;
        }
    </style>
</head>
<body>
    <header>
        <nav class="navbar navbar-expand-sm navbar-toggleable-sm navbar-light bg-white border-bottom box-shadow mb-3">
            <div class="container">
                <a class="navbar-brand" href="index.php"><img src="images/logo.png"></a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target=".navbar-collapse" aria-controls="navbarSupportedContent"
                        aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="navbar-collapse collapse d-sm-inline-flex justify-content-between">
                    <ul class="navbar-nav flex-grow-1">
                        <li class="nav-item">
                            <a class="nav-link text-dark" href="index.php">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-dark" href="cart.php">Cart (<?= count($cart) ?>)</a>
                        </li>
                        <li class="nav-item">
                            <?php
                            if ($username !== null) {
                            ?>
                                <a class="nav-link text-dark" href="logout.php">Logout (<?=$username?>)</a>
                            <?php
                            } else {
                            ?>
                                <a class="nav-link text-dark" href="login.php">Login</a>
                            <?php
                            }
                            ?>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>
    <div class="container">
        <div class="alert alert-danger" role="alert">
            This is a sample application intentionally designed with security vulnerabilities. Use it at your own risk, and do not make it publicly accessible!
        </div>
        <main role="main" class="pb-3">
            <div class="text-center mb-3">
                <h1>Cart</h1>
            </div>

            <table class="table table-striped">
                <thead>
                    <tr>
                        <th scope="col">Title</th>
                        <th scope="col">Date</th>
                        <th scope="col">Amount</th>
                        <th></th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                <?php
                foreach ($cart as $event) {
                    echo <<<"END"
                    <tr class="align-middle">
                        <td>{$event->title}</td>
                        <td>{$event->date}</td>
                        <td>
                            <form method="post" action="updateCart.php">
                                <input type="hidden" name="ProductId" value="{$event->id}">
                                <input type="number" name="Amount" value="{$event->amount}">
                                <button class="btn btn-info"><i class="bi bi-arrow-counterclockwise"></i></button>
                            </form>
                        </td>
                        <td>
                            <form method="post" action="updateCart.php">
                                <input type="hidden" name="ProductId" value="{$event->id}">
                                <input type="hidden" name="Amount" value="0">
                                <button class="btn btn-info"><i class="bi bi-cart-x"></i></button>
                            </form>
                        </td>
                    </tr>
                    </form>
END;
                }
                ?>
                </tbody>
            </table>
        </main>
    </div>

    <footer class="border-top footer text-muted">
        <div class="container">
            &copy; Globoticket
        </div>
    </footer>
</body>
</html>