<?php
session_start();
require_once("connect.php");
$a=$_SESSION['user'];
if(isset($_SESSION['user'])=="")
{
header("location:index.php?msg3=stop");
exit(0);
}
$a=$_SESSION['user'];
require_once("connect.php");
//fetch password
$q=mysqli_query($cn,"select password from user where uid=$a")or die("Query Fail Fetch Password");
$data=mysqli_fetch_array($q);
$old_pwd=$data['password'];

if(isset($_REQUEST['Submit']))
{
extract($_POST);
if($old_pwd==$cpwd)
{
//update pwd
mysqli_query($cn,"update user set password='$npwd' where uid=$a")or die("Query Fail Update Password");
header("location:logout.php?msg=ok");
}
else
{
header("location:change_password.php?msg=wrong");
}
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="Key Word Here">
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
      <div class="col-md-7 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <div class="auth-form-light text-left py-5 px-4 px-sm-5 " >
              <div class="brand-logo" align="center">
               <a class="navbar-brand brand-logo mr-7" href="index.php"><img src="images/logo1.png" height="50" width="200" class="mr-4" alt="logo"/></a>
              </div>
			  <br>
              <h6 align="center"><b>Change Password</b></h6>
              <form class="pt-3" name="form1" id="form1" enctype="multipart/form-data" method="post">
                 <div class="form-group">
                  <input type="password" class="form-control form-control-lg" id="cpwd" name="cpwd" placeholder="Enter Current Password" autofocus>
                </div>
				<div class="form-group">
                  <input type="password" class="form-control form-control-lg" id="npwd" name="npwd" placeholder="Enter New Password">
                </div>
				<div class="form-group">
                  <input type="password" class="form-control form-control-lg" id="rpwd" name="rpwd" placeholder="Enter Re-Type Password">
                </div>
                <div class="mt-3">
                  <a  href="index.php"><input type="submit" class="btn btn-block btn-primary btn-lg font-weight-medium auth-form-btn"  name="Submit" value="Change" onClick="return f1();"/></a>
				  
                </div>
                <div class="text-center mt-4 font-weight-light">
               <a href="forgetpass.php">  Forgot Password</a>
				 </div>
              </form>
            </div>
                  
				    
                </div>
				  <?php require_once("footer.php");?>
              </div>
            </div>
			
      
        <!-- content-wrapper ends -->
        <!-- partial:../../partials/_footer.html -->
        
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
<script>
function f1()
{
if(form1.cpwd.value=="")
{
alert("Enter the current password");
form1.cpwd.focus();
return false;
}
else if(form1.npwd.value=="")
{
alert("Enter the new password");
form1.npwd.focus();
return false;
}
else if(form1.rpwd.value=="")
{
alert("Enter the re-type password");
form1.rpwd.focus();
return false;
}
if(form1.npwd.value!=form1.rpwd.value)
{
alert("new password and re-type password are not match");
form1.npwd.value="";
form1.rpwd.value="";
form1.npwd.focus();
return false;
}
return confirm("Are u sure to Update Category?");
}
</script>
<?php if(isset($_REQUEST['msg'])=="wrong"){?>
<script>
alert("Current password is wrong");
</script>
<?php }?>


<script>
function myFunction() {
  var x = document.getElementById("cpwd");
  if (x.type === "password") {
    x.type = "text";
  } else {
    x.type = "password";
  }
  var x = document.getElementById("npwd");
  if (x.type === "password") {
    x.type = "text";
  } else {
    x.type = "password";
  }
  var x = document.getElementById("rpwd");
  if (x.type === "password") {
    x.type = "text";
  } else {
    x.type = "password";
  }
}
</script>
