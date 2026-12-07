
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Log In</title>
        <link rel="stylesheet" href="views/res/style.css">
    </head>
    <body>
        <?php
        include 'views/res/header.php';
        ?>

        <div class="registration_form">
            <form action="models/login_account.php" method="POST">

                <p style="color: gray; text-align: center; font-size: 20px; margin-bottom: 1rem;" class="introlog">Log in your account.</p>
                <div style="border-bottom: 2px solid white;"></div>
                <?php
                if (isset($_GET['err'])) {
                    echo "<p class=\"alert\">";
                    echo "Invalid Email or Password";
                    echo "</p>";
                }
                ?>
                <label for="email">Email</label>
                <input type="email" name="email" id="email"  class="input-style" placeholder="Enter your email" required>
                <label for="password">Password</label>
                <input type="password" name="password" id="password" class="input-style" placeholder="Enter your password" required > 

                <input type="submit" class="submit-btn" value="Login">

            </form>
        </div>
        <?php include 'views/res/footer.php'; ?>

    </body>
</html>
