<?php
include('lib/config.php');
$pagetitle="Media";
include('includes/html.php');
include('includes/header.php');
$res_banner_image=$db_cms->select_query("select * from $table_banner_image where `web_title` ='Media'"); 
$res_media=$db_cms->select_query("select * from $table_media");
$res_quotes=$db_cms->select_query("select * from $table_quotes ORDER BY RAND ()  
LIMIT 1 "); 
$res_home_tuition=$db_cms->select_query("select * from $table_home_tuition LIMIT 8");
?>
<div class="firsthead">
  <section>
	
	 <div class="header-inner two ">
            <div class="inner text-center innerban"  >
                <h4 class="title text-white uppercase" >Media</h4>  
				
				<?php echo $res_quotes[0]['web_name']; ?>
			</div>
            <div class="overlay bg-opacity-5"></div>
           <img src="<?php echo $sitepath;?>webupload/small/banner/<?=$res_banner_image[0]['web_image']?>" alt="<?php echo $site_title ?>" class="img-responsive" />
        </div>
	<div class="resquote">
				<?php echo $res_quotes[0]['web_name']; ?></div>
      </section> 

   
   <div class="clear"></div>
    <section class="innerpage wow fadeInRight">
        <div class="wrapper">
            <div class="row">
				<?php foreach($res_media as $res_media){
				$start_date = strtotime($res_media["web_date"]);
				$startdate = date('d F  Y', $start_date);
				?>
                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                    <div class="media">
						<?php $pid= $res_media['web_id'];?>
                        <p class="mediatitle"><a href="mediadetail.php?pid=<?php echo $pid?> " ><?=get_symbol($res_media['web_title']);?></a></p>
                        <ul>
                            <li><i class="fa fa-calendar"></i><? echo $startdate; ?></li>
                            <li><i class="fa fa-user"></i><?=get_symbol($res_media['posted_by']);?></li>
                            <li><i class="fa fa-tags"></i><?=get_symbol($res_media['department']);?></li>
                        </ul>
                        <p><?=mb_substr(strip_tags(html_entity_decode(stripslashes(get_symbol($res_media['web_desc'])), ENT_QUOTES, 'UTF-8')), 0,240) .'...';?></p>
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