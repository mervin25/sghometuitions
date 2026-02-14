<?
$res_marks=$db_cms->select_query_with_rows("select * from $table_marks");
$res_time=$db_cms->select_query_with_rows("select * from $table_time");
$res_classes=$db_cms->select_query_with_rows("select * from $table_classes where type='school' ");
$res_syallbus=$db_cms->select_query_with_rows("select * from $table_syllabus");
?>
<?php if($_REQUEST['action']=="send")
						{
						?>
						<style>

/* The Modal (background) */
.modal {
  padding-top: 250px; /* Location of the box */
  background-color: rgb(0,0,0); /* Fallback color */
  background-color: rgba(0,0,0,0.4); /* Black w/ opacity */
}


/* The Close Button */
.close {
  color: #333;
  float: right;
  font-size: 28px;
  font-weight: bold;
}

.close:hover,
.close:focus {
  color: #000;
  text-decoration: none;
  cursor: pointer;
}
</style>
	<div id="myModal" class="modal">

  <!-- Modal content -->
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal"><font color="#333">&times;</font></button>
          <h4 class="modal-title"></h4>
        </div>
        <div class="modal-body" style="height:100px;display: flex;align-items: center;justify-content: center;">
          <p><font color="green" size="+1"> Thank you for submitting!! Our counselor will contact you soon.</font></p>
        </div>
       
      </div>
      
    </div>
  </div>
<script>
$(document).ready(function() {	 
	    $("#myModal").css('display', 'block');		
	 });
var modal = document.getElementById("myModal");
var btn = document.getElementById("myBtn");
var span = document.getElementsByClassName("close")[0];
span.onclick = function() {
  modal.style.display = "none";
}
window.onclick = function(event) {
  if (event.target == modal) {
    modal.style.display = "none";
  }
}
</script>
<script> var delay = 8000; 
								var url = 'index.php'
								setTimeout(function(){ window.location = url; }, delay);</script>
<?}
if($_REQUEST['action']=="fail")
{?>
						<style>

/* The Modal (background) */
.modal {
  padding-top: 250px; /* Location of the box */
  background-color: rgb(0,0,0); /* Fallback color */
  background-color: rgba(0,0,0,0.4); /* Black w/ opacity */
}


/* The Close Button */
.close {
  color: #333;
  float: right;
  font-size: 28px;
  font-weight: bold;
}

.close:hover,
.close:focus {
  color: #000;
  text-decoration: none;
  cursor: pointer;
}
</style>
	<div id="myModal" class="modal">

  <!-- Modal content -->
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal"><font color="#333">&times;</font></button>
          <h4 class="modal-title"><font color="black" size="+1">Success</font></h4>
        </div>
        <div class="modal-body" style="height:80px;display: flex;align-items: center;justify-content: center;">
          <p><font color="red" size="+1"> Your form is not submitting. Please try again!</font></p>
        </div>
       
      </div>
      
    </div>
  </div>
<script>

$(document).ready(function() {	 
	    $("#myModal").css('display', 'block');		
	 });
var modal = document.getElementById("myModal");
var btn = document.getElementById("myBtn");
var span = document.getElementsByClassName("close")[0];
span.onclick = function() {
  modal.style.display = "none";
}
window.onclick = function(event) {
  if (event.target == modal) {
    modal.style.display = "none";
  }
}
</script>
<script> var delay = 8000; 
								var url = 'index.php'
								setTimeout(function(){ window.location = url; }, delay);</script>
<?
}
?>
<div class="banners-details" id="banner_main">
             <ul>
                        <?php 
						$i=1;
						$res_home_tuition=$db_cms->select_query("select * from $table_home_tuition LIMIT 8");
						foreach($res_home_tuition as $res_home_tuition){?>
						<li>
							<a href="#banner_form<?echo $i;?>"><img src="<?php echo $sitepath;?>webupload/thumb/home_tution/<?=$res_home_tuition['web_image']?>" alt="<?php echo $site_title ?>" />
							<div class="tuition-details">
							<??>
								<?=get_symbol($res_home_tuition['web_title']);?>
								<?=get_symbol($res_home_tuition['web_desc']);?></a>
							</div>
							<div class="clear"></div>
						</li>
					<? $i++;}  ?>
                    </ul>
                </div>
				
				<!---------------Career Guidance Form Start------------------------->
				<div class="banners-details form8" id="banner_form8" style="display:none;">
                   <div class="smart-forms bmargin">
					<form name="career_form" method="post" action="form_mail.php" id="career_form" enctype="multipart/form-data" onsubmit="return Validate(this);" >
						<div class="section col-xs-12">
                        <label class="field prepend-icon" style="color: #ff8604;font-weight:600;font-size:16px;text-align:center;">
						<h3 class="heading">Career support</h3>  
						<font color="white">Kindly Choose the Relevant Options
						</font>
						</label>
						</div>
						
						
				<?
				$sql_locate="select * from $table_locate where web_parent = '0' AND status = '0' ";
				$res_locate=$db_cms->select_query_with_rows($sql_locate);
				?>	
				
						<div class="section col-xs-6">
							<label class="field prepend-icon">
								<select  class=""id="city8" name="city8" style="color:#a79c9c;"> 
									<option value="">  Select Your City  </option>
									<?php foreach($res_locate as $res_locate){
									$res_locate2=$db_cms->select_query("select * from $table_locate where web_parent=".$res_locate['web_id']." AND status = '0' ");?>
									<optgroup label="<? echo $res_locate['web_name'];?> ">
									<? foreach($res_locate2 as $res_locate2){?>
									<option value=<? echo $res_locate2['web_id']?>> <? echo get_symbol($res_locate2['web_name']);?></option>
									<? }  ?>
									</optgroup>
								<? }  ?>
								</select>
							</label>
						</div>	
								
						<div class="section col-xs-6">
                            <label class="field prepend-icon">
                                <input  type="text" class="inp_box" name="name8" id="name8"  placeholder="Name" />
                            </label>
						</div>

						<div class="clear"></div>
						<div class="section col-xs-6">
                            <label class="field prepend-icon">
                                 <input  type="text" class="inp_box" name="email8" id="email8"   placeholder="Email"/>
                            </label>
						</div>
						
						<div class="section col-xs-6">
                            <label class="field prepend-icon">
							<input  type="text" name="phone8" id="phone8" maxlength="80" size="30"  placeholder="Phone Number"/>
                            </label>
						</div>
						<div class="clear"></div>
						
                        
						<div class="section col-xs-6">
                            <label class="field prepend-icon">
							<input  type="text" name="phone8b" id="phone8b" maxlength="10" size="30"  placeholder="Alternate Phone Number"/>
                            </label>
						</div>
						
						
						<div class="section col-xs-6">
						  <label class="field prepend-icon">
                                 <select name="gender8" id="gender8" class="selectpicker" style="color:#a79c9c;">
								 <option value="">Select Gender</option>
									<option value="Male">Male</option>
										<option value="Female">Female</option>
								 </select>
                            </label>
						</div>
						<div class="clear"></div>
						  
						 
						<div class="section col-xs-12">
                            <label class="field prepend-icon">
							<textarea name="address8" id="address8" placeholder="Address" style="height:65px;"></textarea>
                            </label>
						</div>
						<div class="clear"></div>
						
						<div class="section col-xs-6">
						  <label class="field prepend-icon">
                                 <input  type="number" name="pincode8" id="pincode8"   placeholder="Pincode"/>
                            </label>
						</div>
						
						
                        <div class="section col-xs-6">
						
                            <label class="field prepend-icon">
                                 <select name="age8" id="age8" class="selectpicker" style="color:#a79c9c;">
								 <option value="">Age</option>
									<option value="3 - 5">3 - 5</option>
									<option value="5 - 10">5 - 10</option>
									<option value="10 - 15">10 - 15</option>
									<option value="55 - 20">15 - 20</option>
									<option value="20 - 25">20 - 25</option>
									<option value="25 - 30">25 - 30</option>
									<option value="30 - 35">30 - 35</option>
								 </select>
                            </label>
						</div>
						<div class="clear"></div>
						<div class="section col-xs-6">
                            <label class="field prepend-icon">
                                 <select name="service8" id="service8" class="selectpicker" style="color:#a79c9c;">
								 <option value="">Service Reqiured For</option>
									<option value="School Admission">School Admission</option>
									<option value="College Admission">College Admission</option>
									<option value="Overseas Studies">Overseas Studies</option>
									<option value="Counseling for career">Counseling for career</option>
									<option value="Internships">Internships</option>
									<option value="Placements">Placements</option>
								 </select>
                            </label>
						</div>

						<div class="clear"></div>
						<div class="captcha" style="padding-left: 15px;padding-bottom: 22px;">
						<div class="g-recaptcha-career" data-sitekey="6Lc4M9QUAAAAAAmXNzMtCFjxQXoi_ia_6jv6fSle" id="career_captcha"></div>
						<input type="hidden" class="hiddenRecaptcha" name="career_Recaptcha" id="career_Recaptcha"> 
						
						<div class="recaptcha-error8">Please Confirm you are not a Robot</div>  
						 </div>  <div class="clear"></div>
						<div class="form-footer" style="padding-left: 15px;">
						<input type="reset" value="Cancel" class="btn btn-border green-4 btn-small btn-xround" id="cancel8">
						<input type="submit"value="Submit" class="btn btn-border green-4 btn-small btn-xround" id="career_form_submit" 
						name="career_form_submit" >
						</div>
                   </form>
                    </div>
                </div>
				<!---------------Music coaching Form End------------------------->
				
				
				<!---------------Music coaching Form Start------------------------->
				<div class="banners-details form7" id="banner_form7" style="display:none;">
                   <div class="smart-forms bmargin">
					<form name="music_form" method="post" action="form_mail.php" id="music_form" enctype="multipart/form-data"  >
						<div class="section col-xs-12">
                        <label class="field prepend-icon" style="color: #ff8604;font-weight:600;font-size:16px;text-align:center;">
						<h3 class="heading">Coaching for Music</h3>  
						<font color="white">Kindly Choose the Relevant Options</font>
						</label>
						</div>
						<?
				$sql_locate="select * from $table_locate where web_parent = '0' AND status = '0' ";
				$res_locate=$db_cms->select_query_with_rows($sql_locate);
				?>
                       <div class="section col-xs-6">
                            <label class="field prepend-icon">
                                <select  class=""id="city7" name="city7" style="color:#a79c9c;"> 
								<option value="">  Select Your City  </option>
								<?php foreach($res_locate as $res_locate){
									$res_locate2=$db_cms->select_query("select * from $table_locate where web_parent=".$res_locate['web_id']." AND status = '0'  ");?>
                                   <optgroup label="<? echo $res_locate['web_name'];?>" >
								    <? foreach($res_locate2 as $res_locate2){?>
										<option value=<? echo $res_locate2['web_id']?>> <? echo get_symbol($res_locate2['web_name']);?></option>
								<? }  ?>
									   </optgroup>
										  <? }  ?>
                                </select>
                            </label>
						</div>
						<div class="section col-xs-6">
                            <label class="field prepend-icon">
                                <select  class=""id="learner7" name="learner7" style="color:#a79c9c;">
								 <option value="">How Many Learners</option>
									<option value="One">One</option>
									<option value="Two">Two</option>
									<option value="Three">Three</option>
								 </select>
                            </label>
						</div>
						<div class="clear"></div>
						<div class="section col-xs-12">
                            <label class="field prepend-icon" style="color:white;font-weight:400;font-size:16px;">
						Contact Information:  
						</label>
						</div>
                        <div class="section col-xs-6">
                            <label class="field prepend-icon">
                                <input  type="text" class="inp_box" name="name7" id="name7"  placeholder="Name" />
                            </label>
						</div>
						
						
                        <div class="section col-xs-6">
                            <label class="field prepend-icon">
                                 <input  type="text" class="inp_box" name="email7" id="email7"   placeholder="Email"/>
                            </label>
						</div>
						<div class="clear"></div>
						
                        <div class="section col-xs-6">
                            <label class="field prepend-icon">
							<input  type="text" name="phone7" id="phone7" maxlength="80" size="30"  placeholder="Phone Number"/>
                            </label>
						</div>
						<div class="section col-xs-6">
                            <label class="field prepend-icon">
							<input  type="text" name="phone7b" id="phone7b" maxlength="80" size="30"  placeholder="Alternate Phone Number"/>
                            </label>
						</div>
						
						
						
						<div class="section col-xs-6">
						
                            <label class="field prepend-icon">
                                 <select name="gender7" id="gender7" class="selectpicker" style="color:#a79c9c;">
								 <option value="">Select Gender</option>
									<option value="Male">Male</option>
										<option value="Female">Female</option>
								 </select>
                            </label>
						</div>
                        <div class="section col-xs-6">
                            <label class="field prepend-icon">
                                 <select name="qualification7" id="qualification7" class="selectpicker" style="color:#a79c9c;">
								 <option value="">Select Qualification</option>
									<option value="School Student">School Student</option>
									<option value="Bachelor">Bachelor</option>
									<option value="Post graduate">Post graduate</option>
									<option value="Others">Others</option>
								 </select>
                            </label>
						</div>
						
						<div class="section col-xs-12">
                            <label class="field prepend-icon">
							<textarea name="address7" id="address7" placeholder="Address" style="height:65px;"></textarea>
                            </label>
						</div>
						<div class="clear"></div>
						
						<div class="section col-xs-6">
						  <label class="field prepend-icon">
                                 <input  type="number" name="pincode7" id="pincode7"   placeholder="Pincode"/>
                            </label>
						</div>
						
						
						<div class="section col-xs-6">
                            <label class="field prepend-icon">
                                 <select name="music7" id="music7" class="selectpicker" style="color:#a79c9c;">
								 <option value="">Coaching For</option>
									<option value="Guitar">Guitar</option>
									<option value="Piano">Piano</option>
									<option value="Keyboard">Keyboard</option>
									<option value="Drums">Drums</option>
									<option value="Violin">Violin</option>
									<option value="Vocals">Vocals</option>
									<option value="Music Theory">Music Theory</option>
								 </select>
                            </label>
						</div>
						<div class="section col-xs-6">
                            <label class="field prepend-icon">
                                 <select name="focus7" id="focus7" class="selectpicker" style="color:#a79c9c;">
								 <option value="">What we must be focused?</option>
									<option value="Hobby">Hobby</option>
									<option value="School Curriculum">School Curriculum</option>
									<option value=" For Trinity grade exam"> For Trinity grade exam</option>
									<option value="For ABRSM grade exam">For ABRSM grade exam</option>
								 </select>
                            </label>
						</div>
						<div class="clear"></div>
						<div class="captcha" style="padding-left: 15px;padding-bottom: 22px;">
						<div class="g-recaptcha-music" data-sitekey="6Lc4M9QUAAAAAAmXNzMtCFjxQXoi_ia_6jv6fSle" id="music_captcha"></div>
						<input type="hidden" class="hiddenRecaptcha" name="music_Recaptcha" id="music_Recaptcha"> 
						
						<div class="recaptcha-error7">Please Confirm you are not a Robot</div>  
						 </div>  <div class="clear"></div>
						<div class="form-footer" style="padding-left: 15px;">
						<input type="reset" value="Cancel" class="btn btn-border green-4 btn-small btn-xround" id="cancel7">
						<input type="submit"value="Submit" class="btn btn-border green-4 btn-small btn-xround" id="music_form_submit" 
						name="music_form_submit">
						</div>
                   </form>
                    </div>
                </div>
				<!---------------Music coaching Form End------------------------->
				<!---------------Child Enrichment Form Start------------------------->
				<div class="banners-details form6" id="banner_form6" style="display:none;">
                   <div class="smart-forms bmargin">
					<form name="child_form" method="post" action="form_mail.php" id="child_form" enctype="multipart/form-data"  >
						<div class="section col-xs-12">
                        <label class="field prepend-icon" style="color: #ff8604;font-weight:600;font-size:16px;text-align:center;">
						<h3 class="heading">Coaching for Kids Developments </h3>  
						<font color="white">Kindly Choose the Relevant Options </font>
						</label>
						</div>
							<?
				$sql_locate="select * from $table_locate where web_parent = '0' AND status = '0' ";
				$res_locate=$db_cms->select_query_with_rows($sql_locate);
				?>	
                       <div class="section col-xs-6">
                            <label class="field prepend-icon">
                                <select  class=""id="city6" name="city6" style="color:#a79c9c;"> 
								<option value="">  Select Your City  </option>
								<?php foreach($res_locate as $res_locate){
									$res_locate2=$db_cms->select_query("select * from $table_locate where web_parent=".$res_locate['web_id']." AND status = '0'  ");?>
                                   <optgroup label="<? echo $res_locate['web_name'];?>" >
								    <? foreach($res_locate2 as $res_locate2){?>
										<option value=<? echo $res_locate2['web_id']?>> <? echo get_symbol($res_locate2['web_name']);?></option>
								<? }  ?>
									   </optgroup>
										  <? }  ?>
                                </select>
                            </label>
						</div>
						
						 <div class="section col-xs-6">
                            <label class="field prepend-icon">
                                <select  class=""id="learner6" name="learner6" style="color:#a79c9c;">
								 <option value="">How Many Learners</option>
									<option value="One">One</option>
									<option value="Two">Two</option>
									<option value="Three">Three</option>
								 </select>
                            </label>
						</div>
						<div class="clear"></div>
						<div class="section col-xs-12">
                            <label class="field prepend-icon" style="color:white;font-weight:400;font-size:16px;">
						Contact Information:  
						</label>
						</div>
                        <div class="section col-xs-6">
                            <label class="field prepend-icon">
                                <input  type="text" class="inp_box" name="name6" id="name6"  placeholder="Name" />
                            </label>
						</div>
						
						
                        <div class="section col-xs-6">
                            <label class="field prepend-icon">
                                 <input  type="text" class="inp_box" name="email6" id="email6"   placeholder="Email"/>
                            </label>
						</div>
						<div class="clear"></div>
						
                        <div class="section col-xs-6">
                            <label class="field prepend-icon">
							<input  type="text" name="phone6" id="phone6" maxlength="80" size="30"  placeholder="Phone Number"/>
                            </label>
						</div>
						<div class="section col-xs-6">
                            <label class="field prepend-icon">
							<input  type="text" name="phone6b" id="phone6b" maxlength="80" size="30"  placeholder="Alternate Phone Number"/>
                            </label>
						</div>
						<div class="section col-xs-12">
                            <label class="field prepend-icon">
							<textarea name="address6" id="address6" placeholder="Address" style="height:65px;"></textarea>
                            </label>
						</div>
						<div class="clear"></div>
						
						<div class="section col-xs-6">
						  <label class="field prepend-icon">
                                 <input  type="number" name="pincode6" id="pincode6"   placeholder="Pincode"/>
                            </label>
						</div>
						
					
						<div class="section col-xs-6">
						
                            <label class="field prepend-icon">
                                 <select name="gender6" id="gender6" class="selectpicker" style="color:#a79c9c;">
								 <option value="">Select Gender</option>
									<option value="Male">Male</option>
										<option value="Female">Female</option>
								 </select>
                            </label>
						</div>
						
                        <div class="section col-xs-6">
						
                            <label class="field prepend-icon">
                                 <select name="age6" id="age6" class="selectpicker" style="color:#a79c9c;">
								 <option value="">Select Age</option>
									<option value="Age 3 - 4">Age 3 - 4</option>
									<option value="Age 4 - 5">Age 4 - 5</option>
									<option value="Age 5 - 6">Age 5 - 6</option>
									<option value="Age 6 - 7">Age 6 - 7 </option>
									<option value="Age 7 - 8">Age 7 - 8  </option>
									<option value="Age 8 - 9">Age 8 - 9 </option>
									<option value="Age 9 - 10">Age 9 - 10  </option>
									<option value="Age 10 - 11">Age 10 - 11</option>
									<option value="Age 11 - 12">Age 11 - 12</option>
								 </select>
                            </label>
						</div>
						
						<div class="section col-xs-6">
						
                            <label class="field prepend-icon">
                                 <select name="course6" id="course6" class="selectpicker" style="color:#a79c9c;">
								 <option value="">Select Courses</option>
									<option value="Jolly Phonics">Jolly Phonics </option>
									<option value="Jolly Grammar">Jolly Grammar </option>
									<option value="Art and Craft">Art and Craft </option>
									<option value="Hand Writing Improvement">Hand Writing Improvement </option>
									<option value="cursive writing">cursive writing</option>
								 </select>
                            </label>
						</div>
						<div class="clear"></div>
						<div class="captcha" style="padding-left: 15px;padding-bottom: 22px;">
							<div class="g-recaptcha-quote" data-sitekey="6Lc4M9QUAAAAAAmXNzMtCFjxQXoi_ia_6jv6fSle" id="child_captcha"></div>
							<input type="hidden" class="hiddenRecaptcha" name="child_Recaptcha" id="child_Recaptcha"> 
							<div class="recaptcha-error6">Please Confirm you are not a Robot</div>  
						 </div>                          <div class="form-footer" style="padding-left: 15px;">
						<input type="reset" value="Cancel" class="btn btn-border green-4 btn-small btn-xround" id="cancel6" >
						<input type="submit"value="Submit" class="btn btn-border green-4 btn-small btn-xround" id="child_form_submit" 
						name="child_form_submit">
						</div>
                    </div>
                   </form>
                    </div>
				<!---------------Child Programme form End------------------------->	
				<!---------------Language Coaching form start-------------------->				
				<div class="banners-details form5" id="banner_form5" style="display:none;">
                   <div class="smart-forms bmargin">
					<form name="language_form" method="post" action="form_mail.php" id="language_form" enctype="multipart/form-data"  >
						<div class="section col-xs-12">
                        <label class="field prepend-icon" style="color: #ff8604;font-weight:600;font-size:16px;text-align:center;">
						<h3 class="heading">Coaching for Languages</h3>  
						<font color="white">Kindly Choose the Relevant Options</font>
						</label>
						</div>
								<?
				$sql_locate="select * from $table_locate where web_parent = '0' AND status = '0' ";
				$res_locate=$db_cms->select_query_with_rows($sql_locate);
				?>		
                      <div class="section col-xs-6">
                            <label class="field prepend-icon">
                                <select  class=""id="city5" name="city5" style="color:#a79c9c;"> 
								<option value="">  Select Your City  </option>
								<?php foreach($res_locate as $res_locate){
									$res_locate2=$db_cms->select_query("select * from $table_locate where web_parent=".$res_locate['web_id']." AND status = '0' ");?>
                                   <optgroup label="<? echo $res_locate['web_name'];?>" >
								    <? foreach($res_locate2 as $res_locate2){?>
										<option value=<? echo $res_locate2['web_id']?>> <? echo get_symbol($res_locate2['web_name']);?></option>
								<? }  ?>
									   </optgroup>
										  <? }  ?>

                                </select>
                            </label>
						</div>
						
						 <div class="section col-xs-6">
                            <label class="field prepend-icon">
                                <select  class=""id="learner5" name="learner5" style="color:#a79c9c;">
								 <option value="">How Many Learners</option>
									<option value="One">One</option>
									<option value="Two">Two</option>
									<option value="Three">Three</option>
								 </select>
                            </label>
						</div>
						<div class="clear"></div>
						<div class="section col-xs-12">
                            <label class="field prepend-icon" style="color:white;font-weight:400;font-size:16px;">
						Contact Information:  
						</label>
						</div>
                        <div class="section col-xs-6">
                            <label class="field prepend-icon">
                                <input  type="text" class="inp_box" name="name5" id="name5"  placeholder="Name" />
                            </label>
						</div>
						
						
                        <div class="section col-xs-6">
                            <label class="field prepend-icon">
                                 <input  type="text" class="inp_box" name="email5" id="email5"   placeholder="Email"/>
                            </label>
						</div>
						<div class="clear"></div>
						
                        <div class="section col-xs-6">
                            <label class="field prepend-icon">
							<input  type="text" name="phone5" id="phone5" maxlength="80" size="30"  placeholder="Phone Number"/>
                            </label>
						</div>
						<div class="section col-xs-6">
                            <label class="field prepend-icon">
							<input  type="text" name="phone5b" id="phone5b" maxlength="80" size="30"  placeholder="Alternate Phone Number"/>
                            </label>
						</div>
						<div class="section col-xs-12">
                            <label class="field prepend-icon">
							<textarea name="address5" id="address5" placeholder="Address" style="height:65px;"></textarea>
                            </label>
						</div>
						<div class="clear"></div>
						
						<div class="section col-xs-6">
						  <label class="field prepend-icon">
                                 <input  type="number" name="pincode5" id="pincode5"   placeholder="Pincode"/>
                            </label>
						</div>
						
						<div class="section col-xs-6">
						
                            <label class="field prepend-icon">
                                 <select name="gender5" id="gender5" class="selectpicker" style="color:#a79c9c;">
								 <option value="">Select Gender</option>
									<option value="Male">Male</option>
										<option value="Female">Female</option>
								 </select>
                            </label>
						</div>
						<div class="section col-xs-6">
						
                            <label class="field prepend-icon">
                                 <select name="age5" id="age5" class="selectpicker" style="color:#a79c9c;">
								 <option value="">Age</option>
									<option value="5 - 10">5 - 10</option>
									<option value="10 - 15">10 - 15</option>
									<option value="55 - 20">15 - 20</option>
									<option value="20 - 25">20 - 25</option>
									<option value="25 - 30">25 - 30</option>
									<option value="30 - 35">30 - 35</option>
									<option value="35 - 40">35 - 40</option>
									<option value="40 - 45">40 - 45</option>
								 </select>
                            </label>
						</div>
						<div class="section col-xs-6">
						
                            <label class="field prepend-icon">
                                 <select name="course5" id="course5" class="selectpicker" style="color:#a79c9c;">
								 <option value="">Select Courses</option>
									<option value="Spoken English">Spoken English </option>
									<option value="Business English">Business English  </option>
									<option value="Spoken Hindi">Spoken Hindi </option>
									<option value="Hindi for Shaba exams">Hindi for Shaba exams  </option>
									<option value="French">French</option>
									<option value="German" >German </option>
								 </select>
                            </label>
						</div>
						<div class="clear"></div>
						<div class="captcha" style="padding-left: 15px;padding-bottom: 22px;">
							<div class="g-recaptcha-language" data-sitekey="6Lc4M9QUAAAAAAmXNzMtCFjxQXoi_ia_6jv6fSle" id="language_captcha"></div>
							<input type="hidden" class="hiddenRecaptcha" name="language_Recaptcha" id="language_Recaptcha"> 
							<div class="recaptcha-error5" >Please Confirm you are not a Robot</div>  
						</div> 
                         <div class="form-footer" style="padding-left: 15px;">
						<input type="reset" value="Cancel" class="btn btn-border green-4 btn-small btn-xround" id="cancel5" >
						<input type="submit"value="Submit" class="btn btn-border green-4 btn-small btn-xround" id="lang_form_submit" 
						name="lang_form_submit">
						</div>
                    </div>
                   </form>
                    </div>
				<!---------------Language Coaching Form End-------------------->
              <!---------------International Exams  form start-------------------->				
				<div class="banners-details form4" id="banner_form4" style="display:none;">
                   <div class="smart-forms bmargin">
					<form name="international_form" method="post" action="form_mail.php" id="international_form" enctype="multipart/form-data"  >
						<div class="section col-xs-12">
                        <label class="field prepend-icon" style="color: #ff8604;font-weight:600;font-size:16px;text-align:center;">
						<h3 class="heading">Coaching for International Exams</h3>  
						<font color="white">Kindly Choose the Relevant Options</font>
						</label>
						</div>
								<?
				$sql_locate="select * from $table_locate where web_parent = '0' AND status = '0' ";
				$res_locate=$db_cms->select_query_with_rows($sql_locate);
				?>	
						<div class="section col-xs-6">
                            <label class="field prepend-icon">
                                <select  class=""id="city4" name="city4" style="color:#a79c9c;"> 
								<option value="">  Select Your city   </option>
								<?php foreach($res_locate as $res_locate){
									$res_locate2=$db_cms->select_query("select * from $table_locate where web_parent=".$res_locate['web_id']." AND status = '0'  ");?>
                                   <optgroup label="<? echo $res_locate['web_name'];?>" >
								    <? foreach($res_locate2 as $res_locate2){?>
										<option value=<? echo $res_locate2['web_id']?>> <? echo get_symbol($res_locate2['web_name']);?></option>
								<? }  ?> 
									   </optgroup>
										  <? }  ?>
										  <optgroup><option value="Others">Others</option></optgroup>
										  

                                </select>
                            </label>
						</div>
						
						 <div class="section col-xs-6">
                            <label class="field prepend-icon">
                                <select  class=""id="learner4" name="learner4" style="color:#a79c9c;">
								 <option value="">How Many Learners</option>
									<option value="One">One</option>
									<option value="Two">Two</option>
									<option value="Three">Three</option>
								 </select>
                            </label>
						</div>
						<div class="clear"></div>
						<div class="section col-xs-12">
                            <label class="field prepend-icon" style="color:white;font-weight:400;font-size:16px;">
						Contact Information:  
						</label>
						</div>
                        <div class="section col-xs-6">
                            <label class="field prepend-icon">
                                <input  type="text" class="inp_box" name="name4" id="name4"  placeholder="Name" />
                            </label>
						</div>
						
						
                        <div class="section col-xs-6">
                            <label class="field prepend-icon">
                                 <input  type="text" class="inp_box" name="email4" id="email4"   placeholder="Email"/>
                            </label>
						</div>
						<div class="clear"></div>
						
                        <div class="section col-xs-6">
                            <label class="field prepend-icon">
							<input  type="text" name="phone4" id="phone4" maxlength="80" size="30"  placeholder="Phone Number"/>
                            </label>
						</div>
						<div class="section col-xs-6">
                            <label class="field prepend-icon">
							<input  type="text" name="phone4b" id="phone4b" maxlength="80" size="30"  placeholder="Alternate Phone Number"/>
                            </label>
						</div>
						
						<div class="section col-xs-12">
                            <label class="field prepend-icon">
							<textarea name="address4" id="address4" placeholder="Address" style="height:65px;"></textarea>
                            </label>
						</div>
						<div class="clear"></div>
						
						<div class="section col-xs-6">
						  <label class="field prepend-icon">
                                 <input  type="number" name="pincode4" id="pincode4"   placeholder="Pincode"/>
                            </label>
						</div>
						
						<div class="section col-xs-6">
						
                            <label class="field prepend-icon">
                                 <select name="gender4" id="gender4" class="selectpicker" style="color:#a79c9c;">
								 <option value="">Select Gender</option>
									<option value="Male">Male</option>
										<option value="Female">Female</option>
								 </select>
                            </label>
						</div>
						<div class="section col-xs-6">
                            <label class="field prepend-icon">
                                 <select name="qualification4" id="qualification4" class="selectpicker" style="color:#a79c9c;">
								 <option value="">Select Qualification</option>
									<option value="Bachelor">Bachelor</option>
									<option value="Post graduate">Post graduate</option>
									<option value="School Student">School Student</option>
									<option value="Others">Others</option>
								 </select>
                            </label>
						</div>
						<div class="section col-xs-6">
						
                            <label class="field prepend-icon">
                                 <select name="course4" id="course4" class="selectpicker" style="color:#a79c9c;">
								 <option value="">Select Exam</option>
									<option value="IELTS (Academic)">IELTS (Academic)  </option>
									<option value="IELTS (General)">IELTS (General)   </option>
									<option value="TOEFL">TOEFL </option>
									<option value="GRE">GRE  </option>
									<option value="SAT">SAT </option>
								 </select>
                            </label>
						</div>
						<div class="clear"></div>
						<div class="captcha" style="padding-left: 15px;padding-bottom: 22px;">
							<div class="g-recaptcha-quote" data-sitekey="6Lc4M9QUAAAAAAmXNzMtCFjxQXoi_ia_6jv6fSle" id="international_captcha"></div>
							<input type="hidden" class="hiddenRecaptcha" name="international_Recaptcha" id="international_Recaptcha"> 
						<div class="recaptcha-error4" >Please Confirm you are not a Robot</div>  
						 </div>
                         <div class="form-footer" style="padding-left: 15px;">
						<input type="reset" value="Cancel" class="btn btn-border green-4 btn-small btn-xround" id="cancel4" >
						<input type="submit"value="Submit" class="btn btn-border green-4 btn-small btn-xround" id="international_form_submit" 
						name="international_form_submit">
						</div>
                    </div>
                   </form>
                    </div>
				<!---------------International Exams Coaching Form End-------------------->		
                <!---------------Entrance Exam coaching  form start-------------------->				
				<div class="banners-details form3" id="banner_form3" style="display:none;">
                   <div class="smart-forms bmargin">
					<form name="entrance_form" method="post" action="form_mail.php" id="entrance_form" enctype="multipart/form-data"  >
						<div class="section col-xs-12">
                        <label class="field prepend-icon" style="color: #ff8604;font-weight:600;font-size:16px;text-align:center;">
						<h3 class="heading"></h3>  
						<font color="white">Kindly Choose the Relevant Options</font>
						</label>
						</div>
						<?
				$sql_locate="select * from $table_locate where web_parent = '0' AND status = '0' ";
				$res_locate=$db_cms->select_query_with_rows($sql_locate);
				?>
                      <div class="section col-xs-6">
                            <label class="field prepend-icon">
                                <select  class=""id="city3" name="city3" style="color:#a79c9c;"> 
								<option value="">  Select Your City  </option>
								<?php foreach($res_locate as $res_locate){
									$res_locate2=$db_cms->select_query("select * from $table_locate where web_parent=".$res_locate['web_id']." AND status = '0' ");?>
                                   <optgroup label="<? echo $res_locate['web_name'];?>" >
								    <? foreach($res_locate2 as $res_locate2){?>
										<option value=<? echo $res_locate2['web_id']?>> <? echo get_symbol($res_locate2['web_name']);?></option>
								<? }  ?>
									   </optgroup>
										  <? }  ?>

                                </select>
                            </label>
						</div>
						
						 <div class="section col-xs-6">
                            <label class="field prepend-icon">
                                <select  class=""id="learner3" name="learner3" style="color:#a79c9c;">
								 <option value="">How Many Learners</option>
									<option value="One">One</option>
									<option value="Two">Two</option>
									<option value="Three">Three</option>
								 </select>
                            </label>
						</div>
						<div class="clear"></div>
						<div class="section col-xs-12">
                            <label class="field prepend-icon" style="color:white;font-weight:400;font-size:16px;">
						Contact Information:  
						</label>
						</div>
                        <div class="section col-xs-6">
                            <label class="field prepend-icon">
                                <input  type="text" class="inp_box" name="name3" id="name3"  placeholder="Name" />
                            </label>
						</div>
						
						
                        <div class="section col-xs-6">
                            <label class="field prepend-icon">
                                 <input  type="text" class="inp_box" name="email3" id="email3"   placeholder="Email"/>
                            </label>
						</div>
						<div class="clear"></div>
						
                        <div class="section col-xs-6">
                            <label class="field prepend-icon">
							<input  type="text" name="phone3" id="phone3" maxlength="80" size="30"  placeholder="Phone Number"/>
                            </label>
						</div>
						<div class="section col-xs-6">
                            <label class="field prepend-icon">
							<input  type="text" name="phone3b" id="phone3b" maxlength="80" size="30"  placeholder="Alternate Phone Number"/>
                            </label>
						</div>
						
						<div class="section col-xs-12">
                            <label class="field prepend-icon">
							<textarea name="address3" id="address3" placeholder="Address" style="height:65px;"></textarea>
                            </label>
						</div>
						<div class="clear"></div>
						
						<div class="section col-xs-6">
						  <label class="field prepend-icon">
                                 <input  type="number" name="pincode3" id="pincode3"   placeholder="Pincode"/>
                            </label>
						</div>
						
						<div class="section col-xs-6">
						
                            <label class="field prepend-icon">
                                 <select name="gender3" id="gender3" class="selectpicker" style="color:#a79c9c;">
								 <option value="">Select Gender</option>
									<option value="Male">Male</option>
										<option value="Female">Female</option>
								 </select>
                            </label>
						</div>
						<div class="section col-xs-6">
						
                            <label class="field prepend-icon">
                                 <select name="course3" id="course3" class="selectpicker" style="color:#a79c9c;">
								 <option value="">Select Exam</option>
									<option value="NEET">NEET  </option>
									<option value="IIT - JEE">IIT - JEE  </option>
									<option value="CAT">CAT </option>
									<option value="CLAT">CLAT </option>
									<option value="MAT">MAT </option>
									<option value="NDA">NDA  </option>
									<option value="KVPY">KVPY  </option>
								 </select>
                            </label>
						</div>
						<div class="clear"></div>
						<div class="captcha" style="padding-left: 15px;padding-bottom: 22px;">
							<div class="g-recaptcha-quote" data-sitekey="6Lc4M9QUAAAAAAmXNzMtCFjxQXoi_ia_6jv6fSle" id="entrance_captcha"></div>
							<input type="hidden" class="hiddenRecaptcha" name="entrance_Recaptcha" id="entrance_Recaptcha"> 
							<div class="recaptcha-error3" >Please Confirm you are not a Robot</div>  
						 </div> 
                         <div class="form-footer" style="padding-left: 15px;">
						<input type="reset" value="Cancel" class="btn btn-border green-4 btn-small btn-xround" id="cancel3" >
						<input type="submit"value="Submit" class="btn btn-border green-4 btn-small btn-xround" id="entrance_form_submit" 
						name="entrance_form_submit">
						</div>
                    </div>
                   </form>
                    </div>
				<!---------------Entrance Exam coaching Form End-------------------->		
           <!---------------College coaching  form start-------------------->				
				<div class="banners-details form2" id="banner_form2" style="display:none;">
                   <div class="smart-forms bmargin">
					<form name="college_form" method="post" action="form_mail.php" id="college_form" enctype="multipart/form-data"  >
						<div class="section col-xs-12">
                        <label class="field prepend-icon" style="color: #ff8604;font-weight:600;font-size:16px;text-align:center;">
						<h3 class="heading">Coaching for College Students</h3>  
						<font color="white">Kindly Choose the Relevant Options </font>
						</label>
						</div>				<?
				$sql_locate="select * from $table_locate where web_parent = '0' AND status = '0' ";
				$res_locate=$db_cms->select_query_with_rows($sql_locate);
				?>
					<div class="section col-xs-6">
                            <label class="field prepend-icon">
                                <select  class=""id="city2" name="city2" style="color:#a79c9c;"> 
								<option value="">  Select Your City  </option>
								<?php foreach($res_locate as $res_locate){
									$res_locate2=$db_cms->select_query("select * from $table_locate where web_parent=".$res_locate['web_id']." AND status = '0' ");?>
                                   <optgroup label="<? echo $res_locate['web_name'];?>" >
								    <? foreach($res_locate2 as $res_locate2){?>
										<option value=<? echo $res_locate2['web_id']?>> <? echo get_symbol($res_locate2['web_name']);?></option>
								<? }  ?>
									   </optgroup>
										  <? }  ?>

                                </select>
                            </label>
						</div>
						
						 <div class="section col-xs-6">
                            <label class="field prepend-icon">
                                <select  class=""id="learner2" name="learner2" style="color:#a79c9c;">
								 <option value="">How Many Learners</option>
									<option value="One">One</option>
									<option value="Two">Two</option>
									<option value="Three">Three</option>
								 </select>
                            </label>
						</div>
						<div class="clear"></div>
						<div class="section col-xs-12">
                            <label class="field prepend-icon" style="color:white;font-weight:400;font-size:16px;">
						Contact Information:  
						</label>
						</div>
                        <div class="section col-xs-6">
                            <label class="field prepend-icon">
                                <input  type="text" class="inp_box" name="name2" id="name2"  placeholder="Name" />
                            </label>
						</div>
						
						
                        <div class="section col-xs-6">
                            <label class="field prepend-icon">
                                 <input  type="text" class="inp_box" name="email2" id="email2"   placeholder="Email"/>
                            </label>
						</div>
						<div class="clear"></div>
						
                        <div class="section col-xs-6">
                            <label class="field prepend-icon">
							<input  type="text" name="phone2" id="phone2" maxlength="80" size="30"  placeholder="Phone Number"/>
                            </label>
						</div>
						<div class="section col-xs-6">
                            <label class="field prepend-icon">
							<input  type="text" name="phone2b" id="phone2b" maxlength="80" size="30"  placeholder="Alternate Phone Number"/>
                            </label>
						</div>
						
						<div class="section col-xs-12">
                            <label class="field prepend-icon">
							<textarea name="address2" id="address2" placeholder="Address" style="height:65px;"></textarea>
                            </label>
						</div>
						<div class="clear"></div>
						
						<div class="section col-xs-6">
						  <label class="field prepend-icon">
                                 <input  type="number" name="pincode2" id="pincode2"   placeholder="Pincode"/>
                            </label>
						</div>
						
						<div class="section col-xs-6">
						
                            <label class="field prepend-icon">
                                 <select name="gender2" id="gender2" class="selectpicker" style="color:#a79c9c;">
								  <option value="">Select Gender</option>
									<option value="Male">Male</option>
										<option value="Female">Female</option>
								 </select>
                            </label>
						</div>
						<div class="section col-xs-6">
                            <label class="field prepend-icon">
                                 <select name="qualification2" id="qualification2" class="selectpicker" style="color:#a79c9c;">
								 <option value="">Select Degree</option>
									<option value="Bachelor">Bachelor</option>
									<option value="Postgraduate">Postgraduate </option>
								 </select>
                            </label>
						</div>
						<div class="section col-xs-6" id="departments" style="display:none;" >
                            <label class="field prepend-icon">
                                 <select name="department2" id="department2" class="selectpicker" style="color:#a79c9c;">
								 <option value="">Select Specification</option>
									<option value="Arts">Arts  </option>
									<option value="Science">Science </option>
									<option value="Engineering">Engineering </option>
									<option value="Medical">Medical</option>
								 </select>
                            </label>
						</div>
						<div class="section col-xs-6">
                            <label class="field prepend-icon">
                                <select name="focus2" id="focus2"  class="selectpicker" style="color:#a79c9c;" >
								<option value="">What we must be focused? </option>
                                     	<option value="Regular"> Regular   </option>
										<option value="Arrears"> Arrears   </option>
										<option value="Assignments"> Assignments  </option>
										<option value="Others"> Others  </option>
								</select>
                            </label>
						</div>
						
						<div class="clear"></div>
						<div class="captcha" style="padding-left: 15px;padding-bottom: 22px;">
							<div class="g-recaptcha-college" data-sitekey="6Lc4M9QUAAAAAAmXNzMtCFjxQXoi_ia_6jv6fSle" id="college_captcha"></div>
							<input type="hidden" class="hiddenRecaptcha" name="college_Recaptcha" id="college_Recaptcha"> 
							<div class="recaptcha-error2" >Please Confirm you are not a Robot</div>  
						 </div> 
                         <div class="form-footer" style="padding-left: 15px;">
						<input type="reset" value="Cancel" class="btn btn-border green-4 btn-small btn-xround" id="cancel2" >
						<input type="submit"value="Submit" class="btn btn-border green-4 btn-small btn-xround" id="college_form_submit" 
						name="college_form_submit">
						</div>
                    </div>
                   </form>
                    </div>
				<!---------------College coaching Form End-------------------->
				<!----------------School Coaching Form End-------------------->		
			
				<form name="form_1" method="post" action="form_mail.php" id="form_1" enctype="multipart/form-data"  >
                <div class="banners-details form1" id="id1" style="display:none;" >
				
                   <div class="smart-forms bmargin">
				 	
						<div class="section col-xs-12">
                        <label class="field prepend-icon" style="color: #ff8604;font-weight:600;font-size:16px;text-align:center;">
						<h3 class="heading">Coaching for School Students</h3>  
						<font color="white">Kindly Choose the Relevant Options</font>
						</label>
						</div>
						<?
				$sql_locate="select * from $table_locate where web_parent = '0' AND status = '0' ";
				$res_locate=$db_cms->select_query_with_rows($sql_locate);
				?>
					<div class="section col-xs-6">
                            <label class="field prepend-icon">
                                <select  class=""id="city1" name="city1" style="color:#a79c9c;"> 
								<option value="">  Select Your city  </option>
								<?php foreach($res_locate as $res_locate){
									$res_locate2=$db_cms->select_query("select * from $table_locate where web_parent=".$res_locate['web_id']." AND status = '0' ");?>
                                   <optgroup label="<? echo $res_locate['web_name'];?>" >
								    <? foreach($res_locate2 as $res_locate2){?>
										<option value=<? echo $res_locate2['web_id']?>> <? echo get_symbol($res_locate2['web_name']);?></option>
								<? }  ?>
									   </optgroup>
										  <? }  ?>
                                </select>
                            </label>
						</div>
					       
						 <div class="section col-xs-6">
                            <label class="field prepend-icon">
                                 <select name="learners1" id="learners1" class="selectpicker" style="color:#a79c9c;">
								 <option value=""> How Many Learners  </option>
									<option value="One">One</option>
									<option value="Two">Two</option>
										<option value="Others">Others</option>
								 </select>
                            </label>
						</div>
						<div class="clear"></div>

						<div class="section col-xs-12">
                            <label class="field prepend-icon" style="color:white;font-weight:400;font-size:16px;">
						Parent’s Information:  
						</label>
						</div>
                        <div class="section col-xs-6">
                            <label class="field prepend-icon">
                                <input name="parent_name1" type="text"  id="parent_name1"  class="inp_box"  Placeholder="Name" />
                            </label>
						</div>
						
						
                        <div class="section col-xs-6">
                            <label class="field prepend-icon">
                                 <input name="parent_email1" type="text"  id="parent_email1"  class="inp_box"  Placeholder="Email"  />
                            </label>
						</div>
						<div class="clear"></div>
						
                        <div class="section col-xs-6">
                            <label class="field prepend-icon">
                                 <input name="parent_mob1" type="text"  id="parent_mob1" maxlength="10" minlength="10" class="inp_box"  Placeholder="Phone Number" />
                            </label>
						</div>
						<div class="section col-xs-6">
                            <label class="field prepend-icon">
                                 <input name="parent_alt_mob1" type="text"  maxlength="10" minlength="10" id="parent_alt_mob1"  class="inp_box"  Placeholder="Alternative Phone Number" />
                            </label>
						</div>
						<div class="clear"></div>
						
						<div class="section col-xs-12">
                            <label class="field prepend-icon" style="color:white;font-weight:400;font-size:16px;">
						Student’s Information
						</label>
						</div>
						
                        <div class="section col-xs-6">
                            <label class="field prepend-icon">
                                 <input name="stud_name1" type="text"  id="stud_name1"  class="inp_box" Placeholder="Name of the Student"  />
                            </label>
						</div>
						<div class="section col-xs-6">
                            <label class="field prepend-icon">
                                 <select name="gender1" id="gender1" class="selectpicker" style="color:#a79c9c;">
								 <option value=""> Select Gender </option>
									<option value="Male">Male</option>
										<option value="Female">Female</option>
								 </select>
                            </label>
						</div>	<div class="clear"></div>
						
						<div class="section col-xs-12">
                            <label class="field prepend-icon">
                                 <input name="school_name1" type="text"  id="school_name1"  class="inp_box"  Placeholder="School Name" />
                            </label>
						</div>
						<div class="clear"></div>
						<div class="form-footer right">
						<input type="reset" name="school_submit" value="Cancel" id="cancel1" class="btn btn-border green-4 btn-small btn-xround bn"   />
                        <button id="apply_submit" class="btn btn-border green-4 btn-small btn-xround open1 bn2"  >Next </button>
						
						</div>
						
						</div>
						</div>
				<div class="banners-details form1" id="id2" style="display:none;">
				  <div class="smart-forms bmargin">
					  
					  <div class="section col-xs-6">
                            <label class="field prepend-icon">
                                <select name="syllabus1" id="syllabus1"  class="selectpicker" style="color:#a79c9c;" >
								<option value="">  Select Syllabus  </option>
								<? 
								foreach($res_syallbus as $res_syallbus){?>
                                     	<option value=<? echo $res_syallbus['web_id']?>><? echo $res_syallbus['syllabus']; ?> </option>
										
								<?}?>
								</select>
                            </label>
						</div>
						<div class="section col-xs-6">
                            <label class="field prepend-icon">
                                <select name="marks1" id="marks1"  class="selectpicker" style="color:#a79c9c;" >
								<option value="">  Marks Obtained  </option>
                                <? foreach($res_marks as $res_marks){?>
                                  <option value=<? echo $res_marks['web_id']?> ><? echo $res_marks['marks']; ?> </option>
								<?}?>
								</select>
                            </label>
						</div>
						<div class="clear"></div>
					  <div class="section col-xs-12">
                            <label class="field prepend-icon">
							<textarea name="address1" id="address1" placeholder="Address" style="height:65px;"></textarea>
                            </label>
						</div>
						<div class="clear"></div>
						
						<div class="section col-xs-6">
						  <label class="field prepend-icon">
                                 <input  type="number" name="pincode1" id="pincode1"   placeholder="Pincode"/>
                            </label>
						</div>
						<div class="section col-xs-6">
                            <label class="field prepend-icon">
                                <select name="class1" id="class1" class="selectpicker" style="color:#a79c9c;">
								<option value=""> Select Class  </option>
								 </select>
                            </label>
						</div>
						<div class="clear"></div>
						<div class="section col-xs-6">
                            <label class="field prepend-icon">
                                <select name="subject1" id="subject1"  class="selectpicker" style="color:#a79c9c;">
								<option value="">  Select Subject  </option>
                                </select>
                            </label>
						</div>
					
							
						<div class="section col-xs-6">
                            <label class="field prepend-icon">
                                <select name="about_stud1" id="about_stud1"  class="selectpicker"  style="color:#a79c9c;">
								<option value="">Understand About Student  </option>
										<option value="Average">Average </option>
										<option value="Brilliant">Brilliant   </option>
										<option value="Lazy at studying">Lazy at studying </option>
										<option value="Less focused">Less focused   </option>
										<option value="Hard worker">Hard worker  </option>
										<option value="Poor at memory">Poor at memory  </option>
										<option value="Need more attention">Need more attention   </option>
										<option value="Special child">Special child  </option>
										<option value="Autistic">Autistic   </option>
										<option value="Under medication">Under medication   </option>
										<option value="Temporary illness">Temporary illness  </option>
								</select>
                            </label>
						</div>
						<div class="clear"></div>
						<div class="section col-xs-6">
                            <label class="field prepend-icon">
                                <select name="focus1" id="focus1"  class="selectpicker" style="color:#a79c9c;" >
								<option value="">What we must be focused? </option>
                                     	<option value="Exam preparation"> Exam preparation   </option>
										<option value="Home work to be done"> Home work to be done   </option>
										<option value="Regular school work"> Regular school work  </option>
										<option value="All round support under supervision"> All round support under supervision  </option>
										<option value="Others"> Others  </option>
								</select>
                            </label>
						</div>
					
						
						<div class="section col-xs-6">
                            <label class="field prepend-icon">
                                <select name="duration1" id="duration1"  class="selectpicker" style="color:#a79c9c;">
								<option value="">What duration you need ?</option>
                                 <option value="1 hour">1 hour </option>
								 <option value="1.5 hours">1.5 hours </option>
								 <option value="2 hours">2 hours</option>
								</select>
                            </label>
						</div>
						<div class="clear"></div>
						<div class="section col-xs-6">
                            <label class="field prepend-icon">
                                <select name="days1" id="days1"  class="selectpicker" style="color:#a79c9c;">
								<option value="">How many days you need?</option>
                                     	<option value="Twice in a week (8 classes in a month)"> Twice in a week (8 classes in a month)  </option>
										<option value="Alternate days (12 classes in a month)  " >Alternate days (12 classes in a month)    </option>
										<option value="All days - except weekends (20 classes in a month) ">All days - except weekends (20 classes in a month)   </option>
										<option value="Every day - Except Sundays (25 classes in a month)  ">Every day - Except Sundays (25 classes in a month)   </option>
										<option value="Daily - no exceptional days (30 classes in a month)">Daily - no exceptional days (30 classes in a month)   </option>
								</select>
                            </label>
						</div>
						
						
						
						<div class="section col-xs-6">
                            <label class="field prepend-icon">
                                <select name="time1" id="time1"  class="selectpicker" style="color:#a79c9c;">
								<option value=""> Time Preference </option>
                                     	 <? foreach($res_time as $res_time){?>
                                  <option  value=<? echo $res_time['web_id']?>><? echo $res_time['timepreference']; ?> </option>
								<?}?>
										
								</select>
                            </label>
						</div>
						<div class="clear"></div>
						<div class="section col-xs-6">
                            <label class="field prepend-icon">
                                <select name="tutor1" id="tutor1"  class="selectpicker" style="color:#a79c9c;">
								<option value="">Choice of Tutor </option>
                                     	<option value="No Choice"> No Choice   </option>
										<option value="Male Tutor">Male Tutor    </option>
										<option value="Female Tutor">Female Tutor   </option>
								</select>
                            </label>
						</div>
						<div class="clear"></div>
						<div class="captcha" style="padding-left: 15px;padding-bottom: 22px;">
							<div class="g-recaptcha-school" data-sitekey="6Lc4M9QUAAAAAAmXNzMtCFjxQXoi_ia_6jv6fSle" id="school_captcha"></div>
							<input type="hidden" class="hiddenRecaptcha" name="school_Recaptcha" id="school_Recaptcha"> 
							<div class="recaptcha-error1" >Please Confirm you are not a Robot</div>  
						</div> 
						  <div class="clear"></div>
						 <div class="form-footer right">
                        <button id="apply_submit" class="btn btn-border green-4 btn-small btn-xround open2 bn"  >Prev </button>
						<input type="submit" name="school_submit" value="Submit" id="school_submit" class="btn btn-border green-4 btn-small btn-xround bn2"  />
						</div>
						
						</div>
                    </div>
					</form>
					
			

