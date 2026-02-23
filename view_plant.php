<?php
session_start();
if(isset($_SESSION['user'])=="")
{
header("location:index.php?msg3=stop");
exit(0);
}
$w=$_SESSION['user'];
require_once("connect.php");

if(isset($_REQUEST['Submit']))
{
extract($_POST);
foreach($prod as $tmp)
{
//remove file
$q1=mysqli_query($cn,"select photo1, photo2 from products where pid=$tmp")or die("QF2");

$data=mysqli_fetch_array($q1);
$fn1=$data['photo1'];
$path="product_photo/";
$npath1=$path.$fn1;
unlink($npath1);

$fn2=$data['photo2'];
$npath2=$path.$fn2;
unlink($npath2);


mysqli_query($cn,"delete from products where pid=$tmp")or die ("QF3");
header("location:view_add_products.php?msg2=2");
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
		  <?php
  $no=1;
  $q=mysqli_query($cn,"select * from plant where uid=$w order by pid desc")or die ("QF1");
  while($data=mysqli_fetch_array($q))
  {
  ?>
  
            <div class="col-lg-4 grid-margin stretch-card ">
			
              <div class="card ">
			 <p align="right" class="mx-2">
			 <a href="edit_plant.php?u=<?php echo $data['pid'];?>" title="edit plant"><img height="15px" width="15px" src="icon/edit-plant.svg" ></a></p>
			                 <div class="card-body">
                  
                  									
                  <div class="">
				 
                    <table>
                      
                      
                        <tr>
                          <td width="10%"><img src="images/plant photo/<?php echo $data['plant_photo'];?>?url=images/plant photo/<?php echo $data['plant_photo'];?>?url=" height="50" width="50" style="border-radius:50px" class="dg-picture-zoom"></td>
                          <td width="80%" align="center"> <a href="plant_detail.php?p=<?php echo $data['pid'];?>" style="color:#000000" ><h3><?php echo $data['plant_name'];?></h3>
						  <p><?php echo $data['type'];?></p></a>
						  </td><div>
                          <td width="10%">
						  <a href="creat_invoice.php?pid=<?php echo $data['pid'];?>" title="creat invoice"><img height="17" width="17" src="icon/bill.svg" class="mb-2" ></a>
						  <a href="add_stock.php?u=<?php echo $data['pid'];?>" tooltip="Add stock" title="add stock">
						  <img height="17" width="17" src="icon/add-stock.svg" ></div> </a></td>
                         
                        </tr>
                     
                    </table>
				
                  </div>
                </div>
              </div>
            </div>
            <?php
  $no++;
  }
  ?>
            
            
            
            
          </div>
        </div>
        <!-- content-wrapper ends -->
        <!-- partial:../../partials/_footer.html -->
        <?php require_once("footer.php");?>

        <!-- partial -->
      </div>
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
<script language="javascript">
function selectall(source) {
checkboxes = document.getElementsByName('prod[]');
for(var i=0, n=checkboxes.length;i<n;i++) {
checkboxes[i].checked = source.checked;
}
}
</script>


<?php if(isset($_REQUEST['msg1'])=="1") { ?>
<script>
alert("Data Added Successfully"); 
</script>
<?php } ?>


<?php if(isset($_REQUEST['msg2'])=="2") { ?>
<script>
alert("Data Deleted Successfully"); 
</script>
<?php } ?>


<?php if(isset($_REQUEST['msg3'])=="3") { ?>
<script>
alert("Data Updated Successfully"); 
</script>
<?php } ?>


<script>
function f1()
{
return confirm("Are u sure to Delete Data?");
}
</script>