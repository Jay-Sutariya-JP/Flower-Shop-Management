<?php
session_start();
if(isset($_REQUEST['Submit']))
{
extract($_POST);
require_once("connect.php");
$q=mysqli_query($cn,"select uid from user where password='$pwd' and (mobile='$lid' or email='$lid' or loginid='$lid')")or die ("QF");
if(mysqli_num_rows($q))
{
$data=mysqli_fetch_array($q);
$_SESSION['user']=$data['uid'];
header("location:home.php");
}
else
{
header("location:index.php?msg1=1");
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
 
</head>

<body>
  <div class="container-scroller">
    <div class="container-fluid page-body-wrapper full-page-wrapper">
      <div class="content-wrapper d-flex align-items-center auth px-0">
        <div class="row w-100 mx-0">
          <div class="col-lg-5 mx-auto">
            <div class="auth-form-light text-left py-5 px-4 px-sm-5">
              <div  align="center" class="brand-logo">
                <a class="navbar-brand brand-logo mr-5" href="index.php"><img src="images/logo1.png" class="mr-2" alt="logo"/></a>
              </div>
              <h4 align="center">User Login Page</h4>
              
              <form class="pt-3" name="form1" id="form1" method="post">
                <div class="form-group">
                  
				  <input placeholder="Enter the Login id / Mobile no. / Email id" name="lid" id="lid" type="text" autofocus  class="form-control form-control-lg">
                </div>
                <div class="form-group">
                  
				  <input placeholder="Enter Password" name="pwd" id="pwd" type="password" class="form-control form-control-lg">
                </div>
                <div class="mt-3">
                 
	
	<input type="submit" class="btn btn-block btn-primary btn-lg font-weight-medium auth-form-btn" name="Submit" value="Login" onClick="return f1();"/>
                </div>
                <div class="my-2 d-flex justify-content-between align-items-center">
                  <div class="form-check">
                    
                  </div>
                  <a href="forgetpass.php" class="auth-link text-black">Forgot password?</a>
                </div>
                
                <div class="text-center mt-4 font-weight-light">
                 Go To Register Page <a href="register.php" class="text-primary">Create</a>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
      <!-- content-wrapper ends -->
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
</body>

</html>
<script>
function f1()
{
if(form1.lid.value=="")
{
alert("Enter Login ID / Mobile No. / Email Id or Password ");
form1.lid.focus();
return false;
}
else if(form1.pwd.value=="")
{
alert("Enter Password ");
form1.pwd.focus();
return false;
}
}
</script>


<?php if(isset($_REQUEST['msg1'])=="1") { ?>
<script>
alert("Login ID / Mobile No. / Email Id or Password Incorrect");
</script>
<?php } ?>


<?php if(isset($_REQUEST['msg2'])=="logout") { ?>
<script>
alert("Logout Successfully...");
</script>
<?php } ?>


<?php if(isset($_REQUEST['msg3'])=="stop") { ?>
<script>
alert("Please Login to Access");
</script>
<?php } ?>


<?php if(isset($_REQUEST['msg4'])=="ok"){?>
<script>
alert("Password have been change login with new password");
</script>
<?php }?>


<script>
function myFunction() {
var x = document.getElementById("pwd");
if (x.type === "password") {
x.type = "text";
} else {
x.type = "password";
}
}
</script>
<?php
if(isset($_REQUEST['msg5a'])=="sent")
{
?>
<script>alert("Your Request Sent Sucsessfully");</script>
<?php
}
?>
<?php
if(isset($_REQUEST['msg5'])=="sendd")
{
?>
<script>alert("Login id And Password Send To Registered Email id");</script>
<?php
}
?>