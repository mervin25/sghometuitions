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
$sitetitle="Manage Services | ".$site_title;
//  manage settings + action---#
$is_add_enabled=true;
$is_edit_enabled=true;
$is_delete_enabled=true;
$table_name="`".DB_PREFIX."_services`";
//$decryptval= $db_cms->removeQuote($_REQUEST['web_title']);
$decryptval="School"; 
if ($decryptval =="School"){$school = "block"; } else { $school = ""; }
if ($decryptval =="College"){  $college ="block"; } else { $school = ""; }
//if ($decryptval=="Entrance Exams"){  $entrance = 'display:block'; } else { $entrance = 'display:none'; }

$current_page="manage_services.php?web_title".$_REQUEST["web_title"];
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
if(!empty($_FILES["upload_file"]) && $_FILES["upload_file"]["error"]!=4) {
        if (validate_image($_FILES["upload_file"])) {
            if ($_FILES['upload_file']['name'] != "") {
                list($width,$height) = getimagesize($_FILES['upload_file']['tmp_name']);
                if($width<200||$height<200)
                { 
                    $v = $_FILES['upload_file']['name'];
                    $source = $_FILES['upload_file']['tmp_name'];
                    $v = time().$v;
                    $parts=explode(".",$v);
                    $v=$parts[0].".png";
                    $originalpath = "../webupload/original/services1/".$v;
                    $thumbnailpath = "../webupload/thumb/services1/".$v; 
                    move_uploaded_file($source,$originalpath);
                    include_once('../includes/imgresize.php');
                    resize($originalpath, $thumbnailpath, 200, 200); 
                }
                else
                { 
                    include('../includes/resize.php');
                    $v = $_FILES['upload_file']['name'];
                    $source = $_FILES['upload_file']['tmp_name'];
                    $v = time().$v;
                    $originalpath = "../webupload/original/services1/".$v;
                    $thumbnailpath = "../webupload/thumb/services1/".$v; 
                    move_uploaded_file($source,$originalpath);
                    $objimg = new SimpleImage();
                    $objimg -> load($originalpath);
                    $objimg -> resize(200,200);
                    $objimg -> save($thumbnailpath);
                    $objimg -> resize(200, 200);
                    $objimg -> save($iconimage);
                }
			}
		}
 }
