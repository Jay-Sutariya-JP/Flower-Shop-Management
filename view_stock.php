<?php
session_start();
if(isset($_SESSION['user'])=="")
{
header("location:index.php?msg3=stop");
exit(0);
}
$u=$_SESSION['user'];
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
            <div class="col-lg-12 grid-margin stretch-card">
              
            
           
            <div class="col-lg-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h3 class="mb-4">View <span style="color:#57b657"> Stock</span></h3>
                  
                  <div class="table-responsive pt-3 mb-5">
		<table class="table table-bordered ">
				  <tr>
			  <th>
				#
			  </th>
			  <th>
		Catagory Name
					  </th>
			  <th>
				Plant Name
			  </th>
			  <th>
				Type
			  </th>
			  <th>
				Quantity
			  </th>
			  <th>
			  Add Stock
			  </th>
			</tr>
			
		<?php
  $no=1;
  require_once("connect.php");
  $q=mysqli_query($cn,"select * from stock where uid=$u order by sid desc")or die ("QF1");
  while($data=mysqli_fetch_array($q))
  {
  ?>	
			<tr>
			  <td>
				<?php echo $no;?>
			  </td>
			  <td>
				<?php echo $data['plant_cate_name'];?>
			  </td>
			  <td>
				<?php echo $data['plant_name'];?>
			  </td>
			  <td>
				<?php echo $data['type'];?>
			  </td>
			  <td>
				<?php echo $data['quantity'];?>
			  </td>
			  <td>
			   <a href="add_stock.php?u=<?php echo $data['sid'];?>" tooltip="Add stock" title="add stock">
						  <img height="17" width="17" src="icon/add-stock.svg" > </a>
			  </td>
			</tr>
			
			<?php
			$no++;
			}?>
		</table>
                  </div>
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
