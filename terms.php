<?php
include('lib/config.php');
$pagetitle="Terms & conditions";
include('includes/html.php');
include('includes/header.php');
$res_banner_image=$db_cms->select_query("select * from $table_banner_image where `web_title` ='Terms & Conditions'"); 
$res_terms_content=$db_cms->select_query("select * from $table_image_content where `web_id` ='4'");
$res_quotes=$db_cms->select_query("select * from $table_quotes ORDER BY RAND ()  
LIMIT 1 ");
?>
    <style>
.innerban{
	top:-20% !important;
}
.innerban h4{
	padding:10px 0px;
}
.innerban p{
	width:60%!important;
	margin:auto;
	margin-top: 20px !important;
	color:white;
	font-size:20px!important;	
}
.resquote{
	display:none;
}
@media (max-width:768px) {
	.header-inner{
		float:none !important;
	}
.innerban{
	top:0% !important;
}
.innerban h4{
	padding:0px 0px;
}
.innerban p{
	display:none;
}
.resquote{
	display:block;
}	
.resquote p{
	width:80%!important;
	margin:auto;
	margin-top: 20px !important;
	color:black;
	font-size:20px!important;
}
}
</style>
<div class="firsthead">
    <section>
	
	 <div class="header-inner two ">
            <div class="inner text-center innerban"  >
                <h4 class="title text-white uppercase" >Terms & Conditions</h4>  
				
				<?php echo $res_quotes[0]['web_name']; ?>
			</div>
            <div class="overlay bg-opacity-5"></div>
           <img src="<?php echo $sitepath;?>webupload/small/banner/<?=$res_banner_image[0]['web_image']?>" alt="<?php echo $site_title ?>" class="img-responsive" />
        </div>
	<div class="resquote">
				<?php echo $res_quotes[0]['web_desc']; ?></div>
        
    
    <div class="clear"></div>
    <section class="innerpage">
        <div class="wrapper">
            <div class="row">
                <div class="col-md-12 wow fadeInRight" style="visibility: visible;">
                    <?=get_symbol($res_terms_content[0]['web_desc']);?>
                </div>
            </div>
        </div>

        <div class="clear"></div>
    </section>
    <div class="clear"></div>
	</div>
<?php include('includes/inner.php');include('includes/footer.php'); ?>
