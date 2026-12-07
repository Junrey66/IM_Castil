<!DOCTYPE html>

<html>
    <head>
        <meta charset="UTF-8">
        <title>Sign Up</title>
        <link href="views/res/style.css" rel="stylesheet" type="text/css"/>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Google+Sans:ital,opsz,wght@0,17..18,400..700;1,17..18,400..700&display=swap" rel="stylesheet">
    </head>
    <body>
        <?php
        if (isset($_SESSION['aid'])) {
            header("location:profile.php");
            exit();
        }
        include 'views/res/header.php';
        ?>

        <div class="registration_form">
            <form action="models/register_account.php" method="POST">
                <p style="color: gray; text-align: center; font-size: 20px; margin-bottom: 1rem;" class="introlog">Register</p>
                <label for="email">Email</label>
                
                <input type="email" class="input-style" name="email" id="email" placeholder="example@gmail.com" required>
                
                <label for="firstname">First Name</label>
                <input type="text" class="input-style" name="firstname" id="firstname" placeholder="Auriel">
                
                <label for="lastname">Last Name</label>
                <input type="text" class="input-style" name="lastname" id="lastname" placeholder="Damasole">
                
                <label for="password">Password</label>
                <input type="password" class="input-style" name="password" id="password" required>
                
                <label for="password"> Confirm Password</label>
                <input type="password" class="input-style" name="cpassword" id="cpassword" required>
                
                <input type="submit" class="submit-btn">
            </form>
        </div>
        <?php include 'views/res/footer.php'; ?>
    </body>
</html>
