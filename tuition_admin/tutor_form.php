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
$sitetitle="Enquiry_form | ".$site_title;
//  manage settings + action---#
$is_add_enabled=true;
$is_edit_enabled=true;
$is_delete_enabled=true;
$table_name="`".DB_PREFIX."_tutor_form`";
$current_page="tutor_form.php";
if(!empty($_REQUEST["action"])) {
    if ($_REQUEST["action"] == "edit" || $_REQUEST["action"] == "add" || $_REQUEST["action"] == "delete" || $_REQUEST["action"] == "view" || $_REQUEST["action"] == "enable" ||  $_REQUEST["action"] == "disable" ) {
     
        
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

// -------------------#

include("include/header.php"); 
include("include/sidebar.php");
?>
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <h1>
             Form Management
                <small>Control panel</small>
            </h1>
            <ol class="breadcrumb">
                <li><a href="#"><i class="fa fa-dashboard"></i>Form Management</a></li>
                <li class="active">Tutor Form</li>
            </ol>
        </section>

        <section class="content">
            <div class="row">
                <div class="col-xs-12">
                    <div class="box">
                        <div class="box-header col-xs-11">
                           
                                <h3 class="box-title">Tutor Form - <?php echo ucfirst($_REQUEST["action"]);?> </h3>
                                  <div class="pull-right">
                                </div>
                               
                        </div>
                        <div class="clearfix"></div>
                        <?php
                        $no_action=false;
                        if(!empty($_REQUEST["action"])){
                            $no_action=false;                           
                            if(($_REQUEST["action"]=="edit" || $_REQUEST["action"]=="view") && !empty($_REQUEST["web_id"])){
							$sql="SELECT * FROM $table_name WHERE web_id='".$db_cms->removeQuote($_REQUEST["web_id"])."'";
							$res=$db_cms->select_query_with_row($sql);
							$file_name=$res['document'];
							$image_name=$res['photo'];
                             }
                            if($_REQUEST["action"]=="edit" || $_REQUEST["action"]=="add"){
                                
                            }
                            else if($_REQUEST["action"]=="view"){
							  ?>
								<form role="form" class="form-horizontal" action="" method="post" enctype="multipart/form-data">
                                    <div class="box-body"> 
									<div class="form-group">
									<label class="control-label col-xs-2">Name</label>
									<div class="col-xs-6">
									<div class="view_space">
									<?php
									echo get_symbol($res['name']);
									?>
									</div>
									</div>
									</div>
									<div class="form-group">
									<label class="control-label col-xs-2">Phone no</label>
									<div class="col-xs-6">
									<div class="view_space">
									<?php
									echo get_symbol($res['phone_no']);
									?>
									</div>
									</div>
									</div><div class="form-group">
									<label class="control-label col-xs-2">Alternative Phone No</label>
									<div class="col-xs-6">
									<div class="view_space">
									<?php
									echo get_symbol($res['alt_phone']);
									?>
									</div>
									</div>
									</div><div class="form-group">
									<label class="control-label col-xs-2">Email</label>
									<div class="col-xs-6">
									<div class="view_space">
									<?php
									echo get_symbol($res['email']);
									?>
									</div>
									</div>
									</div><div class="form-group">
									<label class="control-label col-xs-2">Address</label>
									<div class="col-xs-6">
									<div class="view_space">
									<?php
									echo get_symbol($res['address']);
									?>
									</div>
									</div>
									</div><div class="form-group">
									<label class="control-label col-xs-2">Pincode</label>
									<div class="col-xs-6">
									<div class="view_space">
									<?php
									echo get_symbol($res['pincode']);
									?>
									</div>
									</div>
									</div><div class="form-group">
									<label class="control-label col-xs-2">Date of Birth</label>
									<div class="col-xs-6">
									<div class="view_space">
									<?php
									echo get_symbol($res['dob']);
									?>
									</div>
									</div>
									</div><div class="form-group">
									<label class="control-label col-xs-2">Qualification</label>
									<div class="col-xs-6">
									<div class="view_space">
									<?php
									echo get_symbol($res['qualification']);
									?>
									</div>
									</div>
									</div>
									<div class="form-group">
									<label class="control-label col-xs-2">Field of Qualification</label>
									<div class="col-xs-6">
									<div class="view_space">
									<?php
									echo get_symbol($res['field_qualification']);
									?>
									</div>
									</div>
									</div>
									
							
							<div class="form-group">
							<label class="col-xs-2 control-label">Photo</label>
							<div class="col-xs-6">
							<div class="view_space">
							<a href="../uploads/jointutor_document/<?=get_symbol($image_name)?>" target="_blank" >
							<img src="../uploads/jointutor_document/<?=get_symbol($image_name)?>" height="200px" width="200px"/> </a>
							</div>
							</div>
							</div>
							<div class="form-group">
							<label class="col-xs-2 control-label"> Cv / Resume</label>
							<div class="col-xs-6">
							<div class="view_space">
							<a href="../uploads/jointutor_document/<?=get_symbol($file_name)?>" target="_blank" ><i class="fa fa-file-pdf-o fa-4x " aria-hidden="true"></i> <?= get_symbol($file_name)?></a>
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
                            <table id="manage_about" class="table table-bordered table-striped">
                                <thead>
                                <tr>
									<th style="text-align:center">S.No</th>
                                    <th style="text-align:center">Name</th>
                                    <th style="text-align:center">Phone No</th> 
                                    <th>Action</th>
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
                                            <td width="100" align="center" class="align-middle"><?php echo $i;?></td>
                                            <td align="center" class="align-middle">
                                                <?php
                                                echo get_symbol($row["name"]);
                                                ?>
                                            </td> 
											
											<td align="center" class="align-middle">
                                                <?php
                                                echo get_symbol($row["phone_no"]);
                                                ?>
                                            </td> 
                                           

                                            <td class="align-middle">
											  <a class="btn btn-info" href="?action=view&web_id=<?php echo $row["web_id"];?>"><i class="fa fa-eye"></i> View</a>
											  <a onClick="return confirmDelete();" href="<?php echo $current_page;?>?web_id=<?=$row['web_id']?>&action=delete" class="btn btn-danger">Delete</a> 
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
<?php

if($no_action==true){
    ?>   
    <script>
        $(function () {
            $('#manage_about').DataTable();
            
        });
		  function confirmDelete(){   
            answer = confirm("Do you want to delete this item?");
            if (answer ==0) 
            { 
                return false;
            }   
        }
    </script>



 

<?php
}
include("include/footer.php");
?>
