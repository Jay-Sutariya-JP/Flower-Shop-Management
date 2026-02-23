<?php
if(isset($_REQUEST['Submit']))
{
require_once("connect.php");
extract($_POST);
$q=mysqli_query($cn,"select * from user where email='$em' and s_question='$qua' and s_ans='$ans'")or die("qf");

	if(mysqli_num_rows($q))
	{
	$data=mysqli_fetch_array($q);
	$nm=$data['name'];
	$lid=$data['loginid'];
	$pwd=$data['password'];
	//email send
	$to=$em;
	$from="tyublite666@gmail.com";
	$subj="Login Detail After forget Password";
	 echo $body="<table width='50%'  align='center' bgcolor='#0099FF' style='border-style:dashed;box-shadow:6px 6px 6px 6px black;color:#FFFFFF;'>
  <tr>
    <td colspan='3'>Hello,<b>$nm</b></td>
  </tr>
 
  <tr>
    <td colspan='3'>Your password Sucsessfully Forget plese login below id and password...</td>
  </tr>
   <tr>
    <td colspan='3'><hr color='#333333' /></td>
  </tr>
  <tr>
    <td>Login Id </td>
    <td>:</td>
    <td>$lid</td>
  </tr>
  <tr>
    <td>Password</td>
    <td>:</td>
    <td>$pwd</td>
  </tr>
  <tr>
    <td colspan='3'><hr color='#333333' /></td>
  </tr>
  <tr>
    <td colspan='3'><h5><b>Thanks,</b></h5></td>
  </tr>
  <tr>
    <td colspan='3'>Teem:<b>Greensward  &reg;</b></td>
  </tr>
</table>";die;
 
    $headers  = "MIME-Version: 1.0\r\n";
	$headers .= "Content-type: text/html; charset=iso-8859-1\r\n";
	$headers .= "From: ".$from." <".$from.">\r\n";
	mail($to,$sub,$body,$headers);
    header("location:index.php?msg5=sendd");
	}
	else
	{
	header("location:forgetpass.php?msg=wrong");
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
              <h4 align="center">Forgot Password</h4>
              <form class="pt-3" name="form1" id="form1" method="post">
                
				
				<div class="form-group">
                  <input type="email" class="form-control form-control-lg" id="em" name="em" placeholder="Enter Email Id" autofocus>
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
                  <input type="text" class="form-control form-control-lg" id="ans" name="ans"  placeholder="Enter Security Answer">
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
<script>
function f1()
{
if(form1.em.value=="")
{
alert("Enter Email Id  ");
form1.em.focus();
return false;
}
else if(form1.qua.value=="Select Question")
	{
	form1.qua.focus();
	alert(" Plese Select Your Security Question");
	return false;
	}
	else if(form1.ans.value=="")
	{
	form1.ans.focus();
	alert(" Plese Enter Security Question Answer");
	return false;
	}
}
</script>
<?php
if(isset($_REQUEST['msg'])=="wrong")
{
?>
<script>alert("Incorrect Detail Please Enter Correct Detail");</script>
<?php
}
?>