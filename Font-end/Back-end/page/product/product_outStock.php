            <div class="content">
                <div class="row">
                    <div class="col-sm-4 col-3">
                        <h4 class="page-title">Product Out Stock</h4>
                    </div>
                    <div class="col-sm-8 col-9 text-right m-b-20">
                        <a href="index.php?product=add_product" class="btn btn-primary btn-rounded float-right"><i class="fa fa-plus"></i> Add Product</a>
                    </div>
                </div>
                
				<div class="row doctor-grid" data-aos="fade-right">
                    <?php 
                        $mySql = " SELECT
                                        pro.*,
                                        pro_sto.stock_name,
                                        gate.category_name
                                    FROM ecm_product AS pro
                                    INNER JOIN product_stock AS pro_sto ON pro.stock_id = pro_sto.stock_id
                                    INNER JOIN ecm_categories AS gate ON pro.category_id = gate.category_id
                                    WHERE stock_name = 'Out Stock';
                                ";

                        $result = mysqli_query($connection, $mySql);
                        $num = mysqli_num_rows($result);
                        //echo $num;
                        
                        if($num > 0){
                            while($row = mysqli_fetch_array($result)){
                                
                    ?>
                        <div class="col-md-4 col-sm-6 col-lg-3 mb-4">
                            <style>
                                .product-card {
                                background: #fff;
                                border-radius: 14px;
                                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
                                text-align: center;
                                transition: all 0.3s ease;
                                overflow: hidden;
                                position: relative;
                                }

                                .product-card:hover {
                                transform: translateY(-5px);
                                box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
                                }

                                .product-card img {
                                width: 100%;
                                height: 200px;
                                object-fit: contain;
                                margin-top: 20px;
                                }

                                .product-card .card-body {
                                padding: 15px 20px;
                                }

                                .product-card h5 {
                                font-size: 18px;
                                font-weight: 600;
                                color: #333;
                                margin-bottom: 5px;
                                }

                                .product-card p {
                                color: #777;
                                font-size: 14px;
                                margin-bottom: 0;
                                }

                                .product-card .card-footer {
                                background: #f9f9f9;
                                border-top: 1px solid #eee;
                                padding: 12px 20px;
                                text-align: center;
                                }

                                .learn-more {
                                text-decoration: none;
                                color: #0071e3;
                                font-weight: 500;
                                transition: color 0.3s;
                                }

                                .learn-more:hover {
                                color: #005bb5;
                                text-decoration: underline;
                                }

                                .dropdown.profile-action {
                                position: absolute;
                                top: 10px;
                                right: 10px;
                                }

                                .dropdown-menu a {
                                font-size: 14px;
                                }

                                .dropdown-menu i {
                                margin-right: 5px;
                                }
                            </style>
                            <div class="product-card">
                                <div class="dropdown profile-action">
                                <a href="#" class="action-icon dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
                                    <i class="fa fa-ellipsis-v"></i>
                                </a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a class="dropdown-item" href="index.php?product=edit_product&pro_id=<?= $row['product_id'] ?>">
                                    <i class="fa fa-pencil"></i> Edit
                                    </a>
                                    <a class="dropdown-item" href="index.php?product=delete_product&pro_id=<?= $row['product_id'] ?>" 
                                    onclick="return confirm('Are you sure you want to delete this product?')">
                                    <i class="fa fa-trash"></i> Delete
                                    </a>
                                </div>
                                </div>

                                <a href="index.php?product=view_product&pro_id=<?= $row['product_id'] ?>">
                                    <img src="assets/img/img_product/<?= $row['product_photo'] ?>" alt="">
                                </a>
                               
                                
                                <div class="card-body">
                                <h5><?= $row['product_name'] ?></h5>
                                <p>From <span style="font-size: 16px; color: red;">$<?= number_format($row['price'], 2) ?></span> </p>
                                <p>
                                    <?php 
                                        $stock = $row['stock_name'];
                                        if($stock == 'In Stock'){
                                            echo '<p style="font-size: 16px; color:green">In Stock</p>';
                                        }else{
                                            echo '<u><p style="font-size: 16px; color:red">Out Stock</p></u>';
                                        }
                                        
                                    ?>
                                </p>
                                </div>

                                <div class="card-footer">
                                <a href="index.php?doctor=view_product&pro_id=<?= $row['product_id'] ?>" class="learn-more">
                                    Learn More <i class="fa fa-chevron-right"></i>
                                </a>
                                </div>
                            </div>
                            </div>

   
                    <?php
                            }
                        }else{
                            echo 'No doctor record...!';
                        }
                    ?>                   
                </div>
				<div class="row">
                    <div class="col-sm-12">
                        <div class="see-all">
                            <a class="see-all-btn" href="javascript:void(0);">Load More</a>
                        </div>
                    </div>
                </div>
            </div>