<?php 
ob_start();
session_start();
include("../lib/config.php"); 
if(empty($_SESSION['webadmin_id']) && empty($_SESSION['webadmin_username'])){
    $_SESSION["cms_status"]="error";
    $_SESSION["cms_msg"]="Please login now!";
    header('Location:login.php');
    exit();
} 
$sitetitle="Study Resources | ".$site_title;
//  manage settings + action---#
$is_add_enabled=true;
$is_edit_enabled=true;
$is_delete_enabled=true;
$resource_id=$_REQUEST['resource_id'];
$prev_page="manage_syllabus.php?resource_id=".$resource_id;
$syllabus_id=$_REQUEST['syllabus_id'];
$table_name="`".DB_PREFIX."_study_materials`";
$current_page="study_materials.php?syllabus_id=".$syllabus_id."&resource_id=".$resource_id;
function upload_documents($web_doc,$iname_tmppath)
{
    $up=$web_doc;
    if($up!= "")
    {   
    $source = $iname_tmppath;
    $docname = $up;
    $originalpath = "../webupload/study_resources/".$docname;
    move_uploaded_file($source,$originalpath);
    }
    return $docname;
}
if(!empty($_REQUEST["action"])) {
    if ($_REQUEST["action"] == "edit" || $_REQUEST["action"] == "add" || $_REQUEST["action"] == "delete" || $_REQUEST["action"] == "view" || $_REQUEST["action"] == "enable" ||  $_REQUEST["action"] == "disable" ) {
        if($_REQUEST["action"] == "edit" && !$is_edit_enabled){
            $_SESSION["cms_status"]="error";
            $_SESSION["cms_msg"]="Edit action disabled!";
            header('Location:'.$current_page.'');
            exit();
        }
        if($_REQUEST["action"] == "add" && !$is_add_enabled){
            $_SESSION["cms_status"]="error";
            $_SESSION["cms_msg"]="Add action disabled!";
            header('Location:'.$current_page.'');
            exit();
        }
        if($_REQUEST["action"] == "delete" && !$is_delete_enabled){
            $_SESSION["cms_status"]="error";
            $_SESSION["cms_msg"]="Delete action disabled!";
            header('Location:'.$current_page.'');
            exit();
        }
		if($_REQUEST['action']=="enable" && !empty($_REQUEST["web_id"]))
        { 
            $sql="UPDATE $table_name SET `status`='0' WHERE `web_id`='".$db_cms->removeQuote($_REQUEST["web_id"])."'";            
            $res=$db_cms->update_query($sql);
            $_SESSION["cms_msg"]="Enable successfully!";
            header('Location:'.$current_page.'');
            exit();
                
          }
        if($_REQUEST['action']=="disable" && !empty($_REQUEST["web_id"]))
        {  
            $sql="UPDATE $table_name SET `status`='1' WHERE `web_id`='".$db_cms->removeQuote($_REQUEST["web_id"])."'"; 
            $res=$db_cms->update_query($sql);
            $_SESSION["cms_msg"]="Disable successfully!";
            header('Location:'.$current_page.'');
            exit();

        }
        if($_REQUEST["action"] == "delete" && $is_delete_enabled && !empty($_REQUEST["web_id"])){
            $sql="DELETE FROM $table_name WHERE `web_id`='".$db_cms->removeQuote($_REQUEST["web_id"])."' AND resource_id=".$resource_id." AND syllabus_id=".$syllabus_id." ";
            $res=$db_cms->delete_query($sql);
            if($res!=FALSE){
                $_SESSION["cms_status"]="success";
                $_SESSION["cms_msg"]="Deleted successfully!";
                header('Location:'.$current_page.'');
                exit();
            }
            else{
                $_SESSION["cms_status"]="error";
                $_SESSION["cms_msg"]="Unable to delete!";
                header('Location:'.$current_page.'');
                exit();
            }
        }
    }
    else{
        header('Location:'.$current_page.'');
        exit();
    }
}
//PDF upload
 $web_profile_upload=$_FILES['web_doc']['name'];
