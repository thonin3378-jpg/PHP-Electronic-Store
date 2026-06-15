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
      <h2 class="display-7 text-dark text-uppercase">Mobile Products</h2>
    </div>

    <div class="product-grid d-flex flex-wrap justify-content-between">
      <?php
        $sql = "SELECT * FROM ecm_product WHERE category_id = 1";
        $result = mysqli_query($connection, $sql);

        if(mysqli_num_rows($result) > 0){
          while($row = mysqli_fetch_array($result)){
      ?>
        <form class="product-card" method="POST" action="">
          <div class="image-holder">
            <a href="index.php?section=Product&pro_id=<?= $row['product_id'] ?>">
              <img src="Back-end/assets/img/img_product/<?= $row['product_photo'] ?>" 
                   alt="product-item" class="img-fluid">
            </a>
          </div>

          <div class="cart-concern position-absolute">
            <button class="btn btn-black" type="submit" name="btn_add_toCard" 
                    value="<?= $row['product_id'] ?>">
              Add to Cart
              <svg class="cart-outline">
                <use xlink:href="#cart-outline"></use>
              </svg>
            </button>
          </div>

          <?php
            if($row['stock_id'] == '1'){
              echo '<p class="text-center text-success fw-bold">
                      <span class="bg-success text-light p-1 pb-2 pe-3 ps-3 rounded-pill">
                        In Stock
                      </span>
                    </p>';
            } else {
              echo '<p class="text-center text-danger fw-bold">
                      <span class="bg-danger text-light p-1 pe-3 pb-2 ps-3 rounded-pill">
                        Out Stock
                      </span>
                    </p>';
            }
          ?>

          <div class="card-detail d-flex justify-content-between align-items-baseline pt-3">
            <h5 class="card-title text-uppercase">
              <a href="#"><?= $row['product_name'] ?></a>
            </h5>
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

<!-- Cart Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg"> 
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Product Added to Cart</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <table class="table table-bordered table-striped w-100 text-center">
          <thead>
            <tr class="bg-dark text-light">
              <th>Order ID</th>
              <th>Product ID</th>
              <th>Order Date</th>
              <th>Product Name</th>
              <th>Price</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
             <?php 
                  $mySql = "SELECT * FROM pro_order";
                  $result = mysqli_query($connection, $mySql);
                  if(mysqli_num_rows($result) > 0){
                      while($row = mysqli_fetch_assoc($result)){
              ?>
                        <tr>
                            <td><?= $row['cus_order_id'] ?></td>
                            <td><?= $row['Order_id'] ?></td>
                            <td><?= $row['Order_date'] ?></td>
                            <td><?= $row['Order_name'] ?></td>
                            <td><?= $row['total'] ?></td>
                            <td>
                              <a href="?delete_order_id=<?= $row['cus_order_id'] ?>" 
                                 class="btn btn-danger">
                                <i class="bi bi-trash3"></i>
                              </a>
                            </td>
                        </tr>
              <?php
                      }
                  } else {
                      echo '<tr><td colspan="6">No products in cart.</td></tr>';
                  }
              ?>
          </tbody>
        </table>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#cartSummaryModal" data-bs-dismiss="modal">Buy Now</button>
      </div>
    </div>
  </div>
</div>

<!-- Cart Summary Modal -->
<div class="modal fade" id="cartSummaryModal" tabindex="-1" aria-labelledby="cartSummaryLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl"> 
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="cartSummaryLabel">Cart Summary</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <table class="table table-bordered w-100 text-center">
          <thead>
            <tr class="bg-dark text-light">
              <th>Image</th>
              <th>Product Name</th>
              <th>Price</th>
              <th>Quantity</th>
              <th>Subtotal</th>
            </tr>
          </thead>
          <tbody>
            <?php
              $cartSql = "SELECT p.*, pr.total, pr.cus_order_id
                          FROM pro_order pr 
                          JOIN ecm_product p ON pr.Order_id = p.product_id";
              $cartResult = mysqli_query($connection, $cartSql);

              $grandTotal = 0;
              if(mysqli_num_rows($cartResult) > 0){
                while($cartItem = mysqli_fetch_assoc($cartResult)){
                  $subtotal = $cartItem['total'];
                  $grandTotal += $subtotal;
            ?>
              <tr>
                <td><img src="Back-end/assets/img/img_product/<?= $cartItem['product_photo'] ?>" width="80"></td>
                <td><?= $cartItem['product_name'] ?></td>
                <td>$<?= $cartItem['price'] ?></td>
                <td>1</td>
                <td>$<?= $subtotal ?></td>
              </tr>
            <?php
                }
              } else {
                echo '<tr><td colspan="5">No products in cart</td></tr>';
              }
            ?>
          </tbody>
          <tfoot>
            <tr>
              <th colspan="4" class="text-end">Total:</th>
              <th>$<?= $grandTotal ?></th>
            </tr>
          </tfoot>
        </table>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#checkoutModal" data-bs-dismiss="modal">Checkout</button>
      </div>
    </div>
  </div>
</div>

<!-- Checkout Modal with QR -->
<div class="modal fade" id="checkoutModal" tabindex="-1" aria-labelledby="checkoutLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg"> 
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="checkoutLabel">Payment</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center">
        <h5 class="mb-3">Scan QR Code to Pay</h5>
        <div class="d-flex justify-content-around mb-3">
          <span class="rounded-pill me-3">
              <img src="section/dullar.png" alt="QR Code 1" width="250">
          </span>
          <span class="rounded-pill">
              <img src="section/khmer.png" alt="QR Code 2" width="250">
          </span>
        </div>
        <h5>Total Payment: $<?= $grandTotal ?></h5>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-success">I Paid</button>
      </div>
    </div>
  </div>
</div>
