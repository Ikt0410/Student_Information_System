<!DOCTYPE html>
<html>
<head>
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

    if(isset($_POST['submit'])){
$name=$_POST["name"];
$username=$_POST["uname"];
$password=$_POST["password"];
$repassword=$_POST["cpassword"];
$email=$_POST["email"];
$usertype=$_POST["user_type"];






$sql = "INSERT INTO user_login (login_name,login_username,user_email,login_password,confirm_password,user_type) 
VALUES 
('$name','$username','$email','$password','$repassword','$usertype')";
            mysqli_query($conn,$sql);
$select_password = mysqli_query($conn, "SELECT * FROM `user_login` WHERE login_username = '$username' AND login_password = '$password'") or die('query failed');
	if(mysqli_num_rows($select_password) > 0){
	$passrow=mysqli_fetch_assoc($select_password);
	if(($passrow["login_password"])==($passrow["confirm_password"])){
		      
     
           if($passrow['user_type'] == 'admin'){
     
             
              header('location:home.php');
     
     
        }else{
           $message[] = 'incorrect username or password!';
        }

	}


	else {
            alert('Wrong Password');
		}
           
} 
    


    }


    ?>

<div class="nav-links">

                <ul>
                    <li><a href="index.php">Login</a></li> 
                    
                </ul>
                </div>
</body>

<div class="form-container">

<form action="" method="post">
    <h3>Register now(TO ACCESS SELECT 'admin' FOR USER TYPE)</h3>
    <input type="text" name="name" placeholder="enter your name" required class="box">
    <input type="email" name="email" placeholder="enter your email" required class="box">
    <input type="text" name="uname" placeholder="enter your username" required class="box">
    <input type="password" name="password" placeholder="enter your password" required class="box">
    <input type="password" name="cpassword" placeholder="confirm your password" required class="box">
    
    <select name="user_type" class="box">
         <option value="user">user</option>
         <option value="admin">admin</option>
    </select>
    <input type="submit" name="submit" value="register now" class="btn">
    <p>already have an account? <a href="index.php">login now</a></p>

</form>

</div>
</html>

  

  