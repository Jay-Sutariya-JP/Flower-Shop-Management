<?php
session_start();
if(isset($_SESSION['user'])=="")
{
 header("location:index.php?msg3=stop");
 exit(0);
}
require_once("connect.php");
//get user ditail
$u=$_SESSION['user']; 
$pid1=$_REQUEST['pid'];
$qu=mysqli_query($cn,"select * from user where uid=$u ")or die("qfu");
$datau=mysqli_fetch_array($qu);

//get product ditail
$p=$_REQUEST['u'];
$qp=mysqli_query($cn,"select * from plant where pid=$pid1")or die("qfp");
$datap=mysqli_fetch_array($qp);
//fatch data
$pcnm=$datap['plant_cate_name'];
 $pnm=$datap['plant_name'];
$typ=$datap['type'];
$pi=$datap['pid'];
//bill no auto
$q1=mysqli_query($cn,"select max(bill_no) from invoice_tbl where uid=$u
")or die("bqf");
$data1=(mysqli_fetch_array($q1));
if($data1[0]=="")
{
$bn=1326101;
}
else
{
$bn=$data1[0]+1;
}
extract($_POST);
 $qw=mysqli_query($cn,"select quantity from stock where plant_cate_name='$pcnm' and plant_name='$pnm' and type='$typ'")or die ("qf stock check");
 $dataw=mysqli_fetch_array($qw);
 
  $stock_qty=$dataw['quantity'];
if(isset($_REQUEST['Submit']))
{

 if($sq>$stock_qty)
 {
 	header("location:creat_invoice.php?msg=nostock&a=$p");
 }
else
{
$nstock=$stock_qty-$sq;
mysqli_query($cn,"update stock set quantity=$nstock where plant_cate_name='$pcnm' and plant_name='$pnm' and type='$typ' ")or die ("qf stock update");

mysqli_query($cn,"insert into invoice_tbl  (pid,uid,plant_name,type,selling_price,selling_quantity,discount,total_amount,method,customer_name,mobile,adddress,bill_date,bill_no)values('$pi','$u','$pnm','$typ1','$sp','$sq','$dis','$ta','$pm','$cnm','$cfn','$cadd','$bd','$bn')")or die("Qf insert invoice");

header("location:invoices.php");
}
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
<!--dsh-->
   
    <!-- Bootstrap Css -->
    <link href="assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <!-- Icons Css -->
    <!-- App Css-->
    <link href="assets/css/app.min.css" rel="stylesheet" type="text/css" />
    <!-- custom Css-->
   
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
            <div class="row justify-content-center">
                        <div class="col-xxl-9">
                            <div class="card">
                                <form class="needs-validation" novalidate id="invoice_form" name="form1" id="form1" method="post">
                                    <div class="card-body border-bottom border-bottom-dashed p-4">
                                        <div class="row">
                                            <div class="col-lg-4">
                                                <div class="profile-user mx-auto  mb-3">
                                                   
                                                        <span class="overflow-hidden  d-flex align-items-center justify-content-center rounded" style="height: 60px; width: 256px;">
                                                            <img src="images/logo1.png" height="45">
                                                        </span>
                                                    
                                                </div>
                                                <div>
                                                    <div>
                                                        <label for="companyAddress">Address</label>
                                                    </div>
                                                    <div class="mb-2">
                                                        <textarea class="form-control bg-light border-0" id="companyAddress" rows="3" placeholder="Company Address" readonly="" ><?php echo $datau['shop_address'];?></textarea>
                                                        <div class="invalid-feedback">
                                                            Please enter a address
                                                        </div>
                                                    </div>
                                                    
                                                </div>
                                            </div>
                                            <!--end col-->
                                            <div class="col-lg-4 ms-auto">
											<div class="mb-2">
                                                    <input type="text" class="form-control bg-light border-0" data-plugin="cleave-phone" id="compnayContactno" placeholder="Contact No" readonly="" value="<?php echo $datau['name'];?>" />
                                                    <div class="invalid-feedback">
                                                        Please enter a contact number
                                                    </div>
                                              </div>
                                                <div class="mb-2">
                                                    
                                                    <div class="invalid-feedback">
                                                        Please enter a registration no, Ex., 012345678912
                                                    </div>
                                                </div>
                                                <div class="mb-2">
                                                    <input type="email" class="form-control bg-light border-0" id="companyEmail" placeholder="Email Address" readonly="" value="<?php echo $datau['email'];?>" />
                                                    <div class="invalid-feedback">
                                                        Please enter a valid email, Ex., example@gamil.com
                                                    </div>
                                                </div>
                                                
                                                <div>
                                                    <input type="text" class="form-control bg-light border-0" data-plugin="cleave-phone" id="compnayContactno" placeholder="Contact No" readonly="" value="<?php echo $datau['mobile'];?>" />
                                                    <div class="invalid-feedback">
                                                        Please enter a contact number
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!--end row-->
                                    </div>
                                    <div class="card-body p-4">
                                        <div class="row g-3">
                                            <div class="col-lg-3 col-sm-6">
                                                <label for="invoicenoInput">Invoice No</label>
                                                <input type="text" class="form-control bg-light border-0" id="bn" name="bn" placeholder="Invoice No" value="<?php echo $bn;?>" readonly="readonly" />
                                            </div>
                                            <!--end col-->
                                            <div class="col-lg-3 col-sm-6">
                                                <div>
                                                    <label for="date-field">Date</label>
                                                    <input type="text" class="form-control bg-light border-0" id="bd" name="bd" data-provider="flatpickr" data-time="true" value="<?php echo date('Y-m-d'); ?>" readonly="">
                                                </div>
                                            </div>
                                            <!--end col-->
                                            <div class="col-lg-3 col-sm-6">
                                                <label for="choices-payment-status">Payment Status</label>
                                                <div class="input-light">
                                                    <select class="form-control bg-light border-0" data-choices data-choices-search-false id="choices-payment-status" required name="pm" id="pm">
                                                        <option value="">Select Payment Status</option>
                                                        <option value="Online">Online</option>
                                                        <option value="Offline">Offline</option>
                                                        
                                                    </select>
                                                </div>
                                            </div>
                                            <!--end col-->
                                            <div class="col-lg-3 col-sm-6">
                                                <div>
                                                    <label for="totalamountInput">Total Amount</label>
                                                    <input type="text" class="form-control bg-light border-0" id="tot" name="tot"  readonly />
                                                </div>
                                            </div>
                                            <!--end col-->
                                        </div>
                                        <!--end row-->
                                    </div>
                                    <div class="card-body p-4 border-top border-top-dashed">
                                        <div class="row">
                                            <div class="col-lg-7 col-sm-6">
                                                <div>
                                                    <label for="billingName" class="text-muted text-uppercase fw-semibold">Billing Address</label>
                                                </div>
                                                <div class="mb-2">
                                                    <input type="text" class="form-control bg-light border-0" id="cnm" name="cnm" placeholder="Full Name" required />
                                                    <div class="invalid-feedback">
                                                        Please enter a full name
                                                    </div>
                                                </div>
                                                <div class="mb-2">
                                                    <textarea class="form-control bg-light border-0" id="cadd" name="cadd" rows="3" placeholder="Address" required></textarea>
                                                    <div class="invalid-feedback">
                                                        Please enter a address
                                                    </div>
                                                </div>
                                                <div class="mb-2">
                                                    <input type="text" class="form-control bg-light border-0" data-plugin="cleave-phone" id="cfn" name="cfn" placeholder="0123456789" required />
                                                    <div class="invalid-feedback">
                                                        Please enter a phone number
                                                    </div>
                                                </div>
                                                
                                                
                                            </div>
                                            <!--end col-->
                                            
                                            <!--end col-->
                                        </div>
                                        <!--end row-->
                                    </div>
                                    <div class="card-body p-4">
                                        <div class="table-responsive">
                                            <table class="invoice-table table table-borderless table-nowrap mb-0">
                                                <thead class="align-middle">
                                                    <tr class="table-active">
                                                        <th scope="col" style="width: 50px;">#</th>
                                                        <th scope="col">
                                                            Product Details
                                                        </th>
                                                        <th scope="col" style="width: 120px;">
                                                            <div class="d-flex currency-select input-light align-items-center">
                                                                Rate
                                                                <select class="form-selectborder-0 bg-light" data-choices data-choices-search-false id="choices-payment-currency" onChange="otherPayment()">
<option value="₹">(₹)</option>                                              
<option value="£">(£)</option>
<option value="$">($)</option>                                                    
<option value="€">(€)</option>
                                                                </select>
                                                            </div>
                                                        </th>
                                                        <th scope="col" style="width: 120px;" class="mx-2">Quantity</th>
                                                        <th scope="col" class="text-end" style="width: 150px;">Amount</th>
                                                        <th scope="col" class="text-end" style="width: 105px;"></th>
                                                    </tr>
                                                </thead>
                                                <tbody id="newlink">
                                                    <tr id="1" class="product">
                                                        <th scope="row" class="product-id">1</th>
                                                        <td class="text-start">
                                                            <div class="mb-2">
                                                                <input type="text" class="form-control bg-light border-0" id="productName-1" placeholder="Product Name" required value="<?php echo $datap['plant_name']; ?>"/>
                                                                <div class="invalid-feedback">
                                                                    Please enter a product name
                                                                </div>
                                                            </div>
                                                             <input type="text" class="form-control bg-light border-0" id="typ1" name="typ1" placeholder="Product Name" required value="<?php echo $datap['type']; ?>"/>
                                                        </td>
                                                        <td>
                                                            <input type="number" class="form-control product-price bg-light border-0" id="sp" name="sp" step="0.01" placeholder="0.00" required value="<?php echo $datap['selling_price']; ?>" />
                                                            <div class="invalid-feedback">
                                                                Please enter a rate
                                                            </div>
                                                        </td>
                                                        <td>   <input type="number" class="form-control product-price bg-light border-0" id="sq" name="sq" step="0.01" placeholder="Qty" onKeyPress="return (event.charCode >= 48 && 
	event.charCode <= 57)" required onBlur="return f2();"  /></td>
                                                        <td class="text-end">
                                                            <div>
                                                                <input type="text" class="form-control bg-light border-0 mx-5 " id="st" name="st" placeholder="₹00.00" readonly  />
                                                            </div>
                                                        </td>
                                                        
                                                    </tr>
                                                </tbody>
                                                <tbody>
                                                    <tr id="newForm" style="display: none;"><td class="d-none" colspan="5"><p>Add New Form</p></td></tr>
                                                    
                                                    <tr class="border-top border-top-dashed mt-2">
                                                        <td colspan="3"></td>
                                                        <td colspan="2" class="p-0">
                                                            <table class="table table-borderless table-sm table-nowrap align-middle mb-0">
                                                                <tbody>
                                                                    <tr>
                                                                        
                                                                    </tr>
                                                                    <tr>
                                                                        
                                                                        
                                                                    </tr>
                                                                    <tr>
                                                                        <th scope="row" >Discount(%)</th>
                                                                        <td>
                                                                            <input type="text" class="form-control bg-light border-0 mx-5" id="dis" name="dis" placeholder="0(%)"  onBlur="return f3();"/>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        
                                                                        
                                                                    </tr>
                                                                    <tr class="border-top border-top-dashed">
                                                                        <th scope="row">Total Amount</th>
                                                                        <td>
                                                                            <input type="text" class="form-control bg-light border-0 mx-5" id="ta" name="ta" placeholder="₹0.00" readonly />
                                                                        </td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                            <!--end table-->
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <!--end table-->
                                        </div>
                                        
                                        <!--end row-->
                                        <div class="mt-4">
                                            <label for="exampleFormControlTextarea1" class="form-label text-muted text-uppercase fw-semibold">NOTES</label>
                                            <textarea class="form-control alert alert-info" id="exampleFormControlTextarea1" placeholder="Notes" rows="2" required>All accounts are to be paid within 7 days from receipt of invoice. To be paid by cheque or credit card or direct payment online. If account is not paid within 7 days the credits details supplied as confirmation of work undertaken will be charged the agreed quoted fee noted above.</textarea>
                                        </div>
                                        <div class="hstack gap-2 justify-content-end d-print-none mt-4">
                                            <button type="submit" class="btn btn-success" name="Submit"><i class="ri-printer-line align-bottom me-1"></i> Save</button>
                                           
                                            
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <!--end col-->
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
  <script src="assets/js/pages/invoicecreate.init.js"></script>
  <!-- Custom js for this page-->
  <!-- End custom js for this page-->
</body>

</html>
<script>
function f1()
{
	if(form1.sp.value=="")
	{	
		alert("Enter Selling Price")
		form1.sp.focus();
		return false;
	 }
	else if(form1.sq.value=="")
	{	
		alert("Enter Selling qty")
		form1.sq.focus();
		return false;
	}
	else if(form1.dis.value=="")
	{	
		alert("give discount")
		form1.dis.focus();
		return false;
	}
	else if(form1.cg.value=="")
	{	
		alert("Enter cgst")
		form1.cg.focus();
		return false;
	}
	else if(form1.sg.value=="")
	{	
		alert("Enter sgst")
		form1.sg.focus();
		return false;
	}
	else if(form1.pa.value=="")
	{	
		alert("Enter paid amount")
		form1.pa.focus();
		return false;
	}
	else if(form1.cn.value=="")
	{	
		alert("Enter costumer name")
		form1.cn.focus();
		return false;
	}
	else if(form1.mob.value=="")
	{	
		alert("Enter mobile number")
		form1.mob.focus();
		return false;
	}
	else if(form1.add.value=="")
	{	
		alert("Enter address")
		form1.add.focus();
		return false;
	}
	else if(form1.bd.value=="")
	{	
		alert("Enter bill date")
		form1.bd.focus();
		return false;
	}
	else if(form1.bn.value=="")
	{	
		alert("Enter bill no")
		form1.bn.focus();
		return false;
	}
}
function f2()
{
	var p=Number(form1.sp.value);
	var q=Number(form1.sq.value);
	var tq=(p*q);	
	form1.st.value=tq;
}
function f3()
{
	var t=Number(form1.st.value);
	var di=Number(form1.dis.value);
	var dir=(t*di)/100;
	var tot=t-dir;
	form1.ta.value=tot;
	form1.tot.value=tot;
}

</script>
<?php if(isset($_REQUEST['msg'])=="nostock") { ?>
<script>
alert("NO STOCK");
</script>
<?php } ?>