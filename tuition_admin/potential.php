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
$sitetitle="Potential | ".$site_title;
//  manage settings + action---#
$is_add_enabled=true;
$is_edit_enabled=true;
$is_delete_enabled=true;
$web_id=$_REQUEST["web_id"];
$table_name="".DB_PREFIX."_potential";
$current_page="potential.php";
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
// work images
 if(!empty($_FILES["upload_file"]) && $_FILES["upload_file"]["error"]!=4) {
        if (validate_image($_FILES["upload_file"])) {
    if ($_FILES['upload_file']['name'] != "") {
        list($width,$height) = getimagesize($_FILES['upload_file']['tmp_name']);
        if($width<750||$height<340)
        { 
            $v = $_FILES['upload_file']['name'];
            $source = $_FILES['upload_file']['tmp_name'];
            $v = time().$v;
            $parts=explode(".",$v);
            $v=$parts[0].".png";
            $originalpath = "../webupload/original/potential/".$v;
            $thumbnailpath = "../webupload/thumb/potential/".$v;
            move_uploaded_file($source,$originalpath);
            include_once('../includes/imgresize.php');
            resize($originalpath, $thumbnailpath, 750, 340);
        }
        else
        { 
            include('../includes/resize.php');
            $v = $_FILES['upload_file']['name'];
            $source = $_FILES['upload_file']['tmp_name'];
            $v = time().$v;
            $originalpath = "../webupload/original/potential/".$v;
            $thumbnailpath = "../webupload/thumb/potential/".$v;
            move_uploaded_file($source,$originalpath);
            $objimg = new SimpleImage();
            $objimg -> load($originalpath);
            $objimg -> resize(750,340);
            $objimg -> save($thumbnailpath);

        }
    }
        }
}
else { 
    $v = get_entity($_REQUEST['theValue']); 
} 

