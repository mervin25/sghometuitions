<?php
include('lib/config.php');
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
$pagetitle="Online Tuition";
include('includes/html.php');
include('includes/header.php');
$res_banner_image=$db_cms->select_query("select * from $table_banner_image where `web_title` ='Contact Us'"); 
$res_quotes=$db_cms->select_query("select * from $table_quotes ORDER BY RAND ()  
LIMIT 1 ");
$res_home_tuition=$db_cms->select_query("select * from $table_home_tuition LIMIT 8");
$address_table="".DB_PREFIX."_address";
$res_address=$db_cms->select_query("select * from $address_table");
 $res_home_tuition1=$db_cms->select_query("select * from $table_home_tuition");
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
                <h4 class="title text-white uppercase" >Online Tuition</h4>  
				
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
                    <h3 class="contact-title">Join as a Online Class</h3>
                    <div class="smart-forms bmargin">
					<form name="online_form" method="post" action="send_email.php" id="online_form">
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
                            <select  class="" style="color:#a79c9c;"name="txt_services" id="txt_services" class="text_box_style">
                            <span class="field-icon"><i class="fa fa-comments"></i></span>
								<option value="" style="font-weight:bold">Services *</option>
                <?php foreach($res_home_tuition1 as $res_home_tuition1){
							  $arr = get_symbol($res_home_tuition1['web_title']);
$title_services= str_replace(" ","-",$arr);?>
                 <option value="<? echo $res_home_tuition1['web_title']?>"><?=get_symbol($res_home_tuition1['web_title'])
								?></option>
                <? }  ?>
                </select>
				<span class="field-icon"><i class="fa fa-envelope"></i></span>
                </lable>
                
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
                        <input type="submit" name="online_Submit" value="Submit" id="online_Submit" class="btn btn-border green-4 btn-small btn-xround" onclick="return req_validate();" />
                    </div>
                    <div class="clearfix">
                    </div>
                </div>
                
                
                <div class="col-md-4 bmargin wow fadeInUp" style="visibility: visible;">
                    <img src="<?php echo $sitepath;?>webupload/thumb/contact/<?=$res_setting[0]['web_image']?>" alt="<?php echo $site_title ?>" class="img-responsive" />
                </div>
            </div></form>
           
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
      grecaptcha.render('RecaptchaField', {'sitekey' : '6LcNtgggAAAAALs_DCO1D1-t1IF7Q5JVLRLyywiW'});
 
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
	if (emailcontent.length > 0 || emailcontent =="")
	{
		if (!emailid.test(emailcontent))
		{
			document.getElementById("err_email").innerHTML = "Please Enter email address";		  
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
		
	txt_Msg = document.getElementById('txt_services').value; 
	if(txt_Msg=="") 
	{  
		document.getElementById("err_msg").innerHTML = "Please Select Services";	
		document.getElementById("txt_services").focus();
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
