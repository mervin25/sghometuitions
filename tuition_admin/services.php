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
$sitetitle="Services | ".$site_title;
//  manage settings + action---#
$is_add_enabled=true;
$is_edit_enabled=true;
$is_delete_enabled=true;
$table_name="`".DB_PREFIX."_home_tuition`";
$table_name1="`".DB_PREFIX."_services`";
$current_page="services.php";

if(!empty($_REQUEST["action"])) {
    if ($_REQUEST["action"] == "edit" || $_REQUEST["action"] == "add" || $_REQUEST["action"] == "delete" || $_REQUEST["action"] == "view" ) {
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
        if($_REQUEST["action"] == "delete" && $is_delete_enabled && !empty($_REQUEST["web_id"])){
            $sql="DELETE FROM $table_name WHERE `web_id`='".$db_cms->removeQuote($_REQUEST["web_id"])."'";
            $res=$db_cms->delete_query($sql);
			$sql_delete="DELETE FROM $table_name1 WHERE `page`='".$db_cms->removeQuote($_REQUEST["page"])."'";
			
            $res_delete=$db_cms->delete_query($sql_delete);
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
                if($width<40||$height<45)
                { 
                    $v = $_FILES['upload_file']['name'];
                    $source = $_FILES['upload_file']['tmp_name'];
                    $v = time().$v;
                    $parts=explode(".",$v);
                    $v=$parts[0].".png";
                    $originalpath = "../webupload/original/home_tuition/".$v;
                    $thumbnailpath = "../webupload/thumb/home_tuition/".$v; 
                    move_uploaded_file($source,$originalpath);
                    include_once('../includes/imgresize.php');
                    resize($originalpath, $thumbnailpath, 40, 45); 
                }
                else
                { 
                    include('../includes/resize.php');
                    $v = $_FILES['upload_file']['name'];
                    $source = $_FILES['upload_file']['tmp_name'];
                    $v = time().$v;
                    $originalpath = "../webupload/original/home_tuition/".$v;
                    $thumbnailpath = "../webupload/thumb/home_tuition/".$v; 
                    move_uploaded_file($source,$originalpath);
                    $objimg = new SimpleImage();
                    $objimg -> load($originalpath);
                    $objimg -> resize(40,45);
                    $objimg -> save($thumbnailpath);
                    $objimg -> resize(40, 45);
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
				$content_page = "home_tuition";
                if(!empty($_POST["edit_action"])){
                    $sql="UPDATE $table_name SET `page`='".$db_cms->removeQuote(get_entity($_POST["web_title"]))."', `web_title`='".$db_cms->removeQuote(get_entity($_POST["web_title"]))."',`banner`='".$db_cms->removeQuote(get_entity($_POST["banner"]))."',`web_desc`='".$db_cms->removeQuote(get_symbol($_POST["web_desc"]))."',`web_image`='".$v."',`modified_date`='".$date."' WHERE `web_id`='".$db_cms->removeQuote($_POST["edit_action"])."'"; 
                }
                else{
                   $sql="INSERT INTO $table_name (`page`,`web_title`,`banner`,`web_desc`, `web_image`,`created_date`,`modified_date`) VALUES ('".$db_cms->removeQuote(get_entity($_POST["web_title"]))."','".$db_cms->removeQuote(get_entity($_POST["web_title"]))."','".$db_cms->removeQuote(get_entity($_POST["banner"]))."', '".$db_cms->removeQuote(get_symbol($_POST["web_desc"]))."','".$v ."','".$date."','".$date."')"; 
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
							$c_text=get_symbol($res["web_desc"]);  
							$c_name=get_symbol($res["web_title"]);
							$img_path=$res["web_image"];
							$banner=$res["banner"];
						}
						if($_REQUEST["action"]=="edit" || $_REQUEST["action"]=="add"){
							?>
							 <form role="form" class="form-horizontal" action="" method="post" enctype="multipart/form-data" id="home_tuition">
								<div class="box-body"> 
								<div class="form-group">
									<label class="control-label col-xs-2">Title&nbsp;<span class="star">*</span>&nbsp;:</label>
									<div class="col-xs-6">
										<div class="form-group">
										<? if($_REQUEST["action"]=="add" ){?>
											<input type="text" name="web_title" id="web_title" class="form-control" value="<?php echo $c_name;?>"/>
										<?}?>
										<? if($_REQUEST["action"]=="edit" ){?>
											<input type="text" name="web_title" id="web_title" class="form-control" value="<?php echo $c_name;?>" READONLY />
										<?}?>
										</div>
									</div>
								</div> 
							<div class="box-body"> 
								<div class="form-group">
									<label class="control-label col-xs-2">Banner Text&nbsp;<span class="star">*</span>&nbsp;:</label>
									<div class="col-xs-6">
										<div class="form-group">
											<input type="text" name="banner" id="banner" class="form-control" value="<?php echo $banner;?>"/>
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
											<img src="../includes/image.php?width=200&amp;height=200&amp;image=<?php echo $sitepath;?>webupload/thumb/home_tuition/<?php echo $img_path;?>" alt="Image"/>
										</div>
										<br/>
									<?php  }  ?>
									<div class="form-group">
										<input type="file" id="upload_file" name="upload_file" accept=".jpeg, .jpg, .png, .gif"   onchange="return bannerimagecheck();"/>
										<p class="help-block">(Required Image Size (Width*Height): 40*45. Upload .jpg, .jpeg, .gif, .png)</p>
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
									<label class="control-label col-xs-2">Banner Text</label>
									<div class="col-xs-6">
										<div style="padding: 7px 0">
											<?php
											echo $banner;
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
								<label class="col-xs-2 control-label">Image</label>
								<div class="col-xs-6">
									<div style="padding: 7px 0">
									   <img src="<?=$sitepath?>webupload/thumb/home_tuition/<?=$img_path;?>" border="0" class="imgborder" id="web_image" style="vertical-align:top;" alt="" />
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
								<th>Title</th> 
								<th>Description</th>
								<th class="action">Action</th>
							</tr>
							</thead>
							<tbody>
							<?php
							$sql="SELECT * FROM $table_name";
							$res=$db_cms->select_query_with_rows($sql);
							if($res!=FALSE){
								$i=1;
								foreach ($res as $row){
									?>
									<tr>
										<td width="100" align="center" style="vertical-align: middle"><?php echo $i;?></td>
										<td><?php echo get_symbol($row["web_title"]); ?></td> 
										<td><? if(strlen(get_symbol($row["web_desc"])) > 30){ echo strip_tags(substr(get_symbol($row["web_desc"]),0,30)."...");}else{echo strip_tags(get_symbol($row["web_desc"]));}?></td>
										</td>
										<td width="350" style="vertical-align: middle">
											<a class="btn btn-info" href="?action=view&web_id=<?php echo $row["web_id"];?>"><i class="fa fa-eye"></i> View</a>
											<a class="btn btn-success <?php echo ($is_edit_enabled)?"":"disabled";?>" href="<?php echo ($is_edit_enabled)?"?action=edit&web_id=".$row["web_id"]:"javascript:void(0);";?>"><i class="fa fa-edit"></i> Edit</a>
											<a onClick="return confirmDelete();" href="<?php echo $current_page;?>?web_id=<?=$row['web_id']?>&action=delete&page=<?=$row['page']?>" class="btn btn-danger"><i class="fa fa-trash"></i> Delete</a>
											<?php $page= $row['page'];?>
											<a class="btn btn-success" target="_blank"  href="manage_services.php?page=<?php echo $page?>"><i class="fa fa-edit"></i> Services</a>
											
											 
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
			$("#home_tuition").validate({
					ignore: [],
		   
				  rules: {
						web_title:{
							required:true
						},
						 banner:{
							required:true
							
						 },
						web_desc:{
							required:true
						},
						
						theValue:{
							required:true
							
						 },
					 },        
				messages:{
					web_title:{required:"Please enter title"},
					banner:{required:"Please enter banner text"},
					web_desc:{required:"Please enter description"},
					link:{required:"Please enter the link"},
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