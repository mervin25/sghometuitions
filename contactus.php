<?php
include('lib/config.php');
$pagetitle="Contact Us";
include('includes/html.php');
include('includes/header.php');
$res_banner_image=$db_cms->select_query("select * from $table_banner_image where `web_title` ='Contact Us'"); 
$res_quotes=$db_cms->select_query("select * from $table_quotes ORDER BY RAND ()  
LIMIT 1 ");
$res_home_tuition=$db_cms->select_query("select * from $table_home_tuition LIMIT 8");
$address_table="".DB_PREFIX."_address";
$res_address=$db_cms->select_query("select * from $address_table");
?>
<style>
 #map {
height:350px;
width:100%;	
      }
			</style>
    <div class="firsthead">
	<section>
	
	 <div class="header-inner two ">
            <div class="inner text-center innerban"  >
                <h4 class="title text-white uppercase" >Contact Us</h4>  
				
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
            <div class="row">
                <div class="col-md-4 wow wow fadeInDown" style="visibility: visible;">
                    <h3 class="contact-title">Send Us A Message</h3>
                    <div class="smart-forms bmargin">
					<form name="contactform" method="post" action="send_email.php" id="contact_form">
						<?php if($_REQUEST['action']=="send")
						{
						?>
						<div class="send" style="color:green;padding-bottom:10px;"><? echo "Thank you for contacting us. We will be in touch with you very soon.";?></div>
						<?php } 
						if($_REQUEST['action']=="fail")
						{
						?>
						<div class="fail" style="color:red;padding-bottom:10px;"><? echo "Your message is not send.Please try again!";?></div>
						<?php  } ?>
                        <div class="section">
                            <label class="field prepend-icon">
                                <input name="txt_Name" type="text" id="txt_Name" placeholder="Name *" class="inp_box" />
                                <span class="field-icon"><i class="fa fa-user"></i></span>
                            </label>
							<label class="error-message" id="err_name" style="color:red;"></label>
                        </div>
                        <div class="section">
                            <label class="field prepend-icon">
                                <input name="txt_Email" type="text" maxlength="50" id="txt_Email" placeholder="Email *" class="inp_box" />
                                <span class="field-icon"><i class="fa fa-envelope"></i></span>
                            </label>
							<label class="error-message" id="err_email" style="color:red;"></label>
                        </div>
                        <div class="section colm colm6">
                            <label class="field prepend-icon">
                                <input name="txt_Phone" type="number" maxlength="10" minlength="10" id="txt_Phone" placeholder="Phone *"  class="inp_box" />
                                <span class="field-icon"><i class="fa fa-phone-square"></i></span>
                            </label>
							<label class="error-message" id="err_mobile" style="color:red;"></label>
                        </div>

                        <div class="section">
                            <label class="field prepend-icon">

                                <textarea name="txt_Msg" rows="2" cols="20" id="txt_Msg" placeholder="Write Message Here" class="text_box_style" onkeypress="return charLimit(this)" onkeyup="return characterCount(this)" style="height:100px;"></textarea>
                                <span class="field-icon"><i class="fa fa-comments"></i></span>
                            </label>
							<label class="error-message" id="err_msg" style="color:red;"></label>
                        </div>
						<div class="section">
						<div class="captcha" style="padding:12px; padding-left:0px !important;">
							  <div id="RecaptchaField"></div>
							  <input type="hidden" title="Please verify that you are not a robot." class="my_cpa hiddencode required" name="captcha" id="captcha">
							</div>
							<label class="error-message" id="err_captcha" style="color:red;"></label>
							</div>
                    </div><input type="hidden" id="website" name="website"/>
                    <div class="form-footer">
                        <input type="submit" name="btn_Submit" value="Send Message" id="btn_Submit" class="btn btn-border green-4 btn-small btn-xround" onclick="return req_validate();" />
                    </div>
                    <div class="clearfix">
                    </div>
                </div>
                <div class="col-md-4 bmargin wow fadeInUp" style="visibility: visible;">
                    <h3 class="contact-title">Our Office</h3>
                    <p class="contadd1">
                        <strong><?php echo $site_title ?></strong><br />
						<? foreach($res_address as $address){?>
                       <p> <?=get_symbol($address['address']);?> - <?=get_symbol($address['pincode']);?></p>
						<?}?>
                    </p>
                    <p class="contadd2">
                        <a href="tel:<?=get_symbol($res_setting[0]['web_phone']);?>"><?=get_symbol($res_setting[0]['web_phone']);?></a>
                    </p>
					<p class="contadd2">
                        <a href="tel:<?=get_symbol($res_setting[0]['web_phone_hindi']);?>"><?=get_symbol($res_setting[0]['web_phone_hindi']);?></a>
                    </p>
                    <p class="contadd3">
                        <a href="mailto:<?=get_symbol($res_setting[0]['web_email']);?>"><?=get_symbol($res_setting[0]['web_email']);?></a>
                    </p>
                    <p class="contadd4">
                         <?=get_symbol($res_setting[0]['web_time']);?>
                    </p>
                </div>
                <div class="col-md-4 bmargin wow fadeInUp" style="visibility: visible;">
                    <img src="<?php echo $sitepath;?>webupload/thumb/contact/<?=$res_setting[0]['web_image']?>" alt="<?php echo $site_title ?>" class="img-responsive" />
                </div>
            </div></form>
            <div class="row">
                <div class="col-md-12 wow fadeInLeft" style="visibility: visible">
                    <br /><br /><h3 class="contact-title">Our Location</h3>
					
					 <section class="innerpage">
					 <div class="wrapper">
            <div class="row">
                <div class="col-md-12">
					
		<!--<div id="map">-->
          <div>
          <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d31441.74838039674!2d78.10187262599163!3d9.915748020956165!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3b00c582ffffffff%3A0xac1f63e998ca6113!2sStudents%20Gate%20Home%20Tuition!5e0!3m2!1sen!2sin!4v1678526480362!5m2!1sen!2sin" width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
         </div></div></div></div>
		</section>
                  <?php
	
	$location_table="`".DB_PREFIX."_address`";	
	$sql="select * from $location_table";
	$res=$db_cms->select_query_with_rows($sql);	
			?>
			
			
			
	              
                </div>
            </div>
        </div>
        <div class="clear"></div>
    </section>
   
	</div>
	<?php include('includes/inner.php');?>
  <script async defer
    src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBsc36ZUhEcGlr7m23VOzHy9pBA4Jss3sE&callback=initMap">
    </script>
