<?php 
include_once("../../lib/config.php");
$page = $_POST['page'];
$location_id = $_REQUEST['location_id'];
$course_id=$_POST["course_id"];
$currency_id=$_REQUEST["currency_id"];
$c_id=$_REQUEST["c_id"];
$table_fees="".DB_PREFIX."_coursefees";
$coursename_table="".DB_PREFIX."_course";
$table_currency="".DB_PREFIX."_currency";
$table_location="".DB_PREFIX."_content";
$table_country="".DB_PREFIX."_countries";
$query = "SELECT * FROM $coursename_table WHERE parentid ='" .$course_id ."' and status='1' and delete_status=0";
$results = $db_cms->select_query_with_rows($query);
$result_count = $db_cms->count_query($query);
$get_loc = "SELECT c_address FROM $table_location WHERE c_title ='" .$location_id ."'";
$res_loc = $db_cms->select_query_with_rows($get_loc);
if($c_id!=''){
$sql_currency = "SELECT a.c_subsidy,c.country_name from $table_fees a INNER JOIN $table_currency b ON b.c_id =".$currency_id." INNER JOIN $table_country c ON c.c_id =b.country_name where a.c_id=".$c_id." ";
}
else{
$sql_currency = "SELECT b.country_name from $table_currency a INNER JOIN $table_country b ON b.c_id =a.country_name where a.c_id =".$currency_id."  ";
}

$res_currency=$db_cms->select_query_with_rows($sql_currency);
if($page == 'subcourse'){   
	if($result_count > 0){ ?>
	
		<div class="form-group">
		    <label class="control-label col-xs-3 center">
		    Course Subcategory Name 
		    </label> 
		    <div class="col-xs-6">
		    <div class="form-group">
		         <select name="subcat_course" id="subcat_course"  class="form-control">
		        <option value="">---Select course sub category--</option>     
		    <?php foreach ($results as $subcourse) {?>
				<option value="<?php echo $subcourse["c_id"];?>" <?=$sel?>><?php echo $subcourse["coursename"]; ?></option>
				<?php } ?>
		      </select>
		    </div>
		   </div>  
		</div>

			
<?php } } else if($page=='schedule_venue'){?>
<div class="form-group">
<label class="control-label col-xs-2">Venue<span class="star">*</span>:</label>
<div class="col-xs-6">
<div class="form-group">
<textarea type="text" name="venue" id="venue" class="form-control" rows="5" placeholder="venue"><?=strip_tags(get_symbol($res_loc[0]['c_address']))?></textarea>
</div>
</div>   
</div>
<?php } else if($page=='coursefees'){
if($res_currency[0]['country_name']=='Singapore'){?>


<div class="form-group">
<label class="col-xs-3 control-label">Subsidy :</label>
</div>

<div class="form-group">
<label class="col-xs-3 control-label">Normal Subsidy<span class="star">*</span>:</label>
<div class="col-xs-6">
<div class="form-group">
<input type="text" name="c_subsidy" id="c_subsidy" class="form-control" value="<?php echo get_symbol($res_currency[0]['c_subsidy'])?>" onkeypress="return isNumberKey(event)"/>			
</div>
</div>
</div>

<div class="form-group">
<label class="col-xs-3 control-label">ETS Subsidy<span class="star">*</span>:</label>
<div class="col-xs-6">
<div class="form-group">
<input type="text" name="ETS_subsidy" id="ETS_subsidy" class="form-control" value="<?php echo get_symbol($res_currency[0]['ETS_subsidy'])?>" onkeypress="return isNumberKey(event)"/>			
</div>
</div>
</div>

<div class="form-group">
<label class="col-xs-3 control-label">MCE Subsidy<span class="star">*</span>:</label>
<div class="col-xs-6">
<div class="form-group">
<input type="text" name="MCE_subsidy" id="MCE_subsidy" class="form-control" value="<?php echo get_symbol($res_currency[0]['MCE_subsidy'])?>" onkeypress="return isNumberKey(event)"/>			
</div>
</div>
</div>
<div class="form-group">
<label class="col-xs-3 control-label">WTS Subsidy<span class="star">*</span>:</label>
<div class="col-xs-6">
<div class="form-group">
<input type="text" name="WTS_subsidy" id="WTS_subsidy" class="form-control" value="<?php echo get_symbol($res_currency[0]['WTS_subsidy'])?>" onkeypress="return isNumberKey(event)"/>			
</div>
</div>
</div>


<?php } } ?>