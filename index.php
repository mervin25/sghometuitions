<?php
include('lib/config.php');
$pagetitle="Home";
include('includes/html.php');
include('includes/header.php');
$res_slider_text=$db_cms->select_query("select * from $table_slider_text");
$res_banner_image=$db_cms->select_query("select * from $table_banner_image where `web_title` ='Home'"); 
$res_work_manage=$db_cms->select_query("select * from $table_middle_manage where `web_page` ='work'");
$res_gate_manage=$db_cms->select_query("select * from $table_middle_manage where `web_page` ='gate'");
$res_blog_manage=$db_cms->select_query("select * from $table_blog_manage  where `status`='1' ORDER BY `web_id` DESC ");
$res_testimonials=$db_cms->select_query("select * from $table_testimonials where `designation` ='parent & student'  AND `status`='1' ORDER BY `web_id` DESC");
$res_syallbus=$db_cms->select_query_with_rows("select * from $table_syllabus");
$res_marks=$db_cms->select_query_with_rows("select * from $table_marks");
$res_time=$db_cms->select_query_with_rows("select * from $table_time");
$res_classes=$db_cms->select_query_with_rows("select * from $table_classes where type='school' ");
?>
<style>
/* The radio-style */
.radio-style {
  display: block;
  position: relative;
  padding-left: 25px;
  cursor: pointer;
  -webkit-user-select: none;
  -moz-user-select: none;
  -ms-user-select: none;
  user-select: none;
}

/* Hide the browser's default radio button */
.radio-style input {
  position: absolute;
  opacity: 0;
  cursor: pointer;
}

/* Create a custom radio button */
.checkmark {
  position: absolute;
  top: 4px;
  left: 0;
  height: 15px;
  width: 15px;
  background-color: #eee;
  border-radius: 50%;
}

/* On mouse-over, add a grey background color */
.radio-style:hover input ~ .checkmark {
  background-color: #ccc;
}

/* When the radio button is checked, add a blue background */
.radio-style input:checked ~ .checkmark {
  background-color: #2196F3;
}

/* Create the indicator (the dot/circle - hidden when not checked) */
.checkmark:after {
  content: "";
  position: absolute;
  display: none;
}

/* Show the indicator (dot/circle) when checked */
.radio-style input:checked ~ .checkmark:after {
  display: block;
}

