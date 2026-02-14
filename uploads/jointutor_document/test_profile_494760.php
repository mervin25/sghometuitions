<?php
include('lib/config.php');
include('includes/html.php');
$table_addiction="".DB_PREFIX."_addiction_manage";
$res_addiction=$db_cms->select_query("select * from $table_addiction ");
?>
	<title><?=get_symbol($res_seo[2]['t_title']);?></title>
	<meta name="description" content="<?=get_symbol($res_seo[2]['t_desc']);?>" />
	<meta name="keywords" content="<?=get_symbol($res_seo[2]['t_key']);?>" />
</head>
<style>

</style>
<body>
<?php
include('includes/fb_script.php');?>
    <div id="page-wrap">
	    <?php
		include('includes/header.php');
		?>
        <section class="section-slider" id="margin" >
           <div class="header-inner two ">
            <div class="overlay bg-opacity-5"></div>
           <img src="<?php echo $sitepath;?>webupload/thumb/banner/<?=$res_banner_image[2]['t_image']?>" alt="tatchealth" class="img-responsive">
        </div>
        </section>
		<section class="section-innerpage">
        <div class="container bg">
            <center>
                <div class="col-md-8 innerpage" >
				<h1 class="headline" style="text-align:center;"><?=get_symbol($res_banner_content[2]['t_title']);?></h1>
				<?=get_symbol($res_banner_content[2]['t_desc']);?>
               </div>
            </center>
        </div>
        <div class="clear"></div>
    </section>
        <section class="section-home-middle">
            <div class="container">
                <div class="home-about">
                    <div class="row">
                        <div class="col-md-12 text-center">
                            <div class="greybox1">
                                <h2>Take the First Step into Recovery Today</h2>
                                <p>
                                   We are open for 7 days a week to help you or your loved one start a new life in recovery.
                                </p>
                                <a href="contact_us.php" class="awe-btn awe-btn-default">Find a Treatment Centre</a>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
        </section>
		<section class="section-about">
            <div class="container">
                <div class="about">
                        <div class="row">
                            <div class="col-md-12">
                                <h2 class="subtitle2"><?=get_symbol($res_addiction[0]['t_title']);?></h2>
                                <?=get_symbol($res_addiction[0]['t_desc']);?>
                            </div>
                        </div>
                </div>
            </div>
        </section>
        <section class="custompage">
            <div class="row">
                <div class="col-md-6 custompage">
						 <img src="<?php echo $sitepath;?>webupload/thumb/addiction/<?=$res_addiction[1]['t_image']?>" alt="tatchealth" class="img-responsive">
                </div>
                <div class="col-md-6 custompage1" >
				<h2><?=get_symbol($res_addiction[1]['t_title']);?></h2>
				<?=get_symbol($res_addiction[1]['t_desc']);?>
               </div>
            </div>
        <div class="clear"></div>
		<div class="row">
                <div class="col-md-6 custompage1" >
				<h2><?=get_symbol($res_addiction[2]['t_title']);?></h2>
				<?=get_symbol($res_addiction[2]['t_desc']);?>
               </div>
			   <div class="col-md-6 custompage">
						 <img src="<?php echo $sitepath;?>webupload/thumb/addiction/<?=$res_addiction[2]['t_image']?>" alt="tatchealth" class="img-responsive">
               </div>
            </div>
        <div class="clear"></div>
    </section>
	<div class="space"></div>
		 <?php
		include('includes/footer.php');?>       
    </div>
   <?php
		include('includes/footerscript.php');?>
</body>
</html>
