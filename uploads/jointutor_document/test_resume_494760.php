<?php
include('lib/config.php');
include('includes/html.php');
$table_suboxone="".DB_PREFIX."_suboxone_manage";
$res_suboxone=$db_cms->select_query("select * from $table_suboxone ");
?>
	<title><?=get_symbol($res_seo[4]['t_title']);?></title>
	<meta name="description" content="<?=get_symbol($res_seo[4]['t_desc']);?>" />
	<meta name="keywords" content="<?=get_symbol($res_seo[4]['t_key']);?>" />
</head>
<style>

</style>
<body>
<div id="fb-root"></div>
<script async defer crossorigin="anonymous" src="https://connect.facebook.net/en_GB/sdk.js#xfbml=1&version=v6.0"></script>
    <div id="page-wrap">
	    <?php
		include('includes/header.php');
		?>
        <section class="section-slider" id="margin">
           <div class="header-inner two ">
            <div class="overlay bg-opacity-5"></div>
           <img src="<?php echo $sitepath;?>webupload/thumb/banner/<?=$res_banner_image[4]['t_image']?>" class="img-responsive">
        </div>
        </section>
		<section class="section-innerpage">
        <div class="container bg">
            <center>
                <div class="col-md-8 innerpage" >
				<h1 class="headline" style="text-align:center;"><?=get_symbol($res_banner_content[4]['t_title']);?></h1>
				<?=get_symbol($res_banner_content[4]['t_desc']);?>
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
                            <?php foreach($res_suboxone as $res_suboxone){?>
                            <div class="col-md-12">
                                <h2 class="subtitle2"><?=get_symbol($res_suboxone['t_title']);?></h2>
								<?=get_symbol($res_suboxone['t_desc']);?>	
                            </div>
                        <? }  ?>
                            </div>
                        </div>
                </div>
            </div>
        </section>
      
		 <?php
		include('includes/footer.php');?>       
    </div>
   <?php
		include('includes/footerscript.php');?>
</body>
</html>
