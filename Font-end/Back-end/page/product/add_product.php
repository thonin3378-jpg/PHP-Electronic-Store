<div class="content">
                <div class="row">
                    <div class="col-lg-8 offset-lg-2">
                        <h4 class="page-title">Add Product</h4>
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

                            $msg_prouct_name = '<span style="font-size:15px; color:red; font-family:Khmer OS Freehand;">* Please input product name !</span>';
                            $msg_product_price = '<span style="font-size:15px; color:red; font-family:Khmer OS Freehand;">* Please input product price !</span>';
                            $msg_product_date = '<span style="font-size:15px; color:red; font-family:Khmer OS Freehand;">* Please input product date !</span>';
                            $msg_product_photo = '<span style="font-size:15px; color:red; font-family:Khmer OS Freehand;">* Please input product photo !</span>';

                            $errPhoto = '';

                            $errName =$errPrice = $errdate = "";  
                            $productName = $productPrice = $ProductPhoto = $doctorPhone = $doctorEmail = $doctorAddress = $doctorNationity = $doctorDepartment = "";

                            $product_code = 'PTRC'.date('yyyymmdd').rand().'ECM';
                            
                            if(isset($_POST['btn_add_product'])){

                                $productCode = $_POST['txt_product_code'];
                                $productName = $_POST['txt_produce_name'];
                                $productPrice = $_POST['txt_product_price'];
                                $productStock = $_POST['select_Stock_id'];
                                $productCategory = $_POST['select_Catagory_id'];
                                $productDescription = $_POST['txt_product_detail'];
                                
                                
                                $product_date = strtr($_POST['txt_product_date'],'/','-'); //28/08/2025 =>30-08-2025
                                $fmt_date_dob = date('Y-m-d', strtotime($product_date));

                                
                                if (empty($productName)) {  
                                    $errName = $msg_prouct_name;  
                                } else {  
                                    $Temp_doctorName = input_data($productName);  
                                    if (!preg_match("/^[a-zA-Z 0-9 ]*$/", $Temp_doctorName)) {  
                                        // $errName = "Only alphabets and white space are allowed";  
                                        $errName = '<span style="font-size:15px; color:red; font-family:Khmer OS Freehand;">* Only alphabets and white space are allowed !</span>';

                                    }  
                                }
                                if (empty($productPrice)) {  
                                    $errPrice = $msg_product_price;  
                                } else {  
                                    $Temp_errPrice = input_data($productPrice);  
                                    if (!preg_match("/^[0-9.]*$/", $Temp_errPrice)) {  
                                        // $errLicense = "Only alphabets and white space are allowed"; 
                                        $errPrice = '<span style="font-size:15px; color:red; font-family:Khmer OS Freehand;">* Only number are allowed !</span>'; 
                                         
                                    }  
                                }
                                   

                                // =-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=

                                $file_name = $_FILES['file_product_photo']['name'];
                                $file_size = $_FILES['file_product_photo']['size'];
                                $file_type = $_FILES['file_product_photo']['type'];
                                $file_tmp = $_FILES['file_product_photo']['tmp_name'];

                                $fileName_str = explode('.',$file_name);
                                $file_ext = strtolower(end($fileName_str));
                                $new_fileName = md5(time().$file_name).'.'.$file_ext;

                                $ext = array('jpeg', 'png', 'jpg', 'mp4');

                            //     // =-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=

                                if($file_name == ''){
                                    $errPhoto = $msg_product_photo;
                                }else{                                    
                                    if($file_size > 2097152){
                                        msgstyle('File size must be smaller than 2mb !','danger');
                                        // echo 'File size must be smaller than 2mb !';
                                    }else{
                                        if(in_array($file_ext, $ext) === false){
                                            msgstyle('Ext not allowed, please choose a jpg, png, mp4 !','danger');                                           
                                        }else{                                            
                                            if($productName != '' && $productPrice != ''  && $new_fileName != ''){
                                                move_uploaded_file($file_tmp, 'assets/img/img_product/'.$new_fileName);
                                                
                                                $sql_insert = "
                                                    INSERT INTO `ecm_product`(
                                                        product_code,
                                                        product_name,
                                                        price,
                                                        stock_id,
                                                        category_id,
                                                        product_photo,
                                                        description,
                                                        product_date
                                                    ) 
                                                    VALUES (
                                                        '$productCode',
                                                        '$productName',
                                                        '$productPrice',
                                                        '$productStock',
                                                        '$productCategory',
                                                        '$new_fileName',
                                                        '$productDescription',
                                                        '$fmt_date_dob'
                                                    );
                                                ";
                                                // echo $new_fileName

                                                if(mysqli_query($connection,$sql_insert)){
                                                    echo "<script>
                                                                swal({
                                                                    title: 'Good job!',
                                                                    text: 'Product has been added successfully!',
                                                                    icon: 'success',
                                                                    button: 'OK'
                                                                });
                                                            </script>";
                                                }else{
                                                    msgstyle('Something wrong when insert Product data, Error !','danger');
                                                }
                                            }
                                        }
                                        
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
                                        <input class="form-control" type="text" name="txt_product_code" value="<?= $product_code?>" readonly>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label>Product Name<span class="text-danger"> *</span></label>
                                        <input class="form-control" type="text" name="txt_produce_name" value="">
                                        <?= $errName ?> 
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label>Product Price<span class="text-danger"> *</span></label>
                                        <input class="form-control" type="text" name="txt_product_price" value="">
                                        <?= $errPrice ?>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-6 col-lg-6">
									<div class="form-group">
										<label>Product Stock<span class="text-danger"> *</span></label>
											<select class="form-control select" name="select_Stock_id">
                                                <!-- <option value="">Choose Stock</option> -->
                                                <?php
                                                    $result = mysqli_query($connection,'select * from product_stock;');
                                                    while($row = mysqli_fetch_array($result)){
                                                       echo '<option value="'.$row['stock_id'].'">'.$row['stock_name'].'</option>';
                                                    }
                                                ?>													
											</select>
                                            <?//= $errDepartment ?>
										</div>
								</div>
                                <div class="col-sm-6 col-md-6 col-lg-6">
									<div class="form-group">
										<label>Product Category<span class="text-danger"> *</span></label>
											<select class="form-control select" name="select_Catagory_id">
                                                <option value="">Choose Catagory</option>
                                                <?php
                                                    $result = mysqli_query($connection,'select * from ecm_categories;');
                                                    while($row = mysqli_fetch_array($result)){
                                                       echo '<option value="'.$row['category_id'].'">'.$row['category_name'].'</option>';
                                                    }
                                                ?>													
											</select>
                                            <?//= $errDepartment ?>
										</div>
								</div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label>Product Date Add<span class="text-danger"> *</span></label>
                                        <div class="cal-icon">
                                            <input type="text" class="form-control datetimepicker" name="txt_product_date" value="<?//= $doctorDob ?>">
                                        </div>
                                        <?//= $errDob ?>
                                    </div>
                                </div>
                                
                                <div class="col-sm-12">
									<div class="form-group">
										<label>Product Photo<span class="text-danger"> *</span></label>
										<div class="profile-upload">
											<div class="upload-img">
												<img alt="" src="assets/img/user.jpg">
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
                                <textarea class="form-control" rows="3" cols="30" name="txt_product_detail"></textarea>
                            </div>
                            
                            <div class="m-t-20 text-center">
                                <button type="submit" class="btn btn-primary submit-btn" name="btn_add_product">Add Product</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
