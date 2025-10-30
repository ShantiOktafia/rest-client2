<?php
include("config/config.php");
$page = isset($_GET['page']) ? $_GET['page'] : 'home';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>NewsClient - Global News Portal</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/custom.css">
    <style>
        body {
            background-color: #121212;
            color: #e4e4e4;
        }
        .navbar {
            background-color: #1f1f1f !important;
        }
        .container { margin-top: 90px; }
        footer {
            margin-top: 40px;
            text-align: center;
            color: #777;
        }
        a.nav-link.active {
            color: #ffc107 !important;
            font-weight: bold;
        }
    </style>
</head>
<body>

<nav class="navbar fixed-top navbar-expand-lg navbar-dark">
    <a class="navbar-brand fw-bold text-warning" href="index.php?page=home">🌍 NewsClient</a>
    <div class="collapse navbar-collapse">
        <ul class="navbar-nav ms-auto me-3">
            <li class="nav-item"><a class="nav-link <?php if($page=='home') echo 'active'; ?>" href="index.php?page=home">Home</a></li>
            <li class="nav-item"><a class="nav-link <?php if($page=='news') echo 'active'; ?>" href="index.php?page=news">News</a></li>
            <li class="nav-item"><a class="nav-link <?php if($page=='about') echo 'active'; ?>" href="index.php?page=about">About</a></li>
        </ul>
    </div>
</nav>

<div class="container">
    <?php
    $file = "pages/{$page}.php";
    if (file_exists($file)) {
        include($file);
    } else {
        echo "<div class='text-center mt-5'><h3>404 Page Not Found</h3></div>";
    }
    ?>
</div>

<footer>
    <hr class="border-secondary">
    <p>© 2025 NewsClient | Built by <strong class="text-warning">Shanti Oktafia</strong></p>
</footer>

<script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
