<?php
require_once('./database/db_connection.php');
?>
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

<?php
// Handle Add to Cart
if (isset($_POST['btn_add_toCard'])) {
    $id = $_POST['btn_add_toCard']; // product_id from button value

    $sql = "SELECT * FROM ecm_product WHERE product_id = '$id'";
    $result = mysqli_query($connection, $sql);
    $row = mysqli_fetch_array($result);

    if ($row) {
        $Pro_id = $row['product_id'];
        $Pro_name = $row['product_name'];
        $dateTIme = date('Y-m-d');
        $Pro_Price = $row['price'];

        $insertData = "INSERT INTO `pro_order`
                      (`Order_date`, `Order_name`, `Order_id`, `total`) 
                      VALUES 
                      ('$dateTIme', '$Pro_name', '$Pro_id', '$Pro_Price')";

        if (mysqli_query($connection, $insertData)) {
            echo "<script>
              swal({
                title: 'Good',
                text: 'Product Added to cart',
                icon: 'success',
                button: 'OK'
              });
            </script>";
        } else {
            echo "<script>alert('Something went wrong when adding product');</script>";
        }
    }
}

// Handle Delete from Cart
if (isset($_GET['delete_order_id'])) {
    $deleteId = $_GET['delete_order_id'];
    $deleteSql = "DELETE FROM pro_order WHERE cus_order_id = '$deleteId'";
    if (mysqli_query($connection, $deleteSql)) {
        echo "<script>
                swal({
                    title: 'Deleted',
                    text: 'Product removed from cart',
                    icon: 'success',
                    button: 'OK'
                }).then(() => { window.location='index.php'; });
              </script>";
    }
}
?>

<div class="container">
  <div class="row">
    <div class="display-header d-flex justify-content-between pb-3">
      <h2 class="display-7 text-dark text-uppercase">Controller Products</h2>
    </div>

    <!-- Flex container for cards -->
    <div class="product-grid d-flex flex-wrap justify-content-between">
      <?php
        $sql = "SELECT * FROM ecm_product WHERE category_id = 3";
        $result = mysqli_query($connection, $sql);
        if(mysqli_num_rows($result) > 0){
          while($row = mysqli_fetch_array($result)){
      ?>
        <form class="product-card" method="POST" action="">
          <div class="image-holder">
            <a href="index.php?section=Product&pro_id=<?= $row['product_id'] ?>">
              <img src="Back-end/assets/img/img_product/<?= $row['product_photo'] ?>" alt="product-item" class="img-fluid">
            </a>
          </div>

          <div class="cart-concern position-absolute">
            <div class="cart-button d-flex justify-content-center">
              <button type="submit" name="btn_add_toCard" value="<?= $row['product_id'] ?>" class="btn btn-medium btn-black">
                Add to Cart
                <svg class="cart-outline"><use xlink:href="#cart-outline"></use></svg>
              </button>
            </div>
          </div>

          <?php
            $stock = $row['stock_id'];
            if($stock == '1'){
              echo '<p class="text-center text-success fw-bold"><span class="bg-success text-light p-1 pb-2 pe-3 ps-3 rounded-pill">In Stock</span></p>';
            }else{
              echo '<p class="text-center text-danger fw-bold"><span class="bg-danger text-light p-1 pe-3 pb-2 ps-3 rounded-pill">Out Stock</span></p>';
            }
          ?>

          <div class="card-detail d-flex justify-content-between align-items-baseline pt-3">
            <h5 class="card-title text-uppercase"><a href="#"><?= $row['product_name'] ?></a></h5>
            <h5 class="item-price text-primary">$<?= $row['price'] ?></h5>
          </div>
        </form>
      <?php
          }
        } else {
          echo 'No product record...!';
        }
      ?>
    </div>
  </div>
</div>

<style>
/* Flex grid for products */
.product-grid {
  gap: 20px; /* spacing between cards */
}

.product-card {
  flex: 0 0 23%; /* 4 cards per row with some margin */
  box-sizing: border-box;
  background: #fff;
  border-radius: 15px;
  overflow: hidden;
  box-shadow: 0 4px 15px rgba(0,0,0,0.1);
  margin-bottom: 30px;
  position: relative;
  transition: all 0.3s ease;
}

.product-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}

/* Product image */
.image-holder {
  height: 260px;
  overflow: hidden;
  background: #fff;
}

.image-holder img {
  width: 100%;
  height: 100%;
  object-fit: contain;
  padding: 20px;
  transition: transform 0.3s ease;
}

.product-card:hover img {
  transform: scale(1.05);
}

/* Add to Cart Button */
.cart-concern {
  position: absolute;
  bottom: 20px;
  left: 0;
  right: 0;
  display: flex;
  justify-content: center;
  opacity: 0;
  transition: all 0.4s ease;
}

.product-card:hover .cart-concern {
  opacity: 1;
}

.cart-button button {
  background-color: #0d6efd;
  color: #fff;
  font-weight: 500;
  padding: 10px 25px;
  border-radius: 25px;
  border: none;
  transition: all 0.3s ease;
}

.cart-button button:hover {
  background-color: #089842ff;
}

/* Card Details */
.card-detail {
  padding: 15px 20px 25px;
  background-color: #fff;
  border-top: 1px solid #eee;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.card-title a {
  text-decoration: none;
  color: #222;
  font-weight: 600;
  font-size: 1rem;
}

.item-price {
  font-size: 1.1rem;
  font-weight: 700;
  color: #0d6efd;
}
</style>
