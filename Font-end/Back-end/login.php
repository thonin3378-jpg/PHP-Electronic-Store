<?php 
    session_start();
    require_once '../database/db_connection.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <link rel="shortcut icon" type="image/x-icon" href="https://play-lh.googleusercontent.com/S2JQEC-agNOY6E6Kne3nCbjhGPPMWwti6BdpUt72q9w33Ou6mACktv9-uN_xUaFXvA">
    <title>Login Form</title>
    <link rel="stylesheet" type="text/css" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="assets/css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="assets/css/style.css">

</head>

<body>
    <div class="main-wrapper account-wrapper">
        <div class="account-page">
			<div class="account-center">
				<div class="account-box">
                    <form action="#" method="post" class="form-signin">
						<div class="account-logo">
                            <a href="#"><img src="https://play-lh.googleusercontent.com/S2JQEC-agNOY6E6Kne3nCbjhGPPMWwti6BdpUt72q9w33Ou6mACktv9-uN_xUaFXvA" alt=""></a>
                        </div>
                        
                        <?php
                            if(isset($_POST['btn_login'])){
                                $user_name_or_email = $_POST['txt_name_or_email'];
                                $password = $_POST['txt_password'];
                                // $userPassword = md5($password);

                                // echo $user_name_or_email;
                                // echo $userPassword;
                                

                                if(empty($user_name_or_email) || empty($password)){
                                    msgstyle('You should to input User and Password !','warningg');
                                }else{
                                    $sql = "SELECT * from user_login where User_Name = '$user_name_or_email' and Password = '$password'";
                                    $result = $connection->query($sql);
                                    
                                    if(mysqli_num_rows($result) > 0){
                                        $row = mysqli_fetch_array($result);
                                        // session_start();
                                        $_SESSION['user_login'] = $user_name_or_email;
                                        $_SESSION['user_role'] = $row['role_id'];

                                        echo $_SESSION['user_login'];

                                        header("location: index.php");
                                    }else{
                                        header("location: index.php");
                                    }
                                }
                            }
                            
                        ?>
                        <div class="form-group">
                            <label>Username or Email</label>
                            <input type="text" name="txt_name_or_email" autofocus="" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" name="txt_password" class="form-control">
                        </div>
                        <div class="form-group text-right">
                            <a href="#">Forgot your password?</a>
                        </div>
                        <div class="form-group text-center">
                            <button type="submit" name="btn_login" class="btn btn-primary account-btn">Login</button>
                        </div>
                        <!-- <div class="text-center register-link">
                            Don’t have an account? <a href="register.php">Register Now</a>
                        </div> -->
                    </form>
                </div>
			</div>
        </div>
    </div>
    <script src="assets/js/jquery-3.2.1.min.js"></script>
	<script src="assets/js/popper.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/app.js"></script>
</body>


<!-- login23:12-->
</html>