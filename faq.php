<?php
include('lib/config.php');
$pagetitle="FAQ";
include('includes/html.php');
include('includes/header.php');
$res_banner_image=$db_cms->select_query("select * from $table_banner_image where `web_title` ='FAQ'"); 
$res_faq=$db_cms->select_query("select * from $table_faq where `web_title` ='Student'");
$res_faq_teacher=$db_cms->select_query("select * from $table_faq where `web_title` ='Teacher'");
$res_quotes=$db_cms->select_query("select * from $table_quotes ORDER BY RAND ()  
LIMIT 1 ");
$res_home_tuition=$db_cms->select_query("select * from $table_home_tuition LIMIT 8");
?>
<div class="firsthead">
     <section>
	
	 <div class="header-inner two ">
            <div class="inner text-center innerban"  >
                <h4 class="title text-white uppercase" >FAQ</h4>  
				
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
                <li class="active"><a href="#students">Students Questions</a></li>
                <li><a href="#teachers">Teachers Questions</a></li>
            </ul>
			
			<div class="tab-content">
                <div id="students" class="tab-pane fade in active">
					<div class="row">
						<div class="col-md-12 wow fadeInUp">
							<h3 class="contact-title"><br />Students Questions</h3>
							<hr />
						</div>
					</div>
					<div class="row">
						<div class="col-md-12 wow fadeInDown" style="visibility: visible;">
							<div class="panel-group" id="accordion">
								<?php $i=1;
								foreach($res_faq as $res_faq){?>
									<div class="panel panel-default">
										<div class="panel-heading">
											<h4 class="panel-title">
												<a data-toggle="collapse" data-parent="#accordion" href="#collapse<?=$i;?>"><?=get_symbol($res_faq['web_ques']);?></a>
											</h4>
										</div>
										<?php if($i==1){?>
											<div id="collapse<?=$i;?>" class="panel-collapse collapse in">
										<? }else{?>
											<div id="collapse<?=$i;?>" class="panel-collapse collapse">
										<?}?>
												<div class="panel-body">
													<?=get_symbol($res_faq['web_ans']);?>
												</div>
											</div>
										</div>
										<? $i++; }   ?>
									</div>
								
							</div>
						</div>
					</div>
				
				<div id="teachers" class="tab-pane fade">
					<div class="row">
						<div class="col-md-12 ">
							<h3 class="contact-title"><br />Teachers Questions</h3>
							<hr />
						</div>
					</div>
					<div class="row">
						<div class="col-md-12 " style="visibility: visible;">
							<div class="panel-group" id="accordion">
								<?php $i=0;
								foreach($res_faq_teacher as $res_faq_teacher){?>
									<div class="panel panel-default">
										<div class="panel-heading">
											<h4 class="panel-title">
												<a data-toggle="collapse" data-parent="#accordion" href="#collapse<?=$i;?>"><?=get_symbol($res_faq_teacher['web_ques']);?></a>
											</h4>
										</div>
										<?php if($i==0){?>
											<div id="collapse<?=$i;?>" class="panel-collapse collapse in">
										<? }else{?>
											<div id="collapse<?=$i;?>" class="panel-collapse collapse">
										<?}?>
												<div class="panel-body">
													<?=get_symbol($res_faq_teacher['web_ans']);?>
												</div>
											</div>
										</div>
										<? $i--; }   ?>
									</div>
								</div>
							</div>
						</div>
						<?php include('includes/inner.php');?>
					</div>
				</div>
			</div>
		</div>
        <div class="clear"></div>
    </section>
	</div>
    <div class="clear"></div>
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
