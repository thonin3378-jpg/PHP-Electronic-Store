<div class="content">
    <div class="row">
        <div class="col-lg-8 offset-lg-2">
            <h4 class="page-title">Update Product</h4>
        </div>
    </div>

    <div class="row pt-2 pb-3">
        <div class="col-lg-12">
            <?php
                function input_data($data) {  
                    $data = trim($data);  
                    $data = stripslashes($data);  
                    $data = htmlspecialchars($data);  
                    return $data;  
                }

                // Get data to show
                $product_id = $_GET['pro_id'];
                $getDatashow = "
                    SELECT
                        pro.*,
                        pro_sto.stock_name,
                        gate.category_name
                    FROM ecm_product AS pro
                    INNER JOIN product_stock AS pro_sto ON pro.stock_id = pro_sto.stock_id
                    INNER JOIN ecm_categories AS gate ON pro.category_id = gate.category_id
                    WHERE product_id = '$product_id';
                ";

                $result = mysqli_query($connection, $getDatashow);
                $row = mysqli_fetch_array($result);

                $gategory = $row['category_id'];
                $product_Dob = date_format(date_create($row['product_date']),'d/m/Y');
                $product_photo_old = $row['product_photo'];

                // Messages
                $msg_prouct_name = '<span style="font-size:15px; color:red; font-family:Khmer OS Freehand;">* Please input product name !</span>';
                $msg_product_price = '<span style="font-size:15px; color:red; font-family:Khmer OS Freehand;">* Please input product price !</span>';

                $errPhoto = $errName = $errPrice = "";

                if(isset($_POST['btn_update_product'])){

                    $productCode = $_POST['txt_product_code'];
                    $productName = input_data($_POST['txt_produce_name']);
                    $productPrice = input_data($_POST['txt_product_price']);
                    $productStock = $_POST['select_Stock_id'];
                    $productCategory = $_POST['select_Catagory_id'];
                    $productDescription = mysqli_real_escape_string($connection, $_POST['txt_product_detail']);
                    
                    // Format date
                    $product_date = strtr($_POST['txt_product_date'],'/','-');
                    $fmt_date_dob = date('Y-m-d', strtotime($product_date));

                    // Validation
                    if (empty($productName)) {  
                        $errName = $msg_prouct_name;  
                    } elseif (!preg_match("/^[a-zA-Z0-9 ]*$/", $productName)) {  
                        $errName = '<span style="font-size:15px; color:red; font-family:Khmer OS Freehand;">* Only alphabets and numbers are allowed !</span>';
                    }  

                    if (empty($productPrice)) {  
                        $errPrice = $msg_product_price;  
                    } elseif (!preg_match("/^[0-9.]*$/", $productPrice)) {  
                        $errPrice = '<span style="font-size:15px; color:red; font-family:Khmer OS Freehand;">* Only numbers are allowed !</span>'; 
                    }

                    // Handle file upload
                    $file_name = $_FILES['file_product_photo']['name'];
                    $file_tmp = $_FILES['file_product_photo']['tmp_name'];
                    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
                    $new_fileName = ($file_name != '') ? md5(time().$file_name).'.'.$file_ext : '';

                    $ext = array('jpeg', 'png', 'jpg');
                    if($file_name != '' && !in_array($file_ext, $ext)){
                        $errPhoto = '<span style="color:red;">Only jpg, jpeg, png allowed!</span>';
                    }

                    // If no error
                    if($errName=="" && $errPrice=="" && $errPhoto==""){
                        
                        // Handle photo
                        if($file_name != ''){ 
                            move_uploaded_file($file_tmp, 'assets/img/img_product/'.$new_fileName);
                            $product_photo_final = $new_fileName;
                        } else {
                            $product_photo_final = $product_photo_old;
                        }

                        // Update query
                        $sql_update = "
                            UPDATE ecm_product SET 
                                product_name = '$productName',
                                price = '$productPrice',
                                stock_id = '$productStock',
                                category_id = '$productCategory',
                                product_photo = '$product_photo_final',
                                description = '$productDescription',
                                product_date = '$fmt_date_dob'
                            WHERE product_id = '$product_id';
                        ";

                        if(mysqli_query($connection, $sql_update)){
                            echo '<div class="alert alert-success">Product updated successfully!</div>';
                        } else {
                            echo '<div class="alert alert-danger">Something went wrong: '.mysqli_error($connection).'</div>';
                        }
                    }
                }                                                   
            ?>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8 offset-lg-2">
            <form action="#" method="POST" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label>Product Code <span class="text-danger"> *</span></label>
                            <input class="form-control" type="text" name="txt_product_code" value="<?= $row['product_code'] ?>" readonly>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label>Product Name<span class="text-danger"> *</span></label>
                            <input class="form-control" type="text" name="txt_produce_name" value="<?= $row['product_name'] ?>">
                            <?= $errName ?> 
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label>Product Price<span class="text-danger"> *</span></label>
                            <input class="form-control" type="text" name="txt_product_price" value="<?= $row['price'] ?>">
                            <?= $errPrice ?>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label>Product Stock<span class="text-danger"> *</span></label>
                            <select class="form-control select" name="select_Stock_id">
                                <?php
                                    $stock_result = mysqli_query($connection, 'SELECT * FROM product_stock;');
                                    while ($sto = mysqli_fetch_array($stock_result)) {
                                        $selected = ($sto['stock_id'] == $row['stock_id']) ? 'selected' : '';
                                        echo '<option '.$selected.' value="'.$sto['stock_id'].'">'.$sto['stock_name'].'</option>';
                                    }
                                ?>                                                    
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label>Product Category<span class="text-danger"> *</span></label>
                            <select class="form-control select" name="select_Catagory_id">
                                <?php
                                    $category_result = mysqli_query($connection, 'SELECT * FROM ecm_categories;');
                                    while ($cat = mysqli_fetch_array($category_result)) {
                                        $selected = ($cat['category_id'] == $gategory) ? 'selected' : '';
                                        echo '<option '.$selected.' value="'.$cat['category_id'].'">'.$cat['category_name'].'</option>';
                                    }
                                ?>                                                    
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label>Product Date Add<span class="text-danger"> *</span></label>
                            <div class="cal-icon">
                                <input type="text" class="form-control datetimepicker" name="txt_product_date" value="<?= $product_Dob ?>">
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-12">
                        <div class="form-group">
                            <label>Product Photo<span class="text-danger"> *</span></label>
                            <div class="profile-upload">
                                <div class="upload-img">
                                    <img alt="" src="assets/img/img_product/<?= $row['product_photo'] ?>" width="100" height="100">
                                </div>
                                <div class="upload-input">
                                    <input type="file" accept="image/*" class="form-control" name="file_product_photo">
                                </div>
                            </div>
                            <?= $errPhoto ?>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label>Product Details<span class="text-danger"> *</span></label>
                    <textarea class="form-control" rows="3" cols="30" name="txt_product_detail"><?= $row['description'] ?></textarea>
                </div>
                
                <div class="m-t-20 text-center">
                    <button type="submit" class="btn btn-primary submit-btn" name="btn_update_product">Update Product</button>
                </div>
            </form>
        </div>
    </div>
</div>
