<?php
include('lib/config.php');
$pagetitle="Cancellation";
include('includes/html.php');
include('includes/header.php');
$res_banner_image=$db_cms->select_query("select * from $table_banner_image where `web_title` ='Cancellation & Refunding Policy'"); 
$res_cancellation=$db_cms->select_query("select * from $table_image_content where `web_id` ='5'");
$res_quotes=$db_cms->select_query("select * from $table_quotes ORDER BY RAND ()  
LIMIT 1 ");
$res_home_tuition=$db_cms->select_query("select * from $table_home_tuition LIMIT 8");
?>
<div class="firsthead">
     <section>
	
	 <div class="header-inner two ">
            <div class="inner sertext text-center innerban"  >
                <h4 class="title text-white uppercase smallhead" >Cancellation & Refunding Policy</h4>  
				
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
                <div class="col-md-12 wow fadeInLeft" style="visibility: visible; animation-name: fadeInRight;">
                    <?=get_symbol($res_cancellation[0]['web_desc']);?>
                </div>
            </div>
        </div>

        <div class="clear"></div>
    </section>
    <div class="clear"></div>
	</div>
	<?php include('includes/inner.php');?>
<?php include('includes/footer.php'); ?>
