<?php
// ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');
// error_reporting(E_ALL);
session_start();
ob_start();

$ip=$_SERVER["SERVER_ADDR"];

define("DB_PREFIX", "tuition");

if($ip=="::1")
{
    date_default_timezone_set('Asia/Kolkata');
	define("DB_HOST", "localhost");
	define("DB_NAME", "tuition");
	define("DB_USER", "root");
	define("DB_PASS", "");

	$sitepath='http://localhost/tuition/';
    $siteadminpath='http://localhost/tuition/tuition_admin/login.php';
}
else
{
   
    define("DB_HOST", "db5000278763.hosting-data.io");
    define("DB_NAME", "dbs272106");
    define("DB_USER", "dbu64737");
    define("DB_PASS", "Tuition_center.,@123!");

    $sitepath='https://sghometuitions.com/';
    $siteadminpath='https://sghometuitions.com/tuition_admin/login.php';
}
include('mysqli_class.php');

$db_cms=new DBManager(); 
if($db_cms->connect(DB_HOST,DB_USER,DB_PASS,DB_NAME)==FALSE){
    echo "Could not connect";
    exit;
}
$date = date('Y-m-d H:i:s');
$table_setting="".DB_PREFIX."_setting";
$res_setting=$db_cms->select_query("select * from $table_setting");
$site_title=get_symbol($res_setting[0]["web_title"]);
$table_social="".DB_PREFIX."_social";
$res_social=$db_cms->select_query("select * from $table_social");
$table_manage_content="".DB_PREFIX."_manage_page";
$res_about=$db_cms->select_query("select * from $table_manage_content where `web_title` ='Home About'");

?>