else { 
	$v = get_entity($_REQUEST['theValue']); 
}  
if(!empty($_POST["submit_action"]) && (!empty($_POST["edit_action"]) || !empty($_POST["add_action"]))){  
			if(!empty($_POST["web_title"]) && !empty($_POST["web_desc"])){
				$content_page = "Services1";
                if(!empty($_POST["edit_action"])){
                     $sql="UPDATE $table_name SET `web_title`='".$db_cms->removeQuote(get_entity($_POST["web_title"]))."',`web_desc`='".$db_cms->removeQuote(get_symbol($_POST["web_desc"]))."',`short_desc`='".$db_cms->removeQuote(get_symbol($_POST["short_desc"]))."',`web_image`='".$v."' WHERE `web_id`='".$db_cms->removeQuote($_POST["edit_action"])."'"; 
                }
                else{
				   $sql="INSERT INTO $table_name (`web_title`,`web_desc`, `short_desc`,  `web_image`) VALUES ('".$db_cms->removeQuote(get_entity($_POST["web_title"]))."','".$db_cms->removeQuote(get_symbol($_POST["web_desc"]))."','".$db_cms->removeQuote(get_symbol($_POST["short_desc"]))."','".$db_cms->removeQuote(get_symbol($_POST["link_com"]))."','".$v ."','".$db_cms->removeQuote(get_entity($_POST["link"]))."')";
                }
                $res = $db_cms->update_query($sql);   // <-  normal query function this
				//echo  $sql;  exit;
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
		else{
			$_SESSION["cms_status"]="error";
			$_SESSION["cms_msg"]="Field is empty!";
		}
    }  

// -------------------#

include("include/header.php"); 
include("include/sidebar.php");
?>
<style>.block{display:block;}</style>
<div class="content-wrapper">
	<!-- Content Header (Page header) -->
	<section class="content-header">
		<h1>
			Services Management
			<small>Control panel</small>
		</h1>
		<ol class="breadcrumb">
			<li><a href="index.php"><i class="fa fa-dashboard"></i> Dashboard</a></li>
			<li class="active">Services Management</li>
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
							<h3 class="box-title">Services Management - <?php echo ucfirst($_REQUEST["action"]);?> </h3>
							<?php
						}
						else{
							?>
							<div class="pull-right">
								<a class="btn bg-maroon <?php echo ($is_add_enabled)?"":"disabled";?>" href="<?php echo ($is_add_enabled)?"?action=add":"javascript:void(0);";?>"><i class="fa  fa-plus"></i> &nbsp;Add</a>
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
						$c_text="";
						$c_type="";
						$c_title="";
						if(($_REQUEST["action"]=="edit" || $_REQUEST["action"]=="view") && !empty($_REQUEST["web_id"])){
							$sql="SELECT * FROM $table_name WHERE web_id='".$db_cms->removeQuote($_REQUEST["web_id"])."'";
							$res=$db_cms->select_query_with_row($sql);
							$c_id=$res["web_id"];
							$c_text=$res["web_desc"];  
							$c_name=$res["web_title"];
							$short_desc=$res["short_desc"];
							$link=$res["link"];
							$img_path=$res["web_image"];
						}
						if($_REQUEST["action"]=="edit" || $_REQUEST["action"]=="add"){
							?>
							 <form role="form" class="form-horizontal" action="" method="post" enctype="multipart/form-data" id="media">
								<div class="box-body"> 
								<div class="form-group <?php echo $school;?> <?php echo $college;?>" >
									<label class="control-label col-xs-2">Title&nbsp;<span class="star">*</span>&nbsp;:</label>
									<div class="col-xs-6">
										<div class="form-group">
											<input type="text" name="web_title" id="web_title" class="form-control" value="<?php echo $c_name;?>"/>
										</div>
									</div>
								</div> 
							
							</div>
							<div class="form-group" style="<?echo $showdiv?>">
                                    <label class="col-xs-2 control-label">Short Description<span class="star">*</span>:</label>
                                    <div class="col-xs-6">
                                            <div class="form-group">
                                                <textarea id="short_desc" rows="5" name="short_desc" class=" form-control full_width"><?php echo get_symbol($res['short_desc']);?></textarea>
                                            </div>
                                    </div>
                                </div>
							
							<div class="form-group" style="<?echo $showdiv?>">
								<label class="col-xs-2 control-label">Image&nbsp;<span class="star">*</span>&nbsp;:</label>
								<div class="col-xs-6">
										 <?php if($_REQUEST["action"]!="add"){  ?>										
											<img src="../include/image.php?width=100&amp;height=100&amp;image=<?php echo $sitepath;?>webupload/thumb/services1/<?php echo $img_path;?>" alt="Image" style="float:right;width:75px;"/>
											<?php  }  ?>
											
									<div class="form-group" style="<?echo $showdiv?>">
										<input type="file" id="upload_file" name="upload_file" accept=".jpeg, .jpg, .png, .gif"   onchange="return bannerimagecheck();"/>
										<p class="help-block">(Required Image Size (Width*Height): 200*200. <br/>Upload .jpg, .jpeg, .gif, .png)</p>
										<input type="hidden" value="<?=$img_path?>" id="theValue" name="theValue" />
									
									<label class="error-message" id="err_image"></label></div>
								</div>
							</div>
							<div class="form-group" style="<?echo $showdiv?><?echo $college?>">
								<label class="col-xs-2 control-label">Detail Description&nbsp;<span class="star">*</span>&nbsp;:</label>
								<div class="col-xs-8">
										<div class="form-group">
											<textarea id="web_desc" name="web_desc" class="full_width" data-error="#errname"><?php echo get_symbol($res["web_desc"]);?>
								
									  </textarea>    
									  <span id="errname"></span></div>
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

								<div class="form-group" style="<?echo $showdiv?>">
									<label class="control-label col-xs-2">Title</label>
									<div class="col-xs-6">
										<div style="padding: 7px 0">
											<?php
											echo $c_name;
											?>
										</div>
									</div>
								</div> 
								 <div class="form-group" style="<?echo $showdiv?>">
                                        <label class="col-xs-2 control-label">Short Description</label>
                                        <div class="col-xs-6">
                                            <div class="view_space">
                                               <?php echo get_symbol($res['short_desc']);?>
                                            </div>
                                        </div>
                                    </div>
								
							<div class="form-group" style="<?echo $showdiv?>">
								<label class="col-xs-2 control-label">Image</label>
								<div class="col-xs-6">
									<div style="padding: 7px 0">
									   <img src="<?=$sitepath?>webupload/thumb/services1/<?=$img_path;?>" border="0" class="imgborder" id="web_image" style="vertical-align:top;width:75px;" alt="" />
									</div>
								</div>
							</div>
							<div class="form-group" style="<?echo $showdiv?><?echo $college?>">
								<label class="col-xs-2 control-label">Detail Description</label>
								<div class="col-xs-6">
									<div style="padding: 7px 0">
										<?php echo get_symbol($c_text);?>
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
								<th>Image</th>
								<th class="action">Action</th>
							</tr>
							</thead>
							<tbody>
							<?php
							$sql="SELECT * FROM $table_name where web_page='".$decryptval."' ";
							$res=$db_cms->select_query_with_rows($sql);
							if($res!=FALSE){
								$i=1;
								foreach ($res as $row){
									?>
									<tr>
										<td width="100" align="center" style="vertical-align: middle"><?php echo $i;?></td>
										<td align="center" style="vertical-align: middle">
											<?php
											echo $row["web_title"];
											?>
										</td> 
										<td align="center" style="vertical-align: middle">
											 <img src="<?php echo $sitepath;?>webupload/thumb/services1/<?php echo get_symbol($row["web_image"]);?>" alt="Image" style="width:100px;"/>
										</td>
										<td width="350" style="vertical-align: middle">
											<a class="btn btn-info" href="?action=view&web_id=<?php echo $row["web_id"];?>"><i class="fa fa-eye"></i> View</a>
											<a class="btn btn-success <?php echo ($is_edit_enabled)?"":"disabled";?>" href="<?php echo ($is_edit_enabled)?"?action=edit&web_id=".$row["web_id"]:"javascript:void(0);";?>"><i class="fa fa-edit"></i> Edit</a>
											 <a class="btn display_none btn-danger <?php echo ($is_delete_enabled)?"delete_process":"disabled";?>" <?php echo ($is_delete_enabled)?'data-toggle="modal" data-target="#modal-default"':'';?> href="javascript:void(0);" <?php echo ($is_delete_enabled)?'data-delete-id="'.$row["web_id"].'"':'';?>><i class="fa fa-trash"></i> Delete</a>
											 <a onClick="return confirmDelete();" href="<?php echo $current_page;?>.php?web_id=<?=$row['web_id']?>&action=delete" class="btn btn-danger"><i class="fa fa-trash"></i> Delete</a>
											 
										</td>
									</tr>
									<?php
									$i++;
								}
							}
							?>
							</tbody>
						</table>

						<div class="modal fade delete_modal_box" id="modal-default">
							<div class="modal-dialog">
								<div class="modal-content">
									<div class="modal-header">
										<button type="button" class="close" data-dismiss="modal" aria-label="Close">
											<span aria-hidden="true">&times;</span></button>
										<h4 class="modal-title">Delete</h4>
									</div>
									<div class="modal-body">
										<p>Do you really want to delete this?</p>
									</div>
									<div class="modal-footer">
										<button type="button" class="btn btn-default" data-dismiss="modal">No</button>
										<a id="del_proceed" class="btn btn-primary" href="">Yes</a>
									</div>
								</div>
								<!-- /.modal-content -->
							</div>
							<!-- /.modal-dialog -->
						</div>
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
<script src="js/select2.full.min.js"></script>
<script src="//cdn.ckeditor.com/4.13.1/full/ckeditor.js"></script>
<script type="text/javascript">
	//CKEDITOR   
	//CKEDITOR.replace('web_desc');
	var ckedit=CKEDITOR.replace("web_desc",
		{
			filebrowserBrowseUrl : 'ckeditor/ckfinder/ckfinder.html',
			filebrowserImageBrowseUrl : 'ckeditor/ckfinder/ckfinder.html?type=Images',
			filebrowserFlashBrowseUrl : 'ckeditor/ckfinder/ckfinder.html?type=Flash',
			filebrowserUploadUrl : 'ckeditor/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Files',
			filebrowserImageUploadUrl : 'ckeditor/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Images',
			filebrowserFlashUploadUrl : 'ckeditor/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Flash'
		});
</script>
<script type="text/javascript" src="js/datepicker.min.js"></script>
<script  src="js/jquery.popupoverlay.js"></script>
<script>
	$("#web_date").datepicker({
        format: 'yyyy-mm-dd',
        autoHide:true,
    });
	$(function () {  
		$('#manage_media').DataTable();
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
	
	function bannerimagecheck(){   
		document.getElementById('theValue').value=$('input[id=upload_file]').val().replace(/C:\\fakepath\\/i, ''); 
		return true;
	}

	$(document).ready(function () {
		
		$('#submit_action').click(function() {   
			$("#media").validate({
					ignore: [],
		   
				  rules: {
						web_title:{
							required:true
						},
						web_desc:{
							required:true,
						},
						short_desc:{
							required:true
						},
						 theValue:{
							required:true
							
						 }
					 },        
				messages:{
					web_title:{required:"Please enter title"},
					web_desc:{required:"Please enter detail description"},
					short_desc:{required:"Please enter short description"},
					//link:{required:"Please enter visit on link"}, 
					theValue:{required:"Please upload the image"},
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