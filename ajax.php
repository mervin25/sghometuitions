<?php 
include("lib/config.php");
$page_type = $_REQUEST["page_type"];
$table_classes="`".DB_PREFIX."_classes`";
$res_classes=$db_cms->select_query_with_rows("select * from $table_classes where type='school' ");
$syllabus1=$_POST["syllabus1"];
echo $res_classes1=$db_cms->select_query_with_rows("select * from $table_classes where sy_type='$syllabus1' ");

if($page_type == "syllabus"){
	if($syllabus1 != '5'){?>
<option value=""> Select Class  </option>
								<?foreach($res_classes as $res_classes){?>
                                      <optgroup label= <? echo $res_classes['classname']; ?> >
									 <? $e = explode(",", $res_classes['ages']);
										foreach($e as $r) {?>
											<option value="<? echo $res_classes['web_id']?>,<? echo $r; ?>"> <? echo $r; ?></option>
										<?}?>
									 </optgroup>
								<?}?>
<?
}
else{?>
<option value=""> Select Class  </option>
								<?foreach($res_classes1 as $res_classes1){?>
                                      <optgroup label= <? echo $res_classes1['classname']; ?> >
									 <? $e = explode(",", $res_classes1['ages']);
										foreach($e as $r) {?>
											<option value="<? echo $res_classes1['web_id']?>,<? echo $r; ?>"> <? echo $r; ?></option>
										<?}?>
									 </optgroup>
								<?}
}
}
if($page_type == "classname"){
$classname1=$_POST["classname1"];
$e = explode(",", $classname1);
echo $sql="select classname,subject,web_id from $table_classes where web_id='$e[0]' ";
$res=$db_cms->select_query_with_row($sql);	
print_r($res);					
	 ?>
	                            <optgroup label= <? echo $res['classname']; ?> >
									 <? $e = explode(",", $res['subject']);
										foreach($e as $r) {?>
											<option> <? echo $r; ?></option>
										<?}?>
									 </optgroup>
								<?
							
}  
?>