<?php
include('lib/config.php');
$pagetitle="Privacy Policy";
include('includes/html.php');
include('includes/header.php');
$res_banner_image=$db_cms->select_query("select * from $table_banner_image where `web_title` ='Privacy Policy'"); 
$res_privacy_policy=$db_cms->select_query("select * from $table_manage_page where `web_title` ='Privacy Policy'");
?>
    <section>
        <div class="header-inner two">
            <div class="inner text-center">
                <h4 class="title text-white uppercase">Privacy Policy</h4>
            </div>
            <div class="overlay bg-opacity-5"></div>
            <img src="<?php echo $sitepath;?>webupload/small/banner/<?=$res_banner_image[0]['web_image']?>" alt="<?php echo $site_title ?>" class="img-responsive" />
        </div>
    </section>

    <div class="clear"></div>
	<div class="icon-bar">
 <button  name="answer"  id="ans" class="main phone"  /><i class="fa fa-phone"></i><button>

<div id="welcomeDiv"  style="display:none;" class="main phone wow fadeInRight" ><?$a=str_split(get_symbol($res_setting[0]['web_phone']));?> 
  <a href="tel:<?=get_symbol($res_setting[0]['web_phone'])?>">
 <span><?=get_symbol($res_setting[0]['web_phone'])?></span> </a> </div>
 </div> 

<script>

$("#ans").click(function() {
    $("#welcomeDiv").toggle();
});
  </script>
	  <div class="clear"></div>
    <section class="innerpage">
        <div class="wrapper">
            <div class="row">
                <div class="col-md-12 wow fadeInLeft" style="visibility: visible; animation-name: fadeInLeft;">
                    <?=get_symbol($res_privacy_policy[0]['web_desc']);?>
                </div>
            </div>
        </div>

        <div class="clear"></div>
    </section>
    <div class="clear"></div>
<?php include('includes/footer.php'); ?>