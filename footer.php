<style>
		.study-btn {
			background: #ff8604;
			text-align: center;
			width: 200px;
			border: 4px solid white;
			border-radius: 0px;
			display: table;
			margin:10px 0px !important;
		}
		.res-study{
			display:none;
		}
		.caret-des {
  cursor: pointer;
  -webkit-user-select: none; /* Safari 3.1+ */
  -moz-user-select: none; /* Firefox 2+ */
  -ms-user-select: none; /* IE 10+ */
  user-select: none;
}

.caret-des::before {
  content: "\25B6";
 	color:white;
  display: inline-block;
  margin-right: 6px;
}

.caret-down::before {
  -ms-transform: rotate(90deg); /* IE 9 */
  -webkit-transform: rotate(90deg); /* Safari */'
  transform: rotate(90deg);  
}
.footpartlast{
	display:none;
}
.nested {
  display: none;
}

.active {
  display: block;
}
.location li{
	color:white;
}
</style>
	<div class="footer firsthead">
        <div class="wrapper">
            <div class="col-md-4 col-sm-6 footer-logo  wow fadeInRight">
                <a href="index.php"><img src="images/footerlogo.png" alt="Tuition Center" /></a>
                <p><?=get_symbol($res_setting[0]['home_about']);?></p>
            </div>
            <div class="col-md-2 col-sm-6 footer-menu wow fadeInUp">
                <h1>Quick Links</h1>
                <ul>
					<li><i class="fa fa-caret-right" aria-hidden="true"></i><a href="aboutus.php">About Us</a></li>
                    <li><i class="fa fa-caret-right" aria-hidden="true"></i><a href="blog.php">Blog</a></li>
                    <li><i class="fa fa-caret-right" aria-hidden="true"></i><a href="testimonials.php">Testimonials</a></li>
                   <!-- <li><i class="fa fa-caret-right" aria-hidden="true"></i><a href="media.php">Media</a></li>-->
                    <li><i class="fa fa-caret-right" aria-hidden="true"></i><a href="career.php">Career</a></li>
                  
                </ul>
            </div>
            <div class="col-md-3 col-sm-6 footer-menu wow fadeInDown">
                <h1 class="display">&nbsp;</h1>
				<ul>
                  <!--  <li><i class="fa fa-caret-right" aria-hidden="true"></i><a href="terms.php">Terms & Conditions</a></li>-->
                    <li><i class="fa fa-caret-right" aria-hidden="true"></i><a href="faq.php">FAQ</a></li>
                    <li><i class="fa fa-caret-right" aria-hidden="true"></i><a href="cancellation.php">Cancellation & Refunding Policy</a></li>
                    <li><i class="fa fa-caret-right" aria-hidden="true"></i><a href="contactus.php">Contact Us</a></li>
					
      <li style="padding: 10px 0px;"><span class="caret-des" id="drop" style="color:white;">Localities Covered</span>
        <ul class="nested">       
       </ul>
      </li>   
