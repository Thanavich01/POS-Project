<?php session_start(); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="header">
        <h2>Login</h2>
    </div>

    <form action="login_db.php" method="post">
        <!-- แสดง error message ถ้ามี -->
        <?php if (isset($_SESSION['error'])) : ?>
            <div class="error">
                <h3><?php echo $_SESSION['error']; ?></h3>
                <?php unset($_SESSION['error']); // เคลียร์ error หลังจากแสดง ?>
            </div>
        <?php endif ?>

        <div class="input-group">
            <label for="username">Username</label>
            <input type="text" name="username" id="username" required>
        </div>

        <div class="input-group">
            <label for="password">Password</label>
            <input type="password" name="password" id="password" required>
        </div>

        <div class="input-group">
            <button type="submit" name="login_user" class="btn">Login</button>
        </div>

        <p>Not yet a member? <a href="register.php">Sign UP</a></p>

    </form>

</body>
</html>
