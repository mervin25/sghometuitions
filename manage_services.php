<?php
include('lib/config.php');
$pagetitle="Services";
include('includes/html.php');
include('includes/header.php');
$page=str_replace("-"," ",$_REQUEST['page']);  
$services= $db_cms->removeQuote($_REQUEST['services']); 
$res_services_1=$db_cms->select_query("select * from $table_services_1 where web_title='".$page."'"); 
$res_home_tuition1=$db_cms->select_query("select * from $table_home_tuition");
$res_home_tuition=$db_cms->select_query("select * from $table_home_tuition LIMIT 8");

?>
<div class="firsthead">
    <section>
        <div class="header-inner two">
            <div class="inner text-center">
                <h4 class="title sertext text-white uppercase"><?=get_symbol($res_services_1[0]['inner_banner']);?></h4>
            </div>
            <div class="overlay bg-opacity-5"></div>
            <img src="images/services.jpg" alt="students gate home tuitions" class="img-responsive" />
        </div>
    </section>
	<div class="clear"></div>
	
    <section class="innerpage wow zoomIn">
        <div class="wrapper">
			  <div class="col-md-9 ">
                 <div class="row">  
					<h1 style="color:#0071bd;"><?=get_symbol($res_services_1[0]['web_title']);?></h1>
					<p style="text-align:justify;"><?=get_symbol($res_services_1[0]['short_desc']);?></p>
                </div>
				
			<div class="wrapper mylist">
            <div class="row">
                <?=get_symbol($res_services_1[0]['web_desc']);?>
				<br><br>
            </div>
			<style>
			.rebtn{
				display:none;
			}
			@media (max-width:768px) {
				.rebtn{
				display:block!important;
			}
			.resbtn{
				display:none!important;
			}
			}
			</style>
			<div class="back-btn rebtn">
				<a class="reg-btn " href="index.php#<?php echo get_symbol($services)?>">Register</a>
				<a class="bg-back" href="services.php?services=<?php $title_page= str_replace(" ","-",$services); echo $title_page;?>">Back</a>
			</div>
            </div>
			</div>
			<div class="col-md-3">
				<div class="bg-blue">
				<h1><font color="white">Services</font></h1>
				<ul>
						  <?php foreach($res_home_tuition1 as $res_home_tuition1){?>
								<li><a href="services.php?services=<?php $title_page= str_replace(" ","-",$services); echo $title_page;?>"><?=get_symbol($res_home_tuition1['web_title']);?></a></li>
							<? }  ?>
					  </ul>
				
				
				</div>
			</div>
			<div class="clear"></div>
			<div class="back-btn resbtn">
				<a class="reg-btn " href="index.php#<?php echo get_symbol($services)?>">Register</a>
				<a class="bg-back" href="services.php?services=<?php $title_page= str_replace(" ","-",$services); echo $title_page;?>">Back</a>
			</div>
        </div>
    </section>
    <div class="clear"></div>
	</div>
	<?php include('includes/inner.php');?>

<style>
p{	margin-left:0px!important; }
.mylist .col-md-3{padding-left:25px;}
.mylist{
	margin-left:-15px!important;
}
.mylist .row{
	margin-left:0px!important;
}
.mylist h4{
	padding:4px 0px!important;
}
.mylist p{
	padding:0!important;
}
.mylist li{margin-bottom:7px;}
.mylist a{padding-left:30px;}
.mylist h4{color:#0071bd;font-family: 'Open Sans', sans-serif; }
.mylist .row h1,h2,h3,h5,h6 strong{color:#0071bd;font-family: 'Open Sans', sans-serif; padding: 10px 0px!important;
   }
.mylist .row ul{
	padding: 5px 0px!important;
}
.mylist .row td{
	padding:10px;
}
.bg-blue{background:#0071bd;color:#fff;padding:10px 20px 30px;margin-top:20px;}
.bg-blue ul li{border-bottom:1px dotted;padding:5px;}
.bg-blue ul li a{color:#fff;}
.bg-back{background:#0071bd;padding:10px 20px;margin:10px;border-radius:7px;}
.back-btn{text-align:center;margin-top:20px;}
.back-btn a{color:#fff;font-size:16px;}
.reg-btn{background:#ff8604;padding:10px 20px;margin:10px;border-radius:7px;}

</style>
<?php include('includes/footer.php'); ?>
