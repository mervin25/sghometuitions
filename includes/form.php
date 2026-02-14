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
        <div class="modal-header" style="background-color:azure;">
          <button type="button" onclick="close_window();" class="close" style="  color: #333;
  padding: 2px 10px;
    border-radius: 4px;
    background: #e37474;
  float: right;
  font-size: 20px;
  font-weight: bold;
  opacity:1!important;"  ><font color="#333">x</font></button>
          <h4 class="modal-title" ><b><font color="green" size="+3"> Success</font></b></h4>
        </div>
        <div class="modal-body" style="height:120px;display: flex;align-items: center;justify-content: center;">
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

function close_window(){
	
	 
    modal.style.display = "none";
	var url = 'index.php';
	window.location = url;

}
window.onclick = function(event) {
  if (event.target == modal) {
    modal.style.display = "none";
	var url = 'index.php';
	window.location = url;
  }
}
</script>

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
        <div class="modal-header" style="background-color:#ffdddd;">
          <button type="button" onclick="close_window();" class="close" style="  color: #333;
  padding: 2px 10px;
    border-radius: 4px;
    background: #e37474;
  float: right;
  font-size: 20px;
  font-weight: bold;
  opacity:1!important;" ><font color="#333">x</font></button>
          <h4 class="modal-title"><b><font color="red" size="+3"> Fail </font></b></h4>
        </div>
        <div class="modal-body" style="height:120px;display: flex;align-items: center;justify-content: center;">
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
function close_window(){
	
	 
    modal.style.display = "none";
	var url = 'index.php';
	window.location = url;

}
window.onclick = function(event) {
  if (event.target == modal) {
    modal.style.display = "none";
	var url = 'index.php';
	window.location = url;
  }
}
</script>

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
								<option value="others" style="font-weight: bold;">Others</option>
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
						<div class="g-recaptcha-career" data-sitekey="6Lc27eIUAAAAAD84sSD8KrWSeA_-JYdDZLtSZGvf" id="career_captcha"></div>
						<input type="hidden" class="hiddenRecaptcha" name="career_Recaptcha" id="career_Recaptcha"> 
								<input type="hidden" id="website_career" name="website_career"/>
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
										  <option value="others" style="font-weight: bold;">Others</option>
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
									<option value="Others">Others</option>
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
						<div class="g-recaptcha-music" data-sitekey="6Lc27eIUAAAAAD84sSD8KrWSeA_-JYdDZLtSZGvf" id="music_captcha"></div>
						<input type="hidden" class="hiddenRecaptcha" name="music_Recaptcha" id="music_Recaptcha"> 
												
						<div class="recaptcha-error7">Please Confirm you are not a Robot</div>  
						 </div>  <div class="clear"></div><input type="hidden" id="website_music" name="website_music"/>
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
										  <option value="others" style="font-weight: bold;">Others</option>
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
									<option value="Others">Others</option>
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
							<div class="g-recaptcha-quote" data-sitekey="6Lc27eIUAAAAAD84sSD8KrWSeA_-JYdDZLtSZGvf" id="child_captcha"></div>
							<input type="hidden" class="hiddenRecaptcha" name="child_Recaptcha" id="child_Recaptcha"> 
							<div class="recaptcha-error6">Please Confirm you are not a Robot</div>  
						 </div>                    <input type="hidden" id="website_kids" name="website_kids"/>
						 <div class="form-footer" style="padding-left: 15px;">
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
										  <option value="others" style="font-weight: bold;">Others</option>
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
									<option value="Others">Others</option>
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
							<div class="g-recaptcha-language" data-sitekey="6Lc27eIUAAAAAD84sSD8KrWSeA_-JYdDZLtSZGvf" id="language_captcha"></div>
							<input type="hidden" class="hiddenRecaptcha" name="language_Recaptcha" id="language_Recaptcha"> 
							<div class="recaptcha-error5" >Please Confirm you are not a Robot</div>  
						</div> <input type="hidden" id="website_language" name="website_language"/>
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
								<option value="">  Select Your City  </option>
								<?php foreach($res_locate as $res_locate){
									$res_locate2=$db_cms->select_query("select * from $table_locate where web_parent=".$res_locate['web_id']." AND status = '0'  ");?>
                                   <optgroup label="<? echo $res_locate['web_name'];?>" >
								    <? foreach($res_locate2 as $res_locate2){?>
										<option value=<? echo $res_locate2['web_id']?>> <? echo get_symbol($res_locate2['web_name']);?></option>
								<? }  ?>
									   </optgroup>
										  <? }  ?>
										  <option value="others" style="font-weight: bold;">Others</option>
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
									<option value="Others">Others</option>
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
							<div class="g-recaptcha-quote" data-sitekey="6Lc27eIUAAAAAD84sSD8KrWSeA_-JYdDZLtSZGvf" id="international_captcha"></div>
							<input type="hidden" class="hiddenRecaptcha" name="international_Recaptcha" id="international_Recaptcha"> 
						<div class="recaptcha-error4" >Please Confirm you are not a Robot</div>  
						 </div><input type="hidden" id="website_inter" name="website_inter"/>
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
										  <option value="others" style="font-weight: bold;">Others</option>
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
									<option value="Others">Others</option>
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
							<div class="g-recaptcha-quote" data-sitekey="6Lc27eIUAAAAAD84sSD8KrWSeA_-JYdDZLtSZGvf" id="entrance_captcha"></div>
							<input type="hidden" class="hiddenRecaptcha" name="entrance_Recaptcha" id="entrance_Recaptcha"> 
							<div class="recaptcha-error3" >Please Confirm you are not a Robot</div>  
						 </div> <input type="hidden" id="website_entrance" name="website_entrance"/>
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
						<h3 class="heading"></h3>  
						<font color="white">Kindly Choose the Relevant Options</font>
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
										  <option value="others" style="font-weight: bold;">Others</option>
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
									<option value="others">others</option>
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
							<div class="g-recaptcha-college" data-sitekey="6Lc27eIUAAAAAD84sSD8KrWSeA_-JYdDZLtSZGvf" id="college_captcha"></div>
							<input type="hidden" class="hiddenRecaptcha" name="college_Recaptcha" id="college_Recaptcha"> 
							<div class="recaptcha-error2" >Please Confirm you are not a Robot</div>  
						 </div> 	<input type="hidden" id="website_college" name="website_college"/>
						 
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
										  <option value="others" style="font-weight: bold;">Others</option>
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
						<input type="reset" name="first_submit" value="Cancel" id="cancel1" class="btn btn-border green-4 btn-small btn-xround bn"   />
                        <button id="apply_submit2" name="apply_submit2" class="btn btn-border green-4 btn-small btn-xround open1 bn2"  >Next </button>
						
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
							<div class="g-recaptcha-school" data-sitekey="6Lc27eIUAAAAAD84sSD8KrWSeA_-JYdDZLtSZGvf" id="school_captcha"></div>
							<input type="hidden" class="hiddenRecaptcha" name="school_Recaptcha" id="school_Recaptcha"> 
							<div class="recaptcha-error1" >Please Confirm you are not a Robot</div>  
						</div> <input type="hidden" id="website_school" name="website_school"/>
						
						  <div class="clear"></div>
						 <div class="form-footer right">
                        <button id="apply_submit1" name="apply_submit1" class="btn btn-border green-4 btn-small btn-xround open2 bn"  >Prev </button>
						<input type="submit" name="school_submit" value="Submit" id="school_submit" class="btn btn-border green-4 btn-small btn-xround bn2"  />
						</div>
						
						</div>
                    </div>
					</form>
					
			


