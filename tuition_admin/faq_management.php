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
$sitetitle=" FAQ | ".$site_title;
//  manage settings + action---#
$is_add_enabled=true;
$is_edit_enabled=true;
$is_delete_enabled=true;
$web_id=$_REQUEST["web_id"];
$table_name="".DB_PREFIX."_faq_manage";
$current_page="faq_management.php";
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
	
    $web_ques = $db_cms->removeQuote($_POST["web_ques"]);
	$web_ans = $db_cms->removeQuote($_POST["web_ans"]);
	$web_title = $db_cms->removeQuote($_POST["web_title"]);
	
    $date = date('Y-m-d H:i:s');
    if(!empty($_POST["edit_action"])){
        $sql="UPDATE $table_name SET `web_ques`='".$web_ques."',`web_ans`='".$web_ans."',`web_title`='".$web_title."',`modified_date`='".$date."' WHERE `web_id`='".$db_cms->removeQuote($_POST["edit_action"])."'";
    }
    else{
        $sql="INSERT INTO $table_name(`web_ques`,`web_ans`,`web_title`,`created_date`) VALUES ('".$web_ques."','".$web_ans."','".$web_title."','".$date."')";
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
                Content Management
                <small>Control panel</small>
            </h1>
            <ol class="breadcrumb">
                <li><a href="#"><i class="fa fa-dashboard"></i>Content Management</a></li>
                <li class="active">FAQ Management</li>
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
                                <h3 class="box-title">FAQ Management - <?php echo ucfirst($_REQUEST["action"]);?> </h3>
                                <div class="pull-right">
                                    <a class="btn bg-purple" href="<?php echo $current_page;?>"><i class="fa  fa-chevron-left"></i> &nbsp;Back</a>
                                </div>
                                <?php
                            }
                            else{
                                ?>
                                <h3 class="box-title">FAQ Management </h3>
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
                        <form role="form" class="form-horizontal" action="" method="post" enctype="multipart/form-data" id="faq">
                            <div class="box-body">

                               
								<div class="form-group">
                                        <label class="control-label col-xs-2">Question<span class="star">*</span>:</label>
                                        <div class="col-xs-6">
                                            <div class="form-group">
                                               <textarea id="web_ques" name="web_ques" class="full_width form-control" ><?php echo get_symbol($res["web_ques"]);?></textarea>
                                            </div>
                                        </div>
                                </div>
								
								<div class="form-group">
									<label class="control-label col-xs-2">Classification&nbsp;<span class="star">*</span>&nbsp;:</label>
									<div class="col-xs-6">
										<div class="form-group"> 
											<?php if($res['web_title']=="Teacher") {?> <?php $chk="checked='checked'";?> <?php }else{$chk="";}?>
											<input type="radio" name="web_title" id="web_title"  value="Teacher" <?=$chk?> style="
											margin-top: 10px;" />&nbsp;Teacher&nbsp;&nbsp;
											<?php if($res['web_title']=="Student") { $chk="checked='checked'"; }elseif($_REQUEST["action"] == "add"){$chk="checked='checked'";}else{$chk="";}?>
											<input type="radio" name="web_title" id="web_title"  value="Student" <?=$chk?>/>&nbsp;Student
										</div>
									</div>
								</div>
	
								<div class="form-group">
                                    <label class="col-xs-2 control-label">Answer<span class="star">*</span>:</label>
										<div class="col-xs-6">
												<div class="form-group">
													<textarea id="web_ans" name="web_ans" class="full_width" data-error="#errname"><?php echo get_symbol($res["web_ans"]);?></textarea>
												 <span id="errname"></span> </div>
										</div>
                                </div>
								
								  <script type="text/javascript" language="javascript1.2" src="ckeditor/ckeditor.js"></script>
								 <script type="text/javascript">
                                    var ckedit=CKEDITOR.replace("web_ans",
                                        {
                                            height:"125", width:"665",
                                            filebrowserBrowseUrl : 'ckeditor/ckfinder/ckfinder.html',
                                            filebrowserImageBrowseUrl : 'ckeditor/ckfinder/ckfinder.html?type=Images',
                                            filebrowserFlashBrowseUrl : 'ckeditor/ckfinder/ckfinder.html?type=Flash',
                                            filebrowserUploadUrl : 'ckeditor/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Files',
                                            filebrowserImageUploadUrl : 'ckeditor/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Images',
                                            filebrowserFlashUploadUrl : 'ckeditor/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Flash'
                                        });
                                </script>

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
                            elseif($_REQUEST["action"]=="view"){
                                ?>
                        <form role="form" class="form-horizontal" action="" method="post" enctype="multipart/form-data">
                            <div class="box-body">
								<div class="form-group">
                                        <label class="control-label col-xs-2">Classification</label>
                                        <div class="col-xs-6">
                                            <div class="view_space">
                                                <?php
                                                echo get_symbol($res['web_title']);
                                                ?>
                                            </div>
                                        </div>
                                </div>

                                <div class="form-group">
                                        <label class="control-label col-xs-2">Question</label>
                                        <div class="col-xs-6">
                                            <div class="view_space">
                                                <?php
                                                echo get_symbol($res['web_ques']);
                                                ?>
                                            </div>
                                        </div>
                                </div>

                                 <div class="form-group">
                                        <label class="control-label col-xs-2">Answer</label>
                                        <div class="col-xs-6">
                                            <div class="view_space">
                                                <?php
                                                echo get_symbol($res['web_ans']);
                                                ?>
                                            </div>
                                        </div>
                                </div>

                                <div class="form-group">
                                    <div class="col-xs-2"></div>
                                    <div class="col-xs-6">
                                      <a class="btn bg-purple" href="<?php echo $current_page;?>"><i class="fa  fa-chevron-left"></i> &nbsp;Back</a>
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
                            <table id="manage_faq" class="table table-bordered table-striped">
                                <thead>
                                <tr>
                                    <th>S.No.</th>
                                    <th>Question</th>
									<th>Classification</th>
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
                                         <td><?php echo $i;?></td>
                                         <td><? if(strlen($row["web_ques"]) > 60){ echo strip_tags(substr(get_symbol($row["web_ques"]),0,60)."...");}else{echo strip_tags(get_symbol($row["web_ques"]));}?></td>
										 <td><?php echo $row["web_title"];?>
										   <td>
                                                <a class="btn btn-info" href="?action=view&web_id=<?php echo $row["web_id"];?>"><i class="fa fa-eye"></i> View</a>
                                                <a class="btn btn-success <?php echo ($is_edit_enabled)?"":"disabled";?>" href="<?php echo ($is_edit_enabled)?"?action=edit&web_id=".$row["web_id"]:"javascript:void(0);";?>"><i class="fa fa-edit"></i> Edit</a>
                                                <a onClick="return confirmDelete();" href="faq_management.php?web_id=<?=$row['web_id']?>&action=delete" class="btn btn-danger">Delete</a>
                                             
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
            $('#manage_faq').DataTable();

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
        $("#faq").validate({
			    ignore: [],
       
              rules: {
                    web_ques:{
                        required:true
                    },
                    web_ans:{
                         required: function() 
                        {
                         CKEDITOR.instances.web_ans.updateElement();
                        },
					},
                    
                 },        
            messages:{
                web_ques:{required:"Please enter question"},
                web_ans:{required:"Please enter answer"},         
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
<?php 
include("include/footer.php");
?>