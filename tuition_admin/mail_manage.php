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
$sitetitle="Mail management | ".$site_title;
//  manage settings + action---#
$is_add_enabled=true;
$is_edit_enabled=true;
$is_delete_enabled=true;
$web_id=$_REQUEST["web_id"];
$table_name="".DB_PREFIX."_mail";
$current_page="mail_manage.php";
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
    $web_title = $db_cms->removeQuote($_POST["web_title"]);
    $web_email = $db_cms->removeQuote($_POST["web_email"]);      
    $date = date('Y-m-d H:i:s');
    if(!empty($_POST["edit_action"])){
        $sql="UPDATE $table_name SET `web_title`='".$web_title."',`web_email`='".$web_email."',`modified_date`='".$date."' WHERE `web_id`='".$db_cms->removeQuote($_POST["edit_action"])."'";
    }
    else{
        $sql="INSERT INTO $table_name(`web_title`,`web_email`,`created_date`) VALUES ('".$web_title."','".$web_email."','".$date."')";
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
                Mail Management
                <small>Control panel</small>
            </h1>
            <ol class="breadcrumb">
                <li><a href="#"><i class="fa fa-dashboard"></i>Mail Management</a></li>
                <li class="active">Mail Management</li>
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
                                <h3 class="box-title">Mail Management - <?php echo ucfirst($_REQUEST["action"]);?> </h3>
                                <div class="pull-right">
                                    <a class="btn bg-purple" href="<?php echo $current_page;?>"><i class="fa  fa-chevron-left"></i> &nbsp;Back</a>
                                </div>
                                <?php
                            }
                            else{
                                ?>
                                <h3 class="box-title">Mail Management</h3>
                                <div class="pull-right">
                                   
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
                        <form role="form" class="form-horizontal" action="" method="post" enctype="multipart/form-data" id="pages">
                            <div class="box-body">

                                 <div class="form-group">
                                        <label class="control-label col-xs-2">Title<span class="star">*</span>:</label>
                                        <div class="col-xs-6">
                                            <div class="form-group">
												<?php if($_REQUEST["action"] != "add"){  ?>
													<input type="text" name="web_title" id="web_title" class="form-control" value="<?php echo get_symbol($res["web_title"]);?>" READONLY />
												<?}else{?>
													<input type="text" name="web_title" id="web_title" class="form-control" value="<?php echo get_symbol($res["web_title"]);?>"/>
												<?}?>
                                            </div>
                                        </div>
                                </div>
								
								  <div class="form-group">
                                        <label class="control-label col-xs-2">Email<span class="star">*</span>:</label>
                                        <div class="col-xs-6">
                                            <div class="form-group">
													<input type="text" name="web_email" id="web_email" class="form-control" value="<?php echo get_symbol($res["web_email"]);?>"/>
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
                            <table id="manage_pages" class="table table-bordered table-striped">
                                <thead>
                                <tr>
                                    <th>S.No.</th>
                                    <th>Title</th>
									<th>Email</th>
								    <th>Action</th>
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
                                            <td><?php echo $i;?></td>
                                          <td><?php echo get_symbol($row["web_title"]);?></td>
										  <td><?php echo get_symbol($row["web_email"]);?></td>
										   <td>
                                                
                                                <a class="btn btn-success <?php echo ($is_edit_enabled)?"":"disabled";?>" href="<?php echo ($is_edit_enabled)?"?action=edit&web_id=".$row["web_id"]:"javascript:void(0);";?>"><i class="fa fa-edit"></i> Edit</a>
                                                
                                             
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
            $('#manage_pages').DataTable();
           
     }); 
    
        
    $(document).ready(function () {
            
        $('#submit_action').click(function() {   
        $("#pages").validate({
			    ignore: [],
       
              rules: {
                    web_title:{
                        required:true
                    },
					
					web_email:{
                        required:true,
						email:true
                    },
                  },        
            messages:{
                web_title:{required:"Please enter title"},
				web_email:{required:"Please enter email id"},
               },
			 
        }); 
    });
 });
    </script>
<?php 
include("include/footer.php");
?>