<!--<script src="http://code.jquery.com/jquery-1.11.2.min.js"></script>-->
<script type="text/javascript" src="js/jquery_11_1.js"></script>
<script type="text/javascript" src="js/jquery.validate.min.js"></script>
	<script src="https://www.google.com/recaptcha/api.js?onload=CaptchaCallback&render=explicit" async defer></script>
   <script src="https://www.google.com/recaptcha/api.js" async defer></script>
<script type="text/javascript">
  
var CaptchaCallback = function() {
    var widgetId1;
    var widgetId2;
	var widgetId3;
	var widgetId4;
	var widgetId5;
	var widgetId6;
	var widgetId7;
	var widgetId8;
    widgetId1 = grecaptcha.render('child_captcha', {'sitekey' : '6Lc4M9QUAAAAAAmXNzMtCFjxQXoi_ia_6jv6fSle', 'callback' : child_captcha});
	widgetId2 = grecaptcha.render('music_captcha', {'sitekey' : '6Lc4M9QUAAAAAAmXNzMtCFjxQXoi_ia_6jv6fSle', 'callback' : music_captcha});
	widgetId3 = grecaptcha.render('language_captcha', {'sitekey' : '6Lc4M9QUAAAAAAmXNzMtCFjxQXoi_ia_6jv6fSle', 'callback' : language_captcha});
	widgetId4 = grecaptcha.render('international_captcha', {'sitekey' : '6Lc4M9QUAAAAAAmXNzMtCFjxQXoi_ia_6jv6fSle', 'callback' : international_captcha});
	widgetId5 = grecaptcha.render('entrance_captcha', {'sitekey' : '6Lc4M9QUAAAAAAmXNzMtCFjxQXoi_ia_6jv6fSle', 'callback' : entrance_captcha});
	widgetId6 = grecaptcha.render('college_captcha', {'sitekey' : '6Lc4M9QUAAAAAAmXNzMtCFjxQXoi_ia_6jv6fSle', 'callback' : college_captcha});
	widgetId7 = grecaptcha.render('school_captcha', {'sitekey' : '6Lc4M9QUAAAAAAmXNzMtCFjxQXoi_ia_6jv6fSle', 'callback' : school_captcha});
	widgetId8 = grecaptcha.render('career_captcha', {'sitekey' : '6Lc4M9QUAAAAAAmXNzMtCFjxQXoi_ia_6jv6fSle', 'callback' : career_captcha});

};
var career_captcha = function(response) {
    $("#career_Recaptcha").val(response);
};
var child_captcha = function(response) {
    $("#child_Recaptcha").val(response);
};
var music_captcha = function(response) {
    $("#music_Recaptcha").val(response);
};
var language_captcha = function(response) {
    $("#language_Recaptcha").val(response);
};
var entrance_captcha = function(response) {
    $("#entrance_Recaptcha").val(response);
};
var international_captcha = function(response) {
    $("#international_Recaptcha").val(response);
};
var college_captcha = function(response) {
    $("#college_Recaptcha").val(response);
};
var school_captcha = function(response) {
    $("#school_Recaptcha").val(response);
};

