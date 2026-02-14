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
$sitetitle="Location Covered| ".$site_title;
//  manage settings + action---#
$is_add_enabled=true;
$is_edit_enabled=true;
$is_delete_enabled=true;
$web_id=$_REQUEST["web_id"];
$table_name="".DB_PREFIX."_location_cover";
$current_page="location_cover.php";
if(!empty($_REQUEST["action"])) {
    if ($_REQUEST["action"] == "edit" || $_REQUEST["action"] == "add" || $_REQUEST["action"] == "delete" || $_REQUEST["action"] == "view" || $_REQUEST["action"] == "enable" || $_REQUEST["action"] == "disable") {
        if($_REQUEST["action"] == "edit" && !$is_edit_enabled){
            $_SESSION["cms_status"]="error";
            $_SESSION["cms_msg"]="Edit action disabled!";
            header('Location:'.$current_page.'');
            exit();
        }
		 if($_REQUEST['action']=="enable")
        {
            $sql="UPDATE $table_name SET `status`='1' WHERE `web_id`='".$_REQUEST['web_id']."'";    
            $res=$db_cms->update_query($sql);	
			$sql="UPDATE $table_name SET `status`='1' WHERE `web_parent`='".$_REQUEST['web_id']."'";    
            $res=$db_cms->update_query($sql);			
            $_SESSION["cms_msg"]="Enable successfully!";
            header('Location:'.$current_page.'');
            exit();
                
          }
        if($_REQUEST['action']=="disable")
        {  
            $sql="UPDATE $table_name SET `status`='0' WHERE `web_id`='".$_REQUEST['web_id']."'";
			$res=$db_cms->update_query($sql);
			$sql="UPDATE $table_name SET `status`='0' WHERE `web_parent`='".$_REQUEST['web_id']."'";    
            $res=$db_cms->update_query($sql);		 	
            $_SESSION["cms_msg"]="Disable successfully!";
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

        if($_REQUEST["action"] == "delete" && $is_delete_enabled && !empty($web_id)){
            $sql="DELETE FROM $table_name WHERE `web_id`='".$db_cms->removeQuote($web_id)."'";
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
		$web_name = $db_cms->removeQuote($_POST["web_name"]);
		
		$date = date('Y-m-d H:i:s');
			if(!empty($_POST["edit_action"])){
				$sql="UPDATE $table_name SET `web_name`='".$web_name."' WHERE `web_id`='".$db_cms->removeQuote($_POST["edit_action"])."'";
			}
			else{
				$sql="INSERT INTO $table_name(`web_name`,`web_parent`) VALUES ('".$web_name."','0')";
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
?>
<?php
include("include/sidebar.php");
?>
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <h1>
                 Location Management
                <small>Control panel</small>
            </h1>
            <ol class="breadcrumb">
                <li><a href="#"><i class="fa fa-dashboard"></i> Location Management</a></li>
                <li class="active">State</li>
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
                                <h3 class="box-title">State - <?php echo ucfirst($_REQUEST["action"]);?> </h3>
                                <div class="pull-right">
                                    <a class="btn bg-purple" href="<?php echo $current_page;?>"><i class="fa  fa-chevron-left"></i> &nbsp;Back</a>
                                </div>
                                <?php
                            }
                            else{
                                ?>
                                <h3 class="box-title">State</h3>
                                <div class="pull-right">
                                    <a class="btn bg-maroon <?php echo ($is_add_enabled)?"":"disabled";?>" href="<?php echo ($is_add_enabled)?"?action=add":"javascript:void(0);";?>"><i class="fa  fa-plus"></i> &nbsp;Add</a>
                                </div>  
                                <?php
                            }
                            ?>
                        </div>
                        <div class="clearfix"></div>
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
						if(($_REQUEST["action"]=="edit" || $_REQUEST["action"]=="view") && !empty($web_id)){
                                $sql="SELECT * FROM $table_name WHERE web_id='".$web_id."' ";
                                $res=$db_cms->select_query_with_row($sql);
						    }
                        if($_REQUEST["action"]=="edit" || $_REQUEST["action"]=="add"){
                                ?>
                        <form role="form" class="form-horizontal" action="" method="post" enctype="multipart/form-data" id="banner">
                            <div class="box-body">
								<div class="form-group">
                                        <label class="control-label col-xs-2">State<span class="star">*</span>:</label>
                                        <div class="col-xs-6">
                                            <div class="form-group">
                                                <input type="text" name="web_name" id="web_name" class="form-control" value="<?php echo get_symbol($res["web_name"]);?>"/>
                                            </div>
                                        </div>
                                </div>
	
							    <div class="form-group">
                                    <label class="col-sm-2 control-label">&nbsp;</label>
                                    <div class="col-sm-6">
                                        <?php
                                           $action=($_REQUEST["action"]=="edit")?"edit_action":(($_REQUEST["action"]=="add")?"add_action":"none_action");
                                            $val=(!empty($res))?$res["web_id"]:"1";
                                            ?>
                                            <div class="form-group">
                                                <input type="hidden" name="<?php echo $action;?>" value="<?php echo $val;?>"/>
                                                <input type="submit" id="submit_action" name="submit_action" value="Submit" class="btn btn-success"/> 
                                                 &nbsp;<a class="btn bg-purple" href="<?php echo $current_page;?>">Back</a> 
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
                        else {
                            no_action:
                            $no_action = true;
                            ?>
                            <div class="box-body">
                            <table id="manage_banner" class="table table-bordered table-striped">
                                <thead>
                                <tr>
                                    <th>S.No.</th>
                                    <th>State</th>
									<th>Status</th>
								    <th>Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php
                                $sql="SELECT * FROM $table_name where web_parent='0' ORDER BY web_id DESC ";
                                $res=$db_cms->select_query_with_rows($sql);
                                if($res!=FALSE){
                                    $i=1;
                                    foreach ($res as $row){
                                        ?>
                                        <tr>
                                            <td><?php echo $i;?></td>
                                          <td><?php echo get_symbol($row["web_name"]);?></td>
										 <td><?php if($row['status']=='0') { ?>
                                                 <a href="<?=$current_page?>?web_id=<?php echo $row["web_id"];?>&action=enable"  title="Active"><font color="green" size="4"><i class="fa fa-check"></i></font></a>
                                               <?php } else { ?>
                                                 <a href="<?=$current_page?>?web_id=<?php echo $row["web_id"];?>&action=disable"  title="In Active"><font color="red" size="4"><i class="fa fa-times"></i></font></a>                           
                                         <?php } ?></td>
										    <td>
                                                <a class="btn btn-success <?php echo ($is_edit_enabled)?"":"disabled";?>" href="<?php echo ($is_edit_enabled)?"?action=edit&web_id=".$row["web_id"]:"javascript:void(0);";?>"><i class="fa fa-edit"></i> Edit</a>
                                                <a onClick="return confirmDelete();" href="location_cover.php?web_id=<?=$row['web_id']?>&action=delete" class="btn btn-danger">Delete</a>
												 <a class="btn btn-success" href="city.php?p_id=<?php echo get_symbol($row['web_id']); ?>" ><i class="fa fa-menu"></i>Manage District</a>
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
<script>
        $(function () {  
            $('#manage_banner').DataTable();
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
        $("#banner").validate({
			     rules: {
                    web_name:{
                        required:true
                    },
                   
                 },        
            messages:{
                web_name:{required:"Please enter state"},
               },
	
        }); 
    });
 });
 
    </script>
<?php 
include("include/footer.php");
?>