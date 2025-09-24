<?php
require_once 'classes/authmanager.php';
require_once 'classes/eventmanager.php';
require_once 'classes/cartmanager.php';

$username = AuthManager::getUserName();

$events = EventManager::getEvents();

$cart = CartManager::getCart();

$q = $_GET['q'] ?? '';
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Globoticket</title>
    <link rel="shortcut icon" type="image/x-icon" href="images/favicon.ico">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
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
                <h1>Event List</h1>
            </div>
            <form class="row g-3" method="get" action="">
                <div class="input-group mb-3">
                    <span class="input-group-text bi bi-search" id="q-addon"></span>
                    <div class="form-floating col-11">
                        <input type="text" class="form-control" name="q" id="q" value='<?=$q?>' placeholder="Search term" aria-label="Search term" aria-describedby="q-addon">
                        <label for="q">Search term</label>
                    </div>
                </div>
            </form>
            <?php
            if ($q !== '') {
                $q_enc = $q;
                echo <<<"END"
                <div class="text-center mb-3">
                    <h2>You searched for &apos;{$q_enc}&apos;.</h2>
                </div>
END;
            }
            ?>

            <table class="table table-striped">
                <thead>
                    <tr>
                        <th scope="col">Title</th>
                        <th scope="col">Date</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                <?php
                foreach ($events as $event) {
                    $display = ($q === '' || stripos($event['title'], $q) !== false) ? '' : 'none';
                    echo <<<"END"
                    <tr class="align-middle" style="display:{$display}">
                        <td><a href="details.php?id={$event['id']}" style="text-decoration: none; color: black;">{$event['title']}</a></td>
                        <td><a href="details.php?id={$event['id']}" style="text-decoration: none; color: black;">{$event['date']}</a></td>
                        <td><form method="post" action="addToCart.php"><input type="hidden" name="ProductId" value="{$event['id']}"><button class="btn btn-info"><i class="bi bi-cart-plus"></i></button></form></td>
                    </tr>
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