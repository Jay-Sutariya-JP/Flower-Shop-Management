<?php
require_once("connect.php");
session_start();
if(isset($_SESSION['user'])=="")
{
header("location:index.php?msg3=stop");
exit(0);
}
if(isset($_REQUEST['submit']))
{
extract($_POST);
$a=$_SESSION['user'];
$qd=mysqli_query($cn,"select * from user where uid=$a")or die("qf");
$dataq=mysqli_fetch_array($qd);
$dt1=date('Y-m-d');
mysqli_query($cn,"insert into inquiry(name,email_id,subject,comments,inq_date,uid)values('$nm','$eid','$sb','$msg','$dt1','$a')")or die("QF");

//email code
extract($_POST);
$from=$eid;
$to="tyublite666@gmail.com";
$dt=$dt1;
$m=$msg;
$sn=$dataq['shop_name'];
echo $body="<table width='50%' border='0' align='center' bgcolor='#CC99FF'>
  <tr>
    <td colspan='3'><div align='center'> $sn  </div></td>
	
  </tr>
  <tr>
    <td colspan='3'>You have n inquiry from our website</td>
	 
  </tr>
 
  <tr>
  
    <td><hr color='#00FFFF'>Name</td>
    <td><hr color='#00FFFF'>:</td>
    <td><hr color='#00FFFF'>$nm</td>
  </tr>
  
  <tr>
    <td>subject</td>
    <td>:</td>
    <td>$sb</td>
  </tr>
  <tr>
    <td>Email Id </td>
    <td>:</td>
    <td>$eid</td>
  </tr>
  <tr>
    <td>Date</td>
    <td>:</td>
    <td>$dt</td>
  </tr>
  <tr>
    <td>Massage</td>
    <td>:</td>
    <td>$msg</td>
  </tr>
  <tr>
    <td colspan='3'><div align='right'><hr color='#00FFFF'>Thanks....</div></td>
  </tr>
</table>";die;

 $headers  = "MIME-Version: 1.0\r\n";
	$headers .= "Content-type: text/html; charset=iso-8859-1\r\n";
	$headers .= "From: ".$from." <".$from.">\r\n";
	 mail($to,$dte,$body,$headers);
	

//email code end
header("location:contect_us.php?msg1=1");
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
            <div class="col-lg-12 ">
              
                       
            <div class="card" style="background-color:#FEFEFE">
                <div class="card-body ">
				
                  <h3 class="mb-5 ">Contect <span style="color:#57b657">Us</span></h3>
                  <div class="row">

                  <iframe class="col-lg-6 mb-5" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3705.594769809837!2d72.14251003079468!3d21.757230323842904!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x395f5a77afdf85b3%3A0x638f25643dbde0f5!2sPatel%20Boarding!5e0!3m2!1sen!2sin!4v1698681330565!5m2!1sen!2sin" allowfullscreen height="850px" width="45%" style="border:solid; border-color:#FFFFFF"></iframe>
				  <div class="col-lg-6" >
				  <div class="mb-5" ></div>
				  <h6 style="color:#9B9B9B; size:20px;" align="center">GET IN TOUCH</h6>
				  <h1 align="center" class="mb-5" >Contect <span style="color:#57b657">Us</span></h1>
				   <form class="forms-sample mb-5" method="post" action="" enctype="multipart/form-data">
				   <input type="text" class="form-control mb-4" id="nm" name="nm" placeholder="Your Name*" onKeyPress="return (event.charCode > 64 && 
	event.charCode < 91) || (event.charCode > 96 && event.charCode < 123 || event.charCode==32) ">
	<input type="text" class="form-control mb-4" id="eid" name="eid" placeholder="Your Emai-ID*" >
	<input type="text" class="form-control mb-4" id="sb" name="sb" placeholder="Your Subject*" >
	<textarea  class="form-control mb-4" rows="5" id="msg" name="msg" placeholder="Type your message hear*" ></textarea>
	<input type="submit" name="submit" id="submit" onClick="return f1();" value="Send Message"  class="btn btn-primary mr-2 " align="left"/>
				   </form>
				   <div class="col-lg-12">
				  <div class="row mb-2">
				  <img class="mx-n1" src="icon/address.svg" height="50px" >
				  <div >
				  <strong class="mx-5">Company Address </strong>
				 <p class="mx-5"> address</p>
				  </div>
				  </div>
				  <div class="row mb-2">
				  <img class="" src="icon/email.svg" height="40px">
				  <div >
				  <strong class="mx-5">Email Us</strong>
				 <p class="mx-5">darshillevadiya0112@gmail.com</p>
				 </div>
				  </div>
				  <div class="row mb-2">
				  <img class="" src="icon/mobile.svg" height="40px">
				  <div >
				  <strong class="mx-5">Call Us</strong>
				 <p class="mx-5">6351717186</p>
				 </div>
				  </div>
				  <div class="row mb-2">
				  <img class="" src="icon/email.svg" height="40px">
				  <div >
				  <strong class="mx-5">Costomur Suport</strong>
				 <p class="mx-5">darshillevadiya0112@gmail.com</p>
				 </div>
				  </div>
				  </div>
				  </div>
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
<?php if(isset($_REQUEST['msg1'])=="1"){?>
<script>
alert("Successfully Send Inquiries Admin");
</script>
<?php }?>

<script>
function f1()
{
if(form1.nm.value=="")
 {
  alert("Enter Name");
  form1.nm.focus();
  return false;
 }
else if(form1.sb.value=="")
 {
  alert("Enter Mobile No.");
  form1.sb.focus();
  return false;
 }
 else if(form1.eid.value=="")
 {
  alert("Enter Email Id");
  form1.eid.focus();
  return false;
 }
 else if(form1.msg.value=="")
 {
  alert("Enter Comments");
  form1.msg.focus();
  return false;
 }

}
</script>