if(!empty($_POST["submit_action"]) && (!empty($_POST["edit_action"]) || !empty($_POST["add_action"])) ){
$ip_address=$_SERVER['REMOTE_ADDR'];
	
				
            			
                if(!empty($_POST["edit_action"])){
				$web_logo_edit_pdf= $_REQUEST['hiddendoc'];                    
				$cnt_edit=count($web_logo_edit_pdf);
				if(($web_logo_edit_pdf!='') && ($_REQUEST['web_id']!=''))
				{
				if($cnt_edit>0)
				{  
				$edit_values=array();
				$fieldproduct_awards='';
				for($b1=0; $b1<$cnt_edit; $b1++)
				{

				if($_REQUEST['hiddenid']!="")
				{

				$exist_id=$_REQUEST['hiddenid'];
				$b4_add=$_REQUEST['hiddendoc'][$b1];
				$aft_add=$_FILES['web_doc']['name'][$b1];
				if($aft_add=='')
				{
				$imagename=$b4_add.","; //existing pdf
				$fieldproduct_awards.=$imagename;                       
				}
				else
				{
				$iname=$aft_add;    //new update pdf  
				$iname_tmppath=$_FILES['web_doc']['tmp_name'][$b1];
				$docname=upload_documents($iname,$iname_tmppath);
				$fieldproduct_awards.=$docname.",";       
				}
				} else {  

				$newt_add=$_FILES['web_doc']['name'][$b1];
				if($newt_add!='')
				{
				$iname_tmppath=$_FILES['web_doc']['tmp_name'][$b1];
				$docname=upload_documents($newt_add,$iname_tmppath);
				$fieldproduct_awards.=$docname.",";       
				}
				}
				} //End For loop
				}
				$final_pdfname.=rtrim($fieldproduct_awards,',');  
				}					
                     $sql="UPDATE $table_name SET `web_title`='".$db_cms->removeQuote(get_entity($_POST["web_title"]))."',`web_desc`='".$db_cms->removeQuote(get_entity($_POST["web_desc"]))."',`category`='".$db_cms->removeQuote(get_entity($_POST["category"]))."',`link`='".$db_cms->removeQuote(get_entity($_POST["link"]))."',`web_doc`='".$final_pdfname."', `syllabus_id`='".$syllabus_id."', resource_id='".$resource_id."' WHERE `web_id`='".$db_cms->removeQuote($_POST["edit_action"])."'";
				  
				 		
			$get_pdf="SELECT web_doc FROM $table_name where web_id='".$db_cms->removeQuote($_POST["edit_action"])."' AND  resource_id =".$resource_id." AND syllabus_id=".$syllabus_id." ";
			$res_pdf=$db_cms->select_query_with_rows($get_pdf);			
			$where_vp=explode(",",$res_pdf[0]['web_doc']);
			$count_vp=count($where_vp);	
			$get_pdfs=explode(",",$final_pdfname);		
			if($count_vp>0)
			{			
			for($im=0; $im<$count_vp; $im++)
			{ 
			if(in_array($where_vp[$im], $get_pdfs)){
			}
			else{
			unlink("../webupload/study_resources/".$where_vp[$im]);
			}	
			}			
			}
                }
                else{   

                    if(($web_profile_upload!='') && ($_REQUEST['web_id']==''))
                    {

                        $cnt_logo=count($web_profile_upload);   

                        if($cnt_logo>0)         {
                            for($a=0; $a<$cnt_logo; $a++){
                                $iname=$_FILES['web_doc']['name'][$a]; 
                                $iname_tmppath=$_FILES['web_doc']['tmp_name'][$a];
                                $docname=upload_documents($iname,$iname_tmppath);
                                $fieldproduct_awards.=$docname.",";   
                            } 
                        }
                        $final_pdfname.=rtrim($fieldproduct_awards,',');
                    }				

                    $sql="INSERT INTO $table_name(`web_doc`,`web_title`,`web_desc`,`category`,`link`,`syllabus_id`,resource_id) VALUES ('".$final_pdfname."','".$db_cms->removeQuote(get_entity($_POST["web_title"]))."','".$db_cms->removeQuote(get_entity($_POST["web_desc"]))."','".$db_cms->removeQuote(get_entity($_POST["category"]))."','".$db_cms->removeQuote(get_entity($_POST["link"]))."','".$syllabus_id."','".$resource_id."')"; 
                }


                $res=$db_cms->update_query($sql);  // <-  normal query function this
			
                if($res!=FALSE){
                    $_SESSION["cms_status"]="success";
                    if(!empty($_POST["edit_action"])){
                        $_SESSION["cms_msg"]="Updated successfully!";
                        header('Location:'.$current_page.'');
                        exit();
                    }
                    else{
                        $_SESSION["cms_msg"]="Added successfully!";
                        header('Location:'.$current_page.'');
                        exit();
                    }
                }
                else{
                    $_SESSION["cms_status"]="error";
                    $_SESSION["cms_msg"]=(!empty($_POST["edit_action"]))?"Unable to update!":"Unable to add!";
                }
          
          
}