<script type="text/javascript" src="js/jquery_11_1.js"></script>
  <script type="text/javascript" src="js/jquery_latestest.js"></script>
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
    widgetId1 = grecaptcha.render('child_captcha', {'sitekey' : '6Lc27eIUAAAAAD84sSD8KrWSeA_-JYdDZLtSZGvf', 'callback' : child_captcha});
	widgetId2 = grecaptcha.render('music_captcha', {'sitekey' : '6Lc27eIUAAAAAD84sSD8KrWSeA_-JYdDZLtSZGvf', 'callback' : music_captcha});
	widgetId3 = grecaptcha.render('language_captcha', {'sitekey' : '6Lc27eIUAAAAAD84sSD8KrWSeA_-JYdDZLtSZGvf', 'callback' : language_captcha});
	widgetId4 = grecaptcha.render('international_captcha', {'sitekey' : '6Lc27eIUAAAAAD84sSD8KrWSeA_-JYdDZLtSZGvf', 'callback' : international_captcha});
	widgetId5 = grecaptcha.render('entrance_captcha', {'sitekey' : '6Lc27eIUAAAAAD84sSD8KrWSeA_-JYdDZLtSZGvf', 'callback' : entrance_captcha});
	widgetId6 = grecaptcha.render('college_captcha', {'sitekey' : '6Lc27eIUAAAAAD84sSD8KrWSeA_-JYdDZLtSZGvf', 'callback' : college_captcha});
	widgetId7 = grecaptcha.render('school_captcha', {'sitekey' : '6Lc27eIUAAAAAD84sSD8KrWSeA_-JYdDZLtSZGvf', 'callback' : school_captcha});
	widgetId8 = grecaptcha.render('career_captcha', {'sitekey' : '6Lc27eIUAAAAAD84sSD8KrWSeA_-JYdDZLtSZGvf', 'callback' : career_captcha});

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
	else if(type == 'College-Tuition'){ 
		 $("#banner_form2").show();
		 $("#banner_main").hide();
	}
	else if(type == 'Entrance-Exams-Tuition'){ 
		 $("#banner_form3").show();
		 $("#banner_main").hide();
	}
	else if(type == 'International-Exams-Tuition'){ 
		 $("#banner_form4").show();
		 $("#banner_main").hide();
	}
	else if(type == 'Languages-Tuition'){ 
		 $("#banner_form5").show();
		 $("#banner_main").hide();
	}
	else if(type == 'Kids-program'){ 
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
		var citym8="Please choose city\n";
		document.getElementById('city8').style.border = "2px solid red";
		document.getElementById("city8").focus();
	}
	else{ 
	var citym8="";
	document.getElementById('city8').style.border = "";
	}
 	if(name8 == "") 
	{  
	namem8="Please enter name\n";	
	document.getElementById('name8').style.border = "2px solid red";
	document.getElementById("name8").focus();
	}
	else{ 
	var namem8="";	
	document.getElementById('name8').style.border = "";
	}
	
	if(phone8 == "") 
	{  
	phonem8="Please enter phone no\n";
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
	genderm8="Please choose gender\n";	
	}
	else{ 
	var genderm8="";	
	document.getElementById('gender8').style.border = "";
	}
	if(address8 == "") 
	{  
	addressm8="Please enter address\n";	
	 document.getElementById('address8').style.border = "2px solid red";
	 document.getElementById("address8").focus();	
	}
	else{ 
	var addressm8="";
	document.getElementById('address8').style.border = "";	
	}
	if(pincode8 == "") 
	{  
	pincodem8="Please enter pincode\n";	
	 document.getElementById('pincode8').style.border = "2px solid red";
		document.getElementById("pincode8").focus();	
	}
	else{ 
	var pincodem8="";
	document.getElementById('pincode8').style.border = "";	
	}
	if(age8 == "") 
	{  
	agem8="Please choose age\n";	
	 document.getElementById('age8').style.border = "2px solid red";
		document.getElementById("age8").focus();	
	}
	else{ 
	var agem8="";
	document.getElementById('age8').style.border = "";	
	}
	if(service8 == "") 
	{  
	servicem8="Please choose service\n";	
	 document.getElementById('service8').style.border = "2px solid red";
		document.getElementById("service8").focus();	
	}
	else{ 
	var servicem8="";
	document.getElementById('service8').style.border = "";	
	}
	if(career_Recaptcha == "") {
		carcatm8="Please verify that you are not a robot\n";	
	}
	else{ 
	var carcatm8="";
	}
	var emailcontent=document.getElementById('email8').value;
	var emailid=/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/;
	if (emailcontent != ""){
	 if (!emailid.test(emailcontent))
		{
			foremail1="1";
			emailm8="Please enter valid email address\n";
		    document.getElementById('email8').style.border = "2px solid red";			
			document.getElementById("email8").focus();
			
		}
		else {
			foremail1="0";
			emailm8= "";
			document.getElementById('email8').style.border = "";
	}
	}
	else {
		foremail1="0";
			emailm8="";
			document.getElementById('email8').style.border = "";
			
	}
	
	var mob = /^[6-9]{1}[0-9]{9}$/;
	
	if (phone8 != ""){
	 if (!mob.test(phone8))
		{
			forphone="1";
			phonevm8="Please enter valid phone no\n";
		    document.getElementById('phone8').style.border = "2px solid red";			
			document.getElementById("phone8").focus();
			
		}
		else {
			forphone="0";
			phonevm8= "";
			document.getElementById('phone8').style.border = "";
	}
	}
	else {
		forphone="0";
			phonevm8="";
			document.getElementById('phone8').style.border = "";
			
	}
	
	if(city8 == "" || name8 == "" ||  phone8 == "" || gender8 == "" || address8 == "" || pincode8 == "" || age8 == "" || service8 == "" || career_Recaptcha == "" || foremail1 == "1" || forphone == "1" )	{
	
		alert(citym8 + namem8 +  phonem8 + phonevm8 + emailm8 + genderm8 + addressm8 + pincodem8 + agem8 + servicem8 + carcatm8);
		
		return false;
		e.preventDefault();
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
		var citym7="Please choose city\n";
		document.getElementById('city7').style.border = "2px solid red";
		document.getElementById("city7").focus();
	}
	else{ 
	var citym7="";
	document.getElementById('city7').style.border = "";
	}
 	if(learner7 == "") 
	{  
	learnerm7="Please choose learner\n";	
	document.getElementById('learner7').style.border = "2px solid red";
	document.getElementById("learner7").focus();
	}
	else{ 
	var learnerm7="";	
	document.getElementById('learner7').style.border = "";
	}
	if(name7 == "") 
	{  
	namem7="Please enter name\n";	
	document.getElementById('name7').style.border = "2px solid red";
	document.getElementById("name7").focus();
	}
	else{ 
	var namem7="";	
	document.getElementById('name7').style.border = "";
	}
	if(phone7 == "") 
	{  
	phonem7="Please enter phone no\n";
		document.getElementById('phone7').style.border = "2px solid red";
		document.getElementById("phone7").focus();	
	}
	else{ 
	var phonem7="";	
	document.getElementById('phone7').style.border = "";
	}
	if(gender7 == "") 
	{  
genderm7="Please choose gender\n";	
        document.getElementById('gender7').style.border = "2px solid red";
		document.getElementById("gender7").focus();	
	
	}
	else{ 
	var genderm7="";	
	document.getElementById('gender7').style.border = "";
	}
	if(address7 == "") 
	{  
	addressm7="Please enter address\n";	
	 document.getElementById('address7').style.border = "2px solid red";
	 document.getElementById("address7").focus();	
	}
	else{ 
	var addressm7="";
	document.getElementById('address7').style.border = "";	
	}
	if(pincode7 == "") 
	{  
	pincodem7="Please enter pincode\n";	
	 document.getElementById('pincode7').style.border = "2px solid red";
		document.getElementById("pincode7").focus();	
	}
	else{ 
	var pincodem7="";
	document.getElementById('pincode7').style.border = "";	
	}
	if(qualification7 == "") 
	{  
	qualificationm7="Please choose qualification\n";	
	 document.getElementById('qualification7').style.border = "2px solid red";
		document.getElementById("qualification7").focus();	
	}
	else{ 
	var qualificationm7="";
	document.getElementById('qualification7').style.border = "";	
	}
	if(music7 == "") 
	{  
	musicm7="Please choose music\n";	
	 document.getElementById('music7').style.border = "2px solid red";
		document.getElementById("music7").focus();	
	}
	else{ 
	var musicm7="";
	document.getElementById('music7').style.border = "";	
	}
	if(focus7 == "") 
	{  
	focusm7="Please choose focus\n";	
	 document.getElementById('focus7').style.border = "2px solid red";
		document.getElementById("focus7").focus();	
	}
	else{ 
	var focusm7="";
	document.getElementById('focus7').style.border = "";	
	}
	if(music_Recaptcha == "") {
		muscatm8="Please verify that you are not a robot\n";	
	}
	else{ 
	var muscatm8="";
	}
	var emailcontent=document.getElementById('email7').value;
	var emailid=/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/;
	if (emailcontent != ""){
	 if (!emailid.test(emailcontent))
		{
			foremail1="1";
			emailm7="Please enter valid email address\n";
		    document.getElementById('email7').style.border = "2px solid red";			
			document.getElementById("email7").focus();
			
		}
		else {
			foremail1="0";
			emailm7= "";
			document.getElementById('email7').style.border = "";
	}
	}
	else {
		foremail1="0";
			emailm7="";
			document.getElementById('email7').style.border = "";
			
	}
	var mob = /^[6-9]{1}[0-9]{9}$/;
	
	if (phone7 != ""){
	 if (!mob.test(phone7))
		{
			forphone="1";
			phonevm7="Please enter valid phone no\n";
		    document.getElementById('phone7').style.border = "2px solid red";			
			document.getElementById("phone7").focus();
			
		}
		else {
			forphone="0";
			phonevm7= "";
			document.getElementById('phone7').style.border = "";
	}
	}
	else {
		forphone="0";
			phonevm7="";
			document.getElementById('phone7').style.border = "";
			
	}
	
	
	if(city7 == "" || learner7 == "" || name7 == "" || phone7 == "" || gender7 == "" || address7 == "" || pincode7 == "" || qualification7 == "" || music7 == "" || focus7 == "" || music_Recaptcha == "" || foremail1 == "1" || forphone == "1" )	{
	
		alert(citym7 + learnerm7 + namem7 +  phonem7  +  phonevm7 + emailm7 + genderm7 + addressm7 + pincodem7 + qualificationm7 + musicm7 + focusm7 + muscatm8);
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
		var citym6="Please choose city\n";
		document.getElementById('city6').style.border = "2px solid red";
		document.getElementById("city6").focus();
	}
	else{ 
	var citym6="";
	document.getElementById('city6').style.border = "";
	}
 	if(learner6 == "") 
	{  
	learnerm6="Please choose learner\n";	
	document.getElementById('learner6').style.border = "2px solid red";
	document.getElementById("learner6").focus();
	}
	else{ 
	var learnerm6="";	
	document.getElementById('learner6').style.border = "";
	}
	if(name6 == "") 
	{  
	namem6="Please enter name\n";	
	document.getElementById('name6').style.border = "2px solid red";
	document.getElementById("name6").focus();
	}
	else{ 
	var namem6="";	
	document.getElementById('name6').style.border = "";
	}
	if(phone6 == "") 
	{  
	phonem6="Please enter phone no\n";
		document.getElementById('phone6').style.border = "2px solid red";
		document.getElementById("phone6").focus();	
	}
	else{ 
	var phonem6="";	
	document.getElementById('phone6').style.border = "";
	}
	if(address6 == "") 
	{  
	addressm6="Please enter address\n";	
	 document.getElementById('address6').style.border = "2px solid red";
	 document.getElementById("address6").focus();	
	}
	else{ 
	var addressm6="";
	document.getElementById('address6').style.border = "";	
	}
	if(pincode6 == "") 
	{  
	pincodem6="Please enter pincode\n";	
	 document.getElementById('pincode6').style.border = "2px solid red";
		document.getElementById("pincode6").focus();	
	}
	else{ 
	var pincodem6="";
	document.getElementById('pincode6').style.border = "";	
	}
	if(gender6 == "") 
	{  
genderm6="Please choose gender\n";	
        document.getElementById('gender6').style.border = "2px solid red";
		document.getElementById("gender6").focus();	
	
	}
	else{ 
	var genderm6="";	
	document.getElementById('gender6').style.border = "";
	}
	
	if(age6 == "") 
	{  
	agem6="Please choose age\n";	
	 document.getElementById('age6').style.border = "2px solid red";
		document.getElementById("age6").focus();	
	}
	else{ 
	var agem6="";
	document.getElementById('age6').style.border = "";	
	}
	if(course6 == "") 
	{  
	coursem6="Please choose course\n";	
	 document.getElementById('course6').style.border = "2px solid red";
		document.getElementById("course6").focus();	
	}
	else{ 
	var coursem6="";
	document.getElementById('course6').style.border = "";	
	}
	
	if(child_Recaptcha == "") {
		chicatm8="Please verify that you are not a robot\n";	
	}
	else{ 
	var chicatm8="";
	}
	var emailcontent=document.getElementById('email6').value;
	var emailid=/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/;
	if (emailcontent != ""){
	 if (!emailid.test(emailcontent))
		{
			foremail1="1";
			emailm6="Please enter valid email address\n";
		    document.getElementById('email6').style.border = "2px solid red";			
			document.getElementById("email6").focus();
			
		}
		else {
			foremail1="0";
			emailm6= "";
			document.getElementById('email6').style.border = "";
	}
	}
	else {
		foremail1="0";
			emailm6="";
			document.getElementById('email6').style.border = "";
			
	}
	
		var mob = /^[6-9]{1}[0-9]{9}$/;
	
	if (phone6 != ""){
	 if (!mob.test(phone6))
		{
			forphone="1";
			phonevm6="Please enter valid phone no\n";
		    document.getElementById('phone6').style.border = "2px solid red";			
			document.getElementById("phone6").focus();
			
		}
		else {
			forphone="0";
			phonevm6= "";
			document.getElementById('phone6').style.border = "";
	}
	}
	else {
		forphone="0";
			phonevm6="";
			document.getElementById('phone6').style.border = "";
			
	}
	
	if(city6 == "" || learner6 == "" || name6 == "" || phone6 == "" || gender6 == "" || address6 == "" || pincode6 == "" || age6 == "" || course6 == "" ||  child_Recaptcha == "" || foremail1 == "1" || forphone == "1")	{
		
			
		
		alert(citym6 + learnerm6 + namem6 + phonem6 + phonevm6 + emailm6 + genderm6 + addressm6 + pincodem6 + agem6 + coursem6 + chicatm8 );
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
		var citym5="Please choose city\n";
		document.getElementById('city5').style.border = "2px solid red";
		document.getElementById("city5").focus();
	}
	else{ 
	var citym5="";
	document.getElementById('city5').style.border = "";
	}
 	if(learner5 == "") 
	{  
	learnerm5="Please choose learner\n";	
	document.getElementById('learner5').style.border = "2px solid red";
	document.getElementById("learner5").focus();
	}
	else{ 
	var learnerm5="";	
	document.getElementById('learner5').style.border = "";
	}
	if(name5 == "") 
	{  
	namem5="Please enter name\n";	
	document.getElementById('name5').style.border = "2px solid red";
	document.getElementById("name5").focus();
	}
	else{ 
	var namem5="";	
	document.getElementById('name5').style.border = "";
	}
	if(phone5 == "") 
	{  
	phonem5="Please enter phone no\n";
		document.getElementById('phone5').style.border = "2px solid red";
		document.getElementById("phone5").focus();	
	}
	else{ 
	var phonem5="";	
	document.getElementById('phone5').style.border = "";
	}
	if(address5 == "") 
	{  
	addressm5="Please enter address\n";	
	 document.getElementById('address5').style.border = "2px solid red";
	 document.getElementById("address5").focus();	
	}
	else{ 
	var addressm5="";
	document.getElementById('address5').style.border = "";	
	}
	if(pincode5 == "") 
	{  
	pincodem5="Please enter pincode\n";	
	 document.getElementById('pincode5').style.border = "2px solid red";
		document.getElementById("pincode5").focus();	
	}
	else{ 
	var pincodem5="";
	document.getElementById('pincode5').style.border = "";	
	}
	if(gender5 == "") 
	{  
genderm5="Please choose gender\n";	
        document.getElementById('gender5').style.border = "2px solid red";
		document.getElementById("gender5").focus();	
	
	}
	else{ 
	var genderm5="";	
	document.getElementById('gender5').style.border = "";
	}
	
	if(age5 == "") 
	{  
	agem5="Please choose age\n";	
	 document.getElementById('age5').style.border = "2px solid red";
		document.getElementById("age5").focus();	
	}
	else{ 
	var agem5="";
	document.getElementById('age5').style.border = "";	
	}
	if(course5 == "") 
	{  
	coursem5="Please choose course\n";	
	 document.getElementById('course5').style.border = "2px solid red";
		document.getElementById("course5").focus();	
	}
	else{ 
	var coursem5="";
	document.getElementById('course5').style.border = "";	
	}
	
	if(language_Recaptcha == "") {
		lancatm5="Please verify that you are not a robot\n";	
	}
	else{ 
	var lancatm5="";
	}
	var emailcontent=document.getElementById('email5').value;
	var emailid=/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/;
	if (emailcontent != ""){
	 if (!emailid.test(emailcontent))
		{
			foremail1="1";
			emailm5="Please enter valid email address\n";
		    document.getElementById('email5').style.border = "2px solid red";			
			document.getElementById("email5").focus();
			
		}
		else {
			foremail1="0";
			emailm5= "";
			document.getElementById('email5').style.border = "";
	}
	}
	else {
		foremail1="0";
			emailm5="";
			document.getElementById('email5').style.border = "";
			
	}
	var mob = /^[6-9]{1}[0-9]{9}$/;
	
	if (phone5 != ""){
	 if (!mob.test(phone5))
		{
			forphone="1";
			phonevm5="Please enter valid phone no\n";
		    document.getElementById('phone5').style.border = "2px solid red";			
			document.getElementById("phone5").focus();
			
		}
		else {
			forphone="0";
			phonevm5= "";
			document.getElementById('phone5').style.border = "";
	}
	}
	else {
		forphone="0";
			phonevm5="";
			document.getElementById('phone5').style.border = "";
			
	}
	
