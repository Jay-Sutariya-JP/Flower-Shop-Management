<?php
session_start();
if(isset($_SESSION['user'])=="")
{
 header("location:index.php?msg3=stop");
 exit(0);
}
$u=$_SESSION['user'];
$bi=$_REQUEST['bid'];
require_once("connect.php");
 $q=mysqli_query($cn,"select * from invoice_tbl where uid=$u and bid=$bi ")or die ("QF1");
  $datav=mysqli_fetch_array($q);
$qu=mysqli_query($cn,"select * from user where uid=$u ")or die("qfu");
$datau=mysqli_fetch_array($qu);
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
  <meta charset="utf-8" />
    <title>Invoice Details | Velzon - Admin & Dashboard Template</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Premium Multipurpose Admin & Dashboard Template" name="description" />
    <meta content="Themesbrand" name="author" />
    <!-- App favicon -->
    <link rel="shortcut icon" href="assets/images/favicon.ico">

    <!-- Layout config Js -->
    <script src="assets/js/layout.js"></script>
    <!-- Bootstrap Css -->
    <link href="assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <!-- Icons Css -->
    <link href="assets/css/icons.min.css" rel="stylesheet" type="text/css" />
    <!-- App Css-->
    <link href="assets/css/app.min.css" rel="stylesheet" type="text/css" />
    <!-- custom Css-->
    <link href="assets/css/custom.min.css" rel="stylesheet" type="text/css" />
<script language="javascript" type="text/javascript">
function print_page()
{
	var DocumentContainer = document.getElementById("reciept_detail");
	var WindowObject = window.open('', "PrintWindow", "width=1024,height=650,top=50,left=50,toolbars=no,scrollbars=yes,status=no,resizable=yes");
	
	WindowObject.document.writeln(DocumentContainer.innerHTML);
	WindowObject.document.close();
	WindowObject.focus();
	WindowObject.print();
	WindowObject.close();
}
</script>
</head>