// -------------------#

include("include/header.php"); 
include("include/sidebar.php");
?>
<div class="content-wrapper">
	<!-- Content Header (Page header) -->
	<section class="content-header">
		<h1>
			Study Materials
			<small>Control panel</small>
		</h1>
		<ol class="breadcrumb">
			<li><a href="index.php"><i class="fa fa-dashboard"></i> Dashboard</a></li>
			<li class="active">Study Materials</li>
		</ol>
	</section>

	<section class="content">
		<div class="row">
			<div class="col-xs-12">
				<div class="box">
					<div class="box-header col-xs-11">
						<?php
						if(!empty($_REQUEST["action"])){
							?>
							<h3 class="box-title">Study Materials - <?php echo ucfirst($_REQUEST["action"]);?> </h3>
							<?php
						}
						else{
							?>
							<div class="pull-right">
							 <a class="btn bg-purple" href="<?php echo $prev_page;?>"><i class="fa  fa-chevron-left"></i> &nbsp;Back</a>
								<a class="btn bg-maroon <?php echo ($is_add_enabled)?"":"disabled";?>" href="<?php echo ($is_add_enabled)?"?action=add":"javascript:void(0);";?>&syllabus_id=<? echo $syllabus_id ?>&resource_id=<? echo $resource_id ?>"><i class="fa  fa-plus"></i> &nbsp;Add</a>
							</div>
							<?php
						}
						?>
					</div>
					<div style="clear: both"></div>
					<div class="err">
						<?php
						if(!empty($_SESSION["cms_status"]) && !empty($_SESSION["cms_msg"])){
							switch($_SESSION["cms_status"]){
								case 'error':
									?>
									<div class="status_msg_error">
										<?php
										echo $_SESSION["cms_msg"];
										?>
									</div>
									<?php
									break;
								case 'success':
									?>
									<div class="status_msg_success">
										<?php
										echo $_SESSION["cms_msg"];
										?>
									</div>
									<?php
									break;
							}
							unset($_SESSION["cms_status"]);
							unset($_SESSION["cms_msg"]);
						}
						?>
					</div>

					<?php
					$no_action=false;
					if(!empty($_REQUEST["action"])){
						$no_action=false;
						$c_id="";
						
						if(($_REQUEST["action"]=="edit" || $_REQUEST["action"]=="view") && !empty($_REQUEST["web_id"])){
							 $sql="SELECT * FROM $table_name WHERE syllabus_id=".$syllabus_id." AND  web_id='".$db_cms->removeQuote($_REQUEST["web_id"])."'  ";
							$res=$db_cms->select_query_with_row($sql);
							$c_id=$res["web_id"];
							$desc=get_symbol($res['web_desc']);	
							$link=get_symbol($res['link']);  
							$c_name=get_symbol($res["web_title"]);
							$category=$res["category"];
							
						}
						if($_REQUEST["action"]=="edit" || $_REQUEST["action"]=="add"){
							?>
							 <form role="form" class="form-horizontal" action="" method="post" enctype="multipart/form-data" id="study">
								<div class="box-body"> 
								<div class="form-group">
									<label class="control-label col-xs-2">Title&nbsp;<span class="star">*</span>&nbsp;:</label>
									<div class="col-xs-6">
										<div class="form-group">
											<input type="text" name="web_title" id="web_title" class="form-control" value="<?php echo $c_name;?>"/>
										</div>
									</div>
								</div> 
							
								<div class="form-group">
									<label class="control-label col-xs-2">Description&nbsp;<span class="star">*</span>&nbsp;:</label>
									<div class="col-xs-6">
										<div class="form-group">
											<textarea rows="6" name="web_desc" id="web_desc" class="form-control"><?php echo $desc;?></textarea>
										</div>
									</div>
								</div> 
							<div class="form-group">
									<label class="control-label col-xs-2">Category&nbsp;<span class="star">*</span>&nbsp;:</label>
									<div class="col-xs-6">
										<div class="form-group"> 
											<?php if($res['category']=="link") {?> <?php $chk="checked='checked'";?> <?php }else{$chk="";}?>
											<input type="radio" name="category" id="category"  value="link" <?=$chk?> style="
											margin-top: 10px;" onChange="getcategory(this.value);" />&nbsp;Link&nbsp;&nbsp;
											<?php if($res['category']=="document") { $chk="checked='checked'"; }elseif($_REQUEST["action"] == "add"){$chk="checked='checked'";}else{$chk="";}?>
											<input type="radio" name="category" id="category"  value="document" <?=$chk?> onChange="getcategory(this.value);"/>&nbsp;Document
										</div>
									</div>
								</div>
								<?php $category=get_symbol($res["category"]);
								if ($category=="link"){  $showlink = 'display:block'; } else { $showlink = 'display:none'; } ?>
								<div class="form-group" id="link-display" style="<?echo $showlink?>">
									<label class="control-label col-xs-2" >Link&nbsp;<span class="star">*</span>&nbsp;:</label>
									<div class="col-xs-6">
										<div class="form-group">
											<input type="text" name="link" id="link" class="form-control" value="<?php echo $link;?>"/>
										</div>
									</div>
								</div>
								</div>
								<?	if( $_REQUEST["action"]=="add"){
								$default="display:block";
								}
								if( $_REQUEST["action"]=="edit"){
								$default="";
								}?>
								<? if ($category == "document"){  $showdoc = 'display:block';
								} else { $showdoc = 'display:none'; } ?>
								<div class="form-group" id="document-display" style="<?echo $showdoc?> <?echo $default?>">
                                        <label class="control-label col-xs-2">Document<span class="star">*</span>:</label>
                                        <div class="col-xs-6">
                                <div class="form-group">
						<input type="hidden" name="document" id="document"  value="<?=get_symbol($res['web_doc'])?>"    /> 
						<span id="fooBar">
						<?php                      
						$exlogo=explode(",",get_symbol($res['web_doc']));
						$count_logo=count($exlogo);
						if($count_logo>0){
						?>
						<input type="hidden" name="pr_doccount" id="pr_doccount"  value="<?=$count_logo?>"    />
						<?php
						$a=1;
						for($d=0; $d<$count_logo; $d++)
						{ ?>
						<div class="pos<?=$a?>">
						<input type="file" class="form-control" onChange="getlogo_pdf(<?=$a?>)" id="web_doc<?=$a?>" name="web_doc[]" value="<?=$exlogo[$d]?>" style="float:left;"  accept="application/pdf"> 
						<div class="clear"></div>
						<?php if($exlogo[$d]!="")
						{ ?>
						<div class="space">&nbsp;</div> 
						<a href="<?=$sitepath?>webupload/study_resources/<?=get_symbol($res['web_doc'])?>" target="_blank"><i class="fa fa-file-pdf-o fa-2x form_bottom" aria-hidden="true"></i> <?=$res['web_doc']?></a>
						<?php } ?>
						<input type="hidden" name="hiddendoc[]"  id="hiddendoc<?=$a?>"  value="<?=$res['web_doc']?>"    /> 
						<input type="hidden" name="hiddenid"  id="hiddenid"  value="<?=$res['web_id']?>"  /> 
						<?php if($exlogo[$d]!="")
						{
						?>
						<?php  } ?>  
						<div class="clear"></div>
						<div class="space"></div> 
						</div>
						<?php
						$a++; }
						}  else {?>
						<input type="text" name="pr_doccount" id="pr_doccount"  value="1" />
						<div class="pos1" >
						<input type="file" name="web_doc[]" id="web_doc" onChange="getlogo_pdf(<?=$a?>)"  class="form-control" accept="application/pdf"> 
						<input type="text" name="hiddendoc[]"  id="hiddendoc1"  value="1"    />  
						<input type="text" name="hiddenid[]"  id="hiddenid"  value="1"    />  
						<div class="clear"></div>
						</div>
						<div class="clear"></div>
						<?php } ?>
						</span>
						<label id="err_image" style="color:red;"></label>
						<p style="color:#0C0">You can upload an documents format as (.pdf).</p> 
						<div class="clear"></div>   
						</div>
						</div>
						</div>
							<div class="form-group">
								<label class="col-xs-2 control-label">&nbsp;</label>
								<div class="col-xs-6">
									<div style="padding: 10px 0">
										<?php
											$action=($_REQUEST["action"]=="edit")?"edit_action":(($_REQUEST["action"]=="add")?"add_action":"none_action");
											$val=(!empty($res))?$res["web_id"]:"1";
											?>
											<div class="form-group">
												<input type="hidden" name="<?php echo $action;?>" value="<?php echo $val;?>"/>
												<input type="submit" name="submit_action" id="submit_action" value="Submit" class="btn btn-success" onclick="return validation();" /> &nbsp;<a class="btn bg-purple" href="<?php echo $current_page;?>">Back</a>
											</div>
									</div>
								</div>
							</div>
								</div>
							</form>
							<?php
						}
						elseif($_REQUEST["action"]=="view"){
							?>
							<form role="form" class="form-horizontal" action="" method="post" enctype="multipart/form-data">
								<div class="box-body"> 

								<div class="form-group">
									<label class="control-label col-xs-2">Title</label>
									<div class="col-xs-6">
										<div style="padding: 7px 0">
											<?php
											echo $c_name;
											?>
										</div>
									</div>
								</div> 
								<div class="form-group">
									<label class="control-label col-xs-2">Description</label>
									<div class="col-xs-6">
										<div style="padding: 7px 0">
											<?php echo $desc;?>
										</div>
									</div>
								</div> 
							<div class="form-group">
								<label class="col-xs-2 control-label">Category</label>
								<div class="col-xs-6">
									<div style="padding: 7px 0">
										<?php echo $category;?>
									</div>
								</div>
							</div>
							
							<?php if ($res['category']=="link"){?>
							<div class="form-group">
									<label class="control-label col-xs-2">Link</label>
									<div class="col-xs-6">
										<div style="padding: 7px 0">
											<?php
											echo $link;
											?>
										</div>
									</div>
								</div> 
							<? } else {?>
							<div class="form-group">
								<label class="col-xs-2 control-label">Document</label>
								<div class="col-xs-6">
									<div style="padding: 7px 0">
									  <a href="<?=$sitepath?>webupload/study_resources/<?=get_symbol($res['web_doc'])?>" target="_blank"><i class="fa fa-file-pdf-o fa-2x form_bottom" aria-hidden="true"></i> <?=$exlogo[$d]?></a>
									</div>
								</div>
							</div>
							<?}?>
							<div class="form-group">
								<label class="col-xs-2 control-label">&nbsp;</label>
								<div class="col-xs-6">
									<div style="padding: 10px 0">
											<a class="btn bg-purple" href="<?php echo $current_page;?>"><i class="fa  fa-chevron-left"></i> &nbsp;Back</a>
									</div>
								</div>
							</div>
								</div>
							</form>
					<?php
						}
						else{
							goto no_action;
						}
					}
					else{
						no_action:
						$no_action=true;
						?>
					<div class="box-body">
						<table id="manage_study" class="table table-bordered table-striped">
							<thead>
							<tr>
								<th >S.No.</th>
								<th >Title</th> 
								<th >Description</th> 
								<th  class="action">Action</th>
							</tr>
							</thead>
							<tbody>
							<?php
						 $sql="SELECT * FROM $table_name where syllabus_id=$syllabus_id";
							$res=$db_cms->select_query_with_rows($sql);
							if($res!=FALSE){
								$i=1;
								foreach ($res as $row){
									?>
									<tr>
										<td width="100"  style="vertical-align: middle"><?php echo $i;?></td>
										<td  style="vertical-align: middle">
											
											<? if(strlen(get_symbol($row["web_title"])) > 30){ echo strip_tags(substr(get_symbol($row["web_title"]),0,30)."...");}else{echo strip_tags(get_symbol($row["web_title"]));}?>
										</td> 
										<td  style="vertical-align: middle">
											<? if(strlen(get_symbol($row["web_desc"])) > 25){ echo strip_tags(substr(get_symbol($row["web_desc"]),0,25)."...");}else{echo strip_tags(get_symbol($row["web_desc"]));}?>
										</td>  
										<td width="450" style="vertical-align: middle">
											<a class="btn btn-info" href="?action=view&web_id=<?php echo $row["web_id"];?>&syllabus_id=<?php echo $syllabus_id;?>&resource_id=<?php echo $resource_id;?>"><i class="fa fa-eye"></i> View</a>
											<a class="btn btn-success <?php echo ($is_edit_enabled)?"":"disabled";?>" href="<?php echo ($is_edit_enabled)?"?action=edit&web_id=".$row["web_id"]."&syllabus_id=". $syllabus_id."&resource_id=".  $resource_id :"javascript:void(0);";?> "><i class="fa fa-edit"></i> Edit</a>
											 
											 <a onClick="return confirmDelete();" href="study_materials.php?web_id=<?=$row['web_id']?>&action=delete&syllabus_id=<?echo $syllabus_id?>&resource_id=<?echo $resource_id?>" class="btn btn-danger"><i class="fa fa-trash"></i> Delete</a>
											 
										</td>
									</tr>
									<?php
									$i++;
								}
							}
							?>
							</tbody>
						</table>
					</div>
					<?php
					}
					?>
				</div>
			</div>
		</div>
	</section>