/* Style the indicator (dot/circle) */
.radio-style .checkmark:after {
 	top: 4px;
    left: 4px;
	width: 8px;
	height: 8px;
	border-radius: 50%;
	background: white;
}
</style>

	<div class="banners firsthead" style="background: url(<?php echo $sitepath;?>webupload/thumb/banner/<?=$res_banner_image[0]['web_image']?>) no-repeat; background-size:cover;">
        <div class="wrapper">
            <div class="banner wow fadeInZoom" id="banner">
                <ul>
					<?php foreach($res_slider_text as $res_slider_text){?>
						<li>
							<div class="banners-overlay">
								<h1><?=get_symbol($res_slider_text['web_title']);?></h1>
								<p><?=get_symbol($res_slider_text['web_desc']);?></p>
							</div>
						</li>
					<?php }  ?>
                </ul>
            </div>
			<div class="banners-right bg-none wow fadeInUp">
                <div class="user-radio">
                    <ul class="radiocenter">
					<li><i class="fa fa-hand-o-down jump" style="font-size:20px;color:white;"></i> <span class="blinking">Click Options</span></li>
                        <li style="cursor:pointer;">
						<label class="radio-style"><i class="fa fa-home" aria-hidden="true"></i> Home Tuition
						 <input type="radio" name="home_tution" id="home_tution" checked="" style="cursor:pointer;" />
						  <span class="checkmark"></span>
						</label>
					</li>
                        <li style="cursor:pointer;" data-toggle="tooltip" title="Available Soon !!!"> 
						<label class="radio-style"><i class="fa fa-television" aria-hidden="true" ></i>Online Tuition
						 <input type="radio" name="home_tution" id="online_tution" data-toggle="tooltip" title="Available Soon !!!" style="cursor:pointer;"onclick="location.href='online_tuition.php'" onclick="uncheck()" />
						  <span class="checkmark"></span>
                    </label></li>
						
                    </ul>
                </div>
           
			<?php include('includes/form.php');?>
			
			
			</div>
            <div class="clear"></div>
        </div>
    </div> 
	
    <div class="working-details firsthead wow fadeInDown">
        <div class="wrapper">
            <h1 class="workheight"> How It Works?</h1>
            <div class="row" style="margin:0 !important;">
				<?php $i=01;
				foreach($res_work_manage as $res_work_manage){?>
					<div class="steps col-md-6 colmd6">
						<div class="step-num">
							<h6>STEP</h6>
							<h1>0<?=$i?></h1>
						</div>

						<div class="step-details">
							<div class="step-content">
								<h2><?=get_symbol($res_work_manage['web_title']);?></h2>
								<?=get_symbol($res_work_manage['web_desc']);?>
							</div>
							<img src="<?php echo $sitepath;?>webupload/thumb/work/<?=$res_work_manage['web_image']?>" alt="<?php echo $site_title ?>" />
						</div>
						<div class="steps-details">
							<img src="<?php echo $sitepath;?>webupload/thumb/work/<?=$res_work_manage['web_image']?>" alt="<?php echo $site_title ?>" />
							<div class="steps-content">
								<h2><?=get_symbol($res_work_manage['web_title']);?></h2>
								<?=get_symbol($res_work_manage['web_desc']);?>
							</div>
						</div>
						<div class="clear"></div>
					</div>
				<?php $i++;}   ?>
            </div>
            <div class="clear"></div>
			<h1>Why Students Gate?</h1>
			<div class="gate-section">
			<style> .curve  p{padding:0px 10px;text-align:center;}</style>     
			<div class="row">
                <div class="curve1 curve curvefirst bg-golden"><?=get_symbol($res_gate_manage[0]['web_desc']);?></div>
				
			</div>
            <div class="row">
				<div class="col-md-1"></div>
                <div class="col-md-3">
                    <div class="curve bg-skyblue"><?=get_symbol($res_gate_manage[1]['web_desc']);?></div>
                    <div class="curve bg-pink"><?=get_symbol($res_gate_manage[2]['web_desc']);?></div>
                </div>
                <div class="col-md-4">
                    <img src="<?php echo $sitepath;?>webupload/thumb/gate/<?=$res_gate_manage[6]['web_image']?>" alt="<?php echo $site_title ?>" class="bottom-margin img-responsive" style="border-radius:100%";/>
                </div>
                <div class="col-md-3">
                    <div class="curve bg-green"><?=get_symbol($res_gate_manage[3]['web_desc']);?></div>
                    <div class="curve bg-blue"><?=get_symbol($res_gate_manage[4]['web_desc']);?></div>
                </div>
				<div class="col-md-1"></div>
            </div>
            <div class="row">

				<div class="curve1 curve bg-inkblue"><?=get_symbol($res_gate_manage[5]['web_desc']);?></div>

                <div class="col-md-3">

                </div>
            </div>
			</div>
        </div>
        <div class="clear"></div>
    </div>
    <div class="testimonials-section firsthead wow fadeInRight">
        <div class="wrapper">
            <h1 class="testfont"> Parent & Student’s Testimonials</h1>
			<div class="test-slider">
            <section class="regular slider">
				<?php foreach($res_testimonials as $res_testimonials){?>
					<div class="testimonial-img" >
						<img src="<?php echo $sitepath;?>webupload/thumb/testimonials/<?=$res_testimonials['web_image']?>" alt="<?php echo $site_title ?>" style="border-radius:50%;"/>
						<div class="quote"><i class="fa fa-quote-right" aria-hidden="true"></i></div>
						<div class="testimonials" >
							<div class="para-height"><?=get_symbol($res_testimonials['web_desc']);?></div>
							<h1 style="margin-top: 20px;"><?=get_symbol($res_testimonials['name']);?></h1>
							<h2><i><?=get_symbol($res_testimonials['classification']);?></i></h2>
						</div>
					</div>
				<?php }   ?>
            </section>
			</div>
        </div>
    </div>
    <div class="working-details firsthead blog-section wow fadeInLeft">
        <div class="wrapper">
            <h1>Blogs</h1>
			<div class="test-slider">
            <section class="regular slider">
				
				<?php foreach($res_blog_manage as $res_blog_manage){
				$start_date = strtotime($res_blog_manage["web_date"]);
				$startdate = date('d F  Y', $start_date);
				?>
					<div style="height:456px;">
						<div class="blog-img">
							<img class="blog-img" src="<?php echo $sitepath;?>webupload/thumb/blog/<?=$res_blog_manage['web_image']?>" alt="<?php echo $site_title ?>" />
							<div class="blog-date">
								<h2><? echo $startdate; ?>
							</div>
						</div>
						<div class="blog">
							<?php $pid= $res_blog_manage['web_id'];?>
							<h1><?=get_symbol($res_blog_manage['web_title']);?></h1>
							<p><?=mb_substr(strip_tags(html_entity_decode(stripslashes(get_symbol($res_blog_manage['web_desc'])), ENT_QUOTES, 'UTF-8')), 0,100) .'...';?></p>
							
							<a href="blogdetail?pid=<?php echo $pid?>">Read More</a>
						</div>
					</div>
				<?php }   ?>
            </section>
			</div>
            <div class="clear"></div>
        </div>
    </div>
    <script src="js/banner.js"></script>
    <script src="js/slick.js" type="text/javascript"></script>
    <script>
		window.onscroll = function () { myFunction() };

        var header = document.getElementById("myHeader");
        var sticky = header.offsetTop;
		
		

        function myFunction() {
            if (window.pageYOffset > sticky) {
                header.classList.add("sticky");
            } else {
                header.classList.remove("sticky");
            }
        }
        $(function () {
            $('.banner').autoSlider({
                speed: 3000,
                delay: 6000,
                dots: true,
                stay: true,
                autoplay: true,
                fluid: true
            });
        });

        $(document).on('ready', function () {

            $(".regular").slick({
                dots: true,
                infinite: true,
                autoplay: true,
                slidesToShow: 3,
                slidesToScroll: 1,
                responsive: [
                    {
                        breakpoint: 992, // tablet breakpoint
                        settings: {
                            slidesToShow: 2,
                            slidesToScroll: 1
                        }
                    },
                    {
                        breakpoint: 768, // tablet breakpoint
                        settings: {
                            slidesToShow: 1,
                            slidesToScroll: 1
                        }
                    }
                ]
            });
        });
		
		function uncheck( ) {
  document.getElementById("online_tution").checked = true;
   document.getElementById("home_tution").checked = false;
}
// function click() {
// ("inpu[name='home_tuition']").click(function() {
//     var id = $(this).val();
//     if (id == 'online_tuition') {
//         window.location.assign("online_tuition.php");
//     }
//     else if (id == 'home_tuition') {
//         window.location.assign("index.php");
//     }
   
// });};
    </script>

<?php include('includes/footer.php'); ?>  

 <style>
 .smart-forms .prepend-icon > input, .smart-forms .prepend-icon > textarea, .smart-forms .prepend-icon > select {
    padding-left: 15px;
    width: 100%;
}
@keyframes jump {
  0%   {transform: translate3d(0,0,0) scale3d(1,1,1);}
  30%  {transform: translate3d(0,10%,0) scale3d(1,1,1);}
  100% {transform: translate3d(0,100%,0) scale3d(1,1,1);}
}
.jump {
  transform-origin: 50% 50%;
  animation: jump 1s linear alternate infinite;
}
.blinking{
	font-weight:600;
    animation:blinkingText 3s infinite;
}
@keyframes blinkingText{
    0%{     color:  white;    }
	 
    50%{    color: #ff8604; }
	  
	    
    75%{    color: white; }
	
    100%{   color: #ff8604;    }
}

 label.error{color:red;padding-top:10px;}
 .heading{margin-top:0px;}
 </style>