<?php
session_start();
if(isset($_SESSION['user'])=="")
{
header("location:index.php?msg3=stop");
exit(0);
}
$a=$_SESSION['user'];
require_once("connect.php");
$q=mysqli_query($cn,"select * from user where uid=$a")or die("QF");
$data=mysqli_fetch_array($q);
//get old file name from database
$ofn1=$data['u_photo'];

if(isset($_REQUEST['Submit']))
{
extract($_POST);
//file change
$fn1=$_FILES['pic1']['name'];
$ft1=$_FILES['pic1']['type'];
$fs1=$_FILES['pic1']['size'];


$path="images/user photo";

//cond1
if($fn1=="")
{
$fn1=$ofn1;

}

//cond2
else if($fn1!=="")
{
//file type and size
if($fs1>2097152)
	{
	echo "file size should be not more than 2 MB(Image1)";
	die;
	}

if($ft1=="image/jpeg" || $ft1=="image/png" || $ft1=="image/bmp" || $ft1=="image/jpg")
{
//remove
$path="images/user photo/";
$opath1=$path.$ofn1;
unlink($opath1);
//upload
$npath1=$path.$fn1;
move_uploaded_file($_FILES['pic1']['tmp_name'],$npath1);
}
else
{
	echo "Please Enter The Image File1";
	die;
}
	
}

mysqli_query($cn,"update user set name='$nm',mobile='$mob',email='$em',shop_name='$snm',shop_address='$add',u_photo='$fn1',loginid='$lid' where uid=$a")or die("QF1");
header("location:profile.php?msg1=1");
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
<!--FOR ZOOM-->
<link rel="stylesheet" href="css_zoom/dg-picture-zoom.css" />
<script type="text/javascript" src="js_zoom/external/mootools-1.2.4-core-yc.js"></script>
<script type="text/javascript" src="js_zoom/external/mootools-more.js"></script>
<script type="text/javascript" src="js_zoom/dg-picture-zoom.js"></script>
<script type="text/javascript" src="js_zoom/dg-picture-zoom-autoload.js"></script>
<!--ZOOM OVER-->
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
            <div class="col-lg-6 grid-margin stretch-card">
              
            </div>
           
            <div class="col-lg-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title" align="center">Edit Profile</h4>
                  <div class="table-responsive pt-3">
				   <form id="form1" name="form1" method="post" action="" enctype="multipart/form-data" >
                    <table class="table table-bordered">
                     <tbody>
                        <tr>
                          <td width="30%">
                            Name                          
							</td>
                          <td width="2%">
                            :                          
							</td>
                          <td width="68%">
                          <input  type="text" name="nm" id="nm" value="<?php echo $data['name']?>" />
	                        </td>
                          </tr>
						  <tr>
                          <td width="30%">
                            Mobile No.                          
							</td>
                          <td width="2%">
                            :                          
							</td>
                          <td width="68%">
                           <input  type="text" name="mob" id="mob"  pattern="[6-9]{1}[0-9]{9}" value="<?php echo $data['mobile']?>" />
	                        </td>                       
							 </td>
                          </tr>
						  <tr>
                          <td width="30%">
                            Email Id                          
							</td>
                          <td width="2%">
                            :                          
							</td>
                          <td width="68%">
                     	 <input type="text" name="em" id="em" value="<?php echo $data['email']?>"/>	                      </td>
                          </tr>
						  <tr>
                          <td width="30%">
                            Shop Name                          
							</td>
                          <td width="2%">
                            :                          
							</td>
                          <td width="68%">
                            <input type="text" name="snm" id="snm" value="<?php echo $data['shop_name']?>"/>	
	                        </td>
                          </tr>
						  <tr>
                          <td width="30%">
                            Shop Address                          
							</td>
                          <td width="2%">
                            :                          
							</td>
                          <td width="68%">
                           <textarea cols="" rows="" name="add" id="add"><?php echo $data['shop_address'];?></textarea>
							 </td>
                          </tr>
						  
						  <tr>
                          <td width="30%">
                            User Photo                          
							</td>
                          <td width="2%">
                            :                          
							</td>
                          <td width="68%">
                           <input name="pic1" id="pic1" type="file">
						   <img src="images/user photo/<?php echo $data['u_photo'];?>?url=images/user photo/<?php echo $data['u_photo'];?>" width="80" height="80" style="border-radius:80px;" class="dg-picture-zoom"/>
	                        </td>
                          </tr>
						  <tr>
                          <td width="30%">
                            Login Id                          
							</td>
                          <td width="2%">
                            :                          
							</td>
                          <td width="68%">
                            <input type="text" name="lid" id="lid" value="<?php echo $data['loginid']?>"/>
                        </td>
                          </tr>
						
						  <tr>
						<td colspan="3"><div align="center"><input type="submit" name="Submit" value="Update" onClick="return f1();"/></div>
						  </tr>
						  </td>
                          </tr>
                      </tbody>
                    </table>
					</form>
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
<script>
function f1()
{
return confirm("Are u sure to Update Category?");
}
</script>