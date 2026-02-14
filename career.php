<?php
include('lib/config.php');
$pagetitle="Career";
include('includes/html.php');
include('includes/header.php');
$web_id=$_REQUEST['web_id'];
$res_banner_image=$db_cms->select_query("select * from $table_banner_image where `web_title` ='Career'"); 
$res_current_open=$db_cms->select_query("select * from $table_career"); 
if($web_id!=''){
$res_post=$db_cms->select_query_with_row("select web_title from $table_career where `web_id` = $web_id ");
}
//echo "select * from $table_image_content where `web_title` ='Career'";
$res_study_content=$db_cms->select_query("select * from $table_image_content where `web_title` ='Career'");
$res_quotes=$db_cms->select_query("select * from $table_quotes ORDER BY RAND ()  
LIMIT 1 ");
$res_home_tuition=$db_cms->select_query("select * from $table_home_tuition LIMIT 8");
?>
<div class="firsthead">
 <section>
	
	 <div class="header-inner two ">
            <div class="inner text-center innerban"  >
                <h4 class="title text-white uppercase" >Career</h4>  
				
				<?php echo $res_quotes[0]['web_name']; ?>
			</div>
            <div class="overlay bg-opacity-5"></div>
           <img src="<?php echo $sitepath;?>webupload/small/banner/<?=$res_banner_image[0]['web_image']?>" alt="<?php echo $site_title ?>" class="img-responsive" />
        </div>
	<div class="resquote">
				<?php echo $res_quotes[0]['web_name']; ?></div>
      </section>
	  <div class="clear"></div>
	
    <section class="innerpage  wow zoomIn">
        <div class="wrapper">
            <div class="row">
			<?php if($_REQUEST['action']=="send")
						{
						?>
						<div class="send text-center" style="color:green;padding-bottom:18px;margin-left:5px;"><? echo "Thank you for applying job. We will be in touch with you very soon.";?></div>
						<?php } 
						if($_REQUEST['action']=="fail")
						{
						?>
						<div class="fail text-center" style="color:red;padding-bottom:18px;margin-left:5px;"><? echo "Your message is not send.Please try again!";?></div>
						<?php  } ?>
			<?php if($_REQUEST['web_id'] == ""){?>
                <div class="col-lg-7 col-md-7 col-sm-6 col-xs-12">
                    <div class="career" >
                        <?=get_symbol($res_study_content[0]['web_desc']);?>
                        <p class="mediatitle">Current Openings</p>
                        <ul class="mylist">
						<?php 
						$i=0;
						foreach($res_current_open as $res_current_open){?>
                            <li><?php echo $res_current_open['web_title']; ?></li><a href="career.php?web_id=<?php echo $res_current_open['web_id'];?>">Apply Now</a>
							<?php echo $res_current_open['web_desc']; ?>
                       <?$i++;
					   }?>                       
					   </ul>
						
                    </div>
                </div>
			<?php }else{?>
			 <div class="col-md-6 wow wow fadeInDown" style="visibility: visible;">
                    <h3 class="contact-title">Apply Job</h3>
                    <div class="smart-forms bmargin">
					<form name="contactform" method="post" action="send_email.php" id="contact_form" enctype="multipart/form-data" onsubmit="return Validate(this);" >
						
                        <div class="section">
                            <label class="field prepend-icon">
                                <input name="txt_Name" type="text" id="txt_Name" placeholder="Name *" class="inp_box" />
                                <span class="field-icon"><i class="fa fa-user"></i></span>
                            </label>
							<label class="error-message" id="err_name" style="color:red;"></label>
                        </div>
                        <div class="section">
						
                            <label class="field prepend-icon">
                                <input name="txt_post" type="text"  id="txt_post"  class="inp_box" value="<?php echo $res_post['web_title']; ?>" READONLY />
                                <span class="field-icon"><i class="fa fa-tasks" ></i></span>
                            </label>
							<label class="error-message" id="err_email" style="color:red;"></label>
                        </div>
                        <div class="section colm colm6">
                            <label class="field prepend-icon">
                                <input name="txt_Phone" type="number"  id="txt_Phone" placeholder="Phone *"  class="inp_box" />
                                <span class="field-icon"><i class="fa fa-phone-square"></i></span>
                            </label>
							<label class="error-message" id="err_mobile" style="color:red;"></label>
                        </div>

                        <div class="section">
                        <label class="field prepend-icon">
						<input type="file" name="uploaded_file" id="uploaded_file"  class="form-control" accept="application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document" style="padding-top:10px; "></input>
					
						<div  id="err_file"></div>
						<p style="color:#0071bd">Upload your CV format as ( .doc,.docx,.pdf)</p>
						
						   </label>
							<label class="error-message" id="err_msg" style="color:red;"></label>
						</div>
						<input type="hidden" value="<?echo $web_id;?>" id="result_id" name="result_id">
						<div class="section">
						<div class="captcha" style="padding:12px; padding-left:0px !important;">
							  <div id="RecaptchaField"></div>
							  <input type="hidden" title="Please verify that you are not a robot." class="my_cpa hiddencode required" name="captcha" id="captcha">
							</div>
							<label class="error-message" id="err_captcha" style="color:red;"></label>
							</div><input type="hidden" id="website" name="website"/>
                    <div class="form-footer">
                        <input type="submit" name="apply_submit" value="Apply Job" id="apply_submit" class="btn btn-border green-4 btn-small btn-xround" onclick="return req_validate();" />
                    </div>
                   
                    </div>
                </div>
			<?php }?>
                <div class="col-lg-5 col-md-6 col-sm-6 col-xs-12">
                    <img src="<?php echo $sitepath;?>webupload/thumb/about/<?=get_symbol($res_study_content[0]['web_image'])?>" alt="<?php echo $site_title ?>" class="img-responsive" />
                </div>
            </div>
        </div>
    </section> <div class="clear"></div>
	<?php include('includes/inner.php');?>
	</div>
<script src="https://www.google.com/recaptcha/api.js?onload=CaptchaCallback&render=explicit" async defer></script>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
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
	
	
	txt_Phone = document.getElementById('txt_Phone').value;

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
	
	
	uploaded_file = document.getElementById('uploaded_file').value; 
	if(uploaded_file=="") 
	{  
		document.getElementById("err_msg").innerHTML = "Please Choose your cv";	
		document.getElementById("uploaded_file").focus();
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
   
   <script>
    var _validFileExtensions = [".pdf", ".docx", ".doc"];    
	function Validate(oForm) {
    var arrInputs = oForm.getElementsByTagName("input");
    for (var i = 0; i < arrInputs.length; i++) {
        var oInput = arrInputs[i];
        if (oInput.type == "file") {
            var sFileName = oInput.value;
            if (sFileName.length > 0) {
                var blnValid = false;
                for (var j = 0; j < _validFileExtensions.length; j++) {
                    var sCurExtension = _validFileExtensions[j];
                    if (sFileName.substr(sFileName.length - sCurExtension.length, sCurExtension.length).toLowerCase() == sCurExtension.toLowerCase()) {
                        blnValid = true;
                        break;
                    }
                }
                
                if (!blnValid) {
                   document.getElementById("err_file").innerHTML = "<font color='red'>Upload your CV format as ( .doc,.docx,.pdf)</font>";
                    return false;
                }
            }
        }
    }
	return true;
}
  
   </script>
<?php include('includes/footer.php'); ?>