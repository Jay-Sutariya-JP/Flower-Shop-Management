<?php
require_once("connect.php");
session_start();
if(isset($_SESSION['user'])=="")
{
header("location:index.php?msg3=stop");
exit(0);
}
$u=$_SESSION['user'];
extract($_POST);
if(isset($_REQUEST['submit']))
{

//file upload
$fn1=$_FILES['img']['name'];
$ft1=$_FILES['img']['type'];
$fs1=$_FILES['img']['size'];
if($fs1>2097152)
{
echo "file size should be not more than 2 MB(Image1)";
die;
}
if($ft1=="image/jpeg" || $ft1=="image/png" || $ft1=="image/bmp" || $ft1=="image/jpg") 
{
$path="images/plant photo/";
$npath1=$path.$fn1;
move_uploaded_file($_FILES['img']['tmp_name'],$npath1);

}
else
{
echo "Please Enter The Image File1";
die;
}
	
//discription formt
 $discrfm=nl2br($discr);	
//stock Add / Update
$qstock=mysqli_query($cn,"select quantity from stock  where  plant_cate_name='$cnm' and plant_name='$pnm' and type='$ty'and  uid=$u")or die ("QF");
$datastock=mysqli_fetch_array($qstock);
if($datastock[0]=="")
{
//insert
mysqli_query($cn,"insert into stock(plant_cate_name,plant_name,type,quantity,uid) values ('$cnm','$pnm','$ty','$qty','$u')")or die("QF stock ADD");
}
else
{
//update
$o_qty=$datastock[0];
$n_qty=$o_qty+$qty;
mysqli_query($cn,"update stock set quantity='$n_qty'  where  plant_cate_name='$cnm' and plant_name='$pnm' and type='$ty'and  uid=$u")or die ("QF stock update");
}
mysqli_query($cn,"insert into plant(plant_cate_name,plant_name,purchase_price,selling_price,quantity,plant_photo,type,uid)values('$cnm','$pnm','$ppr','$spr','$qty','$fn1','$ty','$u')")or die("QF");
header("location:view_plant.php?msg1=1");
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
  <link rel="stylesheet" href="vendors/select2/select2.min.css">
  <link rel="stylesheet" href="vendors/select2-bootstrap-theme/select2-bootstrap.min.css">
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
            <div class="col-lg-2 grid-margin stretch-card">
              
            </div>
           
            <div class="col-8 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h3 class="mb-4">Add <span style="color:#57b657">Plant</span></h3>
                  
                  <form class="forms-sample" method="post" action="" enctype="multipart/form-data">
				  <div class="form-group">
                      <label for="exampleSelectGender">Plant Catagory</label>
                       <select class="form-control" name="cnm" id="cnm"><option value="Select Sub Category">Select Sub Category</option>
                           <?php
						   
	$q2=mysqli_query($cn,"select * from plant_cate  ")or die("QF3");
	while($data1=mysqli_fetch_array($q2))
	{
	?>
	<option value="<?php echo $data1['plant_cate_name'];?>"><?php echo $data1['plant_cate_name'];?></option>
	<?php
	}
	?>
                        </select>
                      </div>
                    <div class="form-group">
                      <label for="exampleInputName1">Plant Name</label>
                      <input type="text" class="form-control" id="pnm" name="pnm" placeholder="Enter Plant Name" onKeyPress="return (event.charCode > 64 && 
	event.charCode < 91) || (event.charCode > 96 && event.charCode < 123 || event.charCode==32) ">
                    </div>
                    <div class="form-group">
                      <label for="exampleInputEmail3">Plant Type</label>
                      <input type="text" class="form-control" id="ty" name="ty" placeholder="Enter Plant Type" onKeyPress="return (event.charCode > 64 && 
	event.charCode < 91) || (event.charCode > 96 && event.charCode < 123 || event.charCode==32) ">
                    </div>
                    <div class="form-group">
                      <label for="exampleInputPassword4">Purches price</label>
                      <input type="text" class="form-control"name="ppr" id="ppr" placeholder="Enter Purches Price" onKeyPress="return (event.charCode >= 48 && 
	event.charCode <= 57)">
                    </div>
                    <div class="form-group">
                      <label >Selling Price</label>
                      <input type="text" class="form-control" name="spr" id="spr" placeholder="Enter Sellind Price" onKeyPress="return (event.charCode >= 48 && 
	event.charCode <= 57)">
                    </div>
					<div class="form-group">
                      <label >Quantity</label>
                      <input type="text" class="form-control" name="qty" id="qty" placeholder="Enter Quntitey" onKeyPress="return (event.charCode >= 48 && 
	event.charCode <= 57)">
                    </div>
					
					<div class="form-group">
                      <label>File upload</label>
                      <input type="file" name="img" id="img" class="file-upload-default">
                      <div class="input-group col-xs-12">
                        <input type="text" class="form-control file-upload-info" disabled placeholder="Upload Image">
                        <span class="input-group-append">
                          <button class="file-upload-browse btn btn-primary" type="button">Upload</button>
                        </span>
                      </div>
                    </div>
                    
                    
					<input type="submit" name="submit" value="ADD" onClick="return f1();" class="btn btn-primary mr-2"/>
                    
					
                  </form>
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
    <script src="js/file-upload.js"></script>
  <script src="js/typeahead.js"></script>
  <script src="js/select2.js"></script>

  <!-- End custom js for this page-->
</body>

</html>
<script>
function f1()
{
if(form1.cnm.value=="Select Main Category")
{
alert("Please Select The Main Category");
form1.cnm.focus();
return false;
}
else if(form1.scnm.value=="Select Sub Category")
{
alert("Please Select The Sub Category");
form1.scnm.focus();
return false;
}
else if(form1.conm.value=="")
{
alert("Please Enter The Company Name");
form1.conm.focus();
return false;
}
else if(form1.s.value=="")
{
alert("Please Enter The Product Size");
form1.s.focus();
return false;
}
else if(form1.clr.value=="")
{
alert("Please Enter The Product Color");
form1.clr.focus();
return false;
}
else if(form1.t.value=="")
{
alert("Please Enter The Product Type");
form1.t.focus();
return false;
}
else if(form1.pnm.value=="")
{
alert("Please Enter The Product Name");
form1.pnm.focus();
return false;
}
else if(form1.ppr.value=="")
{
alert("Please Enter The Purchase price");
form1.ppr.focus();
return false;
}
else if(form1.spr.value=="")
{
alert("Please Enter The Selling price");
form1.spr.focus();
return false;
}
else if(form1.qty.value=="")
{
alert("Please Enter The Product Qty");
form1.qty.focus();
return false;
}
else if(form1.pcd.value=="")
{
alert("Please Enter The Product Code");
form1.pcd.focus();
return false;
}

else if(form1.img.value=="")
{
alert("Please Select The Photo1");
form1.img.focus();
return false;
}
else if(form1.pic2.value=="")
{
alert("Please Select The Photo2");
form1.pic2.focus();
return false;
}
else if(form1.discr.value=="")
{
alert("Please Enter The Product Description");
form1.pcd.focus();
return false;
}
}
function f2()
{
var ppr=Number(form1.ppr.value);
var spr=Number(form1.spr.value);
if(spr<ppr)
{
alert("Please Enter Proper Value");
form1.spr.value='';
form1.ppr.value='';
form1.ppr.focus();
return false;
}
}	
</script>