<?php
	session_start();
if(isset($_SESSION["Uname"]))
{
	echo "";
}
else
{
	 header ('location:../login.php');

			 exit();
			 die();
}


include_once('template/head.php');
include_once('template/header.php');
include_once('template/sidebar.php');



?>
