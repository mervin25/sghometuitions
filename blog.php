<?php
include('lib/config.php');
$pagetitle="Blog";
include('includes/html.php');
include('includes/header.php');
$res_banner_image=$db_cms->select_query("select * from $table_banner_image where `web_title` ='Blog' "); 
$res_blog_manage=$db_cms->select_query("select * from $table_blog_manage where  `status`='1'");
$res_quotes=$db_cms->select_query("select * from $table_quotes ORDER BY RAND ()  
LIMIT 1 ");
$res_home_tuition=$db_cms->select_query("select * from $table_home_tuition LIMIT 8");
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
                <h4 class="title text-white uppercase" >Blog</h4>  
				
				<?php echo $res_quotes[0]['web_name']; ?>
			</div>
            <div class="overlay bg-opacity-5"></div>
           <img src="<?php echo $sitepath;?>webupload/small/banner/<?=$res_banner_image[0]['web_image']?>" alt="<?php echo $site_title ?>" class="img-responsive" />
        </div>
	<div class="resquote">
				<?php echo $res_quotes[0]['web_name']; ?></div>
    <div class="clear"></div>
    <section class="wow fadeInLeft innerpage">
        <div class="wrapper">
            <div class="row">
				<?php foreach($res_blog_manage as $res_blog_manage){
				$start_date = strtotime($res_blog_manage["web_date"]);
				$startdate = date('d F  Y', $start_date);
				?>
					<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
						<div class="single-service-one">
							<div class="single-service">
								<div class="blog-img">
									<img class="blog-img" src="<?php echo $sitepath;?>webupload/thumb/blog/<?=$res_blog_manage['web_image']?>" alt="<?php echo $site_title ?>" />
									<div class="blog-date">
										<h2><? echo $startdate; ?></h2>
									</div>
								</div>
								<?php $pid= $res_blog_manage['web_id'];?>
								<p class="blogtitle"><a href="blogdetail.php?pid=<?php echo $pid?>"><?=get_symbol($res_blog_manage['web_title']);?></a></p>
								<p><?=mb_substr(strip_tags(html_entity_decode(stripslashes(get_symbol($res_blog_manage['web_desc'])), ENT_QUOTES, 'UTF-8')), 0,100) .'...';?></p>
								
								<a class="button" href="blogdetail.php?pid=<?php echo $pid?>">Read More</a>
							</div>
						</div>
					</div>
				<? }   ?>
            </div>
        </div>
    </section>
	</div>
    <div class="clear"></div>
	<?php include('includes/inner.php');?>
<?php include('includes/footer.php'); ?>
