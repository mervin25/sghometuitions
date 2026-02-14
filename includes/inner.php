
<!-- Add fancyBox -->
<link rel="stylesheet" href="css/fancy.css" type="text/css" media="screen" />
<script type="text/javascript" src="js/fancy.js"></script>

<!-- Optionally add helpers - button, thumbnail and/or media -->
<link rel="stylesheet" href="css/fancy.css" type="text/css" media="screen" />
<style>
.form-popup {
  display: none;
 position: fixed; 
  width:100%;
  bottom: 0;
  z-index: 9;
  margin-bottom:10px;
  height:95%;
  overflow-y:scroll;
}
.form-popup::-webkit-scrollbar {
  width: 1px;
  background:#4e4c4c;
}<!--
.open-button {
  background-color: #ff8604;
  color: white;
  border-radius:50%;
  padding: 5px 16px;
  border: none;
  cursor: pointer;
  position: fixed;
width: 6%;
    font-size: 14px;
  bottom: 20%;
  right: 0;
  width:auto;
  z-index:1;
  font-weight:bold;
}
.open-button:hover{
 background-color: #0000ff!important;	
}-->
#ans:hover{
 background-color: #6666ff!important;	
}
.container{
	max-width: 980px;
    width: 100%;
    margin: auto;
}
.banners-right{float:none;}
.banners-details{background:rgba(0,113,189,5.5)!important;}
.error{color:red !important;}
.cancel{background:#ff8604;color: white;padding: 10px;border: none; right:15%; top:40px;position:absolute;}


     @keyframes glowing {
      0% { background-color: red; box-shadow: 0 0 5px red; }
      50% { background-color: #ff8604; box-shadow: 0 0 5px #ff8604; }
      100% { background-color: #0071bd; box-shadow: 0 0 5px #0071bd; }
      }
      #ans {
      animation: glowing 1700ms infinite;
      }

	 
	 
.jump {
  transform-origin: 50% 50%;
  animation: jump .9s linear alternate infinite;
}
.blink {
    background: #ff8604;
    transform: rotate(90deg);
    position: fixed;
    top: 50%;
    right: -65px;
    display: flex;
    padding: 8px;
    z-index: 999;
    cursor: pointer;
    border-radius: 0 0 3px 3px;
}
.blink li:nth-child(1) {
    animation-delay: .2s;
}
.blink li:nth-child(2) {
    animation-delay: .3s;
}
.blink li:nth-child(3) {
    animation-delay: .4s;
}
.blink li:nth-child(4) {
    animation-delay: .5s;
}
.blink li:nth-child(5) {
    animation-delay: .6s;
}
.blink li:nth-child(6) {
    animation-delay: .8s;
}
.blink li:nth-child(7) {
    animation-delay: .9s;
}
.blink li:nth-child(8) {
    animation-delay: .1s;
}
.blink li:nth-child(9) {
    animation-delay: .1s;
}
.blink li:nth-child(10) {
    animation-delay: .2s;
}
.blink li:nth-child(11) {
    animation-delay: .3s;
}
.blink li:nth-child(13) {
    animation-delay: .4s;
}
.blink li:nth-child(14) {
    animation-delay: .5s;
}
.blink li:nth-child(15) {
    animation-delay: .6s;
}
.blink li:nth-child(16) {
    animation-delay: .7s;
}
.blink li:nth-child(17) {
    animation-delay: .8s;
}


.blink li {
    list-style: none;
    font-size: 20px;
    color: #484848;
    animation: ani 2s linear infinite;
    font-weight: 700;
}
@keyframes ani{
0% {
    color: white;
    text-shadow: none;
}

90% {
    color: white;
    text-shadow: none;
}
100% {
    color: red;
}
}
</style>


<div class="banners-right"   >
<a class="  various fancybox.iframe  " href="popup-form.php" >
<ul class="blink" >
  <li>T</li>
  <li>u</li>
  <li>i</li>
  <li>t</li>
  <li>i</li>
  <li>o</li>
  <li>n</li>
  <li>&nbsp;</li>
  <li>I</li>
  <li>n</li>
  <li>q</li>
  <li>u</li>
  <li>i</li>
  <li>r</li>
  <li>y</li>
 
  
</ul> </a>
</div>
	
<script>
$(document).ready(function() {
	$(".various").fancybox({
		maxWidth	: 800,
		maxHeight	: 800,
		fitToView	: false,
		width		: '80%',
		height		: '100%',
		autoSize	: false,
		closeClick	: true,
		openEffect	: 'none',
		closeEffect	: 'none'
		
	});
});

</script>