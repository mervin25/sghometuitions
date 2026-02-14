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
$sitetitle="Gate | ".$site_title;
//  manage settings + action---#
$is_add_enabled=false;
$is_edit_enabled=true;
$is_delete_enabled=false;
$web_id=$_REQUEST["web_id"];
$table_name="".DB_PREFIX."_middle_manage";
$current_page="gate_management.php";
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
// gate images
 if(!empty($_FILES["upload_file"]) && $_FILES["upload_file"]["error"]!=4) {
        if (validate_image($_FILES["upload_file"])) {
    if ($_FILES['upload_file']['name'] != "") {
        list($width,$height) = getimagesize($_FILES['upload_file']['tmp_name']);
        if($width<427||$height<342)
        { 
            $v = $_FILES['upload_file']['name'];
            $source = $_FILES['upload_file']['tmp_name'];
            $v = time().$v;
            $parts=explode(".",$v);
            $v=$parts[0].".png";
            $originalpath = "../webupload/original/gate/".$v;
            $thumbnailpath = "../webupload/thumb/gate/".$v;
            move_uploaded_file($source,$originalpath);
            include_once('../includes/imgresize.php');
            resize($originalpath, $thumbnailpath, 370, 290);
        }
        else
        { 
            include('../includes/resize.php');
            $v = $_FILES['upload_file']['name'];
            $source = $_FILES['upload_file']['tmp_name'];
            $v = time().$v;
            $originalpath = "../webupload/original/gate/".$v;
            $thumbnailpath = "../webupload/thumb/gate/".$v;
            move_uploaded_file($source,$originalpath);
            $objimg = new SimpleImage();
            $objimg -> load($originalpath);
            $objimg -> resize(370,290);
            $objimg -> save($thumbnailpath);

        }
			}
				}
					}
else { 
    $v = get_entity($_REQUEST['theValue']); 
} 

