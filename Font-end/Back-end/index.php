<?php 

    session_start();
    require_once '../database/db_connection.php';

    if(!isset($_SESSION['user_login'])){
        header('location: login.php');
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <link rel="shortcut icon" type="image/x-icon" href="https://media.istockphoto.com/id/1392686375/vector/back-end-icon-simple-element-from-website-development-collection-filled-back-end-icon-for.jpg?s=612x612&w=0&k=20&c=4HkElF4eqxullGDZyEcgOnDcKFk8GzdETDoEWaiKyi4=">
    <title>ADMIN-Product-Dashboard</title>
    <?php require_once ('layout/styleshop.php')  ?>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js" integrity="sha512-A7AYk1fGKX6S2SsHywmPkrnzTZHrgiVT7GcQkLGDe2ev0aWb8zejytzS8wjo7PGEXKqJOrjQ4oORtnimIRZBtw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    
</head>
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
<body>
    <div class="main-wrapper">
        <!-- Start Header -->
        <?php require_once ('layout/header.php')  ?>
        <!-- End Header -->

        <div class="sidebar" id="sidebar">
            <!-- Start Sidebar -->
            <?php require_once ('layout/left_side_bar.php')  ?>
            <!-- End Sidebar -->
        </div>
        <div class="page-wrapper">

            <?php 
                //require_once ('layout/master.php')  
                //require_once ('page/doctors/doctor.php')
                if(isset($_GET['product'])){
                    include('page/product/'.$_GET['product'].'.php');
                }else if(isset($_GET['patients'])){
                    include('page/patients/'.$_GET['patient'].'.php');
                }else if(isset($_GET['appointments'])){
                    include('page/appointments/'.$_GET['appointment'].'.php');
                }else{
                    require_once ('layout/master.php');
                }
            ?>
            


            <div class="notification-box">
                <!-- Start Notification -->
                <?php require_once ('page/message/chat.php')  ?>
                <!-- End Notification -->
            </div>
        </div>
    </div>
    <?php require_once ('layout/jsShop.php')  ?>
</body>



</html>