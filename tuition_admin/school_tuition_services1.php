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
$sitetitle=" Tuition By Standards | ".$site_title;
//  manage settings + action---#
$is_add_enabled=true;
$is_edit_enabled=true;
$is_delete_enabled=true;
$web_id=$_REQUEST["web_id"];
$table_name="".DB_PREFIX."_school";
$current_page="school_tuition_services1.php";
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
	
    //$web_class = $db_cms->removeQuote($_POST["web_class"]);
	//$web_ans = $db_cms->removeQuote($_POST["web_ans"]);
	//$web_title = $db_cms->removeQuote($_POST["web_title"]);
	//$date = date('Y-m-d H:i:s');
    if(!empty($_POST["edit_action"])){
		$webclass = $db_cms->removeQuote(get_entity($_POST["web_class"]));
			$web_class = implode(', ',$webclass);
			$websubject = $db_cms->removeQuote(get_entity($_POST["web_subject"]));
			$web_subject = implode(', ',$websubject);
        $sql="UPDATE $table_name SET `web_class`='".$web_class."',`web_subject`='".$web_subject."' WHERE `web_id`='".$db_cms->removeQuote($_POST["edit_action"])."'";
    }
    else{
	   $webclass = $db_cms->removeQuote(get_entity($_POST["web_class"]));
			$web_class = implode(', ',$webclass);
			$websubject = $db_cms->removeQuote(get_entity($_POST["web_subject"]));
			$web_subject = implode(', ',$websubject);
			 $sql = "INSERT INTO  $table_name(`web_class`,`web_subject`) VALUES ( '".$web_class."', '".$web_subject."')"; 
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
                <li class="active">Tamilnadu  Management</li>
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
                                <h3 class="box-title">School  Management - <?php echo ucfirst($_REQUEST["action"]);?> </h3>
                                <div class="pull-right">
                                    <a class="btn bg-purple" href="<?php echo $current_page;?>"><i class="fa  fa-chevron-left"></i> &nbsp;Back</a>
                                </div>
                                <?php
                            }
                            else{
                                ?>
                                <h3 class="box-title">School Management </h3>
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
								$a=get_symbol($res["web_class"]);
								$part_class=explode(", ",$a);
								$b=get_symbol($res["web_subject"]);
								$part_subject=explode(", ",$b);
                            }
                            if($_REQUEST["action"]=="edit" || $_REQUEST["action"]=="add"){
                                ?>
                        <form role="form" class="form-horizontal" action="" method="post" enctype="multipart/form-data" id="faq">
                            <div class="box-body">
								<div class="form-group">
                                        <label class="control-label col-xs-2">Title<span class="star"></span>:</label>
                                        <div class="col-xs-6">
                                            <div class="form-group">

                                                <input type="text" name="web_title" id="web_title" class="form-control" value="Tuition By Standards" READONLY />
                                            </div>
                                        </div>
                                </div>  
								
								<div class="input_fields_wrap">
<div class="form-group">
<label class="col-xs-2 control-label" for="example-text-input">Standards</label>
<div class="col-md-3">
<?php for ($i=0;$i<count($part_class);$i++){ ?>
<input type="text" id="class" name="web_class[]" class="form-control" value="<?php echo get_symbol($part_class[$i]);?>" />
<a href="#" class="remove_field">Remove</a>
<?php } ?>
</div>
<button class="add_field_button">Add More</button>
</div>
</div>
								<!--<div class="form-group" >
                                        <label class="control-label col-xs-2">Standards<span class="star">*</span>:</label>
                                        <div class="col-xs-6">
											<?php for ($i=0;$i<count($part_class);$i++){ ?>
                                            <div class="form-group" id="fieldList">
                                               <input type="text" id="class" name="web_class[]" class="full_width form-control" value="<?php echo get_symbol($part_class[$i]);?>" >
											   <button type="button" id="delete" value="<?php echo $i ?>" onClick="Removefield();">Delete</button>
                                            </div>
											
											<?php } ?>
											<button class="add_field_button">Add More</button>
								
                                        </div>
                                </div>-->
  
  <style>
	li{list-style-type:none;}
	</style>
	<div class="form-group">
                                        <label class="control-label col-xs-2">Title<span class="star"></span>:</label>
                                        <div class="col-xs-6">
                                            <div class="form-group">

                                                <input type="text" name="web_title" id="web_title" class="form-control" value="Tuition By Subjects" READONLY />
                                            </div>
                                        </div>
                                </div>                               
								<div class="form-group" >
                                        <label class="control-label col-xs-2">Subjects<span class="star">*</span>:</label>
                                        <div class="col-xs-6">
											<?php for ($i=0;$i<count($part_subject);$i++){ ?>
                                            <div class="form-group" id="fieldList2">
                                               <input type="text" id="web_subject" name="web_subject[]" class="full_width form-control" value="<?php echo get_symbol($part_subject[$i]);?>" >
                                            </div>
											
											<?php } ?>
											<button class="btn bg-maroon" id="addMore2">Add more</button>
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
                        <form role="form" class="form-horizontal" action="" method="post" enctype="multipart/form-data">
                            <div class="box-body">
								

                                <div class="form-group">
                                        <label class="control-label col-xs-2">Standards</label>
                                        <div class="col-xs-6">
                                            <div class="view_space">
                                                <?php
                                                echo get_symbol($res['web_class']);
                                                ?>
                                            </div>
                                        </div>
                                </div>

                                 <!--<div class="form-group">
                                        <label class="control-label col-xs-2">Answer</label>
                                        <div class="col-xs-6">
                                            <div class="view_space">
                                                <?php
                                                echo get_symbol($res['web_ans']);
                                                ?>
                                            </div>
                                        </div>
                                </div>-->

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
                                    <th>Standards</th>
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
                                         <!--<td><? if(strlen($row["web_class"]) > 60){ echo strip_tags(substr(get_symbol($row["web_class"]),0,60)."...");}else{echo strip_tags(get_symbol($row["web_class"]));}?></td>-->
										 <td><?php echo $row["web_class"];?>
										   <td>
                                                <a class="btn btn-info" href="?action=view&web_id=<?php echo $row["web_id"];?>"><i class="fa fa-eye"></i> View</a>
                                                <a class="btn btn-success <?php echo ($is_edit_enabled)?"":"disabled";?>" href="<?php echo ($is_edit_enabled)?"?action=edit&web_id=".$row["web_id"]:"javascript:void(0);";?>"><i class="fa fa-edit"></i> Edit</a>
                                                <a onClick="return confirmDelete();" href="school_tuition_services.php?web_id=<?=$row['web_id']?>&action=delete" class="btn btn-danger">Delete</a>
                                             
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
            $(".delete_process").click(function(){
                $(".delete_modal_box").find("#del_proceed").attr("href","?action=delete&web_id="+$(this).data("delete-id"));
            });
     }); 
     function confirmDelete(){   
            answer = confirm("Do you want to delete this item?");
            if (answer ==0) 
            { 
                return false;
            } 
			//var d = document.getElementById("1");
//var element = document.getElementById("1");
//element.classList.add("display_none");
      }
	  
	  

$(document).ready(function() {
    var max_fields      = 10; //maximum input boxes allowed
    var wrapper         = $(".input_fields_wrap"); //Fields wrapper
    var add_button      = $(".add_field_button"); //Add button ID

    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
        e.preventDefault();
        if(x < max_fields){ //max input box allowed
            x++; //text box increment
            $(wrapper).append('<div class="form-group"><label class="col-md-2 control-label" for="example-text-input">Standard</label><div class="col-md-3"> <input type="text" id="class" name="web_class[]" class="form-control"  ></div><a href="#" class="remove_field">Remove</a></div>'); //add input box
        }
    });

    $(wrapper).on("click",".remove_field", function(e){ //user click on remove text
        e.preventDefault(); $(this).parent('div').remove(); x--;
    })
});
    
    $(document).ready(function () {
            
        $('#submit_action').click(function() {   
        $("#faq").validate({
			    ignore: [],
       
              rules: {
                    web_class:{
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
                web_class:{required:"Please enter question"},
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