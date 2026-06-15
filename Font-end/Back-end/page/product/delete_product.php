<?php
   require_once __DIR__ . '/../../../database/db_connection.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Delete Product</title>
    <!-- Load SweetAlert -->
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
</head>
<body>
<?php
    if(isset($_GET['pro_id']) && is_numeric($_GET['pro_id'])){
        $id = $_GET['pro_id'];

        // Get doctor photo name
        $photoQuery = mysqli_query($connection, "SELECT product_photo FROM ecm_product WHERE product_id = $id");
        $photoData = mysqli_fetch_assoc($photoQuery);

        // Delete doctor from database
        $sql = "DELETE FROM ecm_product WHERE product_id = $id";
        $result = mysqli_query($connection, $sql);

        if(!$result){
            echo "<script>
                swal({
                    title: 'Error!',
                    text: 'Unable to delete product.',
                    icon: 'error',
                    button: 'OK'
                }).then(() => {
                    window.location.href = '../../index.php?product=product';
                });
            </script>";
        } else {
            // Delete photo
            if(!empty($photoData['product_photo'])){
                $filePath = '../../assets/img/img_product/' . $photoData['product_photo'];
                if(file_exists($filePath)){
                    unlink($filePath);
                }
            }

            // Show swal then redirect
            echo "<script>
                swal({
                    title: 'Deleted!',
                    text: 'Doctor has been deleted successfully!',
                    icon: 'success',
                    button: 'OK'
                }).then(() => {
                    window.location.href = 'index.php?product=product&msg=202';
                });
            </script>";
        }
    } else {
        echo "Invalid request!";
    }
?>
</body>
</html>
