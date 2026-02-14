<?php
include('lib/config.php');
$pagetitle = "Join Us";
include('includes/html.php');
include('includes/header.php');

$web_id = $_REQUEST['web_id'];
$res_work = $db_cms->select_query("select * from $table_manage_page");
$res_page = $db_cms->select_query("select * from $table_image_content  where `web_id` = '8' ");
$res_banner_image = $db_cms->select_query("select * from $table_banner_image where `web_title` ='Join Tutor'");
$res_current_open = $db_cms->select_query("select * from $table_career");
if ($web_id != '') {
    $res_post = $db_cms->select_query_with_row("select web_title from $table_career where `web_id` = $web_id ");
}
$res_study_content = $db_cms->select_query("select * from $table_image_content where `web_title` ='Career'");
$res_testimonials = $db_cms->select_query("select * from $table_testimonials where `designation` ='teacher' ORDER BY `web_id` DESC");
$res_home_tuition = $db_cms->select_query("select * from $table_home_tuition LIMIT 8");
$res_potential = $db_cms->select_query("select * from $table_potential");
?>
<div class="firsthead">
    <section>
        <div class="header-inner two joinbanner">
            <div class="inner text-center joinus_text">
                <h4 class="title text-white uppercase"><?php echo $res_page[0]['web_title']; ?></h4>
                <h3><?php echo $res_page[0]['web_desc']; ?><h3>

            </div>
            <div class="overlay bg-opacity-5"></div>
            <img src="<?php echo $sitepath; ?>webupload/thumb/banner/<?= $res_banner_image[0]['web_image'] ?>" alt="<?php echo $site_title ?>" class="img-responsive" style="height:100%;width:100%;" />
        </div>

    </section>
    <div class="clear"></div>

    <section class="innerpage" style="padding: 30px 30px !important" ;>
        <div class="wrapper">
            <div class="responsetutor"><?php echo $res_page[0]['web_desc']; ?></div>
            <div class="row mb50">
                <form name="contactform" method="post" action="send_email.php" id="contact_form" enctype="multipart/form-data" onsubmit="return Validate(this);">
                    <div class="col-md-7 wow fadeInDown" style="visibility: visible; padding-left:0px;">
                        <div class="smart-forms bmargin">
                            <h3 class="contact-title" style="margin:0px !important;margin-left:8px !important;">Work with us</h3>
                            <div class="section col-md-12" style="margin-top:10px !important;">

                                <label class="error-message" id="err_name" style="color:red;"></label>
                                <label class="error-message" id="err_mobile" style="color:red;"></label>
                                <label class="error-message" id="err_altmobile" style="color:red;"></label>
                                <label class="error-message" id="err_email" style="color:red;"></label>
                                <label class="error-message" id="err_address" style="color:red;"></label>
                                <label class="error-message" id="err_dob" style="color:red;"></label>
                                <label class="error-message" id="err_pincode" style="color:red;"></label>
                                <label class="error-message" id="err_qual" style="color:red;"></label>
                                <label class="error-message" id="err_fqual" style="color:red;"></label>
                            </div>
                            <?php if ($_REQUEST['action'] == "send") {
                            ?>
                                <div class="send text-center" style="color:green;padding-bottom:18px;margin-left:10px;"><? echo "Thank you for applying job. We will be in touch with you very soon !!."; ?></div>
                            <?php }
                            if ($_REQUEST['action'] == "fail") {
                            ?>
                                <div class="fail text-center" style="color:red;padding-bottom:18px;margin-left:10px;"><? echo "Your message is not send. Please try again!"; ?></div>
                            <?php  } ?>
                            <div class="section col-md-6">
                                <label class="field">
                                    <input name="name" type="text" id="name" placeholder="Name of the Applicant" class="inp_box" />
                                </label>
                            </div>
                            <div class="section col-md-6">
                                <label class="field">
                                    <input name="email" type="text" maxlength="50" id="email" placeholder="Email" class="inp_box" />
                                </label>
                            </div>


                            <div class="section col-md-6">
                                <label class="field">
                                    <input name="phone_no" type="number" maxlength="10" id="phone_no" placeholder="Phone Number" minlength="10" class="inp_box" />
                                </label>
                            </div>


                            <div class="section col-md-6">
                                <label class="field">
                                    <input name="alt_phone" type="number" maxlength="10" id="alt_phone" placeholder="Alternate Number" minlength="10" class="inp_box" />
                                </label>
                            </div>


                            <div class="section col-md-12">
                                <label class="field">
                                    <textarea name="address" type="text" id="address" placeholder="Address" class="inp_box" style="width: 100%;padding: 15px;"></textarea>
                                </label>
                            </div>
                            <div class="section col-md-6">
                                <label class="field">
                                    <input name="pincode" type="number" id="pincode" maxlength="6" placeholder="Pincode" class="inp_box" />
                                </label>
                            </div>
                            <div class="section col-md-6">
                                <label class="field">
                                    <select class="selectpicker" name="field_qualification" id="field_qualification">
                                        <option value="">Field of Qualification - Major </option>
                                        <option>Biological</option>
                                        <option>Chemistry</option>
                                        <option>Physics</option>
                                        <option>Mathematics </option>
                                        <option>Arts </option>
                                        <option>Engineering</option>
                                        <option>Language</option>
                                        <option>Music</option>
                                        <option>Others</option>
                                    </select>
                                </label>
                            </div>
                            <div class="section col-md-6">
                                <label class="field">
                                    <select name="qualification" id="qualification" class="selectpicker">
                                        <option value="">Educational qualification</option>
                                        <option>PhD </option>
                                        <option>MPhil</option>
                                        <option>Post graduate </option>
                                        <option>Bachelor </option>
                                        <option>Diploma / Certified </option>
                                        <option>Currently pursuing UG </option>
                                    </select>
                                </label>
                            </div>

                            <div class="section col-md-6">
                                <label class="field">
                                    <input name="dob" type="text" id="dob" placeholder="Date of Birth" class="inp_box" autocomplete="off" />
                                </label>
                            </div>




                        </div>
                        <div class="clearfix">
                        </div>
                    </div>
                    <div class="col-md-5 frm2 wow fadeInDown" style="visibility: visible; padding-left:0px;">
                        <div class="smart-forms bmargin">


                            <div class="section col-md-8">
                                <label class="field">
                                    <label class="error-message" class="form-control" id="err_msg" style="color:black;">Upload Your Photo ( <font color="red"><b> Note* : jpg/jpeg/png </b></font>)</label>
                                </label>
                            </div>
                            <div class="section col-md-12">
                                <label class="field prepend-icon">
                                    <input type="file" name="uploaded_photo" id="uploaded_photo" class="form-control" accept="image/*" style="padding-top:10px; "></input>

                                    <div id="err_file"></div>
                                </label>
                                <label class="error-message" id="err_upphoto" style="color:red;"></label>
                            </div>
                            <div class="section col-md-8">
                                <label class="field">
                                    <label class="error-message" class="form-control" id="err_msg" style="color:black;">Upload Your CV / Resume ( <font color="red"><b> Note* : pdf/word </b></font>)</label>
                                </label>
                            </div>


                            <div class="section col-md-12">
                                <label class="field prepend-icon">
                                    <input type="file" name="uploaded_file" id="uploaded_file" class="form-control" accept="application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document" style="padding-top:10px; "></input>

                                    <div id="err_file"></div>
                                </label>
                                <label class="error-message" id="err_upfile" style="color:red;"></label>
                            </div>
                            <div class="section col-md-5">
                                <div class="captcha" style="padding:12px; padding-left:0px !important;">
                                    <div id="RecaptchaField"></div>
                                    <input type="hidden" title="Please verify that you are not a robot." class="my_cpa hiddencode required" name="captcha" id="captcha">
                                </div>
                                <label class="error-message" id="err_captcha" style="color:red;"></label>
                            </div>

                        </div>
                        <input type="hidden" id="website" name="website" />
                        <div class="form-footer col-md-12">
                            <input type="submit" name="apply_tutor" value="Apply" id="apply_tutor" class="btn btn-border green-4 btn-small btn-xround" onclick="return req_validate();" />
                        </div>


                        <div class="clearfix">
                        </div>
                    </div>
                </form>
            </div>

            <div class="row wow zoomIn">
                <h1 style="color:#0071bd;" class="text-center mb50">How It Works?</h1>
                <div class="col-md-3 col-sm-6">
                    <div class="media1  text-center" style="height: 300px">
                        <p class="numberCircle text-center">1</p>
                        <p class="text-center"><i class="fa fa-file-text"></i></p>
                        <h4><b><?php echo $res_work[0]['web_title']; ?></b> </h4>
                        <?php echo $res_work[0]['web_desc']; ?>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6">
                    <div class="media1  text-center" style="height: 300px">
                        <p class="numberCircle text-center">2</p>
                        <p class="text-center"><i class="fa fa-volume-control-phone"></i></p>
                        <h4><b><?php echo $res_work[1]['web_title']; ?> </b></h4>
                        <?php echo $res_work[1]['web_desc']; ?>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="media1  text-center" style="height: 300px">
                        <p class="numberCircle text-center">3</p>
                        <p class="text-center"><i class="fa fa-book"></i></p>
                        <h4><b><?php echo $res_work[2]['web_title']; ?> </b> </h4>
                        <?php echo $res_work[2]['web_desc']; ?>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6">
                    <div class="media1  text-center" style="height: 300px">
                        <p class="numberCircle text-center">4</p>
                        <p class="text-center"><i class="fa fa-user"></i></p>
                        <h4><b><?php echo $res_work[3]['web_title']; ?> </b> </h4>
                        <?php echo $res_work[3]['web_desc']; ?>
                    </div>
                </div>

            </div>
        </div>
        <div class="clear"></div>
    </section>
    <div class="clear"></div>
    <div class="wow fadeInRight" style="background-color:#fff;">
        <div class="wrapper">
            <h1 style="color:#0071bd;" class="text-center mb50">Earning Potential</h1>
            <div class="row" style="margin:0!important;">
                <div class="col-md-2  text-center salary colmd2">

                    <h3 style="word-break: break-word;">
                        <font color="0071bd" size="+3"><?= $res_potential[0]['min_val'] ?></font> <br> (<?= $res_potential[0]['min_wage'] ?>)
                    </h3>


                </div>
                <div class="col-md-8 text-center colmd8">
                    <img src="<?php echo $sitepath; ?>webupload/thumb/potential/<?= $res_potential[0]['web_image'] ?>" alt="<?php echo $site_title ?>" class="img-responsive" style="height:100%;width:100%;" />
                </div>
                <div class="col-md-2 text-center salary colmd2">
                    <h3 style="word-break: break-word;">
                        <font color="0071bd" size="+3"><?= $res_potential[0]['max_val'] ?></font>
                        <br />
                        (<?= $res_potential[0]['max_wage'] ?>)
                    </h3>
                </div>
            </div>
            <div class="col-xs-12">
                <h5 style="text-align:center !important;"><b>
                        <font color="red">*</font><i> Every hour of teaching would be counted for your incentives.
                    </b></i></h5>
            </div>
        </div>
    </div>
    <div class="clear"></div>



    <div class="testimonials-section wow fadeInRight" style="background-color:#0071bd;margin-bottom: -58px!important;">
        <div class="wrapper">
            <h1>Teacher's Testimonials</h1>
            <div class="test-slider">
                <section class="regular slider">
                    <?php foreach ($res_testimonials as $res_testimonials) { ?>
                        <div class="testimonial-img" style="height:500px;">
                            <img src="<?php echo $sitepath; ?>webupload/thumb/testimonials/<?= $res_testimonials['web_image'] ?>" alt="<?php echo $site_title ?>" style="border-radius:50%;" />
                            <div class="quote"><i class="fa fa-quote-right" aria-hidden="true"></i></div>
                            <div class="testimonials">
                                <div class="para-height" style="height:210px !important"><?= get_symbol($res_testimonials['web_desc']); ?></div>
                                <h1 style="margin-top: 20px;"><?= get_symbol($res_testimonials['name']); ?></h1>
                                <h2><i><?= get_symbol($res_testimonials['classification']); ?></i></h2>
                            </div>
                        </div>
                    <? }   ?>
                </section>
            </div>
        </div>
        <hr class="testcode" />
    </div>
