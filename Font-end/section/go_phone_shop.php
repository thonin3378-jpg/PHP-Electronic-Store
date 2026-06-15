<div class="container">
        <div class="row">
          <div class="display-header d-flex justify-content-between pb-3">
            <h2 class="display-7 text-dark text-uppercase">Mobile Products</h2>
            <div class="btn-right text-light">
              <a href="shop.html" class="btn btn-medium btn-normal text-uppercase">Go to Shop</a>
            </div>
          </div>
          <div class="swiper product-swiper">
            <div class="swiper-wrapper">
              <!-- ------------------------------------------------------------- -->
              <?php
                //   $sql = "SELECT * FROM ecm_product WHERE category_id = 1 LIMIT 5;";
                //   $result = mysqli_query($connection, $sql);
                //   $num = mysqli_num_rows($result);
                  
                        
                //   if($num > 0){
                //     while($row = mysqli_fetch_array($result)){
              ?>
                <div class="swiper-slide">
                  <div class="product-card position-relative">
                    <div class="image-holder">
                      <a href="#"><img src="Back-end/assets/img/img_product/<?//= $row['product_photo'] ?>" alt="product-item" class="img-fluid"></a>

                    </div>
                    <div class="cart-concern position-absolute">
                      <div class="cart-button d-flex">
                        <a href="#" class="btn btn-medium btn-black">Add to Cart<svg class="cart-outline"><use xlink:href="#cart-outline"></use></svg></a>
                      </div>
                    </div>
                    <div class="card-detail d-flex justify-content-between align-items-baseline pt-3">
                      <h3 class="card-title text-uppercase">
                        <a href="#"><?//= $row['product_name'] ?></a>
                      </h3>
                      <span class="item-price text-primary">$<?//= $row['price'] ?></span>
                    </div>
                  </div>
                </div>
                <?php
            //   }
                    // }else{
                    //   echo 'No doctor record...!';
                    // }
              ?>  
              <!-- ---------------------------------------------------------------------------------- -->
            </div>
          </div>
        </div>
      </div>
      <div class="swiper-pagination position-absolute text-center"></div>

<style>
  /* ===== Product Section Styling ===== */
.container {
  padding: 60px 0;
}

.display-header {
  margin-bottom: 40px;
  border-bottom: 2px solid #f2f2f2;
  padding-bottom: 10px;
}

.display-header h2 {
  font-weight: 700;
  font-size: 1.6rem;
  letter-spacing: 1px;
}

.btn-right a {
  background-color: #0d6efd;
  color: #fff;
  font-weight: 500;
  padding: 10px 25px;
  border-radius: 30px;
  text-decoration: none;
  transition: 0.3s ease;
}

.btn-right a:hover {
  background-color: #0066ffb3;
  color: lightgoldenrodyellow;
}

/* ===== Product Card ===== */
.product-card {
  background: #fff;
  border-radius: 15px;
  overflow: hidden;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
  transition: all 0.3s ease;
  position: relative;
  margin: 15px 0;
}

.product-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
}

/* Product image */
.image-holder {
  height: 260px;
  overflow: hidden;
  background: #ffffffff;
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

.cart-button a {
  background-color: #0d6efd;
  color: #fff;
  font-weight: 500;
  padding: 10px 25px;
  border-radius: 25px;
  text-decoration: none;
  transition: all 0.3s ease;
}

.cart-button a:hover {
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

.card-title a:hover {
  color: #ffffffff;
}

.item-price {
  font-size: 1.1rem;
  font-weight: 700;
  color: #0d6efd;
}

</style>