if(!empty($_POST["submit_action"]) && (!empty($_POST["edit_action"]) || !empty($_POST["add_action"]))){  
    $web_page="gate"; 
	$web_desc = $db_cms->removeQuote($_POST["web_desc"]);
    $date = date('Y-m-d H:i:s');
    if(!empty($_POST["edit_action"])){
        $sql="UPDATE $table_name SET `web_desc`='".$web_desc."',`web_image`='".$v."',`modified_date`='".$date."',`web_page`='".$web_page."' WHERE `web_id`='".$db_cms->removeQuote($_POST["edit_action"])."'";
    }
    else{
        $sql="INSERT INTO $table_name(`web_desc`,`web_image`,`created_date`,`web_page`) VALUES ('".$web_desc."','".$v."','".$date."','".$web_page."')";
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
                 Students Gate Management
                <small>Control panel</small>
            </h1>
            <ol class="breadcrumb">
                <li><a href="#"><i class="fa fa-dashboard"></i>Students Gate Management</a></li>
                <li class="active">Students Gate Management</li>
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
                                <h3 class="box-title">Students Gate Management - <?php echo ucfirst($_REQUEST["action"]);?> </h3>
                                <div class="pull-right">
                                    <a class="btn bg-purple" href="<?php echo $current_page;?>"><i class="fa  fa-chevron-left"></i> &nbsp;Back</a>
                                </div>
                                <?php
                            }
                            else{
                                ?>
                                <h3 class="box-title">Students Gate Management</h3>
                                <div class="pull-right">
                                    <a class="btn display_none bg-maroon <?php echo ($is_add_enabled)?"":"disabled";?>" href="<?php echo ($is_add_enabled)?"?action=add":"javascript:void(0);";?>"><i class="fa  fa-plus"></i> &nbsp;Add</a>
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
								$work_path=get_symbol($res['web_image']);
                            }
                            if($_REQUEST["action"]=="edit" || $_REQUEST["action"]=="add"){
                                ?>
                        <form role="form" class="form-horizontal" action="" method="post" enctype="multipart/form-data" id="gate">
                            <div class="box-body">

                                 
								<?php if($web_id != 21){?>
								<div class="form-group">
                                    <label class="col-xs-2 control-label">Description<span class="star">*</span>:</label>
                                    <div class="col-xs-6">
                                            <div class="form-group">
                                                <textarea id="web_desc" name="web_desc" class="full_width" data-error="#errname"  ><?php echo get_symbol($res["web_desc"]);?></textarea>
                                            <span id="errname"></span> </div>
                                    </div>
                                </div>
								<? } ?>
								  <script type="text/javascript" language="javascript1.2" src="ckeditor/ckeditor.js"></script>
								 <script type="text/javascript">
                                    var ckedit=CKEDITOR.replace("web_desc",
                                        {
                                            height:"125", width:"665",
                                            filebrowserBrowseUrl : 'ckeditor/ckfinder/ckfinder.html',
                                            filebrowserImageBrowseUrl : 'ckeditor/ckfinder/ckfinder.html?type=Images',
                                            filebrowserFlashBrowseUrl : 'ckeditor/ckfinder/ckfinder.html?type=Flash',
                                            filebrowserUploadUrl : 'ckeditor/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Files',
                                            filebrowserImageUploadUrl : 'ckeditor/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Images',
                                            filebrowserFlashUploadUrl : 'ckeditor/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Flash',
											removePlugins: 'image'
                                        });
                                </script>
								<?php if($web_id==21){?>
								<div class="form-group">
                                        <label class="control-label col-xs-2">Title<span class="star">*</span>:</label>
                                        <div class="col-xs-6">
                                            <div class="form-group">
                                                <input type="text" name="web_desc" id="web_title" class="form-control" value="<?php echo get_symbol($res["web_desc"]);?>" READONLY />
                                            </div>
                                        </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">Image<span class="star">*</span>:</label>
                                    <div class="col-sm-6">
                                        <?php if($_REQUEST["action"] != "add"){  ?>
                                            <div>
                                                <img src="<?php echo $sitepath;?>webupload/thumb/gate/<?php echo $work_path;?>" alt="Image" style="width:300px;"/>
                                            </div>
                                            <br/>
                                        <?php  }  ?>
                                        <div class="form-group">
                                            <input type="file" id="upload_file" name="upload_file" accept=".jpeg, .jpg, .png, .gif"   onchange="return bannerimagecheck();"/>
                                            <p class="help-block">(Required Image Size (Width*Height): 370*367. Upload .jpg, .jpeg, .gif, .png)</p>
                                            <input type="hidden" value="<?=$work_path?>" id="theValue" name="theValue" />
                                        </div>
                                    </div>
                                </div>
								<? } ?>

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
                                        <label class="control-label col-xs-2">Description</label>
                                        <div class="col-xs-6">
                                            <div class="view_space">
                                                <?php
                                                echo get_symbol($res['web_desc']);
                                                ?>
                                            </div>
                                        </div>
                                </div>
								<?php if($web_id==21){?>
								<div class="form-group">
                                    <label class="col-sm-2 control-label">Image</label>
                                    <div class="col-sm-6">
                                            <div>
                                                <img src="<?php echo $sitepath;?>webupload/thumb/gate/<?php echo $work_path;?>" alt="Image" style="width:100px;"/>
                                            </div>
                                            <br/>
                                    </div>
                                </div> 
								<? } ?>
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
                            <table id="manage_gate" class="table table-bordered table-striped">
                                <thead>
                                <tr>
                                    <th>S.No.</th>
                                    <th>Description</th>
                                    <th>Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php
                                $sql="SELECT * FROM $table_name where web_page='gate' ";
                                $res=$db_cms->select_query_with_rows($sql);
                                if($res!=FALSE){
                                    $i=1;
                                    foreach ($res as $row){
                                        ?>
                                        <tr>
                                            <td><?php echo $i;?></td>
                                      	   <td><? if(strlen($row["web_desc"]) > 40){ echo strip_tags(substr(get_symbol($row["web_desc"]),0,40)."...");}else{echo strip_tags(get_symbol($row["web_desc"]));}?></td>
                                            <td>
                                                <a class="btn btn-info" href="?action=view&web_id=<?php echo $row["web_id"];?>"><i class="fa fa-eye"></i> View</a>
                                                <a class="btn btn-success <?php echo ($is_edit_enabled)?"":"disabled";?>" href="<?php echo ($is_edit_enabled)?"?action=edit&web_id=".$row["web_id"]:"javascript:void(0);";?>"><i class="fa fa-edit"></i> Edit</a>
                                                <a onClick="return confirmDelete();" href="gate_management.php?web_id=<?=$row['web_id']?>&action=delete" class="btn display_none btn-danger">Delete</a>
                                             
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
        function confirmDelete(){   
            answer = confirm("Do you want to delete this item?");
            if (answer ==0) 
            { 
                return false;
            }   
        } 
        
        function bannerimagecheck()
        {   
            document.getElementById('theValue').value=$('input[id=upload_file]').val().replace(/C:\\fakepath\\/i, ''); 
            return true;
        }

        $(document).ready(function () {
            
        $('#submit_action').click(function() {   
        $("#gate").validate({
			    ignore: [],
       
              rules: {
                   
					web_desc:{
                         required: true,
						 minlength: 6,
                        maxlength: 130,
   
					},
                
                    theValue:{
                        required:true
					 },
                 },        
            messages:{
				web_desc:{required:"Please enter description"},   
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
<?php 
include("include/footer.php");
?>