</div>

<script>
    $(function() {
        $("#dob").datepicker({
            format: 'dd/mm/yyyy',
            changeMonth: true,
            changeYear: true
        });

    });
</script>

<script src="https://www.google.com/recaptcha/api.js?onload=CaptchaCallback&render=explicit" async defer></script>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<script type="text/javascript">
    var CaptchaCallback = function() {
        grecaptcha.render('RecaptchaField', {
            'sitekey': '6Lc27eIUAAAAAD84sSD8KrWSeA_-JYdDZLtSZGvf'
        });

    };
</script>

<script>
    function req_validate() {

        name = document.getElementById('name').value;
        if (name == "") {
            document.getElementById("err_name").innerHTML = "Please enter name";
            document.getElementById('name').style.border = "1px solid red";
            document.getElementById("name").focus();
            return false;
        } else {
            document.getElementById("err_name").innerHTML = "";
            document.getElementById('name').style.border = "";

        }



        phone_no = document.getElementById('phone_no').value;

        if (phone_no == "") {
            document.getElementById("err_mobile").innerHTML = "Please enter mobile no";
            document.getElementById('phone_no').style.border = "1px solid red";
            document.getElementById("phone_no").focus();
            return false;
        } else {
            document.getElementById("err_mobile").innerHTML = "";
            document.getElementById('phone_no').style.border = "";
        }

        phone_no = document.getElementById('phone_no').value;
        var mob = /^[6-9]{1}[0-9]{9}$/;
        if (phone_no.length > 0) {
            if (!mob.test(phone_no)) {
                document.getElementById("err_mobile").innerHTML = "Please enter valid mobile no";
                document.getElementById('phone_no').style.border = "1px solid red";
                document.getElementById("phone_no").focus();
                return false;
            } else {
                document.getElementById("err_mobile").innerHTML = "";
                document.getElementById('phone_no').style.border = "";
            }
        }

        var emailcontent = document.getElementById('email').value;
        var emailid = /^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/;
        if (emailcontent.length > 0) {
            if (!emailid.test(emailcontent)) {
                document.getElementById("err_email").innerHTML = "Invalid email address";
                document.getElementById('email').style.border = "1px solid red";
                document.getElementById("email").focus();
                return false;
            } else {
                document.getElementById("err_email").innerHTML = "";
                document.getElementById('email').style.border = "";
            }
        }

        address = document.getElementById('address').value;

        if (address == "") {
            document.getElementById("err_address").innerHTML = "Please enter address";
            document.getElementById('address').style.border = "1px solid red";
            document.getElementById("address").focus();
            return false;
        } else {
            document.getElementById("err_address").innerHTML = "";
            document.getElementById('address').style.border = "";
        }
        pincode = document.getElementById('pincode').value;
        if (pincode == "") {
            document.getElementById("err_pincode").innerHTML = "Please enter pincode";
            document.getElementById('pincode').style.border = "1px solid red";
            document.getElementById("pincode").focus();
            return false;
        } else {
            document.getElementById("err_pincode").innerHTML = "";
            document.getElementById('pincode').style.border = "";
        }



        qualification = document.getElementById('qualification').value;

        if (qualification == "") {
            document.getElementById("err_qual").innerHTML = "Please choose qualification";
            document.getElementById('qualification').style.border = "1px solid red";
            document.getElementById("qualification").focus();
            return false;
        } else {
            document.getElementById("err_qual").innerHTML = "";
            document.getElementById('qualification').style.border = "";
        }
        field_qualification = document.getElementById('field_qualification').value;


        if (field_qualification == "") {
            document.getElementById("err_fqual").innerHTML = "Please choose field of qualification";
            document.getElementById('field_qualification').style.border = "1px solid red";
            document.getElementById("field_qualification").focus();
            return false;
        } else {
            document.getElementById("err_fqual").innerHTML = "";
            document.getElementById('field_qualification').style.border = "";
        }

        dob = document.getElementById('dob').value;
        if (dob == "") {
            document.getElementById("err_dob").innerHTML = "Please enter date of birth";
            document.getElementById('dob').style.border = "1px solid red";
            document.getElementById("dob").focus();
            return false;
        } else {
            document.getElementById("err_dob").innerHTML = "";
            document.getElementById('dob').style.border = "";
        }




        uploaded_photo = document.getElementById('uploaded_photo').value;

        if (uploaded_photo === "") {
            document.getElementById("err_upphoto").innerHTML =
                "Please upload your photo";
            document.getElementById("uploaded_photo").focus();
            return false;
        } else {
            document.getElementById("err_upphoto").innerHTML = "";
        }

        var exte = uploaded_photo.split('.').pop().toLowerCase();

        if ($.inArray(exte, ['jpeg', 'jpg', 'png']) === -1) {
            document.getElementById("err_upphoto").innerHTML =
                "Please choose photo jpeg, jpg, png";
            return false;
        }




        uploaded_file = document.getElementById('uploaded_file').value;

        if (uploaded_file === "") {
            document.getElementById("err_upfile").innerHTML =
                "Please choose your CV";
            document.getElementById("uploaded_file").focus();
            return false;
        } else {
            document.getElementById("err_upfile").innerHTML = "";
        }


        var ext = uploaded_file.split('.').pop().toLowerCase();
        if ($.inArray(ext, ['pdf', 'doc', 'docx']) === -1) {
            document.getElementById("err_upfile").innerHTML =
                "Please choose file pdf, doc, docx only";
            return false;
        } else {
            document.getElementById("err_upfile").innerHTML = "";
        }


        var response = grecaptcha.getResponse();
        if (response.length === 0) {
            document.getElementById("err_captcha").innerHTML =
                "Please verify that you are not a robot";
            return false;
        } else {
            document.getElementById("err_captcha").innerHTML = "";
        }

        return true;

    }
