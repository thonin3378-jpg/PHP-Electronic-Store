<?php 
    $hostName = 'localhost:3306';
    $userName = 'root';
    $password = '';

    $connection = mysqli_connect($hostName,$userName,$password);
    if(!$connection){
        echo 'Error Database Connection'.mysqli_connect_errno();
        exit();
    }

    mysqli_select_db($connection, 'ecommerce_database') or die('error when select database');

    function msgstyle($msg, $type){
    switch($type){
      case 'success':
        echo '
          <div class="col-lg-8 offset-lg-2">
            <div class="alert alert-success alert-dismissible fade show" role="alert">
              <strong>Success!</strong> '.$msg.'.
              <button type="button" class="close" data-dismiss="alert" aria-label="Close">
              <span aria-hidden="true">&times;</span>
              </button>
            </div>
          </div>
          ';
        break;
      case 'warning':
        echo '
          <div class="col-lg-8 offset-lg-2">
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
              <strong>Warning !</strong> '.$msg.'.
              <button type="button" class="close" data-dismiss="alert" aria-label="Close">
              <span aria-hidden="true">&times;</span>
              </button>
            </div>
          </div>
          ';
        break;  
      case 'warningg':
        echo '
          <div class="col-lg-12">
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
              <strong>Warning !</strong> '.$msg.'.
              <button type="button" class="close" data-dismiss="alert" aria-label="Close">
              <span aria-hidden="true">&times;</span>
              </button>
            </div>
          </div>
          ';
        break;  
      case 'info':
        echo '
          <div class="col-lg-8 offset-lg-2">
            <div class="alert alert-info alert-dismissible fade show" role="alert">
              <strong>Info!</strong> '.$msg.'.
              <button type="button" class="close" data-dismiss="alert" aria-label="Close">
              <span aria-hidden="true">&times;</span>
              </button>
            </div>
          </div>
          ';
        break;  
      case 'danger':
        echo '
          <div class="col-lg-8 offset-lg-2">
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
              <strong>Danger !</strong> '.$msg.'.
              <button type="button" class="close" data-dismiss="alert" aria-label="Close">
              <span aria-hidden="true">&times;</span>
              </button>
            </div>
          </div>
          ';
      case 'dangerous':
        echo '
          <div class="col-lg-12">
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
              <strong>Danger !</strong> '.$msg.'.
              <button type="button" class="close" data-dismiss="alert" aria-label="Close">
              <span aria-hidden="true">&times;</span>
              </button>
            </div>
          </div>
          ';
        break;  
    }
  }
?>