
<?php
include __DIR__ . "../views/res/header.php";
?>

<div class="container">
    <div class="banner">
        <p class="title">Profile</p>
        <h2><?= ($_SESSION['firstname'] . " " . $_SESSION['lastname']); ?></h2>
        <div class="profile_pic">

        </div>
    </div>
    <div class="post-container">
        <form action="models/add_post.php" class="POST">
            <textarea id="post_area" name="post_Area" placeholder="What's in your mind"></textarea>
            <input type="submit" id="post-btn" value="post"/>
        </form>
        
        <div class="user-posts">
             <?php
                include 'models/load_user_posts.php'
             ?>
        </div>
        
    </div>
</div>
<?php include __DIR__ . "../views/res/footer.php"; ?> 