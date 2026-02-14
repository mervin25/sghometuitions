<?php
session_start();
include_once("../../lib/config.php");

if(!empty($_POST["username"]) && !empty($_POST["password"])){
	$db_cms_res=$db_cms->WebAdminLogin($_POST["username"],$_POST["password"]);
	if(!$db_cms_res){
		echo "2";  //  invalid login
	}
	else{
		$Ip_address = $_SERVER['REMOTE_ADDR'];
		$table = "".DB_PREFIX."_admin";
		$sql = "UPDATE $table SET `ip_address`='".$Ip_address."',`date`='".date('Y-m-d H:i:s')."' WHERE `id`='1'";
		 $update_ipinfo =$db_cms->update_query($sql);
		echo "1";  //   success
	}
}
else{
	echo "3";  // field empty
}
?>