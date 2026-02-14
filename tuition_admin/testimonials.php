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
$sitetitle="Testimonials | ".$site_title;
//  manage settings + action---#
$is_add_enabled=true;
$is_edit_enabled=true;
$is_delete_enabled=true;
$table_name="`".DB_PREFIX."_testimonials`";
$current_page="testimonials.php";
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
                if($width<130||$height<130)
                { 
                    $v = $_FILES['upload_file']['name'];
                    $source = $_FILES['upload_file']['tmp_name'];
                    $v = time().$v;
                    $parts=explode(".",$v);
                    $v=$parts[0].".png";
                    $originalpath = "../webupload/original/testimonials/".$v;
                    $thumbnailpath = "../webupload/thumb/testimonials/".$v; 
                    move_uploaded_file($source,$originalpath);
                    include_once('../includes/imgresize.php');
                    resize($originalpath, $thumbnailpath, 130, 130); 
                }
                else
                { 
                    include('../includes/resize.php');
                    $v = $_FILES['upload_file']['name'];
                    $source = $_FILES['upload_file']['tmp_name'];
                    $v = time().$v;
                    $originalpath = "../webupload/original/testimonials/".$v;
                    $thumbnailpath = "../webupload/thumb/testimonials/".$v; 
                    move_uploaded_file($source,$originalpath);
                    $objimg = new SimpleImage();
                    $objimg -> load($originalpath);
                    $objimg -> resize(130,130);
                    $objimg -> save($thumbnailpath);
                    $objimg -> resize(130, 130);
                    $objimg -> save($iconimage);
                }
			}
		}
 }
