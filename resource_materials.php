<?php
include('lib/config.php');
$pagetitle="Study Materials";
include('includes/html.php');
include('includes/header.php');
$syllabus_id= $_REQUEST['syllabus_id']; 
$resource_id= $_REQUEST['resource_id']; 
$services= $db_cms->removeQuote($_REQUEST['services']); 
$res_banner_image=$db_cms->select_query("select * from $table_banner_image where `web_title` ='Study Resources'"); 
$res_home_tuition1=$db_cms->select_query("select * from $table_home_tuition");
$res_home_tuition=$db_cms->select_query("select * from $table_home_tuition LIMIT 8");
$res_services_1=$db_cms->select_query("select * from $table_study_syllabus where resource_id= ".$resource_id." and web_id=".$syllabus_id." "); 
$res_study_materials=$db_cms->select_query_with_rows("select * from $table_study_materials where syllabus_id=".$syllabus_id." ");

?>
<div class="firsthead">
    <section >
        <div class="header-inner two">
            <div class="inner text-center">
                <h4 class="title sertext text-white uppercase"><?=get_symbol($res_services_1[0]['banner_text']);?></h4>
            </div>
            <div class="overlay bg-opacity-5"></div>
            <img src="<?php echo $sitepath;?>webupload/thumb/banner/<?=$res_banner_image[0]['web_image']?>" alt="<?php echo $site_title ?>" class="img-responsive" />
        </div>
    </section>
	
  	<div class="clear"></div>
    <section class="innerpage wow zoomIn " style="padding: 50px 30px 5px 30px !important;">
        <div class="wrapper">
			  <div class="col-md-9 ">
			  <?php  $reslen = count($res_services_1[0]);
			
				if ( $reslen == " 0 ") 
				{?>
				<br><br>
				<b> <?=get_symbol($res_services_1[0]['web_title']);?>  Coming soon... </b>
				
				<? } else { ?>
                 <div class="row">  
					<h1 style="color:#0071bd;"><?=get_symbol($res_services_1[0]['web_title']);?></h1>
					<br>
					<p style="text-align:justify;"><?=get_symbol($res_services_1[0]['short_desc']);?></p>
                </div>
				
 <?php 
$res_study1=$db_cms->select_query_with_rows("select * from $table_study_materials where syllabus_id=".$syllabus_id." GROUP BY web_title" );
 $resmat = count($res_study1[0]);
			
				if ( $resmat == " 0 ") 
				{?>
				<br>
				<b> <?=get_symbol($res_services_1[0]['web_title']);?> free downloadable study materials soon will be available.. </b>
				
				<? } else { ?>
			<div class="wrapper mylist" style="margin-left: -16px!important;">
            <div class="row">
			<?  
			for($a=0;$a<count($res_study1);$a++){ ?>
			<h4><strong>Title: <? echo get_symbol($res_study1[$a]['web_title']);?></strong></h4>
			<table border="1" cellpadding="10" cellspacing="0" style="width:100%">
				<tr align="center">
				<td align="center" style="width:70%"><strong>Description</strong></td>
				<td align="center" style="width:30%"><strong>Link / Documents</strong></td>
				</tr>
				<?
				
				$res_study_material=$db_cms->select_query_with_rows("select * from $table_study_materials where syllabus_id=".$syllabus_id." AND web_title='".$res_study1[$a]['web_title']."' ");
				
			     for($b=0;$b<count($res_study_material);$b++){?>
				<tr>
				<td style="width:70%"><? echo get_symbol($res_study_material[$b]['web_desc']);?></td>
				<?$category=get_symbol($res_study_material[$b]['category']);
				if ($category=='link'){?>
				<td align="center" style="width:30%"><a style="text-decoration:underline;color:red;" href="<?=get_symbol($res_study_material[$b]['link']);?>" target="_blank">Click here</a></td>
				<?} else{?>
				<td align="center" style="width:30%"><a style="text-decoration:underline;color:red;" href="<?php echo $sitepath;?>webupload/study_resources/<?=$res_study_material[$b]['web_doc']?>" target="_blank">Click here</a></td>
				<?}?>
				</tr>
				<?}?>
			</table>
			<br>
			<?}?>
               
            </div>
			
			
            </div>
				<?}}?>
			</div>
			
			 <div class="col-md-3 ">
			 </div>
			
			<div class="clear"></div>
			 <br>  <br> <br>
			<div class="back-btn resbtn">
				<a class="bg-back" href="study_resource_manage.php?resource_id=<?php echo $resource_id;?>">Back</a>
			</div>
        </div>
    </section>
    <div class="clear"></div>
	</div>
	
	<?php include('includes/inner.php');?>

<style>
p{	margin-left:0px!important; }
.mylist .col-md-3{padding-left:25px;}
.mylist{
	margin-left:-4px!important;
}
.mylist .row{
	margin-left:0px!important;
}
.mylist h4{
	padding:4px 0px!important;
}
.mylist p{
	padding:0!important;
}
.mylist li{margin-bottom:7px;}
.mylist a{padding-left:30px;}
.mylist h4{color:#0071bd;font-family: 'Open Sans', sans-serif; }
.mylist .row h1,h2,h3,h5,h6 strong{color:#0071bd;font-family: 'Open Sans', sans-serif; padding: 10px 0px!important;
   }
.mylist .row ul{
	padding: 5px 0px!important;
}
.mylist .row td{
	padding:10px;
}
.mylist .col-md-3{padding-left:25px;}
.mylist li{margin-bottom:7px;}
.mylist li{float:left;width
:33.33%;}

strong{color:#0071bd;}
.bg-blue{background:#0071bd;color:#fff;padding:10px 20px 30px;margin-top:20px;}
.bg-blue ul li{border-bottom:1px dotted;padding:5px;}
.bg-blue ul li a{color:#fff;}
.bg-back{background:#0071bd;padding:10px 20px;margin:10px;border-radius:7px;}
.back-btn{text-align:center;margin-top:20px;}
.back-btn a{color:#fff;font-size:16px;}
.reg-btn{background:#ff8604;padding:10px 20px;margin:10px;border-radius:7px;}

@media (max-width:900px) {
	.mylist li{
	float:none!important;
	width:100%!important;
	}
}

</style>
<?php include('includes/footer.php'); ?>
