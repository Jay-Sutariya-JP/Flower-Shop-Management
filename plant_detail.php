<?php
session_start();
if(isset($_SESSION['user'])=="")
{
 header("location:index.php?msg3=stop");
 exit(0);
}
require_once("connect.php");
$p=$_REQUEST['p'];
$qp=mysqli_query($cn,"select * from plant where pid=$p ")or die("qf");
$datap=mysqli_fetch_array($qp);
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
          <div class="col-lg-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h3 class="card-title mb-5 ">Plant <span class="style1">Detail</span></h3>
                 
                  <div class="table-responsive">
                    
					
					<table class="mb-5">
                      
                     
                        <tr>
                          <td>
                            <img src="images/plant photo/<?php echo $datap['plant_photo'];?>?url=images/plant photo/<?php echo $datap['plant_photo'];?>?url=" height="275" width="275"  class="dg-picture-zoom mx-5"/>
                          </td>
                          <td>
						  <h4>
                            <table width="475" height="256" border="0">
  <tr>
    <td width="194" >Catagory Name </td>
    <td width="63" >:</td>
    <td width="204"><?php echo $datap['plant_cate_name'];?>
    <div align="center"></div></td>
  </tr>
  <tr >
    <td>Plant Name</td>
    <td>:</td>
    <td><?php echo $datap['plant_name'];?></td>
  </tr>
  <tr>
    <td>Type</td>
    <td>:</td>
    <td><?php echo $datap['type'];?></td>
  </tr>
  <tr>
    <td>Purches Price </td>
    <td>:</td>
    <td><?php echo $datap['purchase_price'];?></td>
  </tr>
  <tr>
    <td>Selling Price </td>
    <td>:</td>
    <td><?php echo $datap['selling_price'];?></td>
  </tr>
  <tr>
    <td>Quantity</td>
    <td>:</td>
    <td><?php echo $datap['quantity'];?></td>
  </tr>
</table>
</h4>
                          </td>
                          
                        </tr>
                    </table><h5 align="right">
					<a href="view_plant.php" style="color:#57b657" class="mx-3">
					<<< Back to view plant
					</a></h5>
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