</script>
<script type="text/javascript" src="js/jquery_latestest.js"></script>
<!--<script src="http://code.jquery.com/jquery-1.11.2.min.js"></script>
	 <script src="http://code.jquery.com/jquery-latest.min.js"></script>-->
<?php include('includes/inner.php');
include('includes/footer.php'); ?>
<script src="js/banner.js"></script>
<script src="js/slick.js" type="text/javascript"></script>
<script>
    window.onscroll = function() {
        myFunction()
    };

    var header = document.getElementById("myHeader");
    var sticky = header.offsetTop;

    function myFunction() {
        if (window.pageYOffset > sticky) {
            header.classList.add("sticky");
        } else {
            header.classList.remove("sticky");
        }
    }
    $(function() {
        $('.banner').autoSlider({
            speed: 800,
            delay: 90000,
            dots: true,
            stay: true,
            autoplay: false,
            fluid: true
        });
    });

    $(document).on('ready', function() {

        $(".regular").slick({
            dots: true,
            infinite: true,
            autoplay: false,
            slidesToShow: 3,
            slidesToScroll: 1,
            responsive: [{
                    breakpoint: 992, // tablet breakpoint
                    settings: {
                        slidesToShow: 2,
                        slidesToScroll: 1
                    }
                },
                {
                    breakpoint: 768, // tablet breakpoint
                    settings: {
                        slidesToShow: 1,
                        slidesToScroll: 1
                    }
                }
            ]
        });
    });
</script>
<script src="js/wow.min.js"></script>
<script>
    new WOW().init();
</script>