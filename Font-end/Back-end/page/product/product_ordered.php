<div class="content">
    <div class="row">
        <div class="col-sm-4 col-3">
            <h4 class="page-title">Product Ordered</h4>
        </div>
    </div>

    <div class="row doctor-grid" data-aos="zoom-out-right">
        <div class="col-12">
            <table class="table table-bordered table-striped w-100 text-center" style="table-layout: fixed;">
                <thead class="bg-primary text-light">
                    <tr>
                        <th>Product ID</th>
                        <th>Product Name</th>
                        <th>Order by</th>
                        <th>Order Date</th>
                        <th>Product Category</th>
                        <th>Price</th>
                        <th>Qty</th>
                        <th>Total Amount</th>
                        <!-- <th>Action</th> -->
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $mySql = "
                        SELECT
                            c.customer_id,
                            c.user_name,
                            c.email,
                            c.phone_number,
                            c.address,
                            
                            o.order_id,
                            o.order_date,
                            
                            oi.order_item_id,
                            oi.quantity,
                            oi.price,
                            
                            p.product_id,
                            p.product_code,
                            p.product_name,
                            p.price AS product_price,
                            p.product_date,
                            p.product_photo,
                            p.description AS product_description,
                            
                            cat.category_id,
                            cat.category_name
                        FROM ecm_order AS o
                        INNER JOIN ecm_customer AS c ON o.customer_id = c.customer_id
                        INNER JOIN ecm_order_items AS oi ON o.order_id = oi.order_id
                        INNER JOIN ecm_product AS p ON oi.product_id = p.product_id
                        INNER JOIN ecm_categories AS cat ON p.category_id = cat.category_id
                    ";

                    $result = mysqli_query($connection, $mySql);

                    if(mysqli_num_rows($result) > 0){
                        while($row = mysqli_fetch_assoc($result)){
                    ?>
                            <tr>
                                <td><?= $row['product_id'] ?></td>
                                <td><?= $row['product_name'] ?></td>
                                <td><?= $row['user_name'] ?></td>
                                <td><?= $row['order_date'] ?></td>
                                <td><?= $row['category_name'] ?></td>
                                <td>$<?= $row['price'] ?></td>
                                <td><?= $row['quantity'] ?></td>
                                <td>$<?= $row['quantity'] * $row['price'] ?></td>
                            </tr>
                    <?php
                        }
                    } else {
                        echo '<tr><td colspan="8">No orders found!</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="row">
        <div class="col-sm-12">
            <div class="see-all">
                <a class="see-all-btn" href="javascript:void(0);">Load More</a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js" integrity="sha512-A7AYk1fGKX6S2SsHywmPkrnzTZHrgiVT7GcQkLGDe2ev0aWb8zejytzS8wjo7PGEXKqJOrjQ4oORtnimIRZBtw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