else { 
	$v = get_entity($_REQUEST['theValue']); 
}  
if (isset($_POST['designation'])){
        $designation = $_POST['designation'];
}
if(!empty($_POST["submit_action"]) && (!empty($_POST["edit_action"]) || !empty($_POST["add_action"]))){  
			if(!empty($_POST["name"]) && !empty($_POST["web_desc"])){
				$content_page = "testimonials";
                if(!empty($_POST["edit_action"])){
                   $sql="UPDATE $table_name SET `name`='".$db_cms->removeQuote(get_entity($_POST["name"]))."',`web_desc`='".$db_cms->removeQuote(get_symbol($_POST["web_desc"]))."',`classification`='".$db_cms->removeQuote(get_symbol($_POST["classification"]))."',`web_image`='".$v."',`modified_date`='".$date."',`designation`='".$designation."' WHERE `web_id`='".$db_cms->removeQuote($_POST["edit_action"])."'"; 
                }
                else{
                   $sql="INSERT INTO $table_name (`name`,`web_desc`, `classification`,`web_image`,`created_date`,`modified_date`,`status` , `designation` ) VALUES ('".$db_cms->removeQuote(get_entity($_POST["name"]))."','".$db_cms->removeQuote(get_symbol($_POST["web_desc"]))."','".$db_cms->removeQuote(get_symbol($_POST["classification"]))."','".$v ."','".$date."','".$date."','1','".$designation."')"; 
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
<div class="content-wrapper">
	<!-- Content Header (Page header) -->
	<section class="content-header">
		<h1>
			Testimonials Management
			<small>Control panel</small>
		</h1>
		<ol class="breadcrumb">
			<li><a href="index.php"><i class="fa fa-dashboard"></i> Dashboard</a></li>
			<li class="active">Testimonials Management</li>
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
							<h3 class="box-title">Testimonials Management - <?php echo ucfirst($_REQUEST["action"]);?> </h3>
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
							$c_name=$res["name"];
							$classification=$res["classification"];
							$img_path=$res["web_image"];
							$designation=$res["designation"];
						}
						if($_REQUEST["action"]=="edit" || $_REQUEST["action"]=="add"){
							?>
							 <form role="form" class="form-horizontal" action="" method="post" enctype="multipart/form-data" id="testimonials">
								<div class="box-body"> 
								<div class="form-group">
									<label class="control-label col-xs-2">Name&nbsp;<span class="star">*</span>&nbsp;:</label>
									<div class="col-xs-6">
										<div class="form-group">
											<input type="text" name="name" id="name" class="form-control" value="<?php echo $c_name;?>"/>
										</div>
									</div>
								</div> 
							<div class="form-group">
									<label class="control-label col-xs-2">Classification&nbsp;<span class="star">*</span>&nbsp;:</label>
									<div class="col-xs-6">
										<div class="form-group">
											<input type="text" name="classification" id="classification" class="form-control" value="<?php echo $classification;?>"/>
										</div>
									</div>
								</div>
								
							<div class="form-group">
									<label class="control-label col-xs-2">Written By&nbsp;<span class="star">*</span>&nbsp;:</label>
									<div class="col-xs-6">
										<div class="form-group"> 
											<?php if($res['designation']=="teacher") {?> <?php $chk="checked='checked'";?> <?php }else{$chk="";}?>
											<input type="radio" name="designation" id="designation"  value="teacher" <?=$chk?> style="
											margin-top: 10px;" />&nbsp;Teacher&nbsp;&nbsp;
											<?php if($res['designation']=="parent & student") { $chk="checked='checked'"; }elseif($_REQUEST["action"] == "add"){$chk="checked='checked'";}else{$chk="";}?>
											<input type="radio" name="designation" id="designation"  value="parent & student" <?=$chk?>/>&nbsp;Parent & Student
										</div>
									</div>
								</div>
							<div class="form-group">
								<label class="col-xs-2 control-label">Description&nbsp;<span class="star">*</span>&nbsp;:</label>
								<div class="col-xs-6">
										<div class="form-group">
											<textarea id="web_desc" name="web_desc" class="full_width" data-error="#errname"><?php echo get_symbol($res["web_desc"]);?>
								
									  </textarea>    
									  <span id="errname"></span></div>
										</div>
								</div>
							</div>
							
							<div class="form-group">
								<label class="col-xs-2 control-label">Image&nbsp;<span class="star">*</span>&nbsp;:</label>
								<div class="col-xs-6">
										 <?php if($_REQUEST["action"]!="add"){  ?>
										<div>
											<img src="../include/image.php?width=200&amp;height=200&amp;image=<?php echo $sitepath;?>webupload/thumb/testimonials/<?php echo $img_path;?>" alt="Image"/>
										</div>
										<br/>
									<?php  }  ?>
									<div class="form-group">
										<input type="file" id="upload_file" name="upload_file" accept=".jpeg, .jpg, .png, .gif"   onchange="return bannerimagecheck();"/>
										<p class="help-block">(Required Image Size (Width*Height): 350*350. Upload .jpg, .jpeg, .gif, .png)</p>
										<input type="hidden" value="<?=$img_path?>" id="theValue" name="theValue" />
									</div>
									<label class="error-message" id="err_image"></label>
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

								<div class="form-group">
									<label class="control-label col-xs-2">Name</label>
									<div class="col-xs-6">
										<div style="padding: 7px 0">
											<?php
											echo $c_name;
											?>
										</div>
									</div>
								</div> 
							<div class="form-group">
								<label class="col-xs-2 control-label">Description</label>
								<div class="col-xs-6">
									<div style="padding: 7px 0">
										<?php echo get_symbol($c_text);?>
									</div>
								</div>
							</div>
							<div class="form-group">
									<label class="control-label col-xs-2">Classification</label>
									<div class="col-xs-6">
										<div style="padding: 7px 0">
											<?php
											echo $classification;
											?>
										</div>
									</div>
								</div> 
							<div class="form-group">
									<label class="control-label col-xs-2">Written By</label>
									<div class="col-xs-6">
										<div style="padding: 7px 0">
											<?php
											echo $designation;
											?>
										</div>
									</div>
								</div> 
							<div class="form-group">
								<label class="col-xs-2 control-label">Image</label>
								<div class="col-xs-6">
									<div style="padding: 7px 0">
									   <img src="<?=$sitepath?>webupload/thumb/testimonials/<?=$img_path;?>" border="0" class="imgborder" id="web_image" style="vertical-align:top;" alt="" />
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
						<table id="manage_blog" class="table table-bordered table-striped">
							<thead>
							<tr>
								<th>S.No.</th>
								<th>Name</th> 
								<th>Written By</th> 
								<th>Classification</th>
								<th>Status</th>
								<th class="action">Action</th>
							</tr>
							</thead>
							<tbody>
							<?php
							$sql="SELECT * FROM $table_name ORDER BY `web_id` DESC";
							$res=$db_cms->select_query_with_rows($sql);
							if($res!=FALSE){
								$i=1;
								foreach ($res as $row){
									?>
									<tr>
										<td width="100" align="center" style="vertical-align: middle"><?php echo $i;?></td>
										<td align="center" style="vertical-align: middle">
											<?php
											echo $row["name"];
											?>
										</td> 
										<td align="center" style="vertical-align: middle">
											<?php
											echo $row["designation"];
											?>
										</td>
										<td align="center" style="vertical-align: middle">
											<?php
											echo $row["classification"];
											?>
										</td>
										
										<td align="center"><?php if($row['status']=='1') { ?>
                                                 <a href="?action=enable&web_id=<?php echo $row["web_id"];?>"  title="Active"><font color="green" size="4"><i class="fa fa-check"></i></font></a>
                                               <?php } else { ?>
                                                 <a href="?action=disable&web_id=<?php echo $row["web_id"];?>"  title="In Active"><font color="red" size="4"><i class="fa fa-times"></i></font></a>                           
                                           <?php } ?></td>
										<td width="350" style="vertical-align: middle">
											<a class="btn btn-info" href="?action=view&web_id=<?php echo $row["web_id"];?>"><i class="fa fa-eye"></i> View</a>
											<a class="btn btn-success <?php echo ($is_edit_enabled)?"":"disabled";?>" href="<?php echo ($is_edit_enabled)?"?action=edit&web_id=".$row["web_id"]:"javascript:void(0);";?>"><i class="fa fa-edit"></i> Edit</a>
											 
											 <a onClick="return confirmDelete();" href="testimonials.php?web_id=<?=$row['web_id']?>&action=delete" class="btn btn-danger"><i class="fa fa-trash"></i> Delete</a>
											 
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
<script src="js/select2.full.min.js"></script>
<script type="text/javascript" language="javascript1.2" src="ckeditor/ckeditor.js"></script>
<script type="text/javascript">
	var ckedit=CKEDITOR.replace("web_desc",
		{
			filebrowserBrowseUrl : 'ckeditor/ckfinder/ckfinder.html',
			filebrowserImageBrowseUrl : 'ckeditor/ckfinder/ckfinder.html?type=Images',
			filebrowserFlashBrowseUrl : 'ckeditor/ckfinder/ckfinder.html?type=Flash',
			filebrowserUploadUrl : 'ckeditor/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Files',
			filebrowserImageUploadUrl : 'ckeditor/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Images',
			filebrowserFlashUploadUrl : 'ckeditor/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Flash',
			removePlugins: 'image'
		});
</script>
<script>
	$(function () {  
		$('#manage_blog').DataTable();
		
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
			$("#testimonials").validate({
					ignore: [],
		   
				  rules: {
						name:{
							required:true
						},
						web_desc:{
							required:true
						},
						classification:{
							required:true
						},
						theValue:{
							required:true
							
						 },
					 },        
				messages:{
					name:{required:"Please enter name"},
					web_desc:{required:"Please enter description"},
					classification:{required:"Please enter classification"},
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