</div>
<script src="js/jquery.dataTables.min.js"></script>
<script src="js/dataTables.bootstrap.min.js"></script>
<script>
	$(function () {  
		$('#manage_study').DataTable();
		$(".delete_process").click(function(){
			$(".delete_modal_box").find("#del_proceed").attr("href","?action=delete&web_id="+$(this).data("delete-id"));
		});
	}); 
	function confirmDelete(){   
		answer = confirm("Do you want to delete this item?");
		if (answer ==0) 
		{ 
			return false;
		}   
	} 
	
		
	function getcategory(val){
		if(val == "link")
        {
          document.getElementById("link-display").style.display = "block";
		  document.getElementById("document-display").style.display = "none"; 
		  }
		else{
			document.getElementById("link-display").style.display = "none";
			document.getElementById("document-display").style.display = "block";
		}
			
	}
	function bannerimagecheck(){   
		document.getElementById('theValue').value=$('input[id=upload_file]').val().replace(/C:\\fakepath\\/i, ''); 
		return true;
	}

	$(document).ready(function () {
		
		$('#submit_action').click(function() {   
			$("#study").validate({
					//ignore: [],
		   
				  rules: {
						web_title:{
							required:true
						},
						web_desc:{
							required:true
						},
						link:{
							required:true,
							url:true
						},						
					 },        
				messages:{
					web_title:{required:"Please enter title"},
					web_desc:{required:"Please enter description"},
					link:{required:"Please enter link",}        
				  }
			}); 
		});
	});
	function validation(){
		<? if ($_REQUEST["action"] == "add"){?>
		var file = document.getElementById('web_doc1').value;
		<? }	
		else{?>
		var file = document.getElementById('web_doc').value;
		<? }?>			 
			var FileExt = file.substr(file.lastIndexOf('.')+1); 
			if(file == "")
			{ 
				document.getElementById("err_image").innerHTML = "Please upload the image";
				return false;
			}
			else if(FileExt == "pdf")
			{
				return true;
			} 
			else
			{
				document.getElementById("err_image").innerHTML = "Upload PDF files only";
			} 
			return true;
		}
</script>
<?php include("include/footer.php");?>