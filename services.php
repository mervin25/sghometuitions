<?php
include('lib/config.php');
$pagetitle="Services";
include('includes/html.php');
include('includes/header.php');
$services= str_replace("-"," ",$_REQUEST['services']); 
$res_services_1=$db_cms->select_query("select * from $table_services_1 where page='".$services."'"); 
$res_home_tuition1=$db_cms->select_query("select banner from $table_home_tuition where page='".$services."'");
$res_quotes=$db_cms->select_query("select * from $table_quotes ORDER BY RAND ()  
LIMIT 1 ");
$res_home_tuition=$db_cms->select_query("select * from $table_home_tuition LIMIT 8");
?>
<div class="firsthead">
    <section>
        <div class="header-inner two">
            <div class="inner text-center">
                <h4 class="title sertext text-white uppercase"><?=get_symbol($res_home_tuition1[0]['banner']);?></h4>
            </div>
            <div class="overlay bg-opacity-5"></div>
            <img src="images/services.jpg" alt="students gate services" class="img-responsive" />
        </div>
    </section>
   
   <div class="clear"></div>
    <section class="innerpage">
        <div class="wrapper">
            <div class="row">
			<?php $reslen = count($res_services_1)-1;
				if ( $reslen == 0 ) 
				{?>
				<ul> 
				<li> Coming soon in <? echo $services ?> service <li>
				</ul>
				<? } else { ?>
				
				<?php foreach($res_services_1 as $res_services_1){ ?>
					<div class="col-lg-6 col-sm-6 col-xs-12 wow fadeInRight">
						<div class="media" >
							<div class="row">
								<?php $page=get_symbol($res_services_1['web_page']);?>
									<?php $services= get_symbol($res_services_1['page']);
									$title_service= str_replace(" ","-",$services);
									$title_page= str_replace(" ","-",$page);?>
								<a href="manage_services.php?services=<?php echo get_symbol($title_service)?>&page=<?=get_symbol($title_page);?>"  >
								<div class="col-md-4 ">
								<div class="logo-bg">
									
									<p class="logo-text"><?=get_symbol($res_services_1['logo']);?></p>
								</div>
								</div>
								<div class="col-md-8">
									<p class="mediatitle"><?=get_symbol($res_services_1['web_title']);?></p>
									<p style="color:#000;"><? if(strlen($res_services_1["short_desc"]) > 200){ echo strip_tags(substr(get_symbol($res_services_1["short_desc"]),0,200)."...");}else{echo strip_tags(get_symbol($res_services_1["short_desc"]));}?></p>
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
	<?php include('includes/inner.php');?>
</div>
<style>
.logo-text{color:#fff;font-size:30px;padding:40% 5px;text-align:center;line-height:30px;font-family:'Roboto Condensed';}
.logo-bg{background:#0071bd;}

</style>

<?php include('includes/footer.php'); ?>