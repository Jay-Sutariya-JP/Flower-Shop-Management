<?php
session_start();

$_SESSION['user']='';
session_destroy();
if(isset($_REQUEST['msg'])=="ok")
{
header("location:../index.php?msg4=ok");
}
else
{
header("location:../index.php?msg2=logout");
}
?>
<?php
session_start();
$_SESSION['m_a']='';
session_destroy();
if($_REQUEST['m']=="1")
{

header("location:index.php?msg2=change");
}
else
{
header("location:index.php?msg1=logout");
}
?>