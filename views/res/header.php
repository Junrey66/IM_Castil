<?php
session_start();
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ss</title>
    <link rel="stylesheet" href="views/res/style.css">
</head>

<body>
    <div class="navbar">
        <?php
        if (isset($_SESSION['firstname'])) {
            ?>
            <ul class="left-list">
                <a href="timeline.php">
                    <li class="logo">&nbsp;</li>
                </a>
                <a href="timeline.php" class="nav-text">Socmed</a>
            </ul>
            <ul class="right-list">
                <a href="profile.php">
                    <li><?= $_SESSION['firstname']; ?></li>
                </a>
                <a href="models/logout_account.php">
                    <li>Logout</li>
                </a>
            </ul>
        <?php } else { ?>
            <ul class="right-list">
                <li><a href="login.php">Log in</a></li>
                <li><a href="index.php">Sign up</a></li>
            </ul>
        <?php } ?>
    </div>