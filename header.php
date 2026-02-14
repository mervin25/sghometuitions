<? $currentFile = $_SERVER["SCRIPT_NAME"];
$parts = Explode('/', $currentFile);
$currentFile = $parts[count($parts) - 1];
?>
<script type="text/javascript">
function doalert(obj) {
 //alert(obj.getAttribute("href"));
 //alert(window.location.hostname);
var path= window.location.pathname;
//alert(path);
var parts = path.split('/');
//alert(parts);
var paramlang = parts[1];

//var parampage = parts[3];
//alert(paramhash1);
if(paramlang=="tamil"){

var rep=window.location.href.replace('/tamil', '');
} else{
window.location.href='tamil/'+paramlang;	
	
}
 }
</script>

<?
if($currentFile=="index_demo.php"){ $index="active"; } else {  $index=""; } 
if($currentFile=="aboutus.php"){ $aboutus="active"; } else {  $aboutus=""; }
if($currentFile=="facility.php"){ $facility="active"; } else {  $facility=""; }
if($currentFile=="benefits.php"){ $benefits="active"; } else {  $benefits=""; }
if($currentFile=="gallery.php"){ $gallery="active"; } else {  $gallery=""; }
if($currentFile=="contact.php"){ $contact="active"; } else {  $contact=""; }


$table_inban="mandap_innerbanner";
$inbanner= $sql->select_query($table_inban,"order by web_id asc");
 ?>
 
<div class="header"> 
<div class="wrapper"> 
<div class="logo"><a href="index_demo.php"><img src="images/logo.png" alt="Logo" /></a></div>
<div class="top_right">

<div class=""> <div class="menu_simple_top">
<ul>
<li><a class="<?=current?>" href="index_demo.php" onclick="return doalert(this);">English</a></li>
<li class="in_color">|</li>
<li><a href="tamil/index.php" onclick="return doalert(this);">Tamil</a></li>
</ul>
</div>
<div class="link_btn">


<a href="bookcalender.php"> <img src="images/book_head.png" alt="book now"/><div class="top_book">Book Now</div></a>
</div>
</div>
<div id="cssmenu">
<ul>
<li><a class="<?=$index?>"  href="index_demo.php">Home</a></li>
<li><a class="<?=$aboutus?>"  href="aboutus.php">About Us</a></li>
<li><a class="<?=$facility?>" href="facility.php">Our Facilities</a></li>
<li><a class="<?=$benefits?>" href="benefits.php">Our Benefits</a></li>
<li><a class="<?=$gallery?>"  href="gallery.php">Photo Gallery</a></li>

<li><a  class="<?=$contact?>" href="contact.php">Contact Us</a></li>
</ul>
</div>
<div class="clear"></div>
</div>

</div>
</div>