</script>


<script type="text/javascript">
		var type = window.location.hash.substr(1);
	if(type == 'School'){ 
		 $("#id1").show();
		 $("#banner_main").hide();

	}
	else if(type == 'College%20Tuition'){ 
		 $("#banner_form2").show();
		 $("#banner_main").hide();
	}
	else if(type == 'Entrance%20Exams%20Tuition'){ 
		 $("#banner_form3").show();
		 $("#banner_main").hide();
	}
	else if(type == 'International%20Exams%20Tuition'){ 
		 $("#banner_form4").show();
		 $("#banner_main").hide();
	}
	else if(type == 'Languages%20Tuition'){ 
		 $("#banner_form5").show();
		 $("#banner_main").hide();
	}
	else if(type == 'Kids%20program'){ 
		 $("#banner_form6").show();
		 $("#banner_main").hide();
	}
	else if(type == 'Music'){ 
		 $("#banner_form7").show();
		 $("#banner_main").hide();
	}
	else if(type == 'Career'){ 
		 $("#banner_form8").show();
		 $("#banner_main").hide();
	}

$(function () {
	$('#qualification2').change(function(){
		var department= $( "#qualification2" ).val();
		if((department=='Bachelor')||(department=='Postgraduate'))
		{
			$('#departments').show();
		} else {
			$('#departments').hide();
		}
	});
	$('a[href="#banner_form1"]').click(function(e) {
		$('#id1').show();
		e.preventDefault();
		$('#banner_main').hide();
	});
	$('a[href="#banner_form2"]').click(function(e) {
		$('#banner_form2').show();
		e.preventDefault();
		$('#banner_main').hide();
	});
	$('a[href="#banner_form3"]').click(function(e) {
		$('#banner_form3').show();
		e.preventDefault();
		$('#banner_main').hide();
	});
	$('a[href="#banner_form4"]').click(function(e) {
		$('#banner_form4').show();
		e.preventDefault();
		$('#banner_main').hide();
	});
	$('a[href="#banner_form5"]').click(function(e) {
		$('#banner_form5').show();
		e.preventDefault();
		$('#banner_main').hide();
	});	
	$('a[href="#banner_form6"]').click(function(e) {
		$('#banner_form6').show();
		e.preventDefault();
		$('#banner_main').hide();
	}); 
	$('a[href="#banner_form7"]').click(function(e) {
		$('#banner_form7').show();
		e.preventDefault();
		$('#banner_main').hide();
	});
	$('a[href="#banner_form8"]').click(function(e) {
		$('#banner_form8').show();
		e.preventDefault();
		$('#banner_main').hide();
	});
	$('#cancel1').click(function(e) {
		$(window).scrollTop(0);
		$('#banner_main').show();
		$('#id1').hide();
	});
	$('#cancel2').click(function() {
		$(window).scrollTop(0);
		$('#banner_main').show();
		$('#banner_form2').hide();
	}); 
	$('#cancel3').click(function() {
		$(window).scrollTop(0);
		$('#banner_main').show();
		$('#banner_form3').hide();
	}); 
	$('#cancel4').click(function() {
		$(window).scrollTop(0);
		$('#banner_main').show();
		$('#banner_form4').hide();
	}); 
    $('#cancel5').click(function() {
		$(window).scrollTop(0);
		$('#banner_main').show();
		$('#banner_form5').hide();
	}); 	
	$('#cancel6').click(function() {
		$(window).scrollTop(0);
		$('#banner_main').show();
		$('#banner_form6').hide();
	}); 
	$('#cancel7').click(function() {
		$(window).scrollTop(0);
		$('#banner_main').show();
		$('#banner_form7').hide();
	}); 
	$('#cancel8').click(function() {
		$(window).scrollTop(0);
		$('#banner_main').show();
		$('#banner_form8').hide();
	}); 
	
	
	$('#career_form_submit').click(function(e) {
		 var errors = [];
	city8 = document.getElementById('city8').value; 
	name8 = document.getElementById('name8').value; 
	phone8 = document.getElementById('phone8').value; 
	gender8 = document.getElementById('gender8').value;
	address8 = document.getElementById('address8').value; 
	pincode8 = document.getElementById('pincode8').value;
	age8 = document.getElementById('age8').value; 
	service8 = document.getElementById('service8').value;
	career_Recaptcha=document.getElementById('career_Recaptcha').value;
	if(city8 == "") {  
		var citym8="please choose city\n";
		document.getElementById('city8').style.border = "2px solid red";
		document.getElementById("city8").focus();
	}
	else{ 
	var citym8="";
	document.getElementById('city8').style.border = "";
	}
 	if(name8 == "") 
	{  
	namem8="please enter name\n";	
	document.getElementById('name8').style.border = "2px solid red";
	document.getElementById("name8").focus();
	}
	else{ 
	var namem8="";	
	document.getElementById('name8').style.border = "";
	}
	if(phone8 == "") 
	{  
	phonem8="please enter phone no\n";
		document.getElementById('phone8').style.border = "2px solid red";
		document.getElementById("phone8").focus();	
	}
	else{ 
	var phonem8="";	
	document.getElementById('phone8').style.border = "";
	}
	if(gender8 == "") 
	{  
        document.getElementById('gender8').style.border = "2px solid red";
		document.getElementById("gender8").focus();	
	genderm8="please choose gender\n";	
	}
	else{ 
	var genderm8="";	
	document.getElementById('gender8').style.border = "";
	}
	if(address8 == "") 
	{  
	addressm8="please enter address\n";	
	 document.getElementById('address8').style.border = "2px solid red";
	 document.getElementById("address8").focus();	
	}
	else{ 
	var addressm8="";
	document.getElementById('address8').style.border = "";	
	}
	if(pincode8 == "") 
	{  
	pincodem8="please enter pincode\n";	
	 document.getElementById('pincode8').style.border = "2px solid red";
		document.getElementById("pincode8").focus();	
	}
	else{ 
	var pincodem8="";
	document.getElementById('pincode8').style.border = "";	
	}
	if(age8 == "") 
	{  
	agem8="please choose age\n";	
	 document.getElementById('age8').style.border = "2px solid red";
		document.getElementById("age8").focus();	
	}
	else{ 
	var agem8="";
	document.getElementById('age8').style.border = "";	
	}
	if(service8 == "") 
	{  
	servicem8="please choose service\n";	
	 document.getElementById('service8').style.border = "2px solid red";
		document.getElementById("service8").focus();	
	}
	else{ 
	var servicem8="";
	document.getElementById('service8').style.border = "";	
	}
	if(career_Recaptcha == "") {
		carcatm8="please verify your not robot\n";	
	}
	else{ 
	var carcatm8="";
	}
	if(city8 == "" || name8 == "" || phone8 == "" || gender8 == "" || address8 == "" || pincode8 == "" || age8 == "" || service8 == "" || career_Recaptcha == "" )	{
		alert(citym8 + namem8 + phonem8 + genderm8 + addressm8 + pincodem8 + agem8 + servicem8 + carcatm8);
		e.preventDefault();
		return false;
	}
	   return true;
			
   });
				
$('#music_form_submit').click(function(e) {
		
	city7 = document.getElementById('city7').value; 
	learner7 = document.getElementById('learner7').value; 
	name7 = document.getElementById('name7').value; 
	phone7 = document.getElementById('phone7').value;
	gender7 = document.getElementById('gender7').value; 
	address7 = document.getElementById('address7').value;
	
	pincode7 = document.getElementById('pincode7').value; 
	qualification7 = document.getElementById('qualification7').value;
	music7 = document.getElementById('music7').value; 
	focus7 = document.getElementById('focus7').value;
	music_Recaptcha=document.getElementById('music_Recaptcha').value;
	if(city7 == "") {  
		var citym7="please choose city\n";
		document.getElementById('city7').style.border = "2px solid red";
		document.getElementById("city7").focus();
	}
	else{ 
	var citym7="";
	document.getElementById('city7').style.border = "";
	}
 	if(learner7 == "") 
	{  
	learnerm7="please choose learner\n";	
	document.getElementById('learner7').style.border = "2px solid red";
	document.getElementById("learner7").focus();
	}
	else{ 
	var learnerm7="";	
	document.getElementById('learner7').style.border = "";
	}
	if(name7 == "") 
	{  
	namem7="please enter name\n";	
	document.getElementById('name7').style.border = "2px solid red";
	document.getElementById("name7").focus();
	}
	else{ 
	var namem7="";	
	document.getElementById('name7').style.border = "";
	}
	if(phone7 == "") 
	{  
	phonem7="please enter phone no\n";
		document.getElementById('phone7').style.border = "2px solid red";
		document.getElementById("phone7").focus();	
	}
	else{ 
	var phonem7="";	
	document.getElementById('phone7').style.border = "";
	}
	if(gender7 == "") 
	{  
genderm7="please choose gender\n";	
        document.getElementById('gender7').style.border = "2px solid red";
		document.getElementById("gender7").focus();	
	
	}
	else{ 
	var genderm7="";	
	document.getElementById('gender7').style.border = "";
	}
	if(address7 == "") 
	{  
	addressm7="please enter address\n";	
	 document.getElementById('address7').style.border = "2px solid red";
	 document.getElementById("address7").focus();	
	}
	else{ 
	var addressm7="";
	document.getElementById('address7').style.border = "";	
	}
	if(pincode7 == "") 
	{  
	pincodem7="please enter pincode\n";	
	 document.getElementById('pincode7').style.border = "2px solid red";
		document.getElementById("pincode7").focus();	
	}
	else{ 
	var pincodem7="";
	document.getElementById('pincode7').style.border = "";	
	}
	if(qualification7 == "") 
	{  
	qualificationm7="please choose qualification\n";	
	 document.getElementById('qualification7').style.border = "2px solid red";
		document.getElementById("qualification7").focus();	
	}
	else{ 
	var qualificationm7="";
	document.getElementById('qualification7').style.border = "";	
	}
	if(music7 == "") 
	{  
	musicm7="please choose music\n";	
	 document.getElementById('music7').style.border = "2px solid red";
		document.getElementById("music7").focus();	
	}
	else{ 
	var musicm7="";
	document.getElementById('music7').style.border = "";	
	}
	if(focus7 == "") 
	{  
	focusm7="please choose focus\n";	
	 document.getElementById('focus7').style.border = "2px solid red";
		document.getElementById("focus7").focus();	
	}
	else{ 
	var focusm7="";
	document.getElementById('service8').style.border = "";	
	}
	if(music_Recaptcha == "") {
		muscatm8="please verify your not robot\n";	
	}
	else{ 
	var muscatm8="";
	}
	if(city7 == "" || learner7 == "" || name7 == "" || phone7 == "" || gender7 == "" || address7 == "" || pincode7 == "" || qualification7 == "" || music7 == "" || focus7 == "" || music_Recaptcha == "" )	{
		alert(citym7 + learnerm7 + namem7 + phonem7 + genderm7 + addressm7 + pincodem7 + qualificationm7 + musicm7 + focusm7 + muscatm8);
		e.preventDefault();
		return false;
	}
	   return true;
			
   });
	
	
 $('input[type="text"], textarea').val('');

 $('#child_form_submit').click(function(e) { 
	city6 = document.getElementById('city6').value; 
	learner6 = document.getElementById('learner6').value; 
	name6 = document.getElementById('name6').value; 
	phone6 = document.getElementById('phone6').value;
	gender6 = document.getElementById('gender6').value; 
	address6 = document.getElementById('address6').value;
	pincode6 = document.getElementById('pincode6').value; 
	age6 = document.getElementById('age6').value;
	course6 = document.getElementById('course6').value; 
	child_Recaptcha=document.getElementById('child_Recaptcha').value;
	
	if(city6 == "") {  
		var citym6="please choose city\n";
		document.getElementById('city6').style.border = "2px solid red";
		document.getElementById("city6").focus();
	}
	else{ 
	var citym6="";
	document.getElementById('city6').style.border = "";
	}
 	if(learner6 == "") 
	{  
	learnerm6="please choose learner\n";	
	document.getElementById('learner6').style.border = "2px solid red";
	document.getElementById("learner6").focus();
	}
	else{ 
	var learnerm6="";	
	document.getElementById('learner6').style.border = "";
	}
	if(name6 == "") 
	{  
	namem6="please enter name\n";	
	document.getElementById('name6').style.border = "2px solid red";
	document.getElementById("name6").focus();
	}
	else{ 
	var namem6="";	
	document.getElementById('name6').style.border = "";
	}
	if(phone6 == "") 
	{  
	phonem6="please enter phone no\n";
		document.getElementById('phone6').style.border = "2px solid red";
		document.getElementById("phone6").focus();	
	}
	else{ 
	var phonem6="";	
	document.getElementById('phone6').style.border = "";
	}
	if(address6 == "") 
	{  
	addressm6="please enter address\n";	
	 document.getElementById('address6').style.border = "2px solid red";
	 document.getElementById("address6").focus();	
	}
	else{ 
	var addressm6="";
	document.getElementById('address6').style.border = "";	
	}
	if(pincode6 == "") 
	{  
	pincodem6="please enter pincode\n";	
	 document.getElementById('pincode6').style.border = "2px solid red";
		document.getElementById("pincode6").focus();	
	}
	else{ 
	var pincodem6="";
	document.getElementById('pincode6').style.border = "";	
	}
	if(gender6 == "") 
	{  
genderm6="please choose gender\n";	
        document.getElementById('gender6').style.border = "2px solid red";
		document.getElementById("gender6").focus();	
	
	}
	else{ 
	var genderm6="";	
	document.getElementById('gender6').style.border = "";
	}
	
	if(age6 == "") 
	{  
	agem6="please choose age\n";	
	 document.getElementById('age6').style.border = "2px solid red";
		document.getElementById("age6").focus();	
	}
	else{ 
	var agem6="";
	document.getElementById('age6').style.border = "";	
	}
	if(course6 == "") 
	{  
	coursem6="please choose course\n";	
	 document.getElementById('course6').style.border = "2px solid red";
		document.getElementById("course6").focus();	
	}
	else{ 
	var coursem6="";
	document.getElementById('course6').style.border = "";	
	}
	
	if(child_Recaptcha == "") {
		chicatm8="please verify your not robot\n";	
	}
	else{ 
	var chicatm8="";
	}
	if(city6 == "" || learner6 == "" || name6 == "" || phone6 == "" || gender6 == "" || address6 == "" || pincode6 == "" || age6 == "" || course6 == "" ||  child_Recaptcha == "" )	{
		alert(citym6 + learnerm6 + namem6 + phonem6 + genderm6 + addressm6 + pincodem6 + agem6 + coursem6 + chicatm8 );
		e.preventDefault();
		return false;
	}
	   return true;
 });
 
 
 $('#lang_form_submit').click(function(e) { 
	city5 = document.getElementById('city5').value; 
	learner5 = document.getElementById('learner5').value; 
	name5 = document.getElementById('name5').value; 
	phone5 = document.getElementById('phone5').value;
	gender5 = document.getElementById('gender5').value; 
	address5 = document.getElementById('address5').value;
	pincode5 = document.getElementById('pincode5').value; 
	age5 = document.getElementById('age5').value;
	course5 = document.getElementById('course5').value; 
	language_Recaptcha=document.getElementById('language_Recaptcha').value;
	
	if(city5 == "") {  
		var citym5="please choose city\n";
		document.getElementById('city5').style.border = "2px solid red";
		document.getElementById("city5").focus();
	}
	else{ 
	var citym5="";
	document.getElementById('city5').style.border = "";
	}
 	if(learner5 == "") 
	{  
	learnerm5="please choose learner\n";	
	document.getElementById('learner5').style.border = "2px solid red";
	document.getElementById("learner5").focus();
	}
	else{ 
	var learnerm5="";	
	document.getElementById('learner5').style.border = "";
	}
	if(name5 == "") 
	{  
	namem5="please enter name\n";	
	document.getElementById('name5').style.border = "2px solid red";
	document.getElementById("name5").focus();
	}
	else{ 
	var namem5="";	
	document.getElementById('name5').style.border = "";
	}
	if(phone5 == "") 
	{  
	phonem5="please enter phone no\n";
		document.getElementById('phone5').style.border = "2px solid red";
		document.getElementById("phone5").focus();	
	}
	else{ 
	var phonem5="";	
	document.getElementById('phone5').style.border = "";
	}
	if(address5 == "") 
	{  
	addressm5="please enter address\n";	
	 document.getElementById('address5').style.border = "2px solid red";
	 document.getElementById("address5").focus();	
	}
	else{ 
	var addressm5="";
	document.getElementById('address5').style.border = "";	
	}
	if(pincode5 == "") 
	{  
	pincodem5="please enter pincode\n";	
	 document.getElementById('pincode5').style.border = "2px solid red";
		document.getElementById("pincode5").focus();	
	}
	else{ 
	var pincodem5="";
	document.getElementById('pincode5').style.border = "";	
	}
	if(gender5 == "") 
	{  
genderm5="please choose gender\n";	
        document.getElementById('gender5').style.border = "2px solid red";
		document.getElementById("gender5").focus();	
	
	}
	else{ 
	var genderm5="";	
	document.getElementById('gender5').style.border = "";
	}
	
	if(age5 == "") 
	{  
	agem5="please choose age\n";	
	 document.getElementById('age5').style.border = "2px solid red";
		document.getElementById("age5").focus();	
	}
	else{ 
	var agem5="";
	document.getElementById('age5').style.border = "";	
	}
	if(course5 == "") 
	{  
	coursem5="please choose course\n";	
	 document.getElementById('course5').style.border = "2px solid red";
		document.getElementById("course5").focus();	
	}
	else{ 
	var coursem5="";
	document.getElementById('course5').style.border = "";	
	}
	
	if(language_Recaptcha == "") {
		lancatm5="please verify your not robot\n";	
	}
	else{ 
	var lancatm5="";
	}
	if(city5 == "" || learner5 == "" || name5 == "" || phone5 == "" || gender5 == "" || address5 == "" || pincode5 == "" || age5 == "" || course5 == "" ||  language_Recaptcha == "" )	{
		alert(citym5 + learnerm5 + namem5 + phonem5 + genderm5 + addressm5 + pincodem5 + agem5 + coursem5 + lancatm5 );
		e.preventDefault();
		return false;
	}
	   return true;
 });
  
 $('#international_form_submit').click(function(e) { 
	city4 = document.getElementById('city4').value; 
	learner4 = document.getElementById('learner4').value; 
	name4 = document.getElementById('name4').value; 
	phone4 = document.getElementById('phone4').value;
	gender4 = document.getElementById('gender4').value; 
	address4 = document.getElementById('address4').value;
	pincode4 = document.getElementById('pincode4').value; 
	qualification4 = document.getElementById('qualification4').value;
	course4 = document.getElementById('course4').value; 
	international_Recaptcha=document.getElementById('international_Recaptcha').value;
	
	if(city4 == "") {  
		var citym4="please choose city\n";
		document.getElementById('city4').style.border = "2px solid red";
		document.getElementById("city4").focus();
	}
	else{ 
	var citym4="";
	document.getElementById('city4').style.border = "";
	}
 	if(learner4 == "") 
	{  
	learnerm4="please choose learner\n";	
	document.getElementById('learner4').style.border = "2px solid red";
	document.getElementById("learner4").focus();
	}
	else{ 
	var learnerm4="";	
	document.getElementById('learner4').style.border = "";
	}
	if(name4 == "") 
	{  
	namem4="please enter name\n";	
	document.getElementById('name4').style.border = "2px solid red";
	document.getElementById("name4").focus();
	}
	else{ 
	var namem4="";	
	document.getElementById('name4').style.border = "";
	}
	if(phone4 == "") 
	{  
	phonem4="please enter phone no\n";
		document.getElementById('phone4').style.border = "2px solid red";
		document.getElementById("phone4").focus();	
	}
	else{ 
	var phonem4="";	
	document.getElementById('phone4').style.border = "";
	}
	if(address4 == "") 
	{  
	addressm4="please enter address\n";	
	 document.getElementById('address4').style.border = "2px solid red";
	 document.getElementById("address4").focus();	
	}
	else{ 
	var addressm5="";
	document.getElementById('address5').style.border = "";	
	}
	if(pincode4 == "") 
	{  
	pincodem4="please enter pincode\n";	
	 document.getElementById('pincode4').style.border = "2px solid red";
		document.getElementById("pincode4").focus();	
	}
	else{ 
	var pincodem4="";
	document.getElementById('pincode4').style.border = "";	
	}
	if(gender4 == "") 
	{  
genderm4="please choose gender\n";	
        document.getElementById('gender4').style.border = "2px solid red";
		document.getElementById("gender4").focus();	
	
	}
	else{ 
	var genderm4="";	
	document.getElementById('gender4').style.border = "";
	}
	
	if(qualification4 == "") 
	{  
	qualificationm4="please choose age\n";	
	 document.getElementById('qualification4').style.border = "2px solid red";
		document.getElementById("qualification4").focus();	
	}
	else{ 
	var qualificationm4="";
	document.getElementById('qualification4').style.border = "";	
	}
	if(course4 == "") 
	{  
	coursem4="please choose course\n";	
	 document.getElementById('course4').style.border = "2px solid red";
		document.getElementById("course4").focus();	
	}
	else{ 
	var coursem4="";
	document.getElementById('course4').style.border = "";	
	}
	
	if(international_Recaptcha == "") {
		intcatm4="please verify your not robot\n";	
	}
	else{ 
	var intcatm4="";
	}
	if(city4 == "" || learner4 == "" || name4 == "" || phone4 == "" || gender4 == "" || address4 == "" || pincode4 == "" || qualification4 == "" || course4 == "" ||  international_Recaptcha == "" )	{
		alert(citym4 + learnerm4 + namem4 + phonem4 + genderm4 + addressm4 + pincodem4 + qualificationm4 + coursem4 + intcatm4 );
		e.preventDefault();
		return false;
	}
	   return true;
 });
 
 $('#entrance_form_submit').click(function(e) { 
	city3 = document.getElementById('city3').value; 
	learner3 = document.getElementById('learner3').value; 
	name3 = document.getElementById('name3').value; 
	phone3 = document.getElementById('phone3').value;
	gender3 = document.getElementById('gender3').value; 
	address3 = document.getElementById('address3').value;
	pincode3 = document.getElementById('pincode3').value; 
	
	course3 = document.getElementById('course3').value; 
	entrance_Recaptcha=document.getElementById('entrance_Recaptcha').value;
	
	if(city3 == "") {  
		var citym3="please choose city\n";
		document.getElementById('city3').style.border = "2px solid red";
		document.getElementById("city3").focus();
	}
	else{ 
	var citym3="";
	document.getElementById('city3').style.border = "";
	}
 	if(learner3 == "") 
	{  
	learnerm3="please choose learner\n";	
	document.getElementById('learner3').style.border = "2px solid red";
	document.getElementById("learner3").focus();
	}
	else{ 
	var learnerm3="";	
	document.getElementById('learner3').style.border = "";
	}
	if(name3 == "") 
	{  
	namem3="please enter name\n";	
	document.getElementById('name3').style.border = "2px solid red";
	document.getElementById("name3").focus();
	}
	else{ 
	var namem3="";	
	document.getElementById('name3').style.border = "";
	}
	if(phone3 == "") 
	{  
	phonem3="please enter phone no\n";
		document.getElementById('phone3').style.border = "2px solid red";
		document.getElementById("phone3").focus();	
	}
	else{ 
	var phonem3="";	
	document.getElementById('phone3').style.border = "";
	}
	if(address3 == "") 
	{  
	addressm3="please enter address\n";	
	 document.getElementById('address3').style.border = "2px solid red";
	 document.getElementById("address3").focus();	
	}
	else{ 
	var addressm3="";
	document.getElementById('address3').style.border = "";	
	}
	if(pincode3 == "") 
	{  
	pincodem3="please enter pincode\n";	
	 document.getElementById('pincode3').style.border = "2px solid red";
		document.getElementById("pincode3").focus();	
	}
	else{ 
	var pincodem3="";
	document.getElementById('pincode3').style.border = "";	
	}
	if(gender3 == "") 
	{  
genderm3="please choose gender\n";	
        document.getElementById('gender3').style.border = "2px solid red";
		document.getElementById("gender3").focus();	
	
	}
	else{ 
	var genderm3="";	
	document.getElementById('gender3').style.border = "";
	}
	

	if(course3 == "") 
	{  
	coursem3="please choose course\n";	
	 document.getElementById('course3').style.border = "2px solid red";
		document.getElementById("course3").focus();	
	}
	else{ 
	var coursem3="";
	document.getElementById('course3').style.border = "";	
	}
	
	if(entrance_Recaptcha == "") {
		entcatm3="please verify your not robot\n";	
	}
	else{ 
	var entcatm3="";
	}
	if(city3 == "" || learner3 == "" || name3 == "" || phone3 == "" || gender3 == "" || address3 == "" || pincode3 == "" ||  course3 == "" ||  entrance_Recaptcha == "" )	{
		alert(citym3 + learnerm3 + namem3 + phonem3 + genderm3 + addressm3 + pincodem3  + coursem3 + entcatm3 );
		e.preventDefault();
		return false;
	}
	   return true;
 });
 
  $('#college_form_submit').click(function(e) { 
	city2 = document.getElementById('city2').value; 
	learner2 = document.getElementById('learner2').value; 
	name2 = document.getElementById('name2').value; 
	phone2 = document.getElementById('phone2').value;
	gender2 = document.getElementById('gender2').value; 
	address2 = document.getElementById('address2').value;
	pincode2 = document.getElementById('pincode2').value; 
	qualification2 = document.getElementById('qualification2').value; 
	focus2 = document.getElementById('focus2').value; 
	department2 = document.getElementById('department2').value; 
	college_Recaptcha=document.getElementById('college_Recaptcha').value;
	
	if(city2 == "") {  
		var citym2="please choose city\n";
		document.getElementById('city2').style.border = "2px solid red";
		document.getElementById("city2").focus();
	}
	else{ 
	var citym2="";
	document.getElementById('city2').style.border = "";
	}
 	if(learner2 == "") 
	{  
	learnerm2="please choose learner\n";	
	document.getElementById('learner2').style.border = "2px solid red";
	document.getElementById("learner2").focus();
	}
	else{ 
	var learnerm2="";	
	document.getElementById('learner2').style.border = "";
	}
	if(name2 == "") 
	{  
	namem2="please enter name\n";	
	document.getElementById('name2').style.border = "2px solid red";
	document.getElementById("name2").focus();
	}
	else{ 
	var namem2="";	
	document.getElementById('name2').style.border = "";
	}
	if(phone2 == "") 
	{  
	phonem2="please enter phone no\n";
		document.getElementById('phone2').style.border = "2px solid red";
		document.getElementById("phone2").focus();	
	}
	else{ 
	var phonem2="";	
	document.getElementById('phone2').style.border = "";
	}
	if(address2 == "") 
	{  
	addressm2="please enter address\n";	
	 document.getElementById('address2').style.border = "2px solid red";
	 document.getElementById("address2").focus();	
	}
	else{ 
	var addressm2="";
	document.getElementById('address2').style.border = "";	
	}
	if(pincode2 == "") 
	{  
	pincodem2="please enter pincode\n";	
	 document.getElementById('pincode2').style.border = "2px solid red";
		document.getElementById("pincode2").focus();	
	}
	else{ 
	var pincodem2="";
	document.getElementById('pincode2').style.border = "";	
	}
	if(gender2 == "") 
	{  
genderm2="please choose gender\n";	
        document.getElementById('gender2').style.border = "2px solid red";
		document.getElementById("gender2").focus();	
	
	}
	else{ 
	var genderm2="";	
	document.getElementById('gender2').style.border = "";
	}
	
	if(qualification2 == "") 
	{  
	qualificationm2="please choose qualification\n";	
	 document.getElementById('qualification2').style.border = "2px solid red";
		document.getElementById("qualification2").focus();	
	}
	else{ 
	var qualificationm2="";
	document.getElementById('qualification2').style.border = "";	
	}
	if(department2 == "") 
	{  
	departmentm2="please choose department\n";	
	 document.getElementById('department2').style.border = "2px solid red";
		document.getElementById("department2").focus();	
	}
	else{ 
	var departmentm2="";
	document.getElementById('department2').style.border = "";	
	}
	if(focus2 == "") 
	{  
	focusm2="please choose focus\n";	
	 document.getElementById('focus2').style.border = "2px solid red";
		document.getElementById("focus2").focus();	
	}
	else{ 
	var focusm2="";
	document.getElementById('focus2').style.border = "";	
	}
	
	
	if(college_Recaptcha == "") {
		collcatm2="please verify your not robot\n";	
	}
	else{ 
	var collcatm2="";
	}
	if(city2 == "" || learner2 == "" || name2 == "" || phone2 == "" || gender2 == "" || address2 == "" || pincode2 == "" || qualification2 == "" || department2 == "" || focus2 == ""  ||  college_Recaptcha == "" )	{
		alert(citym2 + learnerm2 + namem2 + phonem2 + genderm2 + addressm2 + pincodem2  + qualificationm2 + departmentm2  + focusm2 + collcatm2 );
		e.preventDefault();
		return false;
	}
	   return true;
 });
 
 

	 $(".open1").click(function(e) {
		 if (v.form()) {
      
	  $("#id1").css('display', 'none');
        e.preventDefault();
	    $("#id2").css('display', 'block');
		 }
	 });
	  $(".open2").click(function(e) {
      $("#id2").css('display', 'none');
	  
        e.preventDefault();
	   
		$("#id1").css('display', 'block');
	 });
	 
	  $('#syllabus1').on('change', function(){
        var syllabus1 = $(this).val();
		  $.ajax({
               type:'POST',
                url:'ajax.php',
               data: {syllabus1:syllabus1, page_type: "syllabus"},
			   success:function(html){
                    $('#class1').html(html);                  
                }
            }); 
     });
	  $('#class1').on('change', function(){
        var classname1 = $(this).val();
		  $.ajax({
               type:'POST',
                url:'ajax.php',
               data: {classname1:classname1, page_type: "classname"},
			   success:function(html){
                    $('#subject1').html(html);                  
                }
            }); 
     });
	 
 
 });
 $.validator.addMethod("phoneno", function(phone_number, element) {
            phone_number = phone_number.replace(/\s+/g, "");
            return this.optional(element) || phone_number.length > 9 && 
            phone_number.match(/^((\+[1-9]{1,4}[ \-]*)|(\([0-9]{2,3}\)[ \-]*)|([0-9]{2,4})[ \-]*)*?[0-9]{3,4}?[ \-]*[0-9]{3,4}?$/);
        }, "Please specify a valid phone number");
</script>