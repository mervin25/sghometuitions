<? 
$table_ban="mandap_banner";
$banner= $sql->select_query($table_ban,"order by web_id asc");
?>
<div class="banner"> 
<ul class="rslides" id="slider1">
<? foreach($banner as $banner) {?>
<li><img src="<?=$foldername?>webupload/thumb/banner/<?=$banner['web_image']?>" alt="bannerimage"/></li>
<? }?> 
</ul>
</div>
<div class="clear"></div>