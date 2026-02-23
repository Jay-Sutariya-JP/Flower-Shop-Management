<?php
session_start();
if(isset($_SESSION['user'])=="")
{
header("location:index.php?msg3=stop");
exit(0);
}
require_once("connect.php");
$a=$_REQUEST['u'];
$m=mysqli_query($cn,"select * from stock where sid=$a")or die("QF");
$datas=mysqli_fetch_array($m);
if(isset($_REQUEST['submit']))
{
extract($_POST);
//value get stock table
$catnm=$datas['plant_cate_name'];
$pnm=$datas['plant_name'];
$oqty=$datas['quantity'];
$typ=$datas['type'];
$uid=$datas['uid'];

$qs=mysqli_query($cn,"select * from plant where plant_cate_name='$catnm' and plant_name='$pnm'and type='$typ' and quantity='$oqty'  and uid='$uid' ")or die("Qf stock check");

$datap=mysqli_fetch_array($qs);
$nqty=$oqty+$qty;
mysqli_query($cn,"update stock set quantity='$nqty' where  plant_cate_name='$catnm' and plant_name='$pnm'and type='$typ' and uid='$uid'")or  die("QF stock Update");

$nqty=$oqty+$qty;
mysqli_query($cn,"update plant set quantity='$nqty' where  plant_cate_name='$catnm' and plant_name='$pnm'and type='$typ' and uid='$uid'")or  die("QF stock Update"); 
header("location:view_stock.php?msg3=3");
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Titel Here</title>
  <!-- plugins:css -->
  <link rel="stylesheet" href="vendors/feather/feather.css">
  <link rel="stylesheet" href="vendors/ti-icons/css/themify-icons.css">
  <link rel="stylesheet" href="vendors/css/vendor.bundle.base.css">
  <!-- endinject -->
  <!-- Plugin css for this page -->
  <!-- End plugin css for this page -->
  <!-- inject:css -->
  <link rel="stylesheet" href="css/vertical-layout-light/style.css">
  <!-- endinject -->
  <link rel="shortcut icon" href="images/favicon.png" />
  <style type="text/css">
<!--
.style1 {color: #57b657}
-->
  </style>
</head>

<body>
  <div class="container-scroller">
    <!-- partial:../../partials/_navbar.html -->
    <?php require_once("header.php");?>
    <!-- partial -->
    <div class="container-fluid page-body-wrapper">
      <!-- partial:../../partials/_settings-panel.html -->
    
      <!-- partial -->
      <!-- partial:../../partials/_sidebar.html -->
      <?php require_once("sidebar.php");?>
      <!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
          <div class="row">
            <div class="col-lg-2 grid-margin stretch-card style1">            </div>
           
            <div class="col-8 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h3 class="mb-4">Add <span style="color:#57b657">Stock</span></h3>
                  
                  <form class="forms-sample" method="post" action="" enctype="multipart/form-data">
				  <div class="form-group">
                      <label for="exampleSelectGender">Plant Catagory</label>
                     <input type="text" class="form-control" id="pcnm" name="pcnm" readonly="" value="<?php echo $datas['plant_cate_name'];?>">  
                    </div>
                    <div class="form-group">
                      <label for="exampleInputName1">Plant Name</label>
                      <input type="text" class="form-control" id="pnm" name="pnm" readonly="" value="<?php echo $datas['plant_name'];?>">
                    </div>
                    <div class="form-group">
                      <label for="exampleInputEmail3">Plant Type</label>
                      <input type="text" class="form-control" id="ty" name="ty" readonly="" value="<?php echo $datas['type'];?>">
                    </div>
                    
                    
					<div class="form-group">
                      <label >Quntitey</label>
                      <input type="text" class="form-control" name="qty" id="qty" placeholder="Enter Quntitey" onKeyPress="return (event.charCode >= 48 && 
	event.charCode <= 57)">
                    </div>
					
                    
                    
					<input type="submit" name="submit" value="ADD" onClick="return f1();" class="btn btn-primary mr-2"/>
                    
					
                  </form>
                </div>
              </div>
            </div>
            
            
          </div>
        </div>
        <!-- content-wrapper ends -->
        <!-- partial:../../partials/_footer.html -->
        <?php require_once("footer.php");?>
        <!-- partial -->
      </div>
      <!-- main-panel ends -->
    </div>
    <!-- page-body-wrapper ends -->
  </div>
  <!-- container-scroller -->
  <!-- plugins:js -->
  <script src="vendors/js/vendor.bundle.base.js"></script>
  <!-- endinject -->
  <!-- Plugin js for this page -->
  <!-- End plugin js for this page -->
  <!-- inject:js -->
  <script src="js/off-canvas.js"></script>
  <script src="js/hoverable-collapse.js"></script>
  <script src="js/template.js"></script>
  <script src="js/settings.js"></script>
  <script src="js/todolist.js"></script>
  <!-- endinject -->
  <!-- Custom js for this page-->
  <!-- End custom js for this page-->
</body>

</html>
