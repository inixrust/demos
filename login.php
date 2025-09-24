<?php
$message = 'Please log in.';
$username = null;

if (isset($_POST['username']) && isset($_POST['password'])) {
    require_once 'classes/authmanager.php';

    AuthManager::authenticate($_POST['username'], $_POST['password']);
    $username = AuthManager::getUserName();

    if ($username !== null) {
        header('Location: index.php');
    } else {
        $message = 'Login failed';
    }
}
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
                <h1>Login</h1>
            </div>
            <form class="row g-3" method="post" action="">
                <div>
                    <p class="text-info"><?=$message?></h1>
                </div>
                <div class="input-group mb-3">
                    <span class="input-group-text bi bi-person" id="username-addon"></span>
                    <div class="form-floating col-11">
                        <input type="text" class="form-control" name="username" id="username" placeholder="User name" aria-label="User name" aria-describedby="username-addon">
                        <label for="username">User name</label>
                    </div>
                </div>
                <div class="input-group mb-3">
                    <span class="input-group-text bi bi-key" id="password-addon"></span>
                    <div class="form-floating col-11">
                        <input type="password" class="form-control" name="password" id="password" placeholder="Password" aria-label="Password" aria-describedby="password-addon">
                        <label for="username">Password</label>
                    </div>
                    <div class="col-12 mt-4">
                        <button class="btn btn-primary" type="submit">Login</button>
                    </div>
                </div>
            </form>
        </main>
    </div>

    <footer class="border-top footer text-muted">
        <div class="container">
            &copy; Globoticket
        </div>
    </footer>
</body>
</html>