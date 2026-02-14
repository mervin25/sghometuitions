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
$sitetitle="Social Media | ".$site_title;
$web_id=$_REQUEST["web_id"];
//  manage settings + action---#
$is_add_enabled=true;
$is_edit_enabled=true;
$is_delete_enabled=true;
$table_name="".DB_PREFIX."_social";
$current_page="socialmedia.php";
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
            $sql="DELETE FROM $table_name WHERE `Web_id`='".$db_cms->removeQuote($web_id)."'";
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
			if(!empty($_POST["submit_action"]) && (!empty($_POST["edit_action"]) || !empty($_POST["add_action"])) ){
					if(!empty($_POST["edit_action"])){
						$sql="UPDATE $table_name SET `web_title`='".$db_cms->removeQuote(get_entity($_POST["web_title"]))."',`web_link`='".$db_cms->removeQuote(get_entity($_POST["web_link"]))."',`modified_date`=CURDATE() WHERE `web_id`='".$db_cms->removeQuote($_POST["edit_action"])."'";
					}
					else{
					
						$sql="INSERT INTO $table_name(`web_title`,`web_link`,`modified_date`) VALUES ('".$db_cms->removeQuote(get_entity($_POST["web_title"]))."','".$db_cms->removeQuote(get_entity($_POST["web_link"]))."',CURDATE())";	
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
                Social Media
                <small>Control panel</small>
            </h1>
            <ol class="breadcrumb">
                <li><a href="#"><i class="fa fa-dashboard"></i> Social Media</a></li>
                <li class="active">Social Media </li>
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
                                <h3 class="box-title">Social Media - <?php echo ucfirst($_REQUEST["action"]);?> </h3>
                               <div class="pull-right">
                                    <a class="btn bg-purple" href="<?php echo $current_page;?>"><i class="fa  fa-chevron-left"></i> &nbsp;Back</a>
                                </div>
                                <?php
                            }
                            else{
                                ?>
                                <h3 class="box-title">Social Media </h3>
                               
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
                            $no_action=false;
                          
                            if(($_REQUEST["action"]=="edit" || $_REQUEST["action"]=="view") && !empty($web_id)){
                                $sql="SELECT * FROM $table_name WHERE web_id='".$db_cms->removeQuote($web_id)."'";
                                $res=$db_cms->select_query_with_row($sql);
                            }
                            if($_REQUEST["action"]=="edit" || $_REQUEST["action"]=="add"){
                                ?>
                                <form role="form" class="form-horizontal" action="" method="post" enctype="multipart/form-data" id="social_form">
                               <div class="box-body"> 
									<div class="form-group">
                                        <label class="control-label col-xs-2">Title<span class="star">*</span>:</label>
                                        <div class="col-xs-6">
                                            <div class="form-group">
                                                <input type="text" name="web_title" id="web_title" class="form-control" value="<?php echo get_symbol($res['web_title'])?>" READONLY />  
                                            </div>
										</div>
                                    </div>
									
                                <div class="form-group">
                                    <label class="col-xs-2 control-label">Link<span class="star">*</span>:</label>
                                    <div class="col-xs-6">
                                            <div class="form-group">
                                                <input type="text" name="web_link" id="web_link" class="form-control" value="<?php echo get_symbol($res['web_link'])?>"/> 
                                            </div>
                                    </div>
                                </div>
								
								<div class="form-group">
                                    <label class="col-xs-2 control-label">&nbsp;</label>
                                    <div class="col-xs-6">
                                        <div>
                                            <?php
                                                $action=($_REQUEST["action"]=="edit")?"edit_action":(($_REQUEST["action"]=="add")?"add_action":"none_action");
                                                $val=(!empty($res))?$res["web_id"]:"1";
                                                ?>
                                                <div class="form-group">
                                                    <input type="hidden" name="<?php echo $action;?>" value="<?php echo $val;?>"/>
                                                    <input type="submit" name="submit_action" value="Submit" id="submit_action" class="btn btn-success"> &nbsp;<a class="btn bg-purple" href="<?php echo $current_page;?>">Back</a>
                                                </div>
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
                            <table id="manage_social" class="table table-bordered table-striped">
                                <thead>
                                <tr>
                                    <th>S.No.</th>
                                    <th>Title</th> 
									<th>Link</th>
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
                                            <td><?php echo get_symbol($row["web_title"]); ?></td> 
											<td> <?php echo get_symbol($row["web_link"]);?>&nbsp; &nbsp; <a href="<?=get_symbol($row["web_link"])?>" target="blank"><i class="fa fa-external-link" style="color:blue;"></i></a></td> 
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
<?php

if($no_action==true){
    ?>
    <?php
}
else
{
    ?> 
<script type="text/javascript">
$(document).ready(function () {
        
    $('#submit_action').click(function() {   
    $("#social_form").validate({
   
          rules: {
                web_title:{
                    required:true
                },
                web_link:{
                required: true,
                url: true
                },
               
            },        
        messages:{
            web_title:{required:"Please enter title"},
            web_link:{required:"Please enter  link"},         
                 
        },
    }); 
        
    });
    });
</script>
<?php
}
include("include/footer.php");
?>