<div class="container">
  <div class="row">
    <div class="display-header d-flex justify-content-between pb-3">
      <h2 class="display-7 text-dark text-uppercase">Mobile Products</h2>
    </div>

    <!-- Flex container for cards -->
    <div class="product-grid d-flex flex-wrap justify-content-between">
      <?php
        $sql = "SELECT * FROM ecm_product WHERE category_id = 4";
        $result = mysqli_query($connection, $sql);
        if(mysqli_num_rows($result) > 0){
          while($row = mysqli_fetch_array($result)){
      ?>
        <form class="product-card" method="POST">
          <div class="image-holder">
            <a href="index.php?section=Product&pro_id=<?= $row['product_id'] ?>">
              <img src="Back-end/assets/img/img_product/<?= $row['product_photo'] ?>" alt="product-item" class="img-fluid">
            </a>
          </div>

          <div class="cart-concern">
            <button class="btn btn-medium btn-black" type="submit" name="btn_add_toCard" value="<?= $row['product_id'] ?>">
              Add to Cart
              <svg class="cart-outline"><use xlink:href="#cart-outline"></use></svg>
            </button>
          </div>

          <?php
            $stock = $row['stock_id'];
            if($stock == '1'){
              echo '<p class="text-center text-success fw-bold "><span class="bg-success text-light p-1 pb-2 pe-3 ps-3 rounded-pill">In Stock</span></p>';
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

<?php
// Add to Cart functionality
if (isset($_POST['btn_add_toCard'])) {
    $id = $_POST['btn_add_toCard'];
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
                      VALUES ('$dateTIme', '$Pro_name', '$Pro_id', '$Pro_Price')";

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
?>
