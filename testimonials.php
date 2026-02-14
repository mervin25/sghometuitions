<?php
include('lib/config.php');
$pagetitle="Testimonials";
include('includes/html.php');
include('includes/header.php');
$res_banner_image=$db_cms->select_query("select * from $table_banner_image where `web_title` ='Testimonials'"); 
$res_testimonials_student=$db_cms->select_query("select * from $table_testimonials where `designation` ='parent & student' AND `status`='1' ");
$res_testimonials_teachers=$db_cms->select_query("select * from $table_testimonials where `designation` ='teacher' AND `status`='1' ");
$res_quotes=$db_cms->select_query("select * from $table_quotes ORDER BY RAND ()  
LIMIT 1 ");
$res_home_tuition=$db_cms->select_query("select * from $table_home_tuition LIMIT 8");
?>
<div class="firsthead">
 <section>
	
	 <div class="header-inner two ">
            <div class="inner text-center innerban"  >
                <h4 class="title text-white uppercase" >Testimonials</h4>  
				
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
			<ul class="nav nav-tabs">
                <li class="active"><a href="#students" class="fonttest">Parent & Student’s  Testimonial</a></li>
                <li><a href="#teachers" class="fonttest">Teachers Testimonial</a></li>
            </ul>
			
			<div class="tab-content" sytle="background_color:white;">
                <div id="students" class="tab-pane fade in active">
					<div class="row">
						<div class="col-md-12 wow fadeInUp">
							<h3 class="contact-title"><br />Parent & Student’s  Testimonial</h3>
							<hr />
						</div>
					</div>
					<?php foreach($res_testimonials_student as $res_testimonials_student){?>
						<div class="row mb-20">
							<div class="col-md-2 wow fadeInRight" style="visibility: visible; animation-name: fadeInRight;">
								<p>
									<img alt="<?php echo $site_title ?>" src="<?php echo $sitepath;?>webupload/thumb/testimonials/<?=$res_testimonials_student['web_image']?>" class="border" />
								</p>
							</div>
							<div class="col-md-10 wow fadeInLeft" style="visibility: visible; animation-name: fadeInLeft;">
								<?=get_symbol($res_testimonials_student['web_desc']);?>
								<p><b><?=get_symbol($res_testimonials_student['name']);?></b> <i><?=get_symbol($res_testimonials_student['classification']);?></i></p>
							</div>
						</div>
					<? }   ?>
				</div>
            <div id="teachers" class="tab-pane fade">
				<div class="row">
					<div class="col-md-12 wow fadeInUp">
						<h3 class="contact-title"><br />Teachers Testimonial</h3>
						<hr />
					</div>
				</div>
				<?php foreach($res_testimonials_teachers as $res_testimonials_teachers){?>
					<div class="row mb-20">
						<div class="col-md-2 wow fadeInLeft">
							<p>
								<img alt="<?php echo $site_title ?>" src="<?php echo $sitepath;?>webupload/thumb/testimonials/<?=$res_testimonials_teachers['web_image']?>" class="border" style="border-radius:50%;" />
							</p>
						</div>
						<div class="col-md-10 wow fadeInRight">
							<?=get_symbol($res_testimonials_teachers['web_desc']);?>
							<p><b><?=get_symbol($res_testimonials_teachers['name']);?></b></p>
						</div>
					</div>
				<? }   ?>
			</div>
		</div>
	</div>


        <div class="clear"></div>
    </section>
	<?php include('includes/inner.php');?>
    <div class="clear"></div>
	</div>
<script>
        $(document).ready(function () {
            $(".nav-tabs a").click(function () {
				$(this).tab('show');
            });
            $('.nav-tabs a').on('shown.bs.tab', function (event) {
                var x = $(event.target).text();      // active tab 
                var y = $(event.relatedTarget).text(); // previous tab
                $(".act span").text(x);
                $(".prev span").text(y); 
            });
        });
    </script>
<?php include('includes/footer.php'); ?>