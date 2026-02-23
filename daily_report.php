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
              <div class="card">
                <div class="card-body">
                  <h3 class="mb-4">Today <span style="color:#57b657">Report</span></h3>
                  
                  <div class="table-responsive pt-3 ">
                    <table class=" table table-bordered mb-5 "

">
                      
                        <tr>
                          <th>
                            #
                          </th>
                          <th>
                            Invoice No.
                          </th>
                          <th>
                            Costomer Name
                          </th>
                          <th>
                            Mobile No.
                          </th>
						  <th>
						Plant Name
						</th>
						  <th>
                            Price
                          </th>
						  <th>
                            Quantity
                          </th>
                          <th>
                            Total Amount
                          </th>
						  
						<th>
						Invoice date
						</th>
						
						</tr>
					<?php
  $no=1;
  $u=$_SESSION['user'];
  
  require_once("connect.php");
  $cdt=date('Y-m-d');
  $q=mysqli_query($cn,"select * from invoice_tbl where uid=$u and bill_date='$cdt' ")or die ("QF1");
  while($data=mysqli_fetch_array($q))
  {
  ?>	
                        <tr>
                          <td>
                            <?php echo $no;?>

                          </td>
                          <td>
                            <?php echo $data['bill_no'];?>
                          </td>
                          <td>
                            <?php echo $data['customer_name'];?>
                            </div>
                          </td>
                          <td>
                            <?php echo $data['mobile'];?>
							                          </td>
													  
						  	<td>
                             <?php echo $data['plant_name'];?>                          </td>
                          <td>
                            <?php echo $data['selling_price'];?>
                          </td>
						  <td>
                            <?php echo $data['selling_quantity'];?>
                          </td>
						  <td>
                            <?php echo $data['total_amount'];?>
                          </td>
						  
						  <td>
                            <?php echo $data['bill_date'];?>
                          </td>

                        </tr>
                        <?php
						$no++;
						}
						?>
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
