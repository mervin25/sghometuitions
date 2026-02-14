
<?php
include('lib/config.php');
$pagetitle="Blog Details";
include('includes/html.php');
include('includes/header.php');
$res_banner_image=$db_cms->select_query("select * from $table_banner_image where `web_title` ='Blog'"); 
$decryptval= $db_cms->removeQuote($_REQUEST['pid']); 
$res_blog_manage=$db_cms->select_query("select * from $table_blog_manage where web_id='".$decryptval."'");
$res_home_tuition=$db_cms->select_query("select * from $table_home_tuition LIMIT 8");
?>
<div class="firsthead">
    <section>
        <div class="header-inner two">
            <div class="inner text-center">
                <h4 class="title text-white uppercase">Blog</h4>
            </div>
            <div class="overlay bg-opacity-5"></div>
            <img src="<?php echo $sitepath;?>webupload/thumb/banner/<?=$res_banner_image[0]['web_image']?>" alt="<?php echo $site_title ?>" class="img-responsive" />
        </div>
    </section>

    
   <div class="clear"></div>
    <section class="innerpage">
        <div class="wrapper">
            <div class="row">
				<?php $start_date = strtotime($res_blog_manage[0]["web_date"]);
				$startdate = date('d F  Y', $start_date);
				?>
                <div class="col-md-12 wow fadeInLeft" style="visibility: visible; animation-name: fadeInLeft;">
                    <div class="media" style="height:auto!important;">
                        <p class="mediatitle"><a href=""><h1><?=get_symbol($res_blog_manage[0]['web_title']);?></h1></a></p>
                        <ul>
                            <li><a href="#"><i class="fa fa-calendar"></i><? echo $startdate; ?></a></li>
                            <li><a href="#"><i class="fa fa-user"></i><?=get_symbol($res_blog_manage[0]['posted_by']);?></a></li>
                        </ul>
                        <?=get_symbol($res_blog_manage[0]['web_desc']);?>
                    </div>
                </div>
            </div>
        </div>
        <div class="clear"></div>
    </section>
    <div class="clear"></div>
	</div>
	<?php include('includes/inner.php');?>
<?php include('includes/footer.php'); ?>