</ul> </ul>
            </div>
            <div class="col-md-3 col-sm-6 social wow fadeInLeft footpart4">
			<div class="join-btn study-btn res-study"><b><a href="studyresources.php" style="font-size: 16px;">Study Resources  <i id="div1" class="fa"></i></a></b></div>
                <h1>Follow Us</h1>
                <ul>
					<?php foreach($res_social as $res_social){?>
						<li><a href="<?=get_symbol($res_social['web_link']);?>" target="_blank"><i class="fa fa-<?=get_symbol($res_social['web_title']);?>" style="font-size:18px;"></i></a></li>
					<? }  ?>
                </ul>
			<br>
			
			<br><br>
			
				<div class="join-btn study-btn desk-study" ><b><a href="studyresources.php" style="font-size: 16px;">Study Resources <i id="div2" class="fa"></i></a></b></div>
		  </div>
            <div class="clear"></div>
		
        </div>
	<!-- next locations-->	
	
	<div class="wrapper location wow fadeInDown" id="desc" style="display:none;">
             <div class="col-md-3 col-sm-6 footer-menu wow fadeInDown">
                <h1>Tamil Nadu</h1>
				<ul>
                 
                    <li><i class="fa fa-caret-right" aria-hidden="true"></i>Chennai</li>
                    <li><i class="fa fa-caret-right" aria-hidden="true"></i>Coimbatore</li>
                    <li><i class="fa fa-caret-right" aria-hidden="true"></i>Madurai</li>
					 <li><i class="fa fa-caret-right" aria-hidden="true"></i>Tiruchirapalli</li>
                </ul>
            </div>
            <div class="col-md-3 col-sm-6 footer-menu wow fadeInDown">
                <h1 class="display">&nbsp;</h1>
				<ul>
                   <li><i class="fa fa-caret-right" aria-hidden="true"></i>Tiruppur</li>
                    <li><i class="fa fa-caret-right" aria-hidden="true"></i>Salem</li>
					<li><i class="fa fa-caret-right" aria-hidden="true"></i>Erode</a></li>
                    <li><i class="fa fa-caret-right" aria-hidden="true"></i>Tirunelveli</li>
                </ul>
            </div>
            <div class="col-md-3 col-sm-6 footer-menu wow fadeInDown">
                <h1 class="display">&nbsp;</h1>
				<ul>
                   <li><i class="fa fa-caret-right" aria-hidden="true"></i>Vellore</li>
					<li><i class="fa fa-caret-right" aria-hidden="true"></i>Thoothukkudi</li>
                    <li><i class="fa fa-caret-right" aria-hidden="true"></i>Dindigul</li>
                    <li><i class="fa fa-caret-right" aria-hidden="true"></i>Thanjavur</li>
                </ul>
            </div>
             <div class="col-md-3 col-sm-6 footer-menu wow fadeInDown">
                <h1 class="display">&nbsp;</h1>
				<ul>
                   <li><i class="fa fa-caret-right" aria-hidden="true"></i>Karur</li>
					<li><i class="fa fa-caret-right" aria-hidden="true"></i>Nagercoil</li>
                    <li><i class="fa fa-caret-right" aria-hidden="true"></i>Hosur</li>
                </ul>
            </div>
            <div class="clear"></div>
				
				 
	<!-- -->
    </div>
	<div class="col-md-3 col-sm-6 social wow fadeInLeft footpartlast">
			<div class="join-btn study-btn res-study"><b><a href="studyresources.php" style="font-size: 16px;">Study Resources  <i id="div3" class="fa"></i></a></b></div>
                <h1>Follow Us</h1>
                <ul>
					<?php
			$res_social=$db_cms->select_query("select * from $table_social");
					foreach($res_social as $res_social){?>
						<li><a href="<?=get_symbol($res_social['web_link']);?>" target="_blank"><i class="fa fa-<?=get_symbol($res_social['web_title']);?>" style="font-size:18px;"></i></a></li>
					<? }  ?>
                </ul>
			<br>
			
			<br><br>
			
				<div class="join-btn study-btn desk-study" ><b><a href="studyresources.php" style="font-size: 16px;">Study Resources <i id="div2" class="fa"></i></a></b></div>
		  </div>
            <div class="clear"><div class="foot"><?=get_symbol($res_setting[0]['web_copyright']);?><p> | Powered By <a target="_blank" href="http://www.zerosofttech.com/">Zerosoft Technologies</a></p>
				</div></div>
			
    <div class="copyright " style=" position: relative;
    top: 40px;">
        <div class="wrapper">
            <div style="    display: flex;
    /* text-align: center; */
    align-items: center;
    justify-content: center;"><?=get_symbol($res_setting[0]['web_copyright']);?><p> | Powered By <a target="_blank" href="http://www.zerosofttech.com/">Zerosoft Technologies</a></p></div>
        </div>
    </div>
<!--Start of Tawk.to Script-->
<script type="text/javascript">
var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
(function(){
var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
s1.async=true;
s1.src='https://embed.tawk.to/5e4ba268298c395d1ce87b2e/default';
s1.charset='UTF-8';
s1.setAttribute('crossorigin','*');
s0.parentNode.insertBefore(s1,s0);
})();
</script>
<!--End of Tawk.to Script-->
    <script src="js/wow.min.js"></script>
    <script>
        new WOW().init();
		if ($(window).width() <= 768){ 
			$(".wow").removeClass("wow");
		}
    </script>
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
		</script>
		<script>
var toggler = document.getElementsByClassName("caret-des");
var i;

for (i = 0; i < toggler.length; i++) {
  toggler[i].addEventListener("click", function() {
    this.parentElement.querySelector(".nested").classList.toggle("active");
    this.classList.toggle("caret-down");
  });
}
$("#drop").click(function(){
  $("#desc").slideToggle();
});
</script>
	<script>
function brakechain1() {
  var a;
  a = document.getElementById("div1");
  a.innerHTML = "&#xf0c1;";
  setTimeout(function () {
      a.innerHTML = "&#xf127;";
    }, 500);
}
brakechain1();
setInterval(brakechain1, 1000);
</script>
		<script>
function brakechain2() {
  var a;
  a = document.getElementById("div2");
  a.innerHTML = "&#xf0c1;";
  setTimeout(function () {
      a.innerHTML = "&#xf127;";
    }, 500);
}
brakechain2();
setInterval(brakechain2, 1000);

function brakechain3() {
  var a;
  a = document.getElementById("div3");
  a.innerHTML = "&#xf0c1;";
  setTimeout(function () {
      a.innerHTML = "&#xf127;";
    }, 500);
}
brakechain3();
setInterval(brakechain3, 1000);
</script>

	<script src="js/jquery-ui.min.js"></script>
	<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.4.1/js/bootstrap-datepicker.min.js"></script>
</body>
</html>