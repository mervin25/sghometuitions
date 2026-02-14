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
$sitetitle="School Coaching | ".$site_title;
//  manage settings + action---#
$is_add_enabled=false;
$is_edit_enabled=false;
$is_delete_enabled=true;
$web_id=$_REQUEST["web_id"];
$table_name="".DB_PREFIX."_school_coaching";
$table_location="".DB_PREFIX."_locate";
$table_syllabus="".DB_PREFIX."_syllabus";
$table_marks="".DB_PREFIX."_marks";
$table_time="".DB_PREFIX."_time";
$table_classes="".DB_PREFIX."_classes";
$current_page="school_coaching.php";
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
                 School Coaching Form Management
                <small>Control panel</small>
            </h1>
            <ol class="breadcrumb">
                <li><a href="#"><i class="fa fa-dashboard"></i>Home</a></li>
                <li class="active">School Coaching Form </li>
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
                                <h3 class="box-title">School Coaching Form  - <?php echo ucfirst($_REQUEST["action"]);?> </h3>
                                <div class="pull-right">
                                    <a class="btn bg-purple" href="<?php echo $current_page;?>"><i class="fa  fa-chevron-left"></i> &nbsp;Back</a>
                                </div>
                                <?php
                            }
                            else{
                                ?>
                                <h3 class="box-title">School Coaching Form </h3>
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
                                 $sql="SELECT *,(select web_name from $table_location l where l.web_id=t.city) as city_name,(select syllabus from $table_syllabus s where s.web_id=t.syllabus) as syllabus_name ,(select marks from $table_marks m where m.web_id=t.marks) as marks_ob,(select timepreference from $table_time ti where ti.web_id=t.marks) as time_prefer FROM $table_name t WHERE web_id='".$web_id."' ";
                                $res=$db_cms->select_query_with_row($sql);
								
                            }
                        if($_REQUEST["action"]=="edit" || $_REQUEST["action"]=="add"){
                            }
                            elseif($_REQUEST["action"]=="view"){
                                ?>
                        <form role="form" class="form-horizontal" action="" method="post" enctype="multipart/form-data">
                            <div class="box-body">
								
								<div class="form-group">
								<div class="col-xs-6">
                                         <label class="control-label col-xs-6"><h4>Parent's Information:</h4></label>
										</div>
										</div>
                                <div class="form-group">
                                        <label class="control-label col-xs-2">Parent's Name:</label>
                                        <div class="col-xs-6">
                                            <div class="view_space">
                                                <?php
                                                echo get_symbol($res['parent_name']);
                                                ?>
                                            </div>
                                        </div>
                                </div>

                                 <div class="form-group">
                                        <label class="control-label col-xs-2">Parent's Email</label>
                                        <div class="col-xs-6">
                                            <div class="view_space">
                                                <?php
                                                echo get_symbol($res['email']);
                                                ?>
                                            </div>
                                        </div>
                                </div>
								<div class="form-group">
                                        <label class="control-label col-xs-2">Parent's Phone No</label>
                                        <div class="col-xs-6">
                                            <div class="view_space">
                                                <?php
                                                echo get_symbol($res['parent_mob']);
                                                ?>
                                            </div>
                                        </div>
                                </div>
								<div class="form-group">
                                        <label class="control-label col-xs-2">Parent's Alternate Phone No:</label>
                                        <div class="col-xs-6">
                                            <div class="view_space">
                                                <?php
                                                echo get_symbol($res['parent_alt_mob']);
                                                ?>
                                            </div>
                                        </div>
                                </div>
								<div class="form-group">
								<div class="col-xs-6">
                                        <label class="control-label col-xs-6"><h4>Student's Information:</h4></label>
										</div>
										</div>
								<div class="form-group">
                                        <label class="control-label col-xs-2">Student's Name</label>
                                        <div class="col-xs-6">
                                            <div class="view_space">
                                                <?php
                                                echo get_symbol($res['stud_name']);
                                                ?>
                                            </div>
                                        </div>
                                </div>
								<div class="form-group">
                                        <label class="control-label col-xs-2">Gender</label>
                                        <div class="col-xs-6">
                                            <div class="view_space">
                                                <?php
                                                echo get_symbol($res['gender']);
                                                ?>
                                            </div>
                                        </div>
                                </div>
								<div class="form-group">
                                        <label class="control-label col-xs-2">Address</label>
                                        <div class="col-xs-6">
                                            <div class="view_space">
                                                <?php
                                                echo get_symbol($res['address']);
                                                ?>
                                            </div>
                                        </div>
                                </div>
				<div class="form-group">
                                        <label class="control-label col-xs-2">Pincode</label>
                                        <div class="col-xs-6">
                                            <div class="view_space">
                                                <?php
                                                echo get_symbol($res['pincode']);
                                                ?>
                                            </div>
                                        </div>
                                </div>
								<div class="form-group">
                                        <label class="control-label col-xs-2">City</label>
                                        <div class="col-xs-6">
                                            <div class="view_space">
											
                                                <?php
												
                                                echo get_symbol($res['city_name']);
                                                ?>
                                            </div>
                                        </div>
                                </div>
								<div class="form-group">
                                        <label class="control-label col-xs-2">No.of Learners</label>
                                        <div class="col-xs-6">
                                            <div class="view_space">
                                                <?php
                                                echo get_symbol($res['learners']);
                                                ?>
                                            </div>
                                        </div>
                                </div>
											<?php
											  $e = explode(',', get_symbol($res['class']));
											 $sql_class="select * from $table_classes where web_id='$e[0]' ";
											 $res_class=$db_cms->select_query_with_row($sql_class);
											 ?>
											 
								<div class="form-group">
                                        <label class="control-label col-xs-2">Section</label>
                                        <div class="col-xs-6">
                                            <div class="view_space">
                                             <?
                                                echo get_symbol($res_class['classname']);
                                                ?>
                                            </div>
                                        </div>
                                </div>
											 
								<div class="form-group">
                                        <label class="control-label col-xs-2">Class</label>
                                        <div class="col-xs-6">
                                            <div class="view_space">
                                             <?
                                                echo get_symbol($e[1]);
                                                ?>
                                            </div>
                                        </div>
                                </div>
								
								<div class="form-group">
                                        <label class="control-label col-xs-2">Subject</label>
                                        <div class="col-xs-6">
                                            <div class="view_space">
                                                <?php
                                                echo get_symbol($res['subject']);
                                                ?>
                                            </div>
                                        </div>
                                </div>
								<div class="form-group">
                                        <label class="control-label col-xs-2">School Name</label>
                                        <div class="col-xs-6">
                                            <div class="view_space">
                                                <?php
                                                echo get_symbol($res['school_name']);
                                                ?>
                                            </div>
                                        </div>
                                </div>
								<div class="form-group">
                                        <label class="control-label col-xs-2">Syllabus</label>
                                        <div class="col-xs-6">
                                            <div class="view_space">
                                                <?php
                                                echo get_symbol($res['syllabus_name']);
                                                ?>
                                            </div>
                                        </div>
                                </div>
								<div class="form-group">
                                        <label class="control-label col-xs-2">Marks Obtained</label>
                                        <div class="col-xs-6">
                                            <div class="view_space">
                                                <?php
                                                echo get_symbol($res['marks_ob']);
                                                ?>
                                            </div>
                                        </div>
                                </div>
								<div class="form-group">
                                        <label class="control-label col-xs-2">Understand About Student</label>
                                        <div class="col-xs-6">
                                            <div class="view_space">
                                                <?php
                                                echo get_symbol($res['abt_student']);
                                                ?>
                                            </div>
                                        </div>
                                </div>
								<div class="form-group">
                                        <label class="control-label col-xs-2">What We Must Be Focused?</label>
                                        <div class="col-xs-6">
                                            <div class="view_space">
                                                <?php
                                                echo get_symbol($res['focus']);
                                                ?>
                                            </div>
                                        </div>
                                </div><div class="form-group">
                                        <label class="control-label col-xs-2">What Duration You Need?</label>
                                        <div class="col-xs-6">
                                            <div class="view_space">
                                                <?php
                                                echo get_symbol($res['time_duration']);
                                                ?>
                                            </div>
                                        </div>
                                </div>
								<div class="form-group">
                                        <label class="control-label col-xs-2">How Many Days You Need?</label>
                                        <div class="col-xs-6">
                                            <div class="view_space">
                                                <?php
                                                echo get_symbol($res['no_of_days']);
                                                ?>
                                            </div>
                                        </div>
                                </div>
								<div class="form-group">
                                        <label class="control-label col-xs-2">Time Preference</label>
                                        <div class="col-xs-6">
                                            <div class="view_space">
                                                <?php
                                                echo get_symbol($res['time_prefer']);
                                                ?>
                                            </div>
                                        </div>
                                </div>
								<div class="form-group">
                                        <label class="control-label col-xs-2">Choice of Tutor</label>
                                        <div class="col-xs-6">
                                            <div class="view_space">
                                                <?php
                                                echo get_symbol($res['tutor_pref']);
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
                            <table id="manage_banner" class="table table-bordered table-striped">
                                <thead>
                                <tr>
                                    <th>S.No.</th>
                                    <th>Name</th>
									<th>Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php
                                $sql="SELECT * FROM $table_name ORDER BY `web_id` DESC ";
                                $res=$db_cms->select_query_with_rows($sql);
                                if($res!=FALSE){
                                    $i=1;
                                    foreach ($res as $row){
                                        ?>
                                        <tr>
                                            <td><?php echo $i;?></td>
                                          <td><?php echo get_symbol($row["stud_name"]);?></td>
										 
										  <td>
                                                <a class="btn btn-info" href="?action=view&web_id=<?php echo $row["web_id"];?>"><i class="fa fa-eye"></i> View</a>
                                                <a class="btn display_none btn-success <?php echo ($is_edit_enabled)?"":"disabled";?>" href="<?php echo ($is_edit_enabled)?"?action=edit&web_id=".$row["web_id"]:"javascript:void(0);";?>"><i class="fa fa-edit"></i> Edit</a>
                                                <a onClick="return confirmDelete();" href="school_coaching.php?web_id=<?=$row['web_id']?>&action=delete" class="btn btn-danger">Delete</a>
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
    </script>
<?php 
include("include/footer.php");
?>