<body>
  <div class="container-scroller">
    <!-- partial:../../partials/_navbar.html -->
    <?php require_once("header.php");?>
    <!-- partial -->
	
    <div class="container-fluid page-body-wrapper">
	 <?php require_once("sidebar.php");?>
      <!-- partial:../../partials/_settings-panel.html -->
    <div class="main-panel">
        <div class="content-wrapper">
          <div class="row">
      <!-- partial -->
      <!-- partial:../../partials/_sidebar.html -->
     
      <!-- partial --> 


                    <!-- start page title -->
                    
                    <!-- end page title -->

                    <div class="row justify-content-center">
                        <div class="col-xxl-8">
                            <div class="card" id="demo">
							<div id="reciept_detail" class="reciept_detail">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="card-header border-bottom-dashed p-4">
                                            <div class="d-flex">
                                                <div class="flex-grow-1">
                                               <span class="overflow-hidden  d-flex align-items-center justify-content-center rounded" style="height: 60px; width: 256px;">
                                                            <img src="images/logo1.png" height="45">                                                        </span>
                                                   
                                                    <div class="mt-sm-5 mt-4">
                                                        <h6 class="text-muted text-uppercase fw-semibold">Address</h6>
                                                        <p class="text-muted mb-1" id="address-details"><?php echo $datau['shop_address'];?></p>
                                                    </div>
                                                </div>
                                                <div class="flex-shrink-0 mt-sm-0 mt-3">
                                                    <h6><span class="text-muted fw-normal"><?php echo $datau['name'];?></span></h6>
                                                    
                                                    <h6><span class="text-muted fw-normal">email:</span> <a href="https://themesbrand.com/" class="link-primary" target="_blank" id="website"><?php echo $datau['email'];?></a></h6>
                                                    <h6 class="mb-0"><span class="text-muted fw-normal">Contact No: </span><span id="contact-no"> <?php echo $datau['mobile'];?></span></h6>
                                                </div>
                                            </div>
                                        </div>
                                        <!--end card-header-->
                                    </div><!--end col-->
                                    <div class="col-lg-12">
                                        <div class="card-body p-4">
                                            <div class="row g-3">
                                                <div class="col-lg-3 col-6">
                                                    <p class="text-muted mb-2 text-uppercase fw-semibold">Invoice No</p>
                                                    <span id="invoice-no"><?php echo $datav['bill_no']; ?></span></h5>
                                                </div>
                                                <!--end col-->
                                                <div class="col-lg-3 col-6">
                                                    <p class="text-muted mb-2 text-uppercase fw-semibold">Date</p>
                                                    <h5 class="fs-14 mb-0"><span id="invoice-date"><?php echo $datav['bill_date']; ?></span> </h5>
                                                </div>
                                                <!--end col-->
                                                <div class="col-lg-3 col-6">
                                                    <p class="text-muted mb-2 text-uppercase fw-semibold">Payment Status</p>
                                                    <span class="badge bg-success-subtle text-success fs-11" id="payment-status"><?php echo $datav['method']; ?></span>                                                </div>
                                                <!--end col-->
                                                <div class="col-lg-3 col-6">
                                                    <p class="text-muted mb-2 text-uppercase fw-semibold">Total Amount</p>
                                                    <h5 class="fs-14 mb-0">$<span id="total-amount"><?php echo $datav['total_amount']; ?></span></h5>
                                                </div>
                                                <!--end col-->
                                            </div>
                                            <!--end row-->
                                        </div>
                                        <!--end card-body-->
                                    </div><!--end col-->
                                    <div class="col-lg-12">
                                        <div class="card-body p-4 border-top border-top-dashed">
                                            <div class="row g-3">
                                                <div class="col-6">
                                                    <h6 class="text-muted text-uppercase fw-semibold mb-3">Billing Address</h6>
                                                    <p class="fw-medium mb-2" id="billing-name"> <?php echo $datav['customer_name']; ?></p>
                                                    <p class="text-muted mb-1" id="billing-address-line-1"><?php echo $datav['adddress']; ?></p>
                                                    <p class="text-muted mb-1"><span>Phone: +</span><span id="billing-phone-no"><?php echo $datav['mobile']; ?></span></p>
                                                </div>
                                                <!--end col-->
                                                
                                                <!--end col-->
                                            </div>
                                            <!--end row-->
                                        </div>
                                        <!--end card-body-->
                                    </div><!--end col-->
                                    <div class="col-lg-12">
                                        <div class="card-body p-4">
                                            <div class="table-responsive">
                                                <table class="table table-borderless text-center table-nowrap align-middle mb-0">
                                                    <thead>
                                                        <tr class="table-active" >
                                                            
                                                            <th scope="col">Product Details</th>
                                                            <th scope="col">Rate</th>
                                                            <th scope="col">Quantity</th>
                                                            <th scope="col" class="text-end">Amount</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="products-list">
                                                        <tr>
                                                            
                                                            <td class="text-start">
                                                                <span class="fw-medium mx-3"><?php echo $datav['plant_name']; ?></span>
                                                                <p class="text-muted mb-0 mx-3"><?php echo $datav['type']; ?></p>                                                            </td>
                                                            <td>$119.99</td>
                                                            <td>02</td>
                                                            <td class="text-end">$239.98</td>
                                                       </tr>
                                                    </tbody>
                                                </table><!--end table-->
                                            </div>
                                            <div class="border-top border-top-dashed mt-2">
                                                <table class="table table-borderless table-nowrap align-middle mb-0 ms-auto" style="width:250px">
                                                    <tbody>
                                                        
                                                 
                                                        <tr>
                                                            <td>Discount </td>
                                                            <td class="text-end">- $53.99</td>
                                                        </tr>
                                                        
                                                        <tr class="border-top border-top-dashed fs-15">
                                                            <th scope="row">Total Amount</th>
                                                            <th class="text-end">$755.96</th>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                                <!--end table-->
                                            </div>
                                            
                                            
                                            <div class="hstack gap-2 justify-content-end d-print-none mt-4">
                                                <a href="javascript:window.print()" class="btn btn-success"> Print</a>                                            </div>
                                        </div>
                                        <!--end card-body-->
                                    </div><!--end col-->
                                </div>
								</div>
								<div style="width:50px; cursor:pointer;" align="center" class="button" onClick="return print_page();">Print</div><!--end row-->
                            </div>
                            <!--end card-->
                        </div>
                        <!--end col-->
                    </div>
                    <!--end row-->
                </div><!-- container-fluid -->
            </div>
            
        <!-- content-wrapper ends -->
        <!-- partial:../../partials/_footer.html -->
        <?php require_once("footer.php");?>
        <!-- partial -->
      </div>
      <!-- main-panel ends -->
    </div>
	</div>
	</div>
	    <!-- page-body-wrapper ends -->
  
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
   <script src="assets/js/pages/invoicedetails.js"></script>
  <!-- Custom js for this page-->
  <!-- End custom js for this page-->
</body>
</html>