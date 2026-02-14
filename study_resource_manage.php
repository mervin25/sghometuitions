<?php
include('lib/config.php');
$pagetitle="Resource";
include('includes/html.php');
include('includes/header.php');
$resource_id= $_REQUEST['resource_id']; 
$res_resources=$db_cms->select_query("select * from $table_resources where web_id=".$resource_id." ");
$res_services_1=$db_cms->select_query("select * from $table_study_syllabus where resource_id=".$resource_id.""); 
$res_quotes=$db_cms->select_query("select * from $table_quotes ORDER BY RAND ()  
LIMIT 1 ");
$res_home_tuition=$db_cms->select_query("select * from $table_home_tuition LIMIT 8");
$res_banner_image=$db_cms->select_query("select * from $table_banner_image where `web_title` ='Study Resources'"); 
?>
<div class="firsthead">
    <section>
        <div class="header-inner two">
            <div class="inner text-center">
                <h4 class="title sertext text-white uppercase"><?=get_symbol($res_resources[0]['banner_text'])?></h4>
            </div>
            <div class="overlay bg-opacity-5"></div>
             <img src="<?php echo $sitepath;?>webupload/thumb/banner/<?=$res_banner_image[0]['web_image']?>" alt="<?php echo $site_title ?>" class="img-responsive" />
        </div>
    </section>
    <div class="clear"></div>
	
    <section class="innerpage">
        <div class="wrapper">
            <div class="row">
			<?php  $reslen = count($res_services_1[0]);
			
				if ( $reslen == " 0 ") 
				{?>
				<br><br>
				<b> <?=get_symbol($res_services_1[0]['web_title']);?>  Coming soon... </b>
				
				<? } else { ?>
				
				<?php foreach($res_services_1 as $res_services_1){ ?>
					<div class="col-md-3 col-sm-6 col-xs-12 wow fadeInRight">
						<div class="media" >
							<div class="row">
								
									<?php $resource_id= get_symbol($res_services_1['resource_id']);?>
								<a href="resource_materials.php?resource_id=<?php echo $resource_id?>&syllabus_id=<?php echo get_symbol($res_services_1['web_id'])?>"  >
								<div class="col-md-12">
								<div class="logo-bg">
									
									<p class="logo-text" style="height: 150px;
								align-items: center;
								display: flex;
								justify-content: center;"><?=get_symbol($res_services_1['logo_text']);?></p>
								</div>
								</div>
								
								</a>
							</div>
						</div>
					</div>
				<? }   ?>
				<? } ?>
            </div>
        </div>
    </section>
    <div class="clear"></div>
	<br>
	
	
	 <section class="innerpage" style="padding: 50px 30px 5px 30px !important;">
        <div class="wrapper">
            <div class="row">
			<div class="back-btn resbtn">
				<a class="bg-back" href="studyresources.php">Back</a>
			</div>
			</div>
			</div>
			</section>
			</div>
	<?php include('includes/inner.php');?>

<style>
.logo-text{color:#fff;font-size:30px;text-align:center;line-height:30px;font-family:'Roboto Condensed';}
.logo-bg{background:#0071bd;}
.bg-back{background:#0071bd;padding:10px 20px;margin:10px;border-radius:7px;}
.back-btn{text-align:center;margin-top:20px;}
.back-btn a{color:#fff;font-size:16px;}
.reg-btn{background:#ff8604;padding:10px 20px;margin:10px;border-radius:7px;}
</style>

<?php include('includes/footer.php'); ?>