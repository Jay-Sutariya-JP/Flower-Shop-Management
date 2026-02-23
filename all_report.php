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
  <!--celender-->
  <link rel="stylesheet" type="text/css" href="tcal.css" />
	<script type="text/javascript" src="tcal.js"></script>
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
                    <form id="form1" name="form1" method="post" action="">
        <p>	Select Date(From) : 
        
          <input type="date" name="d_from" id="d_from" class="tcal" value="" />
      </p>
        <p>&nbsp;</p>
        <p>&nbsp;</p>
        <p> Select Date(To) :
          <input type="date" name="d_to" id="d_to" class="tcal" value="" />
        </p>
        <p>&nbsp;</p>
        <p>&nbsp;</p>
        <p>
          
          <input type="submit" name="Submit" value="Submit" />
        </p>
        </form>
		<?php if(isset($_REQUEST['Submit']))
		{
		?>
		<table width="100%"  class="table table-bordered">
          <tr>
            <td width="3%">#</td>
            <td width="9%">invoice No. </td>
            <td width="6%">Costomer Name </td>
            <td width="3%">Mobile Nomber </td>
            
            <td width="5%">Plant Name </td>
            <td width="5%">Price</td>
            <td width="7%">Qty</td>
            <td width="8%">Paid Amount</td>
            <td width="9%">Remaining Amount</td>
            <td width="7%">Total Amount </td>
            <td width="7%">Payment Method </td>
            <td width="3%">Invoice Date </td>
          </tr>
          <?php
		require_once("connect.php");
		$no=1;
		$tot=0;
		$ptot=0;
		$rtot=0;
		$f=$_REQUEST['d_from'];
		$t=$_REQUEST['d_to'];
		$q=mysqli_query($cn,"select * from invoice_tbl where uid='$u' and bill_date between '$f' and '$t'") or die("qf1");
		while($data=mysqli_fetch_array($q))
           {
		   //sub query using pid other table select
		   	/*$p=$data['pid'];
			$q2=mysqli_query($cc,"select cat_name from product_tbl where pid=$p")or die("qf sub query");
			$data1=mysqli_fetch_array($q2);*/
		?>
          <tr>
            <td><?php echo $no; ?></td>
            <td><?php echo $data['bill_no'];?></td>
            <td><?php echo $data['customer_name'];?></td>
            <td><?php echo $data['mobile'];?></td>
           
            <td><?php echo $data['plant_name'];?></td>
            <td><?php echo $data['selling_price'];?></td>
            <td><?php echo $data['selling_quantity'];?></td>
            <td><?php echo $data['paid_amount'];?></td>
            <td><?php echo $data['remaining_amount'];?></td>
            <td><?php echo $data['total_amount'];?></td>
            <td><?php echo $data['method'];?></td>
            <td><?php echo $data['bill_date'];?></td>
          </tr>
          <?php
		$no++;
		$tot=$tot+$data['total_amount'];
	    $ptot=$ptot+$data['paid_amount'];
	    $rtot=$rtot+$data['remaining_amount'];
		}
		?>
          <tr>
            
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
           
            
            <td>Total=<?php echo $ptot; ?></td>
            <td>Total=<?php echo $rtot; ?></td>
			 <td>Total=<?php echo $tot; ?></td>
            <td>&nbsp;</td>
			<td>&nbsp;</td>
          </tr>
		 
        </table>
		<?php
		}
		?>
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
