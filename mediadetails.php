<?php
include('lib/config.php');
$pagetitle="Media";
include('includes/html.php');
include('includes/header.php'); 
$res_banner_image=$db_cms->select_query("select * from $table_banner_image where `web_title` ='Media'");
$decryptval= $db_cms->removeQuote($_REQUEST['pid']);
$res_media=$db_cms->select_query("select * from $table_media  where web_id='".$decryptval."'"); 
$res_home_tuition=$db_cms->select_query("select * from $table_home_tuition LIMIT 8");
?>
<div class="firsthead">
   <section>
        <div class="header-inner two">
            <div class="inner text-center">
                <h4 class="title sertext text-white uppercase">Media</h4>
            </div>
            <div class="overlay bg-opacity-5"></div>
            <img src="<?php echo $sitepath;?>webupload/thumb/banner/<?=$res_banner_image[0]['web_image']?>" alt="<?php echo $site_title ?>" class="img-responsive" />
        </div>
    </section>

	  <div class="clear"></div>
   <section class="innerpage wow fadeInRight">
        <div class="wrapper">
            <div class="row">
				<?php
				$start_date = strtotime($res_media[0]["web_date"]);
				$startdate = date('d F  Y', $start_date);
				?>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="media" style="height:auto!important;">
                        <p class="mediatitle"><a href=""><?=get_symbol($res_media[0]['web_title']);?></a></p>
                        <ul>
                            <li><i class="fa fa-calendar"></i><? echo $startdate; ?></li>
                            <li><i class="fa fa-user"></i><?=get_symbol($res_media[0]['posted_by']);?></li>
                            <li><i class="fa fa-tags"></i><?=get_symbol($res_media[0]['department']);?></li>
                        </ul>
                        <?=get_symbol($res_media[0]['web_desc']);?>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <div class="clear"></div>
	</div>
	<?php include('includes/inner.php');?>
<?php include('includes/footer.php'); ?>