if(city5 == "" || learner5 == "" || name5 == "" || phone5 == "" || gender5 == "" || address5 == "" || pincode5 == "" || age5 == "" || course5 == "" ||  language_Recaptcha == "" || foremail1 == "1" || forphone == "1")	{

		alert(citym5 + learnerm5 + namem5 +  phonem5 + phonevm5 + emailm5 + genderm5 + addressm5 + pincodem5 + agem5 + coursem5 + lancatm5 );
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
		var citym4="Please choose city\n";
		document.getElementById('city4').style.border = "2px solid red";
		document.getElementById("city4").focus();
	}
	else{ 
	var citym4="";
	document.getElementById('city4').style.border = "";
	}
 	if(learner4 == "") 
	{  
	learnerm4="Please choose learner\n";	
	document.getElementById('learner4').style.border = "2px solid red";
	document.getElementById("learner4").focus();
	}
	else{ 
	var learnerm4="";	
	document.getElementById('learner4').style.border = "";
	}
	if(name4 == "") 
	{  
	namem4="Please enter name\n";	
	document.getElementById('name4').style.border = "2px solid red";
	document.getElementById("name4").focus();
	}
	else{ 
	var namem4="";	
	document.getElementById('name4').style.border = "";
	}
	if(phone4 == "") 
	{  
	phonem4="Please enter phone no\n";
		document.getElementById('phone4').style.border = "2px solid red";
		document.getElementById("phone4").focus();	
	}
	else{ 
	var phonem4="";	
	document.getElementById('phone4').style.border = "";
	}
	
	if(address4 == "") 
	{  
	addressm4="Please enter address\n";	
	 document.getElementById('address4').style.border = "2px solid red";
	 document.getElementById("address4").focus();	
	}
	else{ 
	var addressm4="";
	document.getElementById('address4').style.border = "";	
	}
	if(pincode4 == "") 
	{  
	pincodem4="Please enter pincode\n";	
	 document.getElementById('pincode4').style.border = "2px solid red";
		document.getElementById("pincode4").focus();	
	}
	else{ 
	var pincodem4="";
	document.getElementById('pincode4').style.border = "";	
	}
	if(gender4 == "") 
	{  
genderm4="Please choose gender\n";	
        document.getElementById('gender4').style.border = "2px solid red";
		document.getElementById("gender4").focus();	
	
	}
	else{ 
	var genderm4="";	
	document.getElementById('gender4').style.border = "";
	}
	
	if(qualification4 == "") 
	{  
	qualificationm4="Please choose age\n";	
	 document.getElementById('qualification4').style.border = "2px solid red";
		document.getElementById("qualification4").focus();	
	}
	else{ 
	var qualificationm4="";
	document.getElementById('qualification4').style.border = "";	
	}
	if(course4 == "") 
	{  
	coursem4="Please choose course\n";	
	 document.getElementById('course4').style.border = "2px solid red";
		document.getElementById("course4").focus();	
	}
	else{ 
	var coursem4="";
	document.getElementById('course4').style.border = "";	
	}
	
	if(international_Recaptcha == "") {
		intcatm4="Please verify that you are not a robot\n";	
	}
	else{ 
	var intcatm4="";
	}
	var emailcontent=document.getElementById('email4').value;
	var emailid=/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/;
	if (emailcontent != ""){
	 if (!emailid.test(emailcontent))
		{
			foremail1="1";
			emailm4="Please enter valid email address\n";
		    document.getElementById('email4').style.border = "2px solid red";			
			document.getElementById("email4").focus();
			
		}
		else {
			foremail1="0";
			emailm4= "";
			document.getElementById('email4').style.border = "";
	}
	}
	else {
		foremail1="0";
			emailm4="";
			document.getElementById('email4').style.border = "";
			
	}
	var mob = /^[6-9]{1}[0-9]{9}$/;
	
	if (phone4 != ""){
	 if (!mob.test(phone4))
		{
			forphone="1";
			phonevm4="Please enter valid phone no\n";
		    document.getElementById('phone4').style.border = "2px solid red";			
			document.getElementById("phone4").focus();
			
		}
		else {
			forphone="0";
			phonevm4= "";
			document.getElementById('phone4').style.border = "";
	}
	}
	else {
		forphone="0";
			phonevm4="";
			document.getElementById('phone4').style.border = "";
			
	}
	
	if(city4 == "" || learner4 == "" || name4 == "" || phone4 == "" ||  gender4 == "" || address4 == "" || pincode4 == "" || qualification4 == "" || course4 == "" ||  international_Recaptcha == "" || foremail1 == "1" || forphone == "1" )	{
		
	 
	
		alert(citym4 + learnerm4 + namem4 +  phonem4 + phonevm4 + emailm4 + genderm4 + addressm4 + pincodem4 + qualificationm4 + coursem4 + intcatm4 );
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
		var citym3="Please choose city\n";
		document.getElementById('city3').style.border = "2px solid red";
		document.getElementById("city3").focus();
	}
	else{ 
	var citym3="";
	document.getElementById('city3').style.border = "";
	}
 	if(learner3 == "") 
	{  
	learnerm3="Please choose learner\n";	
	document.getElementById('learner3').style.border = "2px solid red";
	document.getElementById("learner3").focus();
	}
	else{ 
	var learnerm3="";	
	document.getElementById('learner3').style.border = "";
	}
	if(name3 == "") 
	{  
	namem3="Please enter name\n";	
	document.getElementById('name3').style.border = "2px solid red";
	document.getElementById("name3").focus();
	}
	else{ 
	var namem3="";	
	document.getElementById('name3').style.border = "";
	}
	if(phone3 == "") 
	{  
	phonem3="Please enter phone no\n";
		document.getElementById('phone3').style.border = "2px solid red";
		document.getElementById("phone3").focus();	
	}
	else{ 
	var phonem3="";	
	document.getElementById('phone3').style.border = "";
	}
	if(address3 == "") 
	{  
	addressm3="Please enter address\n";	
	 document.getElementById('address3').style.border = "2px solid red";
	 document.getElementById("address3").focus();	
	}
	else{ 
	var addressm3="";
	document.getElementById('address3').style.border = "";	
	}
	if(pincode3 == "") 
	{  
	pincodem3="Please enter pincode\n";	
	 document.getElementById('pincode3').style.border = "2px solid red";
		document.getElementById("pincode3").focus();	
	}
	else{ 
	var pincodem3="";
	document.getElementById('pincode3').style.border = "";	
	}
	if(gender3 == "") 
	{  
genderm3="Please choose gender\n";	
        document.getElementById('gender3').style.border = "2px solid red";
		document.getElementById("gender3").focus();	
	
	}
	else{ 
	var genderm3="";	
	document.getElementById('gender3').style.border = "";
	}
	

	if(course3 == "") 
	{  
	coursem3="Please choose course\n";	
	 document.getElementById('course3').style.border = "2px solid red";
		document.getElementById("course3").focus();	
	}
	else{ 
	var coursem3="";
	document.getElementById('course3').style.border = "";	
	}
	
	if(entrance_Recaptcha == "") {
		entcatm3="Please verify that you are not a robot\n";	
	}
	else{ 
	var entcatm3="";
	}
	var emailcontent=document.getElementById('email3').value;
	var emailid=/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/;
	if (emailcontent != ""){
	 if (!emailid.test(emailcontent))
		{
			foremail1="1";
			emailm3="Please enter valid email address\n";
		    document.getElementById('email3').style.border = "2px solid red";			
			document.getElementById("email3").focus();
			
		}
		else {
			foremail1="0";
			emailm3= "";
			document.getElementById('email3').style.border = "";
	}
	}
	else {
		foremail1="0";
			emailm3="";
			document.getElementById('email3').style.border = "";
			
	}
	
		var mob = /^[6-9]{1}[0-9]{9}$/;
	
	if (phone3 != ""){
	 if (!mob.test(phone3))
		{
			forphone="1";
			phonevm3="Please enter valid phone no\n";
		    document.getElementById('phone3').style.border = "2px solid red";			
			document.getElementById("phone3").focus();
			
		}
		else {
			forphone="0";
			phonevm3= "";
			document.getElementById('phone3').style.border = "";
	}
	}
	else {
		forphone="0";
			phonevm3="";
			document.getElementById('phone3').style.border = "";
			
	}
	
	if(city3 == "" || learner3 == "" || name3 == "" || phone3 == "" || gender3 == "" || address3 == "" || pincode3 == "" ||  course3 == "" ||  entrance_Recaptcha == "" || foremail1 == "1" || forphone == "1" )	{
	
		
		alert(citym3 + learnerm3 + namem3 +  phonem3 + phonevm3 + emailm3 + genderm3 + addressm3 + pincodem3  + coursem3 + entcatm3 );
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
		var citym2="Please choose city\n";
		document.getElementById('city2').style.border = "2px solid red";
		document.getElementById("city2").focus();
	}
	else{ 
	var citym2="";
	document.getElementById('city2').style.border = "";
	}
 	if(learner2 == "") 
	{  
	learnerm2="Please choose learner\n";	
	document.getElementById('learner2').style.border = "2px solid red";
	document.getElementById("learner2").focus();
	}
	else{ 
	var learnerm2="";	
	document.getElementById('learner2').style.border = "";
	}
	if(name2 == "") 
	{  
	namem2="Please enter name\n";	
	document.getElementById('name2').style.border = "2px solid red";
	document.getElementById("name2").focus();
	}
	else{ 
	var namem2="";	
	document.getElementById('name2').style.border = "";
	}
	if(phone2 == "") 
	{  
	phonem2="Please enter phone no\n";
		document.getElementById('phone2').style.border = "2px solid red";
		document.getElementById("phone2").focus();	
	}
	else{ 
	var phonem2="";	
	document.getElementById('phone2').style.border = "";
	}
	if(address2 == "") 
	{  
	addressm2="Please enter address\n";	
	 document.getElementById('address2').style.border = "2px solid red";
	 document.getElementById("address2").focus();	
	}
	else{ 
	var addressm2="";
	document.getElementById('address2').style.border = "";	
	}
	if(pincode2 == "") 
	{  
	pincodem2="Please enter pincode\n";	
	 document.getElementById('pincode2').style.border = "2px solid red";
		document.getElementById("pincode2").focus();	
	}
	else{ 
	var pincodem2="";
	document.getElementById('pincode2').style.border = "";	
	}
	if(gender2 == "") 
	{  
		genderm2="Please choose gender\n";	
        document.getElementById('gender2').style.border = "2px solid red";
		document.getElementById("gender2").focus();	
	
	}
	else{ 
	var genderm2="";	
	document.getElementById('gender2').style.border = "";
	}
	
	if(qualification2 == "") 
	{  
	qualificationm2="Please choose qualification\n";	
	 document.getElementById('qualification2').style.border = "2px solid red";
		document.getElementById("qualification2").focus();	
	}
	else{ 
	var qualificationm2="";
	document.getElementById('qualification2').style.border = "";	
	}
	if(department2 == "") 
	{  
	departmentm2="Please choose department\n";	
	 document.getElementById('department2').style.border = "2px solid red";
		document.getElementById("department2").focus();	
	}
	else{ 
	var departmentm2="";
	document.getElementById('department2').style.border = "";	
	}
	if(focus2 == "") 
	{  
	focusm2="Please choose focus\n";	
	 document.getElementById('focus2').style.border = "2px solid red";
		document.getElementById("focus2").focus();	
	}
	else{ 
	var focusm2="";
	document.getElementById('focus2').style.border = "";	
	}
	
	
	if(college_Recaptcha == "") {
		collcatm2="Please verify that you are not a robot\n";	
	}
	else{ 
	var collcatm2="";
	}
	var emailcontent=document.getElementById('email2').value;
	var emailid=/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/;
	if (emailcontent != ""){
	 if (!emailid.test(emailcontent))
		{
			foremail1="1";
			emailm2="Please enter valid email address\n";
		    document.getElementById('email2').style.border = "2px solid red";			
			document.getElementById("email2").focus();
			
		}
		else {
			foremail1="0";
			emailm2= "";
			document.getElementById('email2').style.border = "";
	}
	}
	else {
		foremail1="0";
			emailm2="";
			document.getElementById('email2').style.border = "";
			
	}
	
		var mob = /^[6-9]{1}[0-9]{9}$/;
	
	if (phone2 != ""){
	 if (!mob.test(phone2))
		{
			forphone="1";
			phonevm2="Please enter valid phone no\n";
		    document.getElementById('phone2').style.border = "2px solid red";			
			document.getElementById("phone2").focus();
			
		}
		else {
			forphone="0";
			phonevm2= "";
			document.getElementById('phone2').style.border = "";
	}
	}
	else {
			forphone="0";
			phonevm2="";
			document.getElementById('phone2').style.border = "";
			
	}
	
	if(city2 == "" || learner2 == "" || name2 == "" || phone2 == "" || gender2 == "" || address2 == "" || pincode2 == "" || qualification2 == "" || department2 == "" || focus2 == ""  ||  college_Recaptcha == "" || foremail1 == "1" || forphone == "1" )	{

		
		alert(citym2 + learnerm2 + namem2 +  phonem2 + phonevm2 + emailm2 + genderm2 + addressm2 + pincodem2  + qualificationm2 + departmentm2  + focusm2 + collcatm2 );
		e.preventDefault();
		return false;
	}
	   return true;
 });

  $('#apply_submit2').click(function(e) { 
    city1 = document.getElementById('city1').value; 
	 learners1 = document.getElementById('learners1').value; 
	  parent_name1 = document.getElementById('parent_name1').value; 
	 parent_mob1 = document.getElementById('parent_mob1').value; 
	  stud_name1 = document.getElementById('stud_name1').value; 
	 gender1 = document.getElementById('gender1').value; 
	if(city1 == "") {  
		var citym1="Please choose city\n";
		document.getElementById('city1').style.border = "2px solid red";
		document.getElementById("city1").focus();
	}
	else{ 
	var citym1="";
	document.getElementById('city1').style.border = "";
	}
	
	if(learners1 == "") {  
		var learnerm1="Please choose learner\n";
		document.getElementById('learners1').style.border = "2px solid red";
		document.getElementById("learners1").focus();
	}
	else{ 
	var learnerm1="";
	document.getElementById('learners1').style.border = "";
	}
	if(parent_name1 == "") 
	{  
	parent_namem1="Please enter parent name\n";	
	document.getElementById('parent_name1').style.border = "2px solid red";
	document.getElementById("parent_name1").focus();
	}
	else{ 
	var parent_namem1="";	
	document.getElementById('parent_name1').style.border = "";
	}
	if(parent_mob1 == "") 
	{  
	parent_mobm1="Please enter parent phone no\n";
		document.getElementById('parent_mob1').style.border = "2px solid red";
		document.getElementById("parent_mob1").focus();	
	}
	else{ 
	var parent_mobm1="";	
	document.getElementById('parent_mob1').style.border = "";
	}
	if(stud_name1 == "") 
	{  
	stud_namem1="Please enter name\n";	
	 document.getElementById('stud_name1').style.border = "2px solid red";
	 document.getElementById("stud_name1").focus();	
	}
	else{ 
	var stud_namem1="";
	document.getElementById('stud_name1').style.border = "";	
	}
	if(gender1 == "") 
	{  
	genderm1="Please choose gender\n";	
        document.getElementById('gender1').style.border = "2px solid red";
		document.getElementById("gender1").focus();	
	
	}
	else{ 
	var genderm1="";	
	document.getElementById('gender1').style.border = "";
	}
	var emailcontent=document.getElementById('parent_email1').value;
	var emailid=/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/;
	if (emailcontent != ""){
	 if (!emailid.test(emailcontent))
		{
			foremail1="1";
			emailm1="Please enter valid email address\n";
		    document.getElementById('parent_email1').style.border = "2px solid red";			
			document.getElementById("parent_email1").focus();
			
		}
		else {
			foremail1="0";
			emailm1= "";
			document.getElementById('parent_email1').style.border = "";
	}
	}
	else {
		foremail1="0";
			emailm1="";
			document.getElementById('parent_email1').style.border = "";
			
	}
	
		var mob = /^[6-9]{1}[0-9]{9}$/;
	
	if (parent_mob1!= ""){
	 if (!mob.test(parent_mob1))
		{
			forphone="1";
			phonevm1="Please enter valid phone no\n";
		    document.getElementById('parent_mob1').style.border = "2px solid red";			
			document.getElementById("parent_mob1").focus();
			
		}
		else {
			forphone="0";
			phonevm1= "";
			document.getElementById('parent_mob1').style.border = "";
	}
	}
	else {
		forphone="0";
			phonevm1="";
			document.getElementById('parent_mob1').style.border = "";
			
	}
	
	if(city1 == "" || learners1 == "" || parent_name1 == "" || parent_mob1 == "" || stud_name1 == "" || gender1 == "" || foremail1 == "1" || forphone == "1")	{
		
		
		alert(citym1 + learnerm1 + parent_namem1 + emailm1 + parent_mobm1 + phonevm1 + stud_namem1 + genderm1  );
		e.preventDefault();
		return false;
	}
	 $("#id1").css('display', 'none');
        e.preventDefault();
	    $("#id2").css('display', 'block');
 });
 
 $('#school_submit').click(function(e) { 
 syllabus1=document.getElementById('syllabus1').value;
	marks1 = document.getElementById('marks1').value;
	class1 = document.getElementById('class1').value; 
	address1 = document.getElementById('address1').value; 
	pincode1 = document.getElementById('pincode1').value; 
	subject1 = document.getElementById('subject1').value;
	about_stud1 = document.getElementById('about_stud1').value; 
	focus1 = document.getElementById('focus1').value; 	
	duration1 = document.getElementById('duration1').value; 
	days1 = document.getElementById('days1').value; 
	time1=document.getElementById('time1').value;
	tutor1 = document.getElementById('tutor1').value; 
	school_Recaptcha=document.getElementById('school_Recaptcha').value;
	if(syllabus1 == "") 
	{  
	syllabusm1="Please choose syllabus\n";	
	 document.getElementById('syllabus1').style.border = "2px solid red";
		document.getElementById("syllabus1").focus();	
	}
	else{ 
	var syllabusm1="";
	document.getElementById('syllabus1').style.border = "";	
	}
	
	if(marks1 == "") 
	{  
	marksm1="Please choose marks\n";	
	 document.getElementById('marks1').style.border = "2px solid red";
		document.getElementById("marks1").focus();	
	}
	else{ 
	var marksm1="";
	document.getElementById('marks1').style.border = "";	
	}
	if(class1 == "") 
	{  
	classm1="Please choose class\n";	
	 document.getElementById('class1').style.border = "2px solid red";
		document.getElementById("class1").focus();	
	}
	else{ 
	var classm1="";
	document.getElementById('class1').style.border = "";	
	}
	if(address1 == "") 
	{  
	addressm1="Please enter address\n";	
	 document.getElementById('address1').style.border = "2px solid red";
		document.getElementById("address1").focus();	
	}
	else{ 
	var addressm1="";
	document.getElementById('address1').style.border = "";	
	}
	if(pincode1 == "") 
	{  
	pincodem1="Please enter pincode\n";	
	 document.getElementById('pincode1').style.border = "2px solid red";
	 document.getElementById("pincode1").focus();	
	}
	else{ 
	var pincodem1="";
	document.getElementById('pincode1').style.border = "";	
	}
	if(subject1 == "") 
	{  
	subjectm1="Please choose subject\n";	
	 document.getElementById('subject1').style.border = "2px solid red";
	 document.getElementById("subject1").focus();	
	}
	else{ 
	var subjectm1="";
	document.getElementById('subject1').style.border = "";	
	}
	if(about_stud1 == "") 
	{  
	about_studm1="Please choose about student\n";	
	 document.getElementById('about_stud1').style.border = "2px solid red";
	 document.getElementById("about_stud1").focus();	
	}
	else{ 
	var about_studm1="";
	document.getElementById('about_stud1').style.border = "";	
	}
	if(focus1 == "") 
	{  
	focusm1="Please choose focus\n";	
	 document.getElementById('focus1').style.border = "2px solid red";
	 document.getElementById("focus1").focus();	
	}
	else{ 
	var focusm1="";
	document.getElementById('focus1').style.border = "";	
	}
	if(duration1 == "") 
	{  
	durationm1="Please choose duration\n";	
	 document.getElementById('duration1').style.border = "2px solid red";
	 document.getElementById("duration1").focus();	
	}
	else{ 
	var durationm1="";
	document.getElementById('duration1').style.border = "";	
	}
	if(days1 == "") 
	{  
	daym1="Please choose day\n";	
	 document.getElementById('days1').style.border = "2px solid red";
	 document.getElementById("days1").focus();	
	}
	else{ 
	var daym1="";
	document.getElementById('days1').style.border = "";	
	}
	if(time1 == "") 
	{  
	timem1="Please choose time preference\n";	
	 document.getElementById('time1').style.border = "2px solid red";
	 document.getElementById("time1").focus();	
	}
	else{ 
	var timem1="";
	document.getElementById('time1').style.border = "";	
	}
	if(tutor1 == "") 
	{  
	tutorm1="Please choose tutor\n";	
	 document.getElementById('tutor1').style.border = "2px solid red";
	 document.getElementById("tutor1").focus();	
	}
	else{ 
	var tutorm1="";
	document.getElementById('tutor1').style.border = "";	
	}
	
	if(school_Recaptcha == "") {
		sclcatm2="Please verify that you are not a robot\n";	
	}
	else{ 
	var sclcatm2="";
	}

		
 if(class1 == "" || syllabus1 == "" || marks1 == "" || address1 == "" || pincode1 == "" || subject1 == "" || about_stud1 == "" || focus1 == "" || duration1 == "" || days1 == "" || time1 == "" || tutor1 == "" || school_Recaptcha == "" )	{
		alert(classm1 + syllabusm1 + marksm1 + addressm1 + pincodem1 + subjectm1 + about_studm1 + focusm1 + durationm1 + daym1 + timem1 + tutorm1 + sclcatm2);
		
		return false;
		e.preventDefault();
	}
	return true; 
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