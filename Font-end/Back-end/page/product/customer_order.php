<div class="content">
    <div class="row">
        <div class="col-sm-4 col-3">
            <h4 class="page-title">Customer Details</h4>
        </div>
    </div>

    <div class="row doctor-grid" data-aos="zoom-out-left">
        <div class="col-12">
            <table class="table table-bordered table-striped w-100 text-center" style="table-layout: fixed;">
                <thead class="bg-primary text-light">
                    <tr>
                        <th>Customer ID</th>
                        <th>Customer Name</th>
                        <th>Email</th>
                        <th>Phone Number</th>
                        <th>Address</th>
                        <th>Role</th>
                        <th>Ordered</th>
                        <th>Order Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $mySql = "
                        SELECT
                            o.order_id, 
                            o.order_date,
                            c.customer_id, 
                            c.user_name, 
                            c.email, 
                            c.phone_number, 
                            r.role_name, 
                            c.address, 
                            p.product_name
                        FROM ecm_customer AS c
                        LEFT JOIN ecm_role AS r ON r.Role_id = c.role_id
                        LEFT JOIN ecm_order AS o ON o.customer_id = c.customer_id
                        LEFT JOIN ecm_order_items AS oi ON o.order_id = oi.order_id
                        LEFT JOIN ecm_product AS p ON p.product_id = oi.product_id
                        ORDER BY c.customer_id, o.order_date
                    ";

                    $result = mysqli_query($connection, $mySql);

                    if(mysqli_num_rows($result) > 0){
                        while($row = mysqli_fetch_assoc($result)){
                    ?>
                            <tr>
                                <td><?= $row['customer_id'] ?></td>
                                <td><?= $row['user_name'] ?></td>
                                <td><?= $row['email'] ?></td>
                                <td><?= $row['phone_number'] ?></td>
                                <td><?= $row['address'] ?></td>
                                <td><?= $row['role_name'] ?></td>
                                <td><?= $row['product_name'] ?? '-' ?></td>
                                <td><?= $row['order_date'] ?? '-' ?></td>
                            </tr>
                    <?php
                        }
                    } else {
                        echo '<tr><td colspan="8">No customers found!</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
