<thead>
                        <tr>
                          	<th width="20%">
                            Name                          </th>
                          <th width="13%">
                            :                          </th>
                          <th width="67%">
                            Amount                          </th>
                          
                        </tr>
                      </thead>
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
                            <input type="text" placeholder="Enter Name">                        </td>
                          </tr>
						  <tr>
                          <td width="30%">
                            Mobile No.                          
							</td>
                          <td width="2%">
                            :                          
							</td>
                          <td width="68%">
                            <input type="text" placeholder="Enter Mobile No.">                        </td>
                          </tr>
						  <tr>
                          <td width="30%">
                            Email Id                          
							</td>
                          <td width="2%">
                            :                          
							</td>
                          <td width="68%">
                            <input type="text" placeholder="Enter Email Id">                        </td>
                          </tr>
						  <tr>
                          <td width="30%">
                            Shop Name                          
							</td>
                          <td width="2%">
                            :                          
							</td>
                          <td width="68%">
                            <input type="text" placeholder="Enter Shop Name">                        </td>
                          </tr>
						  <tr>
                          <td width="30%">
                            Shop Address                          
							</td>
                          <td width="2%">
                            :                          
							</td>
                          <td width="68%">
                            <textarea name="" cols="" rows="" placeholder="Enter Shop Address"></textarea>                      </td>
                          </tr>
						  <tr>
                          <td width="30%">
                            Shop Photo                          
							</td>
                          <td width="2%">
                            :                          
							</td>
                          <td width="68%">
                            <input name="" type="file">
	                        </td>
                          </tr>
						  <tr>
                          <td width="30%">
                            Shop Logo                          
							</td>
                          <td width="2%">
                            :                          
							</td>
                          <td width="68%">
                            <input name="" type="file">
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
                            <input type="text" placeholder="Enter Login Id">                        </td>
                          </tr>
						  <tr>
                          <td width="30%">
                            Password                          
							</td>
                          <td width="2%">
                            :                          
							</td>
                          <td width="68%">
                            <input type="text" placeholder="Enter Password">                        </td>
                          </tr>
						  <tr>
                          <td width="30%">
                            Security Question                          
							</td>
                          <td width="2%">
                            :                          
							</td>
                          <td width="68%">
                            <select>
                              <option value="Select Security Answer" selected>Select Security Answer</option>
                              <option value="What Is Your nick Name">What Is Your nick Name</option>
                              <option value="What Is Your Favourite Hobby">What Is Your Favourite Hobby</option>
                            </select> 
	                       </td>
                          </tr>
						  <tr>
                          <td width="30%">
                            Security Answer                          
							</td>
                          <td width="2%">
                            :                          
							</td>
                          <td width="68%">
                            <input type="text" placeholder="Enter Security Answer">                        </td>
                          </tr>
						  <tr>
						<td colspan="3"><div align="center"><a href="edit_profile.php"><img src="image/editprofile.png"></a></div>
						  </tr>
						  </td>
                          </tr>
                      </tbody>
                    </table>
					
					  <tr>
                          <td width="30%">
                            Password                          
							</td>
                          <td width="2%">
                            :                          
							</td>
                          <td width="68%">
                            <?php echo $data['password'];?>                        </td>
                          </tr>
						  <tr>
                          <td width="30%">
                            Security Question                          
							</td>
                          <td width="2%">
                            :                          
							</td>
                          <td width="68%">
                            <?php echo $data['s_question'];?>
	                       </td>
                          </tr>
						  <tr>
                          <td width="30%">
                            Security Answer                          
							</td>
                          <td width="2%">
                            :                          
							</td>
                          <td width="68%">
                            <?php echo $data['s_ans'];?>
	                        </td>
                          </tr>
						  
						  //file
						  $ofn1=$data['shop_photo'];
$ofn2=$data['shop_logo'];
//file change
$fn1=$_FILES['pic1']['name'];
$ft1=$_FILES['pic1']['type'];
$fs1=$_FILES['pic1']['size'];

$path="user_photo/";

//cond1
if($fn1=="")
	{
	$fn1=$ofn1;
	$fn2=$ofn2;
	}


if(isset($_REQUEST['Submit']))
{
extract($_POST);
$fn=$_FILES['pic1']['name'];
if($fn=="")
	{
	$fn=$ofn;
	}
else
{
//file type and size
if($fs1>2097152)
	{
	echo "file size should be not more than 2 MB(Image1)";
	die;
	}
if($fs2>2097152)
	{
	echo "file size should be not more than 2 MB(Image2)";
	die;
	}
if($ft1=="image/jpeg" || $ft1=="image/png" || $ft1=="image/bmp" || $ft1=="image/jpg")
	{
//remove
$path="user_photo/";
$opath=$path.$ofn1;
unlink($opath);
//upload
$npath1=$path.$fn1;
move_uploaded_file($_FILES['pic1']['tmp_name'],$npath1);
	}
else
{
	echo "Please Enter The Image File1";
	die;
}
if($ft2=="image/jpeg" || $ft2=="image/png" || $ft2=="image/bmp" || $ft2=="image/jpg")
{
	//remove
	$opath22=$path.$ofn2;
	unlink($opath22);
	$npath2=$path.$fn2;
	move_uploaded_file($_FILES['pic1']['tmp_name'],$npath2);
}
else
{
	echo "Please Enter The Image File2";
	die;
}
//insert
$npath=$path.$fn;
move_uploaded_file($_FILES['pic1']['tmp_name'],$npath);
}

//file
<div class="form-group">Upload Shop Photo
                  <input type="file" class="form-control form-control-lg" id="pic1" name="pic1">
                </div>
				<div class="form-group">Upload Shop Logo
                  <input type="file" class="form-control form-control-lg" id="pic2" name="pic2">
				  
				  
				  
				  <div class="form-group">
                      <label>File upload</label>
                      <input type="file" name="img[]" class="file-upload-default">
                      
                    </div>