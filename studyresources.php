<?php
include('lib/config.php');
$pagetitle="Study Resources";
include('includes/html.php');
include('includes/header.php');
$res_banner_image=$db_cms->select_query("select * from $table_banner_image where `web_title` ='Study Resources'"); 
$res_study_content=$db_cms->select_query("select * from $table_image_content where `web_title` ='Study Resources'");
$res_study_materials=$db_cms->select_query("select * from $table_study_materials");
$res_quotes=$db_cms->select_query("select * from $table_quotes ORDER BY RAND ()  
LIMIT 1 ");
$res_resources=$db_cms->select_query("select * from $table_resources");

?>
<div class="firsthead">
    <section>
	
	 <div class="header-inner two ">
            <div class="inner text-center innerban"  >
                <h4 class="title sertext text-white uppercase" >Study Resources</h4>  
				
				<?php echo $res_quotes[0]['web_name']; ?>
			</div>
            <div class="overlay bg-opacity-5"></div>
           <img src="<?php echo $sitepath;?>webupload/thumb/banner/<?=$res_banner_image[0]['web_image']?>" alt="<?php echo $site_title ?>" class="img-responsive" />
        </div>
	<div class="resquote">
				<?php echo $res_quotes[0]['web_name']; ?></div>
      </section>
   
    
	   <div class="clear"></div>
    <section class="innerpage">
        <div class="wrapper">
            <div class="row">
			<?php $reslen = count($res_resources);
				if ( $reslen == 0 ) 
				{?>
				<ul> 
				<li> Coming soon in <? echo $services ?> service <li>
				</ul>
				<? } else { ?>
				
				<?php foreach($res_resources as $res_resources){ ?>
					<div class="col-lg-4 col-sm-6 col-xs-12 wow fadeInRight">
						<div class="media" >
							<div class="row">
								<div class="col-md-12">
								<div class="logo-bg">
								<a href="study_resource_manage.php?resource_id=<?=get_symbol($res_resources['web_id']);?>">
								<p class="logo-text" style="height: 150px;
								align-items: center;
								display: flex;
								justify-content: center;"><?=get_symbol($res_resources['web_title']);?></p></a>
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
	</div>
	<style>
.logo-text{color:#fff;font-size:30px;text-align:center;line-height:30px;font-family:'Roboto Condensed';}
.logo-bg{background:#0071bd;}

</style>
	<?php include('includes/inner.php');?>
<?php include('includes/footer.php'); ?>
