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
$sitetitle="Settings | ".$site_title;
$web_id=$_REQUEST["web_id"];
//  manage settings + action---#
$is_add_enabled=true;
$is_edit_enabled=true;
$is_delete_enabled=true;

$table_name="".DB_PREFIX."_setting";
$current_page="site_setting.php";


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
 if(!empty($_FILES["upload_file"]) && $_FILES["upload_file"]["error"]!=4) {
        if (validate_image($_FILES["upload_file"])) {
    if ($_FILES['upload_file']['name'] != "") {
        list($width,$height) = getimagesize($_FILES['upload_file']['tmp_name']);
        if($width<490||$height<490)
        { 
            $v = $_FILES['upload_file']['name'];
            $source = $_FILES['upload_file']['tmp_name'];
            $v = time().$v;
            $parts=explode(".",$v);
            $v=$parts[0].".png";
            $originalpath = "../webupload/original/contact/".$v;
            $thumbnailpath = "../webupload/thumb/contact/".$v;
            move_uploaded_file($source,$originalpath);
            include_once('../includes/imgresize.php');
            resize($originalpath, $thumbnailpath,370, 370);
        }
        else
        { 
            include('../includes/resize.php');
            $v = $_FILES['upload_file']['name'];
            $source = $_FILES['upload_file']['tmp_name'];
            $v = time().$v;
            $originalpath = "../webupload/original/contact/".$v;
            $thumbnailpath = "../webupload/thumb/contact/".$v;
            move_uploaded_file($source,$originalpath);
            $objimg = new SimpleImage();
            $objimg -> load($originalpath);
            $objimg -> resize(370,370);
            $objimg -> save($thumbnailpath);
        }
			}
					}
						}		
