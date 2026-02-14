<?php
include('lib/config.php');
$pagetitle="About Us";
include('includes/html.php');
include('includes/header.php');
$res_banner_image=$db_cms->select_query("select * from $table_banner_image where `web_title` ='About Us'"); 
$res_image_content=$db_cms->select_query("select * from $table_image_content"); 
$res_quotes=$db_cms->select_query("select * from $table_quotes ORDER BY RAND ()  
LIMIT 1 ");
$res_home_tuition=$db_cms->select_query("select * from $table_home_tuition LIMIT 8");
?>
<div class="firsthead">
     <section>
	
	 <div class="header-inner two ">
            <div class="inner text-center innerban"  >
                <h4 class="title text-white uppercase" >About Us</h4>  
				
				<?php echo $res_quotes[0]['web_name']; ?>
			</div>
            <div class="overlay bg-opacity-5"></div>
           <img src="<?php echo $sitepath;?>webupload/small/banner/<?=$res_banner_image[0]['web_image']?>" alt="<?php echo $site_title ?>" class="img-responsive" />
        </div>
	<div class="resquote">
				<?php echo $res_quotes[0]['web_name']; ?></div>
      </section> 
	  

    <div class="clear"></div>
    <section class="innerpage">
        <div class="wrapper">
            <div class="row">
                <div class="col-md-4 wow fadeInRight" style="visibility: visible; animation-name: fadeInRight;">
                        <img src="<?php echo $sitepath;?>webupload/thumb/about/<?=$res_image_content[0]['web_image']?>" alt="<?php echo $site_title ?>" class="border" style="width:100%;margin-bottom:20px;" />
                </div>
                <div class="col-md-8 wow fadeInLeft " style="visibility: visible; animation-name: fadeInLeft;">
                    <?=get_symbol($res_image_content[0]['web_desc']);?>
                </div>
            </div>
        </div>

        <div class="clear"></div>
    </section>
	</div>
	<style>
.mylist .col-md-3{padding-left:25px;}
.mylist li{margin-bottom:7px;}
.mylist a{padding-left:30px;}
	</style>
    <div class="clear"></div>
	<?php include('includes/inner.php');?>
<?php include('includes/footer.php'); ?>