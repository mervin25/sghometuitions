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
$sitetitle="Manage Syllabus | ".$site_title;
//  manage settings + action---#
$is_add_enabled=true;
$is_edit_enabled=true;
$is_delete_enabled=true;
$table_name="`".DB_PREFIX."_manage_syllabus`";
$decryptval= $db_cms->removeQuote($_REQUEST['resource_id']);
$prev_page="study_resources.php";
$current_page="manage_syllabus.php?resource_id=".$decryptval;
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
            $sql="DELETE FROM $table_name WHERE `web_id`='".$db_cms->removeQuote($_REQUEST["web_id"])."'";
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

if(!empty($_POST["submit_action"]) && (!empty($_POST["edit_action"]) || !empty($_POST["add_action"]))){  
		   if(!empty($_POST["edit_action"])){
                     $sql="UPDATE $table_name SET `web_title`='".$db_cms->removeQuote(get_entity($_POST["web_title"]))."',`logo_text`='".$db_cms->removeQuote(get_entity($_POST["logo_text"]))."',`banner_text`='".$db_cms->removeQuote(get_entity($_POST["banner_text"]))."',`short_desc`='".$db_cms->removeQuote(get_entity($_POST["short_desc"]))."',`resource_id`='".$decryptval."' WHERE `web_id`='".$db_cms->removeQuote($_POST["edit_action"])."'"; 
                }
                else{
				  $sql="INSERT INTO $table_name (`web_title`,`resource_id`,`logo_text`,`banner_text`,`short_desc`) VALUES ('".$db_cms->removeQuote(get_entity($_POST["web_title"]))."','".$decryptval."','".$db_cms->removeQuote(get_entity($_POST["logo_text"]))."','".$db_cms->removeQuote(get_entity($_POST["banner_text"]))."','".$db_cms->removeQuote(get_entity($_POST["short_desc"]))."')";
                }
                $res = $db_cms->update_query($sql);   // <-  normal query function this
			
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
			Syllabus Management
			<small>Control panel</small>
		</h1>
		<ol class="breadcrumb">
			<li><a href="index.php"><i class="fa fa-dashboard"></i> Dashboard</a></li>
			<li class="active">Syllabus Management</li>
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
							<h3 class="box-title">Syllabus Management - <?php echo ucfirst($_REQUEST["action"]);?> </h3>
							<?php
						}
						else{
							?>
							<div class="pull-right">
							 <a class="btn bg-purple" href="<?php echo $prev_page;?>"><i class="fa  fa-chevron-left"></i> &nbsp;Back</a>
								<a class="btn bg-maroon <?php echo ($is_add_enabled)?"":"disabled";?>" href="<?php echo ($is_add_enabled)?"?resource_id=".$decryptval."&action=add":"javascript:void(0);";?>"><i class="fa  fa-plus"></i> &nbsp;Add</a>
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
						
						if(($_REQUEST["action"]=="edit" || $_REQUEST["action"]=="view") && !empty($_REQUEST["web_id"])){
							$sql="SELECT * FROM $table_name WHERE web_id='".$db_cms->removeQuote($_REQUEST["web_id"])."'";
							$res=$db_cms->select_query_with_row($sql);
							$c_id=$res["web_id"];
							
							$web_title=get_symbol($res["web_title"]);
							$banner_text=get_symbol($res["banner_text"]);
							$logo_text=get_symbol($res["logo_text"]);
							$short_desc=get_symbol($res["short_desc"]);
						
						}
						if($_REQUEST["action"]=="edit" || $_REQUEST["action"]=="add"){
							?>
							 <form role="form" class="form-horizontal" action="" method="post" enctype="multipart/form-data" id="media">
								<div class="form-group">
									<label class="control-label col-xs-2">Title&nbsp;<span class="star">*</span>&nbsp;:</label>
									<div class="col-xs-6">
										<div class="form-group">
											<input type="text" name="web_title" id="web_title" class="form-control" value="<?php echo $web_title;?>" maxlength="40"/>
										</div>
									</div>
								</div> 
							
							
							<div class="form-group" >
								<label class="col-xs-2 control-label">Short Description&nbsp;<span class="star">*</span>&nbsp;:</label>
								<div class="col-xs-8">
										<div class="form-group">
											<textarea id="short_desc" name="short_desc" class="full_width" data-error="#errdesc"><?php echo get_symbol($res["short_desc"]);?>
								            </textarea>    
										  <span id="errdesc"></span>
										</div>
								</div>
								</div>
								<script type="text/javascript" language="javascript1.2" src="ckeditor/ckeditor.js"></script>
<script type="text/javascript">
	//CKEDITOR   
	//CKEDITOR.replace('web_desc');
	var ckedit=CKEDITOR.replace("short_desc",
		{
			filebrowserBrowseUrl : 'ckeditor/ckfinder/ckfinder.html',
			filebrowserImageBrowseUrl : 'ckeditor/ckfinder/ckfinder.html?type=Images',
			filebrowserFlashBrowseUrl : 'ckeditor/ckfinder/ckfinder.html?type=Flash',
			filebrowserUploadUrl : 'ckeditor/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Files',
			filebrowserImageUploadUrl : 'ckeditor/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Images',
			filebrowserFlashUploadUrl : 'ckeditor/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Flash',
			removePlugins:'image',
			height:150
		});
</script>
							<div class="form-group" >
									<label class="control-label col-xs-2">LOGO Text&nbsp;<span class="star">*</span>&nbsp;:</label>
									<div class="col-xs-6">
										<div class="form-group">
											<input type="text" name="logo_text" id="logo_text" class="form-control" value="<?php echo $logo_text;?>" maxlength="40"/>
										</div>
									</div>
								</div> 

	
							<div class="box-body"> 
								<div class="form-group">
									<label class="control-label col-xs-2">Inner Banner Text&nbsp;<span class="star">*</span>&nbsp;:</label>
									<div class="col-xs-6">
										<div class="form-group">
											<input type="text" name="banner_text" id="banner_text" class="form-control" value="<?php echo $banner_text;?>" maxlength= "40"/>
										</div>
									</div>
								</div> 
							</div>
							<div class="box-body"> 
								
							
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
												<input type="submit" name="submit_action" id="submit_action" value="Submit" class="btn btn-success" onclick="return validation()"/> &nbsp;<a class="btn bg-purple" href="<?php echo $current_page;?>">Back</a>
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
											echo $web_title;
											?>
										</div>
									</div>
								</div> 
								<div class="form-group">
									<label class="control-label col-xs-2">LOGO Text</label>
									<div class="col-xs-6">
										<div style="padding: 7px 0">
											<?php
											echo $logo_text;
											?>
										</div>
									</div>
								</div> 
			
								<div class="form-group">
									<label class="control-label col-xs-2">Inner Banner Text</label>
									<div class="col-xs-6">
										<div style="padding: 7px 0">
											<?php
											echo $banner_text;
											?>
										</div>
									</div>
								</div> 
								 <div class="form-group">
                                        <label class="col-xs-2 control-label">Short Description</label>
                                        <div class="col-xs-6">
                                            <div class="view_space">
                                               <?php echo get_symbol($res['short_desc']);?>
                                            </div>
                                        </div>
                                    </div>
							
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
						<table id="manage_media" class="table table-bordered table-striped">
							<thead>
							<tr>
								<th>S.No.</th>
								<th>Title</th> 
								<th>Logo Text</th> 
							
								<th class="action">Action</th>
							</tr>
							</thead>
							<tbody>
							<?php
							$sql="SELECT * FROM $table_name where resource_id='".$decryptval."' ";
							$res=$db_cms->select_query_with_rows($sql);
							if($res!=FALSE){
								$i=1;
								foreach ($res as $row){
									?>
									<tr>
										<td   style="vertical-align: middle"><?php echo $i;?></td>
										<td  style="vertical-align: middle">
											<? if(strlen(get_symbol($row["web_title"])) > 15){ echo strip_tags(substr(get_symbol($row["web_title"]),0,15)."...");}else{echo strip_tags(get_symbol($row["web_title"]));}?>
										</td> 
										<td  style="vertical-align: middle">
											<? if(strlen(get_symbol($row["logo_text"])) > 15){ echo strip_tags(substr(get_symbol($row["logo_text"]),0,15)."...");}else{echo strip_tags(get_symbol($row["logo_text"]));}?>
										</td> 
										
										<td  style="vertical-align: middle">
											<a class="btn btn-info" href="?resource_id=<?php echo $decryptval;?>&action=view&web_id=<?php echo $row["web_id"];?>"><i class="fa fa-eye"></i> View</a>
											<a class="btn btn-success <?php echo ($is_edit_enabled)?"":"disabled";?>" href="<?php echo ($is_edit_enabled)?"?resource_id=".$decryptval."&action=edit&web_id=".$row["web_id"]:"javascript:void(0);";?>"><i class="fa fa-edit"></i> Edit</a>
											
											 <a onClick="return confirmDelete();" href="<?php echo $current_page;?>&web_id=<?=$row['web_id']?>&action=delete" class="btn btn-danger"><i class="fa fa-trash"></i> Delete</a>
											 <a class="btn btn-success"   href="study_materials.php?syllabus_id=<?php echo $row["web_id"]?>&resource_id=<? echo $decryptval?>"><i class="fa fa-edit"></i> Study Materials</a>
											 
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


<script type="text/javascript" src="js/datepicker.min.js"></script>
<script  src="js/jquery.popupoverlay.js"></script>
<script>
	
	$(function () {  
		$('#manage_media').DataTable();
		
	}); 
	function confirmDelete(){   
		answer = confirm("Do you want to delete this item?");
		if (answer ==0) 
		{ 
			return false;
		}   
	} 
	


	$(document).ready(function () {
		
		$('#submit_action').click(function() {   
			$("#media").validate({
					ignore: [],
		   
				  rules: {
						web_title:{
							required:true
						},
						short_desc:{
							required:true
						},
						 logo_text:{
							required:true
							
						 },
						 
						  banner_text:{
							required:true
							
						 }
						
					 },        
				messages:{
					web_title:{required:"Please enter title"},
					short_desc:{required:"Please enter short description"},
				    logo_text:{required:"Please enter logo text"},
					banner_text:{required:"Please enter inner banner text"},
				 },
				errorPlacement: function(error, element) {
					var placement = $(element).data('error');
					if (placement) {
						$(placement).append(error)
					} else {
						error.insertAfter(element);
					}
				}
			}); 
		});
	});
</script>
<?php include("include/footer.php");?>