else { 
    $v = get_entity($_REQUEST['theValue']); 
}
if(!empty($_POST["submit_action"]) && (!empty($_POST["edit_action"]) || !empty($_POST["add_action"])) ){

           
				         
                if(!empty($_POST["edit_action"])){
                     $sql="UPDATE $table_name SET `web_title`='".$db_cms->removeQuote(get_entity($_POST["web_title"]))."',`web_email`='".$db_cms->removeQuote(get_entity($_POST["web_email"]))."',`web_phone`='".$db_cms->removeQuote(get_entity($_POST["web_phone"]))."',`web_phone_hindi`='".$db_cms->removeQuote(get_entity($_POST["web_phone_hindi"]))."',`web_copyright`='".$db_cms->removeQuote(get_entity($_POST["web_copyright"]))."',`web_time`='".$db_cms->removeQuote(get_entity($_POST["web_time"]))."',`home_about`='".$db_cms->removeQuote(get_entity($_POST["home_about"]))."', `web_image`='".$v."',`modified_date`=CURDATE() WHERE `web_id`='".$db_cms->removeQuote($_POST["edit_action"])."'"; 
                }
				else{
					
                 $sql="INSERT INTO $table_name(`web_title`,`web_image`,`web_email`, `web_phone`,`web_phone_hindi`,`web_copyright`,`web_time`,`home_about`, `modified_date`) VALUES ('".$db_cms->removeQuote(get_entity($_POST["web_title"]))."','".$v."','".$db_cms->removeQuote(get_entity($_POST["web_email"]))."','".$db_cms->removeQuote(get_entity($_POST["web_phone"]))."','".$db_cms->removeQuote(get_entity($_POST["web_phone_hindi"]))."','".$db_cms->removeQuote(get_entity($_POST["web_copyright"]))."','".$db_cms->removeQuote(get_entity($_POST["web_time"]))."','".$db_cms->removeQuote(get_entity($_POST["home_about"]))."',CURDATE())";	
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
                Site Settings
                <small>Control panel</small>
            </h1>
            <ol class="breadcrumb">
                <li><a href="#"><i class="fa fa-dashboard"></i> Site Settings</a></li>
                <li class="active">Site Settings </li>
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
                                <h3 class="box-title">Site Settings - <?php echo ucfirst($_REQUEST["action"]);?> </h3>
                               <div class="pull-right">
                                    <a class="btn bg-purple" href="<?php echo $current_page;?>"><i class="fa  fa-chevron-left"></i> &nbsp;Back</a>
                                </div>
                                <?php
                            }
                            else{
                                ?>
                                <h3 class="box-title">Site Settings </h3>
                               <!--<div class="pull-right">
                                  <a class="btn display bg-maroon <?php echo ($is_add_enabled)?"":"disabled";?>" href="<?php echo ($is_add_enabled)?"?action=add":"javascript:void(0);";?>"><i class="fa  fa-plus"></i> &nbsp;Add</a>
                                </div>-->  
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
								$img_path=get_symbol($res['web_image']);
                                 
                            }
                            if($_REQUEST["action"]=="edit" || $_REQUEST["action"]=="add"){
                                
                                ?>
                                <form role="form" class="form-horizontal" action="" method="post" enctype="multipart/form-data" id="setting_form">
                                    <div class="box-body"> 

                                <div class="form-group">
                                    <label class="control-label col-xs-2">Site Title<span class="star">*</span>:</label>
                                    <div class="col-xs-6">
                                        <div class="form-group">
                                            <input type="text" name="web_title" id="web_title" class="form-control" value="<?php echo get_symbol($res['web_title']);?>" />  
                                        </div>

                                    </div>  
                                </div>

                                  <div class="form-group">
                                    <label class="control-label col-xs-2">Site Email<span class="star">*</span>:</label>
                                    <div class="col-xs-6">
                                        <div class="form-group">
                                            <input type="text" name="web_email" id="web_email" class="form-control" value="<?php echo get_symbol($res['web_email']);?>" />  
                                        </div>

                                    </div>  
                                </div>

                                <div class="form-group">
                                    <label class="col-xs-2 control-label">Site Phone<span class="star">*</span>:</label>
                                    <div class="col-xs-6">
                                            <div class="form-group">
                                                <input type="text" name="web_phone" id="web_phone" class="form-control" value="<?php echo get_symbol($res['web_phone']);?>"/> 
                                            </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="col-xs-2 control-label">Hindi Site Phone<span class="star">*</span>:</label>
                                    <div class="col-xs-6">
                                            <div class="form-group">
                                                <input type="text" name="web_phone_hindi" id="web_phone_hindi" class="form-control" value="<?php echo get_symbol($res['web_phone_hindi']);?>"/> 
                                            </div>
                                    </div>
                                </div>

                              
								
								<div class="form-group">
                                    <label class="col-xs-2 control-label">Footer About<span class="star">*</span>:</label>
                                    <div class="col-xs-6">
                                            <div class="form-group">
                                                <textarea id="home_about" name="home_about" class=" form-control full_width"><?php echo get_symbol($res['home_about']);?></textarea>
                                            </div>
                                    </div>
                                </div>
								
								 <div class="form-group">
                                    <label class="col-xs-2 control-label">Site Copyright<span class="star">*</span>:</label>
                                    <div class="col-xs-6">
                                            <div class="form-group">
                                                <textarea id="web_copyright" name="web_copyright" class="full_width"><?php echo get_symbol($res['web_copyright']);?></textarea>
                                            </div>
                                    </div>
                                </div>
								  <script type="text/javascript" language="javascript1.2" src="ckeditor/ckeditor.js"></script>
								 <script type="text/javascript">
                                    var ckedit=CKEDITOR.replace("web_copyright",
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
                                    <label class="col-xs-2 control-label">Coaching Time<span class="star">*</span>:</label>
                                    <div class="col-xs-6">
                                            <div class="form-group">
                                                <textarea id="web_time" name="web_time" class=" form-control full_width"><?php echo get_symbol($res['web_time']);?></textarea>
                                            </div>
                                    </div>
                                </div>
								<div class="form-group">
                                    <label class="col-sm-2 control-label">Image<span class="star">*</span>:</label>
                                    <div class="col-sm-6">
                                        <?php if($_REQUEST["action"] != "add"){  ?>
                                            <div>
                                                <img src="<?php echo $sitepath;?>webupload/thumb/contact/<?php echo $img_path;?>" alt="Image" style="width:300px;"/>
                                            </div>
                                            <br/>
                                        <?php  }  ?>
                                        <div class="form-group">
                                            <input type="file" id="upload_file" name="upload_file" accept=".jpeg, .jpg, .png, .gif"   onChange="return bannerimagecheck();"/>
                                            <p class="help-block">(Required Image Size (Width*Height): 470*470. Upload .jpg, .jpeg, .gif, .png)</p>
                                            <input type="hidden" value="<?=$img_path?>" id="theValue" name="theValue" />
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
                            elseif($_REQUEST["action"]=="view"){
                                ?>
                                <form role="form" class="form-horizontal" action="" method="post" enctype="multipart/form-data">
                                    <div class="box-body"> 

                                    <div class="form-group">
                                        <label class="control-label col-xs-2">Site Title</label>
                                        <div class="col-xs-6">
                                            <div class="view_space">
                                                <?php echo get_symbol($res['web_title']);?>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-xs-2 control-label">Site Email</label>
                                        <div class="col-xs-6">
                                            <div class="view_space">
                                               <?php echo get_symbol($res['web_email']);?>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-xs-2 control-label">Site phone</label>
                                        <div class="col-xs-6">
                                            <div class="view_space">
                                               <?php echo get_symbol($res['web_phone']);?>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-xs-2 control-label">Hindi Site phone</label>
                                        <div class="col-xs-6">
                                            <div class="view_space">
                                               <?php echo get_symbol($res['web_phone_hindi']);?>
                                            </div>
                                        </div>
                                    </div>

                                   

                                   
									<div class="form-group">
                                        <label class="col-xs-2 control-label">Home About</label>
                                        <div class="col-xs-6">
                                            <div class="view_space">
                                               <?php echo get_symbol($res['home_about']);?>
                                            </div>
                                        </div>
                                    </div>
									<div class="form-group">
                                        <label class="control-label col-xs-2">Site Copyright</label>
                                        <div class="col-xs-6">
                                            <div class="view_space">
                                                <?php echo get_symbol($res['web_copyright']);?>
                                            </div>
                                        </div>
                                    </div>
									<div class="form-group">
                                        <label class="control-label col-xs-2">Coaching Time</label>
                                        <div class="col-xs-6">
                                            <div class="view_space">
                                                <?php echo get_symbol($res['web_time']);?>
                                            </div>
                                        </div>
                                    </div>
									<div class="form-group">
                                    <label class="col-sm-2 control-label">Image</label>
                                    <div class="col-sm-6">
                                            <div>
                                                <img src="<?php echo $sitepath;?>webupload/thumb/contact/<?php echo $img_path;?>" alt="Image" style="width:300px;"/>
                                            </div>
                                            <br/>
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
                        else{
                            no_action:
                            $no_action=true;
                            ?>
                        <div class="box-body">
                            <table id="manage_setting" class="table table-bordered table-striped">
                                <thead>
                                <tr>
                                    <th>S.No.</th>
                                    <th>Site Title</th> 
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
                                            <td>
                                                <?php
                                                echo get_symbol($row["web_title"]);
                                                ?>
                                            </td> 
                                            <td>
                                                <a class="btn btn-info" href="?action=view&web_id=<?php echo $row["web_id"];?>"><i class="fa fa-eye"></i> View</a>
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
    $("#setting_form").validate({
    ignore: [],
    debug: false,
           rules: {
                web_title:{
                    required:true
                },
                web_email:{
                required: true,
				email:true
                },
				web_phone:{
                    required:true
                },
				
				home_about:{
                    required:true,
					 minlength: 6,
                     maxlength: 170
                },
				web_copyright:{
                         required: function() 
                        {
                         CKEDITOR.instances.web_copyright.updateElement();
                        },
   
                 },
				 web_time:{
                         required: true
   
                 },
               
            },        
        messages:{
            web_title:{required:"Please enter title"},
            web_email:{required:"Please enter email"}, 
			web_phone:{required:"Please enter phone"},
           
			home_about:{required:"Please enter home about"},
			web_copyright:{required:"Please enter copyright details"},
			web_time:{required:"Please enter coaching time"},
			
        },
    }); 
        
    });
    });

$.validator.addMethod("phoneno", function(phone_number, element) {
            phone_number = phone_number.replace(/\s+/g, "");
            return this.optional(element) || phone_number.length > 9 && 
            phone_number.match(/^((\+[1-9]{1,4}[ \-]*)|(\([0-9]{2,3}\)[ \-]*)|([0-9]{2,4})[ \-]*)*?[0-9]{3,4}?[ \-]*[0-9]{3,4}?$/);
        }, "<br />Please specify a valid phone number");
</script>

<?php
}

include("include/footer.php");
?>