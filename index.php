<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Login</title>
    <link rel="stylesheet" type="text/css" href="styles.css">
    <style>
        .form-container {
            width: 70%;
            margin: 0 auto;
            border: 1px solid #ccc;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .box {
            width: 100%;
            padding: 10px;
            margin: 5px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .btn {
            width: 100%;
            padding: 10px;
            border: none;
            background-color: #4CAF50;
            color: white;
            border-radius: 5px;
            cursor: pointer;
        }
        .btn:hover {
            background-color: #45a049;
        }
        .nav-links ul {
            list-style-type: none;
            padding: 0;
            text-align: center;
        }
        .nav-links ul li {
            display: inline;
            margin: 0 10px;
        }
        .nav-links ul li a {
            text-decoration: none;
            color: #000;
        }
        .nav-links ul li a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <?php
    include "connect.php";

    if (isset($_POST["submit"])) {
        $username = mysqli_real_escape_string($conn, $_POST["uname"]);
        $password = mysqli_real_escape_string($conn, $_POST["password"]);

        $select_users = mysqli_query($conn, "SELECT * FROM `user_login` WHERE login_username = '$username' AND login_password = '$password'") or die('Query failed');

        if (mysqli_num_rows($select_users) > 0) {
            $row = mysqli_fetch_assoc($select_users);
            if ($row['user_type'] == 'admin') {
                header('Location: home.php');
                exit();
            } else {
                $message = 'Incorrect username or password!';
            }
        } else {
            $message = 'Incorrect username or password!';
        }
    }
    ?>

    <div class="nav-links">
        <ul>
           
            <li><a href="register.php">Register</a></li>
        </ul>
    </div>

    <div class="form-container">
        <form action="" method="post">
            <h3>Login Now</h3>
            <input type="text" name="uname" placeholder="Enter your username" required class="box">
            <input type="password" name="password" placeholder="Enter your password" required class="box">
            <input type="submit" name="submit" value="Login" class="btn">
            <?php if (isset($message)) { echo "<p>$message</p>"; } ?>
            <p>Don't have an account? <a href="register.php">Register now</a></p>
        </form>
    </div>
</body>
</html>