<script src="https://www.google.com/recaptcha/api.js?onload=CaptchaCallback&render=explicit" async defer></script>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
 <script>

      function initMap() {
       var map;

var InforObj = [];

var centerCords = {

	lat:11.0653628,

	lng: 77.9878574

};



var markersOnMap = [



<?

$i=0;

foreach($res as $result)

{?>{

		
		pincode: <?=$result['pincode']?>,

		placeName: "<?=$result['address']?>",

		LatLng: [{

			lat: <?=$result['latitude']?>,

			lng: <?=$result['longitude']?>

		}]

		

},

<?$i++;

}?>  

];



var t = markersOnMap.length;

window.onload = function () {

	initMap();

};



function addMarker() {

	for (var i = 0; i < markersOnMap.length; i++) {

		var contentString = '<div id="content"> <h5 style="margin:0px;">' + markersOnMap[i].placeName + ',</h5><p style="margin:0px;">' + markersOnMap[i].pincode + ' </p></div>';



		const marker = new google.maps.Marker({

			position: markersOnMap[i].LatLng[0],

			map: map

		});


		const infowindow = new google.maps.InfoWindow({

			content: contentString,

			maxWidth: 180

		});

	  marker.addListener('click', function () {

			closeOtherInfo();

			infowindow.open(marker.get('map'), marker);

			InforObj[0] = infowindow;

		});

	  

	}

}



function closeOtherInfo() {

	if (InforObj.length > 0) {

		InforObj[0].set("marker", null);

		InforObj[0].close();

		InforObj.length = 0;

	}

}



function initMap() {

	map = new google.maps.Map(document.getElementById('map'), {

		zoom: 6,

		center: centerCords

	});

		

	addMarker();

}
      }
    </script>
<script>

</script>
<script type="text/javascript">
  var CaptchaCallback = function() {
      grecaptcha.render('RecaptchaField', {'sitekey' : '6Lc27eIUAAAAAD84sSD8KrWSeA_-JYdDZLtSZGvf'});
 
  };
</script>
<script>

function req_validate(){
	txt_Name = document.getElementById('txt_Name').value; 
	if(txt_Name=="") 
	{  
		document.getElementById("err_name").innerHTML = "Please enter name";	
		document.getElementById("txt_Name").focus();
		return false;
	}
	else{ 
		document.getElementById("err_name").innerHTML = "";	
	}
	
	var emailcontent=document.getElementById('txt_Email').value;
	var emailid=/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/;
	if (emailcontent.length > 0)
	{
		if (!emailid.test(emailcontent))
		{
			document.getElementById("err_email").innerHTML = "Invalid email address";		  
			document.getElementById("txt_Email").focus();
			return false;
		}
		else 
		{
			document.getElementById("err_email").innerHTML = "";
			document.getElementById("txt_Email").style.borderColor = "";
		}		
	}
	txt_Phone = document.getElementById('txt_Phone').value; 
	var mob = /^[6-9]{1}[0-9]{9}$/;
   	
	if(txt_Phone=="") 
	{  
		document.getElementById("err_mobile").innerHTML = "Please enter mobile no";	
		document.getElementById("txt_Phone").focus();
		return false;	
	}
	else{ 
		document.getElementById("err_mobile").innerHTML = "";	
	}
	txt_Phone = document.getElementById('txt_Phone').value; 
	var mob = /^[6-9]{1}[0-9]{9}$/;
	if (txt_Phone.length > 0)
	{
		if (!mob.test(txt_Phone))
		{
		document.getElementById("err_mobile").innerHTML = "Please enter valid phone number";	
		document.getElementById("txt_Phone").focus();
		return false;	
		}
		else{
		document.getElementById("err_mobile").innerHTML = "";	
		}
	}
		
	txt_Msg = document.getElementById('txt_Msg').value; 
	if(txt_Msg=="") 
	{  
		document.getElementById("err_msg").innerHTML = "Please enter message";	
		document.getElementById("txt_Msg").focus();
		return false;	
	}
	else{ 
		document.getElementById("err_msg").innerHTML = "";	
	}
	var response = grecaptcha.getResponse();
	if(response.length == 0){
		
	   document.getElementById("err_captcha").innerHTML = "Please verify that you are not a robot";	
			return false;
	}
	else{
		document.getElementById("err_captcha").innerHTML = "";
	}
	
	return true;

   }
  

   
       
   </script>
  
    <?php include('includes/footer.php'); ?>
