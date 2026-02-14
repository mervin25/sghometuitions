<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<?php include('html_meta.php'); ?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-161499382-1"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'UA-161499382-1');
</script>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<meta name="google-site-verification" content="Qy0EZpu_nWLh4DJrGF77CXccdH4ATAPetc-minenpYc" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <link rel="shortcut icon" href="images/favicon.png" type="image/x-icon" alt="students gate home tuitons"/>
    <title> <?=$title ?> </title>
	<meta name="keywords" content="<?=$keywords;?>"/>
	<meta name="description" content="<?=$description;?>"/>
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:400,400i,600&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css?family=Roboto+Condensed:400,700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />
    <link rel="stylesheet" href="css/style.css" type="text/css" />
    <link rel="stylesheet" href="css/media.css" type="text/css" />
    <link rel="stylesheet" href="css/animate.css" type="text/css" />
    <link rel="stylesheet" href="css/bootstrap.min.css" />
    <script src="js/jquery.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/cssmenu.js"></script>
	<link rel="stylesheet" href="css/smart-forms.css" type="text/css" />
	<link rel="stylesheet" type="text/css" href="css/datepicker.css"/>
	<link rel="stylesheet" type="text/css" href="css/cssmenu.css"/>
</head>
<body>
<?php
$currentFile = $_SERVER["SCRIPT_NAME"];
$parts = Explode('/', $currentFile);
$currentFile = $parts[count($parts) - 1];

if($currentFile=="index.php"){ $index="class='active'"; } else {  $index=""; }
$table_slider_text="".DB_PREFIX."_banner_text";
$table_banner_image="".DB_PREFIX."_banner_image";
$table_home_tuition="".DB_PREFIX."_home_tuition";
$table_middle_manage="".DB_PREFIX."_middle_manage";
$table_blog_manage="".DB_PREFIX."_blog_manage";
$table_testimonials="".DB_PREFIX."_testimonials";
$table_manage_page="".DB_PREFIX."_manage_page";
$table_faq="".DB_PREFIX."_faq_manage";
$table_media="`".DB_PREFIX."_media`";
$table_image_content="`".DB_PREFIX."_about`";
$table_study_materials="`".DB_PREFIX."_study_materials`";
$table_career="`".DB_PREFIX."_career`";
$table_mail="`".DB_PREFIX."_mail`";
$table_services_1="`".DB_PREFIX."_services`";
$table_location="`".DB_PREFIX."_location`";
$table_classes="`".DB_PREFIX."_classes`";
$table_marks="`".DB_PREFIX."_marks`";
$table_time="`".DB_PREFIX."_time`";
$table_syllabus="`".DB_PREFIX."_syllabus`";
$table_quotes="`".DB_PREFIX."_quotes`";
$table_locate="`".DB_PREFIX."_locate`";
$table_location_cover="`".DB_PREFIX."_location_cover`";
$table_potential="`".DB_PREFIX."_potential`";
$table_resources="`".DB_PREFIX."_study_resources`";
$table_study_syllabus="`".DB_PREFIX."_manage_syllabus`";

?>