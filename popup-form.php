<?php 
include('lib/config.php');
include('includes/html.php');
?>
<!-- Add fancyBox -->
<style>
.banners-details{background:#638a2e !important;}
</style>
<?
$res_marks=$db_cms->select_query_with_rows("select * from $table_marks");
$res_time=$db_cms->select_query_with_rows("select * from $table_time");
$res_classes=$db_cms->select_query_with_rows("select * from $table_classes where type='school' ");
$res_syallbus=$db_cms->select_query_with_rows("select * from $table_syllabus");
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
				<!----------------School Coaching Form End-------------------->		
			
				<form name="form_1" method="post" action="popup_mail.php" id="form_1" enctype="multipart/form-data"  >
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
                              <select  class="form-info"id="city1" name="city1" style="color:#a79c9c;"> 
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
                                 <input name="parent_mob1" type="text"  id="parent_mob1"  class="inp_box"  Placeholder="Phone Number" />
                            </label>
						</div>
						<div class="section col-xs-6">
                            <label class="field prepend-icon">
                                 <input name="parent_alt_mob1" type="text"   id="parent_alt_mob1"  class="inp_box"  Placeholder="Alternative Phone Number" />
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
                                     	<option value="<? echo $res_syallbus['web_id']?>"><? echo $res_syallbus['syllabus']; ?> </option>
										
								<?}?>
								</select>
                            </label>
						</div>
						<div class="section col-xs-6">
                            <label class="field prepend-icon">
                                <select name="marks1" id="marks1"  class="selectpicker" style="color:#a79c9c;" >
								<option value="">  Marks Obtained  </option>
                                <? foreach($res_marks as $res_marks){?>
                                  <option value="<? echo $res_marks['web_id']?>" ><? echo $res_marks['marks']; ?> </option>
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
						<div class="clear"></div>
						<input type="hidden" id="website_school" name="website_school"/>
						  <div class="clear"></div>
						 <div class="form-footer right">
                        <button id="apply_submit" class="btn btn-border green-4 btn-small btn-xround open2 bn"  >Prev </button>
						<input type="submit" name="school_submit" value="Submit" id="school_submit" class="btn btn-border green-4 btn-small btn-xround bn2"  />
						</div>
						
						</div>
                    </div>
					</form>
					
					<!-- School Coaching form end -->
					 <!---------------College coaching  form start-------------------->				
				<div class="banners-details form2" id="banner_form2" style="display:none;">
                   <div class="smart-forms bmargin">
					<form name="college_form" method="post" action="popup_mail.php" id="college_form" enctype="multipart/form-data"  >
						<div class="section col-xs-12">
                        <label class="field prepend-icon" style="color: #ff8604;font-weight:600;font-size:16px;text-align:center;">
						<h3 class="heading">Coaching for College Students</h3>  
						<font color="white">Kindly Choose the Relevant Options</font>
						</label>
						</div>				<?
				$sql_locate="select * from $table_locate where web_parent = '0' AND status = '0' ";
				$res_locate=$db_cms->select_query_with_rows($sql_locate);
				?>
					<div class="section col-xs-6">
                            <label class="field prepend-icon">
                                <select  class="form-info"id="city2" name="city2" style="color:#a79c9c;"> 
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
                                <select  class="form-info"id="learner2" name="learner2" style="color:#a79c9c;">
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
							<input  type="text" name="phone2" id="phone2"  size="30"  placeholder="Phone Number"/>
                            </label>
						</div>
						<div class="section col-xs-6">
                            <label class="field prepend-icon">
							<input  type="text" name="phone2b" id="phone2b"  size="30"  placeholder="Alternate Phone Number"/>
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
						<input type="hidden" id="website_college" name="website_college"/>
						<div class="clear"></div>
						
                         <div class="form-footer" style="padding-left: 15px;">
						<input type="reset" value="Cancel" class="btn btn-border green-4 btn-small btn-xround" id="cancel2" >
						<input type="submit"value="Submit" class="btn btn-border green-4 btn-small btn-xround" id="college_form_submit" 
						name="college_form_submit">
						</div>
                    </div>
                   </form>
                    </div>
				<!---------------College coaching Form End-------------------->
					 <!---------------Entrance Exam coaching  form start-------------------->				
				<div class="banners-details form3" id="banner_form3" style="display:none;">
                   <div class="smart-forms bmargin">
					<form name="entrance_form" method="post" action="popup_mail.php" id="entrance_form" enctype="multipart/form-data"  >
						<div class="section col-xs-12">
                        <label class="field prepend-icon" style="color: #ff8604;font-weight:600;font-size:16px;text-align:center;">
						<h3 class="heading">Coaching for Entrance Exams</h3>  
						<font color="white">Kindly Choose the Relevant Options</font>
						</label>
						</div>
						<?
				$sql_locate="select * from $table_locate where web_parent = '0' AND status = '0' ";
				$res_locate=$db_cms->select_query_with_rows($sql_locate);
				?>
                      <div class="section col-xs-6">
                            <label class="field prepend-icon">
                                <select  class="form-info"id="city3" name="city3" style="color:#a79c9c;"> 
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
                                <select  class="form-info"id="learner3" name="learner3" style="color:#a79c9c;">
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
							<input  type="text" name="phone3" id="phone3"  size="30"  placeholder="Phone Number"/>
                            </label>
						</div>
						<div class="section col-xs-6">
                            <label class="field prepend-icon">
							<input  type="text" name="phone3b" id="phone3b" size="30"  placeholder="Alternate Phone Number"/>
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
						</div><input type="hidden" id="website_entrance" name="website_entrance"/>
						<div class="clear"></div>
                         <div class="form-footer" style="padding-left: 15px;">
						<input type="reset" value="Cancel" class="btn btn-border green-4 btn-small btn-xround" id="cancel3" >
						<input type="submit"value="Submit" class="btn btn-border green-4 btn-small btn-xround" id="entrance_form_submit" 
						name="entrance_form_submit">
						</div>
                    </div>
                   </form>
                    </div>
				<!---------------Entrance Exam coaching Form End-------------------->		
          
		  <!---------------Child Enrichment Form Start------------------------->
			<div class="banners-details form6" id="banner_form6" style="display:none;">
                   <div class="smart-forms bmargin">
					<form name="child_form" method="post" action="popup_mail.php" id="child_form" enctype="multipart/form-data"  >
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
                                <select  class="form-info"id="city6" name="city6" style="color:#a79c9c;"> 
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
                                <select  class="form-info"id="learner6" name="learner6" style="color:#a79c9c;">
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
							<input  type="text" name="phone6" id="phone6"  size="30"  placeholder="Phone Number"/>
                            </label>
						</div>
						<div class="section col-xs-6">
                            <label class="field prepend-icon">
							<input  type="text" name="phone6b" id="phone6b"  size="30"  placeholder="Alternate Phone Number"/>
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
						</div><input type="hidden" id="website_kids" name="website_kids"/>
						<div class="clear"></div>                         <div class="form-footer" style="padding-left: 15px;">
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
					<form name="language_form" method="post" action="popup_mail.php" id="language_form" enctype="multipart/form-data"  >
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
                                <select  class="form-info"id="city5" name="city5" style="color:#a79c9c;"> 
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
                                <select  class="form-info"id="learner5" name="learner5" style="color:#a79c9c;">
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
							<input  type="text" name="phone5" id="phone5"  size="30"  placeholder="Phone Number"/>
                            </label>
						</div>
						<div class="section col-xs-6">
                            <label class="field prepend-icon">
							<input  type="text" name="phone5b" id="phone5b"  size="30"  placeholder="Alternate Phone Number"/>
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
						</div><input type="hidden" id="website_language" name="website_language"/>
						<div class="clear"></div>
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
					<form name="international_form" method="post" action="popup_mail.php" id="international_form" enctype="multipart/form-data"  >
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
                                <select  class="form-info"id="city4" name="city4" style="color:#a79c9c;"> 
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
                                <select  class="form-info"id="learner4" name="learner4" style="color:#a79c9c;">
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
							<input  type="text" name="phone4" id="phone4"  size="30"  placeholder="Phone Number"/>
                            </label>
						</div>
						<div class="section col-xs-6">
                            <label class="field prepend-icon">
							<input  type="text" name="phone4b" id="phone4b"  size="30"  placeholder="Alternate Phone Number"/>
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
						</div><input type="hidden" id="website_inter" name="website_inter"/>
						<div class="clear"></div>
                         <div class="form-footer" style="padding-left: 15px;">
						<input type="reset" value="Cancel" class="btn btn-border green-4 btn-small btn-xround" id="cancel4" >
						<input type="submit"value="Submit" class="btn btn-border green-4 btn-small btn-xround" id="international_form_submit" 
						name="international_form_submit">
						</div>
                    </div>
                   </form>
                    </div>
				<!---------------International Exams Coaching Form End-------------------->	
				
					
				<!---------------Music coaching Form Start------------------------->
				<div class="banners-details form7" id="banner_form7" style="display:none;">
                   <div class="smart-forms bmargin">
					<form name="music_form" method="post" action="popup_mail.php" id="music_form" enctype="multipart/form-data"  >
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
                                <select  class="form-info"id="city7" name="city7" style="color:#a79c9c;"> 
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
                                <select  class="form-info"id="learner7" name="learner7" style="color:#a79c9c;">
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
							<input  type="text" name="phone7" id="phone7"  size="30"  placeholder="Phone Number"/>
                            </label>
						</div>
						<div class="section col-xs-6">
                            <label class="field prepend-icon">
							<input  type="text" name="phone7b" id="phone7b"  size="30"  placeholder="Alternate Phone Number"/>
                            </label>
						</div>
						
							<div class="clear"></div>
						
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
							<div class="clear"></div>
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
						<input type="hidden" id="website_music" name="website_music"/>
						<div class="form-footer" style="padding-left: 15px;">
						<input type="reset" value="Cancel" class="btn btn-border green-4 btn-small btn-xround" id="cancel7">
						<input type="submit"value="Submit" class="btn btn-border green-4 btn-small btn-xround" id="music_form_submit" 
						name="music_form_submit">
						</div>
                   </form>
                    </div>
                </div>
				<!---------------Music coaching Form End------------------------->
				
					<!---------------Career Guidance Form Start------------------------->
				<div class="banners-details form8" id="banner_form8" style="display:none;">
                   <div class="smart-forms bmargin">
					<form name="career_form" method="post" action="popup_mail.php" id="career_form" enctype="multipart/form-data"  >
						<div class="section col-xs-12">
                        <label class="field prepend-icon" style="color: #ff8604;font-weight:600;font-size:16px;text-align:center;">
						<h3 class="heading">Career support</h3>  
						<font color="white">Kindly Choose the Relevant Options</font>
						</label>
						</div>
						
						<div class="section col-xs-12">
                            <label class="field prepend-icon" style="color:white;font-weight:400;font-size:16px;">
						Contact Information:  
						</label>
						</div>
				<?
				$sql_locate="select * from $table_locate where web_parent = '0' AND status = '0' ";
				$res_locate=$db_cms->select_query_with_rows($sql_locate);
				?>	
				
						<div class="section col-xs-6">
							<label class="field prepend-icon">
								<select  class="form-info"id="city8" name="city8" style="color:#a79c9c;"> 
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
							<input  type="text" name="phone8" id="phone8"  size="30"  placeholder="Phone Number"/>
                            </label>
						</div>
						<div class="clear"></div>
						
                        
						<div class="section col-xs-6">
                            <label class="field prepend-icon">
							<input  type="text" name="phone8b" id="phone8b"  size="30"  placeholder="Alternate Phone Number"/>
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
						<input type="hidden" id="website_career" name="website_career"/>
						<div class="clear"></div>
						<div class="form-footer" style="padding-left: 15px;">
						<input type="reset" value="Cancel" class="btn btn-border green-4 btn-small btn-xround" id="cancel8">
						<input type="submit"value="Submit" class="btn btn-border green-4 btn-small btn-xround" id="career_form_submit" 
						name="career_form_submit">
						</div>
                   </form>
                    </div>
                </div>
				<!---------------Career coaching Form End------------------------->
				
					
			
<!--<script src="http://code.jquery.com/jquery-1.11.2.min.js"></script>-->
<script type="text/javascript" src="js/jquery_11_1.js"></script>
<script type="text/javascript" src="js/jquery.validate.min.js"></script>
	<script src="https://www.google.com/recaptcha/api.js?onload=CaptchaCallback&render=explicit" async defer></script>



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
	else if(type == 'Kids%20Program'){ 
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
	
		$('#career_form_submit').click(function() { 
	$("#career_form").validate({
	rules: {
        city8:{
	    required: true,
        },		
		name8:  {
		required: true,
		}, 
		email8:  {
		email: true,
		}, 
		phone8:  {
		required: true,
		phoneno:true,
		},
		phone8b:  {
		phoneno:true,
		},
        gender8:  {
		required: true,
		},
		age8:  {
		required: true,
		},
		 address8:  {
		required: true,
		},
		pincode8:  {
		required: true,
		},
		service8:  {
		required: true,
		}
                       	  			 

 },
 messages: {
		   city8:{
               required: "<font color='#d86157'>Please select city</font>",
           },
		    name8:{
               required: "<font color='#d86157'>Enter your name</font>",
           },
		  email8:{email:"<font color='#d86157'>Please enter valid email</font>"},
		   phone8:{
               required: "<font color='#d86157'>Enter your mobile number</font>",
			   phoneno: "<font color='#d86157'>Please enter valid phone number </font>",
           },
		    phone8b:{
              
			   phoneno: "<font color='#d86157'>Please enter valid phone number </font>",
           },
		   
		   gender8:{
               required: "<font color='#d86157'>Please select gender</font>",
           },
		   age8:{
               required: "<font color='#d86157'>Please select age</font>",
           },
		    address8:{
               required: "<font color='#d86157'>Please enter address</font>",
           },
		   pincode8:{
               required: "<font color='#d86157'>Please enter pincode</font>",
           },
		   service8:{
               required: "<font color='#d86157'>Please select service required for</font>",
           }
 },
 submitHandler: function (form) {
							
				
				  document.getElementById("career_form").submit();
			 }
 });
 }); 
	
	$('#music_form_submit').click(function() { 
	$("#music_form").validate({
	rules: {
        city7:{
	    required: true,
        },		
		learner7:{
		required: true,
		},
		name7:  {
		required: true,
		}, 
		email7:  {
		email: true,
		},
		phone7:  {
		required: true,
		phoneno:true,
		},
		phone7b:  {
		
		phoneno:true,
		},
        gender7:  {
		required: true,
		},
        qualification7:  {
		required: true,
		},
		music7:  {
		required: true,
		},
		address7:  {
		required: true,
		},
		pincode7:  {
		required: true,
		},
		focus7:  {
		required: true,
		}
                       	  			 

 },
 messages: {
		   city7:{
               required: "<font color='#d86157'>Please select city</font>",
           },
		   learner7:{
               required: "<font color='#d86157'>Please select learner</font>",
           },
		    name7:{
               required: "<font color='#d86157'>Enter your name</font>",
           },
		  email7:{email:"<font color='#d86157'>Please enter valid email</font>"},
		   phone7:{
               required: "<font color='#d86157'>Enter your mobile number</font>",
			     phoneno: "<font color='#d86157'>Please enter valid phone number </font>",
           },
		    phone7b:{
              
			   phoneno: "<font color='#d86157'>Please enter valid phone number </font>",
           },
		   
		   gender7:{
               required: "<font color='#d86157'>Please select gender</font>",
           },
		   qualification7:{
               required: "<font color='#d86157'>Please select qualification</font>",
           },
		   music7:{
               required: "<font color='#d86157'>Please select coaching for</font>",
           },
		    address7:{
               required: "<font color='#d86157'>Please enter address</font>",
           },
		   pincode7:{
               required: "<font color='#d86157'>Please enter pincode</font>",
           },
		   focus7:{
               required: "<font color='#d86157'>Please select what we must be focused</font>",
           }
 },
 submitHandler: function (form) {
				 document.getElementById("music_form_submit").submit();			
			  }
			 
 });
 });  
 $('input[type="text"], textarea').val('');

 $('#child_form_submit').click(function() { 
 $("#child_form").validate({
 rules: {
        city6:{
	    required: true,
        },		
		learner6:{
		required: true,
		},
		name6:  {
		required: true,
		}, 
		email6:  {
		email: true,
		},
		phone6:  {
		required: true,
		phoneno:true,
		},
		phone6b:  {
		
		phoneno:true,
		},
        gender6:  {
		required: true,
		},
        age6:  {
		required: true,
		},
		address6:  {
		required: true,
		},
		pincode6:  {
		required: true,
		},
        course6:  {
		required: true,
		},		
		
		                    	  			 
 },
 messages: {
		   city6:{
               required: "<font color='#d86157'>Please select city</font>",
           },
		   learner6:{
               required: "<font color='#d86157'>Please select learner</font>",
           },
		    name6:{
               required: "<font color='#d86157'>Enter your name</font>",
           },
		  email6:{email:"<font color='#d86157'>Please enter valid email</font>"},
		   phone6:{
               required: "<font color='#d86157'>Enter your mobile number</font>",
			     phoneno: "<font color='#d86157'>Please enter valid phone number </font>",
           },
		    phone6b:{
              
			   phoneno: "<font color='#d86157'>Please enter valid phone number </font>",
           },
		   gender6:{
               required: "<font color='#d86157'>Please select gender</font>",
           },
		   age6:{
               required: "<font color='#d86157'>Please select age</font>",
           },
		    address6:{
               required: "<font color='#d86157'>Please enter address</font>",
           },
		   pincode6:{
               required: "<font color='#d86157'>Please enter pincode</font>",
           },
		   course6:{
               required: "<font color='#d86157'>Please select course</font>",
           },
 },
 submitHandler: function (form) {
				
				 document.getElementById("child_form").submit();
			  }
			  
 });
 });
 
 $('#lang_form_submit').click(function() { 
 $("#language_form").validate({
 rules: {
        city5:{
	    required: true,
        },		
		learner5:{
		required: true,
		},
		name5:  {
		required: true,
		}, 
		email5:  {
		email: true,
		},
		phone5:  {
		required: true,
		phoneno:true,
		},
		phone5b:  {
		
		phoneno:true,
		},
        gender5:  {
		required: true,
		},
        qualification5:  {
		required: true,
		},
        course5:  {
		required: true,
		} ,
		address5:  {
		required: true,
		},
		pincode5:  {
		required: true,
		},
		age5:  {
		required: true,
		} 		
 },
 messages: {
		   city5:{
               required: "<font color='#d86157'>Please select city</font>",
           },
		   
		   learner5:{
               required: "<font color='#d86157'>Please select learner</font>",
           },
		    name5:{
               required: "<font color='#d86157'>Enter your name</font>",
           },
		  email5:{email:"<font color='#d86157'>Please enter valid email</font>"},
		   phone5:{
               required: "<font color='#d86157'>Enter your mobile number</font>",
			     phoneno: "<font color='#d86157'>Please enter valid phone number </font>",
           },
		    phone5b:{
              
			   phoneno: "<font color='#d86157'>Please enter valid phone number </font>",
           },
		   gender5:{
               required: "<font color='#d86157'>Please select gender</font>",
           },
		   qualification5:{
               required: "<font color='#d86157'>Please select qualification</font>",
           },
		   course5:{
               required: "<font color='#d86157'>Please select course</font>",
           },
		    address5:{
               required: "<font color='#d86157'>Please enter address</font>",
           },
		   pincode5:{
               required: "<font color='#d86157'>Please enter pincode</font>",
           },
		   age5:{
               required: "<font color='#d86157'>Please select age</font>",
           }
 },
 submitHandler: function (form) {
							
			
				  document.getElementById("language_form").submit();
				 
				}

 });
 });
 
 $('#international_form_submit').click(function() { 
 $("#international_form").validate({
 rules: {
        city4:{
	    required: true,
        },		
		learner4:{
		required: true,
		},
		name4:  {
		required: true,
		}, 
		email4:  {
		email: true,
		},
		phone4:  {
		required: true,
		phoneno:true,
		},
        gender4:  {
		required: true,
		},
        qualification4:  {
		required: true,
		},
		address4:  {
		required: true,
		},
		pincode4:  {
		required: true,
		},
        course4:  {
		required: true,
		}                      	  			 
 },
 messages: {
		   city4:{
               required: "<font color='#d86157'>Please select city</font>",
           },
		   learner4:{
               required: "<font color='#d86157'>Please select learner</font>",
           },
		    name4:{
               required: "<font color='#d86157'>Enter your name</font>",
           },
		  email4:{email:"<font color='#d86157'>Please enter valid email</font>"},
		   phone4:{
               required: "<font color='#d86157'>Enter your mobile number</font>",
			     phoneno: "<font color='#d86157'>Please enter valid phone number </font>",
           },
		   gender4:{
               required: "<font color='#d86157'>Please select gender</font>",
           },
		   qualification4:{
               required: "<font color='#d86157'>Please select qualification</font>",
           },
		    address4:{
               required: "<font color='#d86157'>Please enter address</font>",
           },
		   pincode4:{
               required: "<font color='#d86157'>Please enter pincode</font>",
           },
		   course4:{
               required: "<font color='#d86157'>Please select course</font>",
           }
 },
 submitHandler: function (form) {
							
				
				  document.getElementById("international_form").submit();
				  
				}
			
 });
 });
 
 $('#entrance_form_submit').click(function() { 
 $("#entrance_form").validate({
 rules: {
        city3:{
	    required: true,
        },		
		learner3:{
		required: true,
		},
		name3:  {
		required: true,
		}, 
		email3:  {
		email: true,
		},
		phone3:  {
		required: true,
		phoneno:true,
		},
        gender3:  {
		required: true,
		},
        qualification3:  {
		required: true,
		},
		address3:  {
		required: true,
		},
		pincode3:  {
		required: true,
		},
        course3:  {
		required: true,
		}		                       	  			 
 },
 messages: {
		   city3:{
               required: "<font color='#d86157'>Please select city</font>",
           },
		   learner3:{
               required: "<font color='#d86157'>Please select learner</font>",
           },
		    name3:{
               required: "<font color='#d86157'>Enter your name</font>",
           },
		  email3:{email:"<font color='#d86157'>Please enter valid email</font>"},
		   phone3:{
               required: "<font color='#d86157'>Enter your mobile number</font>",
			     phoneno: "<font color='#d86157'>Please enter valid phone number </font>",
           },
		   gender3:{
               required: "<font color='#d86157'>Please select gender</font>",
           },
		   qualification3:{
               required: "<font color='#d86157'>Please select qualification</font>",
           },
		    address3:{
               required: "<font color='#d86157'>Please enter address</font>",
           },
		   pincode3:{
               required: "<font color='#d86157'>Please enter pincode</font>",
           },
		   course3:{
               required: "<font color='#d86157'>Please select course</font>",
           }
 },
 submitHandler: function (form) {
							
			
				  document.getElementById("entrance_form").submit();
				  
				}
			
 });
 });
 
 $('#college_form_submit').click(function() { 
 $("#college_form").validate({
 rules: {
        city2:{
	    required: true,
        },		
		learner2:{
		required: true,
		},
		name2:  {
		required: true,
		}, 
		email2:  {
		email: true,
		},
		phone2:  {
		required: true,
		phoneno:true,
		},
        gender2:  {
		required: true,
		},
        qualification2:  {
		required: true,
		},
        department2:  {
		required: true,
		},
		address2:  {
		required: true,
		},
		pincode2:  {
		required: true,
		},
		focus2:  {
		required: true,
		}
 },
 messages: {
		   city2:{
               required: "<font color='#d86157'>Please select city</font>",
           },
		   learner2:{
               required: "<font color='#d86157'>Please select learner</font>",
           },
		    name2:{
               required: "<font color='#d86157'>Enter your name</font>",
           },
		 email2:{email:"<font color='#d86157'>Please enter valid email</font>"},
		   phone2:{
               required: "<font color='#d86157'>Enter your mobile number</font>",
			     phoneno: "<font color='#d86157'>Please enter valid phone number </font>",
           },
		   gender2:{
               required: "<font color='#d86157'>Please select gender</font>",
           },
		   qualification2:{
               required: "<font color='#d86157'>Please select degree</font>",
           },
		   department2:{
               required: "<font color='#d86157'>Please select specification</font>",
           },
		    address2:{
               required: "<font color='#d86157'>Please enter address</font>",
           },
		   pincode2:{
               required: "<font color='#d86157'>Please enter pincode</font>",
           },
		   focus2: {
			  required: "<font color='#d86157'>Please choose the focus of student</font>",
			}
 },
 submitHandler: function (form) {
							
				
				  document.getElementById("college_form").submit();
				
				 
				}
		
 });
 });
 
 var v = jQuery("#form_1").validate({
		
      rules: {
			city1: {
			  required: true,
			},
			learners1: {
			  required: true,
			},
			parent_name1: {
			  required: true,
			 
			},
			parent_email1:  {
				email: true,
				},
			parent_mob1: {
			  required: true,
			  phoneno:true,
			},
			stud_name1: {
			  required: true,
			},
			gender1: {
			  required: true,
			},
			class1: {
			  required: true,
			},
			subject1: {
			  required: true,
			},
			address1:  {
			required: true,
			},
			pincode1:  {
			required: true,
			},
			
			syllabus1: {
			  required: true,
			},
			marks1: {
			  required: true,
			},
			about_stud1: {
			  required: true,
			},
			focus1: {
			  required: true,
			},
			duration1: {
			  required: true,
			},
			days1: {
			  required: true,
			},
			time1: {
			  required: true,
			},
			tutor1: {
			  required: true,
			},
		
        },
       messages:{
        city1:{required:"<font color='#d86157'>Please choose the city</font>"},
		learners1:{required:"<font color='#d86157'>Please choose the learner</font>"},
		parent_name1:{required:"<font color='#d86157'>Please enter parent name</font>"},
		parent_email1:{email:"<font color='#d86157'>Please enter valid email</font>"},
		parent_mob1:{required:"<font color='#d86157'>Please enter parent mobile</font>",
		phoneno:"<font color='#d86157'>Please enter valid phone number</font>"},
		stud_name1:{required:"<font color='#d86157'>Please enter student name</font>"},
		gender1:{required:"<font color='#d86157'>Please choose the gender</font>"},
		class1:{required:"<font color='#d86157'>Please choose the class</font>"},
		subject1:{required:"<font color='#d86157'>Please choose the subject</font>"},
		 address1:{required: "<font color='#d86157'>Please enter address</font>"},
		   pincode1:{required: "<font color='#d86157'>Please enter pincode</font>"},
		syllabus1:{required:"<font color='#d86157'>Please choose the syllabus</font>"},
		about_stud1:{required:"<font color='#d86157'>Please choose the about student</font>"},
		focus1:{required:"<font color='#d86157'>Please choose the focus of student</font>"},
		duration1:{required:"<font color='#d86157'>Please choose the duration</font>"},
		days1:{required:"<font color='#d86157'>Please choose the days</font>"},
		time1:{required:"<font color='#d86157'>Please choose the time</font>"},
		tutor1:{required:"<font color='#d86157'>Please choose the tutor</font>"},
		
      },
	  submitHandler: function (form) {
				  document.getElementById("form_1").submit();
				 
				}
			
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
             return this.optional(element) || phone_number.length > 9 && 
            phone_number.match(/^[6-9]{1}[0-9]{9}$/);
        }, "Please specify a valid phone number");
</script>