if(!empty($_POST["submit_action"]) && (!empty($_POST["edit_action"]) || !empty($_POST["add_action"]))){  
 $web_title = $db_cms->removeQuote($_POST["web_title"]);
    $min_val = $db_cms->removeQuote($_POST["min_val"]);
	$min_wage = $db_cms->removeQuote($_POST["min_wage"]);
    $max_val = $db_cms->removeQuote($_POST["max_val"]);
	$max_wage = $db_cms->removeQuote($_POST["max_wage"]);
    $date = date('Y-m-d H:i:s');
    if(!empty($_POST["edit_action"])){
        $sql="UPDATE $table_name SET `web_title`='".$web_title."',`min_val`='".$min_val."',`web_image`='".$v."',`min_wage`='".$min_wage."',`max_val`='".$max_val."',`max_wage`='".$max_wage."' WHERE `web_id`='".$db_cms->removeQuote($_POST["edit_action"])."'";
    }
    else{
        $sql="INSERT INTO $table_name(`web_title`,`min_val`,`web_image`,`min_wage`,`max_val`,`max_wage`) VALUES ('".$web_title."','".$min_val."','".$v."','".$min_wage."','".$max_val."','".$max_wage."')";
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
                <li><a href="#"><i class="fa fa-dashboard"></i> Content Management</a></li>
                <li class="active">Earning Potential</li>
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
                                <h3 class="box-title">Earning Potential - <?php echo ucfirst($_REQUEST["action"]);?> </h3>
                                <div class="pull-right">
                                    <a class="btn bg-purple" href="<?php echo $current_page;?>"><i class="fa  fa-chevron-left"></i> &nbsp;Back</a>
                                </div>
                                <?php
                            }
                            else{
                                ?>
                                <h3 class="box-title">Earning Potential</h3>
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
								$work_path=get_symbol($res['web_image']);
                            }
                            if($_REQUEST["action"]=="edit" || $_REQUEST["action"]=="add"){
                                ?>
                        <form role="form" class="form-horizontal" action="" method="post" enctype="multipart/form-data" id="work">
                            <div class="box-body">

                                 <div class="form-group">
                                        <label class="control-label col-xs-2">Title<span class="star">*</span>:</label>
                                        <div class="col-xs-6">
                                            <div class="form-group">
											<? if($_REQUEST["action"]=="add"){?>
											<input type="text" name="web_title" id="web_title" class="form-control" value="<?php echo get_symbol($res["web_title"]);?>"  />
											<?}?>
											<? if($_REQUEST["action"]=="edit"){?>
												<input type="text" name="web_title" id="web_title" class="form-control" value="<?php echo get_symbol($res["web_title"]);?>" READONLY />
											<?}?>
											 </div>
                                        </div>
                                </div>
								 <div class="form-group">
                                        <label class="control-label col-xs-2">Minimum Wage<span class="star">*</span>:</label>
                                        <div class="col-xs-2">
                                            <div class="form-group">
												<input type="text" name="min_val" id="min_val" class="form-control" value="<?php echo get_symbol($res["min_val"]);?>"  />
											 </div>
                                        </div>
										 <label class="control-label col-xs-2">Minimum time<span class="star">*</span>:</label>
                                        <div class="col-xs-2">
                                            <div class="form-group">
												<input type="text" name="min_wage" id="min_wage" class="form-control" value="<?php echo get_symbol($res["min_wage"]);?>"  />
											 </div>
                                        </div>
                                </div>
								
								
								 <div class="form-group">
                                        <label class="control-label col-xs-2">Maximum Wage<span class="star">*</span>:</label>
                                        <div class="col-xs-2">
                                            <div class="form-group">
												<input type="text" name="max_val" id="max_val" class="form-control" value="<?php echo get_symbol($res["max_val"]);?>"  />
											 </div>
                                        </div>
										 <label class="control-label col-xs-2">Maximum Time<span class="star">*</span>:</label>
                                        <div class="col-xs-2">
                                            <div class="form-group">
												<input type="text" name="max_wage" id="max_wage" class="form-control" value="<?php echo get_symbol($res["max_wage"]);?>"  />
											 </div>
                                        </div>
                                </div>
								
								
								
                            
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">Image<span class="star">*</span>:</label>
                                    <div class="col-sm-6">
                                        <?php if($_REQUEST["action"] != "add"){  ?>
                                            <div>
                                                <img src="<?php echo $sitepath;?>webupload/thumb/potential/<?php echo $work_path;?>" alt="Image" />
                                            </div>
                                            <br/>
                                        <?php  }  ?>
                                        <div class="form-group">
                                            <input type="file" id="upload_file" name="upload_file" accept=".jpeg, .jpg, .png, .gif"   onchange="return bannerimagecheck();"/>
                                            <p class="help-block">(Required Image Size (Width*Height): 750*340. Upload .jpg, .jpeg, .gif, .png)</p>
                                            <input type="hidden" value="<?=$work_path?>" id="theValue" name="theValue" />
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
                            elseif($_REQUEST["action"]=="view"){
                                ?>
                        <form role="form" class="form-horizontal" action="" method="POST" enctype="multipart/form-data">
                            <div class="box-body">
								<div class="form-group">
                                        <label class="control-label col-xs-2">Title</label>
                                        <div class="col-xs-6">
                                            <div class="view_space">
                                                <?php
                                                echo get_symbol($res['web_title']);
                                                ?>
                                            </div>
                                        </div>
                                </div>
								 <div class="form-group">
                                        <label class="control-label col-xs-2">Minimum Wage</label>
                                        <div class="col-xs-6">
                                            <div class="view_space">
                                                <?php
                                                echo get_symbol($res['min_val']);
                                                ?>
                                            </div>
								</div>
								</div>
								 <div class="form-group">
								 <label class="control-label col-xs-2">Minimum Time</label>
										<div class="col-xs-2">
                                            <div class="view_space">
                                                <?php
                                                echo get_symbol($res['min_wage']);
                                                ?>
                                            </div>
                                        </div>
                                </div>
								 <div class="form-group">
                                        <label class="control-label col-xs-2">Maximum Wage</label>
                                        <div class="col-xs-2">
                                            <div class="view_space">
                                                <?php
                                                echo get_symbol($res['max_val']);
                                                ?>
                                            </div>
                                        </div>
									</div>
									 <div class="form-group">
										 <label class="control-label col-xs-2">Maximum Time</label>
										<div class="col-xs-2">
                                            <div class="view_space">
                                                <?php
                                                echo get_symbol($res['max_wage']);
                                                ?>
                                            </div>
                                        </div>
                                </div>

                                
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">Image</label>
                                    <div class="col-sm-6">
                                            <div>
                                                <img src="<?php echo $sitepath;?>webupload/thumb/potential/<?php echo $work_path;?>" alt="Image" style="width:500px;"/>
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
                        else {
                            no_action:
                            $no_action = true;
                            ?>
                            <div class="box-body">
                            <table id="manage_work" class="table table-bordered table-striped">
                                <thead>
                                <tr>
                                    <th>S.No.</th>
                                    <th>Title</th>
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
            $('#manage_work').DataTable();
         }); 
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
        $("#work").validate({
			    ignore: [],
       
              rules: {
                    web_title:{
                        required:true
                    },
					
                 theValue:{
                        required:true
					 },
					
                 },        
            messages:{
                web_title:{required:"Please enter title"},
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