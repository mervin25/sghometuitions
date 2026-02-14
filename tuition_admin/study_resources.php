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
$table_name="`".DB_PREFIX."_study_resources`";
$current_page="study_resources.php";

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
 
if(!empty($_POST["submit_action"]) && (!empty($_POST["edit_action"]) || !empty($_POST["add_action"]))){  
		
				
                if(!empty($_POST["edit_action"])){
                    $sql="UPDATE $table_name SET `banner_text`='".$db_cms->removeQuote(get_entity($_POST["banner_text"]))."', `web_title`='".$db_cms->removeQuote(get_entity($_POST["web_title"]))."',`modified_date`='".$date."' WHERE `web_id`='".$db_cms->removeQuote($_POST["edit_action"])."'"; 
                }
                else{
                   $sql="INSERT INTO $table_name (`banner_text`,`web_title`,`created_date`) VALUES ('".$db_cms->removeQuote(get_entity($_POST["banner_text"]))."','".$db_cms->removeQuote(get_entity($_POST["web_title"]))."', '".$date."')"; 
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
			Study Resources
			<small>Control panel</small>
		</h1>
		<ol class="breadcrumb">
			<li><a href="index.php"><i class="fa fa-dashboard"></i> Dashboard</a></li>
			<li class="active">Study Resources</li>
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
							<h3 class="box-title">Study Resources - <?php echo ucfirst($_REQUEST["action"]);?> </h3>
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
						
						if(($_REQUEST["action"]=="edit" || $_REQUEST["action"]=="view") && !empty($_REQUEST["web_id"])){
							$sql="SELECT * FROM $table_name WHERE web_id='".$db_cms->removeQuote($_REQUEST["web_id"])."'";
							$res=$db_cms->select_query_with_row($sql);
							$c_id=$res["web_id"];
							$web_title=get_symbol($res["web_title"]);
							$banner_text=get_symbol($res["banner_text"]);
						}
						if($_REQUEST["action"]=="edit" || $_REQUEST["action"]=="add"){
							?>
							 <form role="form" class="form-horizontal" action="" method="post" enctype="multipart/form-data" id="home_tuition">
								<div class="box-body"> 
								<div class="form-group">
									<label class="control-label col-xs-2">Title&nbsp;<span class="star">*</span>&nbsp;:</label>
									<div class="col-xs-6">
										<div class="form-group">
											<input type="text" name="web_title" id="web_title" class="form-control" value="<?php echo $web_title;?>" maxlength="40"/>
										</div>
									</div>
								</div> 
							
							<div class="form-group">
									<label class="control-label col-xs-2">Inner Banner Text&nbsp;<span class="star">*</span>&nbsp;:</label>
									<div class="col-xs-6">
										<div class="form-group">
											<input type="text" name="banner_text" id="banner_text" class="form-control" value="<?php echo $banner_text;?>" maxlength="40"/>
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
										<td width="100"  style="vertical-align: middle"><?php echo $i;?></td>
										<td  width="400"><?php echo get_symbol($row["web_title"]); ?></td> 
										
										<td width="500" style="vertical-align: middle">
											<a class="btn btn-info" href="?action=view&web_id=<?php echo $row["web_id"];?>"><i class="fa fa-eye"></i> View</a>
											<a class="btn btn-success <?php echo ($is_edit_enabled)?"":"disabled";?>" href="<?php echo ($is_edit_enabled)?"?action=edit&web_id=".$row["web_id"]:"javascript:void(0);";?>"><i class="fa fa-edit"></i> Edit</a>
											<a onClick="return confirmDelete();" href="<?php echo $current_page;?>?web_id=<?=$row['web_id']?>&action=delete&web_id=<?=$row['web_id']?>" class="btn btn-danger"><i class="fa fa-trash"></i> Delete</a>
											<?php $page= $row['page'];?>
											<a class="btn btn-success"   href="manage_syllabus.php?resource_id=<?php echo $row["web_id"]?>"><i class="fa fa-edit"></i> Syllabus</a>
											
											 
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

	$(document).ready(function () {
		
		$('#submit_action').click(function() {   
			$("#home_tuition").validate({
					ignore: [],
		   
				  rules: {
						web_title:{
							required:true
						},
						banner_text:{
							required:true
						},
						
					 },        
				messages:{
					web_title:{required:"Please enter title"},
					banner_text:{required:"Please enter inner banner text"},
					   
				  },
				
			}); 
		});
	});
</script>
<?php include("include/footer.php");?>