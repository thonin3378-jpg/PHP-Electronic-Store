<?php 
// require_once '../database/db_connect.php';
// require_once ('layout/styleshop.php');
// require_once ('layout/jsShop.php');

// if(isset($_POST['btn_Register'])){
//     $userName = $_POST['user_name'];
//     $userPassword = $_POST['userPassword'];
//     $newPassword = md5($userPassword);
//     $email = $_POST['userEmail']; // fixed typo
//     $phone = $_POST['userPhone'];

//     $dateRegister = $_POST['txt_doctor_dob'];
//     $date_Rigister = date('Y-m-d', strtotime($dateRegister));

//     $user_status = $_POST['radio_status'];
//     $role_id = $_POST['select_role_id'];

//     if(!empty($userName) && !empty($userPassword) && !empty($email) && !empty($phone) && !empty($dateRegister) && !empty($user_status) && !empty($role_id)){
        
//         $sql_insert = "INSERT INTO user
//             (username, Userpassword, email, phone, register_date, status, role_id) 
//             VALUES
//             ('$userName', '$newPassword', '$email', '$phone', '$date_Rigister', '$user_status', $role_id)";

//         if(mysqli_query($connection,$sql_insert)){
//             // SweetAlert success with JS redirect
//             echo "<script>
//                 swal({
//                     title: 'Good job!',
//                     text: 'Rigster has been successfully !',
//                     icon: 'success',
//                     button: 'OK'
//                 }).then(() => {
//                     window.location.href = 'login.php?msg=200';
//                 });
//             </script>";
//         } else {
//             echo "<script>
//                 swal({
//                     title: 'Error!',
//                     text: 'Error in Database!',
//                     icon: 'error',
//                     button: 'OK'
//                 });
//             </script>";
//         }
//     } else {
//         echo "<script>
//             swal({
//                 title: 'Error!',
//                 text: 'All fields are required!',
//                 icon: 'error',
//                 button: 'OK'
//             });
//         </script>";
//     } 
// }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.ico">
    <title>Register Form</title>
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
                            <a href="index-2.html"><img src="assets/img/logo-dark.png" alt=""></a>
                        </div>
                        <div class="form-group">
                            <label>Username<span class="text-danger"> *</span></label>
                            <input type="text" name="user_name" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Role<span class="text-danger"> *</span></label>
                            <select class="form-control select" name="select_role_id">
                                <option value="">Choose your Role</option>
                                <?php
                                    $result = mysqli_query($connection,'SELECT * FROM role;');
                                    while($row = mysqli_fetch_array($result)){
                                        echo '<option value="'.$row['role_id'].'">'.$row['role_name'].'</option>';
                                    }
                                ?>													
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Password<span class="text-danger"> *</span></label>
                            <input type="password" name="userPassword" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Email Address<span class="text-danger"> *</span></label>
                            <input type="email" name="userEmail" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Mobile Number<span class="text-danger"> *</span></label>
                            <input type="text" name="userPhone" class="form-control">
                        </div> 
                        <div class="form-group">
                            <label>Date of Register <span class="text-danger"> *</span></label>
                            <div class="cal-icon">
                                <input type="text" class="form-control datetimepicker" name="txt_doctor_dob" value="">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="display-block">Status<span class="text-danger"> *</span></label>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="radio_status" id="doctor_active" value="active" checked>
                                <label class="form-check-label" for="doctor_active">Active</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="radio_status" id="doctor_inactive" value="inactive">
                                <label class="form-check-label" for="doctor_inactive">Inactive</label>
                            </div>
                        </div>
                        <div class="form-group text-center">
                            <button class="btn btn-primary account-btn" name="btn_Register" type="submit">Register</button>
                        </div>
                        <div class="text-center login-link">
                            Already have an account? <a href="login.php">Login</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- JS files -->
    <script src="assets/js/jquery-3.2.1.min.js"></script>
    <script src="assets/js/popper.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/app.js"></script>
</body>
</html>
