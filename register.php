<?php
	session_start();
	if(isset($_REQUEST['Submit']))
{
	require_once("connect.php");
	extract($_POST);
	//file upload
$fn1=$_FILES['pic1']['name'];
$ft1=$_FILES['pic1']['type'];
$fs1=$_FILES['pic1']['size'];
if($fs1>2097152)
{
echo "file size should be not more than 2 MB(Image1)";
die;
}
if($ft1=="image/jpeg" || $ft1=="image/png" || $ft1=="image/bmp" || $ft1=="image/jpg") 
{
$path="images/user photo/";
$npath1=$path.$fn1;
move_uploaded_file($_FILES['pic1']['tmp_name'],$npath1);
}
else
{
echo "Please Enter The Image File1";
die;
}  
	//cheak entry
$q1=mysqli_query($cn,"select uid from user where password='$pwd' and (mobile='$lid' or email='$lid' or loginid='$lid')")or die ("Query Failssc");
if(mysqli_num_rows($q1))
{
header("location:register.php?m=1");
}
else
{
	mysqli_query($cn,"insert into user(name,mobile,email,shop_name,shop_address,u_photo,loginid,password,s_question,s_ans)values('$nm','$mob','$em','$snm','$add','$fn1','$lid','$pwd','$qua','$ans')")or die("Query Fail User");
	header("location:index.php");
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
          <div class="col-lg-4 mx-auto">
            <div class="auth-form-light text-left py-5 px-4 px-sm-5">
              <div class="brand-logo" align="center">
               <a class="navbar-brand brand-logo mr-5" href="index.php"><img src="images/logo1.png" class="mr-2" alt="logo"/></a>
              </div>
              <h4 align="center">User Registration</h4>
              <form class="pt-3" name="form1" id="form1" enctype="multipart/form-data" method="post">
                <div class="form-group">
                  <input type="text" class="form-control form-control-lg" id="nm" name="nm" placeholder="User Name">
                </div>
				<div class="form-group">
                  <input type="text" class="form-control form-control-lg" id="mob" name="mob" maxlength="10" placeholder="Mobile Number">
                </div>
				<div class="form-group">
                  <input type="email" class="form-control form-control-lg" id="em" name="em" placeholder="Email Id">
                </div>
				<div class="form-group">
                  <input type="text" class="form-control form-control-lg" id="snm" name="snm" placeholder="Shop Name">
                </div>
                <div class="form-group">
				  <textarea name="add" id="add" rows="" class="form-control form-control-lg" placeholder="Address"></textarea>
                </div>
				<!--<div class="form-group forms-sample">
                      
                      <input type="file" name="img[]" class="file-upload-default">
                      <div class="input-group col-xs-12">
                        <input type="text" class="form-control file-upload-info" disabled placeholder="Upload Image">
                        <span class="input-group-append">
                          <button class="file-upload-browse btn btn-primary" type="button">Upload</button>
                        </span>
                      </div>
                    </div>-->
				<div class="form-group">Upload user Photo
                  <input type="file" class="form-control form-control-lg" id="pic1" name="pic1">
                </div>
				
				<div class="form-group">
                  <input type="text" class="form-control form-control-lg" id="lid" name="lid" placeholder="Login Id">
                </div>
				<div class="form-group">
                  <input type="password" class="form-control form-control-lg" id="pwd" name="pwd" placeholder="Password">
                </div>
                <div class="form-group">
                  <select class="form-control form-control-lg" id="qua" name="qua">
                    <option>Security Questions</option>
                    <option>What Is Your Nick Name</option>
                    <option>what Is Your Hobby</option>
                    <option>What Is Your Favourite Food</option>
                  </select>
                </div>
                <div class="form-group">
                  <input type="password" class="form-control form-control-lg" id="ans" name="ans" "Security Answer">
                </div>
                <!--<div class="mb-4">
                  <div class="form-check">
                    <label class="form-check-label text-muted">
                      <input type="checkbox" class="form-check-input">
                      I agree to all Terms & Conditions
                    </label>
                  </div>
                </div>-->
                <div class="mt-3">
                  <a  href="index.php"><input type="submit" class="btn btn-block btn-primary btn-lg font-weight-medium auth-form-btn"  name="Submit" value="Send" onClick="return f1();"/></a>
				  
                </div>
                <div class="text-center mt-4 font-weight-light">
                 Go To Login Page<a href="index.php" class="text-primary">Login</a>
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

