    <script src="http://code.jquery.com/jquery-1.11.2.min.js"></script>
    <script src="../js/banner.js"></script>
    <script src="../js/slick.js" type="text/javascript"></script>
  <!--  <script>
		var type = window.location.hash.substr(1);
	if(type == 'School'){ 
		 $("#banner_form1").show();
		 $("#banner_main").hide();

	}
	else if(type == 'College'){ 
		 $("#banner_form2").show();
		 $("#banner_main").hide();
	}
	else if(type == 'Entrance%20Exams'){ 
		 $("#banner_form3").show();
		 $("#banner_main").hide();
	}
	else if(type == 'International%20Exams'){ 
		 $("#banner_form4").show();
		 $("#banner_main").hide();
	}
	else if(type == 'Languages'){ 
		 $("#banner_form5").show();
		 $("#banner_main").hide();
	}
	else if(type == 'Child%20Enrichment'){ 
		 $("#banner_form6").show();
		 $("#banner_main").hide();
	}
	else if(type == 'Music'){ 
		 $("#banner_form7").show();
		 $("#banner_main").hide();
	}
	else{}
	
	
        window.onscroll = function () { myFunction() };

        var header = document.getElementById("myHeader");
        var sticky = header.offsetTop;

        function myFunction() {
            if (window.pageYOffset > sticky) {
                header.classList.add("sticky");
            } else {
                header.classList.remove("sticky");
            }
        }
        $(function () {
            $('.banner').autoSlider({
                speed: 800,
                delay: 90000,
                dots: true,
                stay: true,
                autoplay: false,
                fluid: true
            });
        });

        $(document).on('ready', function () {

            $(".regular").slick({
                dots: true,
                infinite: true,
                autoplay: false,
                slidesToShow: 3,
                slidesToScroll: 1,
                responsive: [
                    {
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

<script type="text/javascript" src="js/jquery.validate.min.js"></script>
	<script src="https://www.google.com/recaptcha/api.js?onload=CaptchaCallback&render=explicit" async defer></script>
   <script src="https://www.google.com/recaptcha/api.js" async defer></script>
<script type="text/javascript">
var CaptchaCallback = function() {
    var widgetId1;
    var widgetId2;
	var widgetId3;
	var widgetId4;
	var widgetId5;
	var widgetId6;
	var widgetId7;
	var widgetId8;
    widgetId1 = grecaptcha.render('child_captcha', {'sitekey' : '6Lc4M9QUAAAAAAmXNzMtCFjxQXoi_ia_6jv6fSle', 'callback' : child_captcha});
	widgetId2 = grecaptcha.render('music_captcha', {'sitekey' : '6Lc4M9QUAAAAAAmXNzMtCFjxQXoi_ia_6jv6fSle', 'callback' : music_captcha});
	widgetId3 = grecaptcha.render('language_captcha', {'sitekey' : '6Lc4M9QUAAAAAAmXNzMtCFjxQXoi_ia_6jv6fSle', 'callback' : language_captcha});
	widgetId4 = grecaptcha.render('international_captcha', {'sitekey' : '6Lc4M9QUAAAAAAmXNzMtCFjxQXoi_ia_6jv6fSle', 'callback' : international_captcha});
	widgetId5 = grecaptcha.render('entrance_captcha', {'sitekey' : '6Lc4M9QUAAAAAAmXNzMtCFjxQXoi_ia_6jv6fSle', 'callback' : entrance_captcha});
	widgetId6 = grecaptcha.render('college_captcha', {'sitekey' : '6Lc4M9QUAAAAAAmXNzMtCFjxQXoi_ia_6jv6fSle', 'callback' : college_captcha});
	widgetId7 = grecaptcha.render('school_captcha', {'sitekey' : '6Lc4M9QUAAAAAAmXNzMtCFjxQXoi_ia_6jv6fSle', 'callback' : school_captcha});
	widgetId8 = grecaptcha.render('career_captcha', {'sitekey' : '6Lc4M9QUAAAAAAmXNzMtCFjxQXoi_ia_6jv6fSle', 'callback' : career_captcha});

};
var child_captcha = function(response) {
    $("#child_Recaptcha").val(response);
};
var music_captcha = function(response) {
    $("#music_Recaptcha").val(response);
};
var language_captcha = function(response) {
    $("#language_Recaptcha").val(response);
};
var entrance_captcha = function(response) {
    $("#entrance_Recaptcha").val(response);
};
var international_captcha = function(response) {
    $("#international_Recaptcha").val(response);
};
var college_captcha = function(response) {
    $("#college_Recaptcha").val(response);
};
var school_captcha = function(response) {
    $("#school_Recaptcha").val(response);
};

</script>


<script type="text/javascript">
$(function () {
	$('#qualification2').change(function(){
		var department= $( "#qualification2" ).val();
		if((department=='Bachelor')||(department=='Postgraduate'))
		{
			$('#departments').show();
		} else {
			$('#departments').hide();
		}
	});
	$('a[href="#banner_form1"]').click(function() {
		$('#banner_form1').show();
		$('#banner_main').hide();
	});
	$('a[href="#banner_form2"]').click(function() {
		$('#banner_form2').show();
		$('#banner_main').hide();
	});
	$('a[href="#banner_form3"]').click(function() {
		$('#banner_form3').show();
		$('#banner_main').hide();
	});
	$('a[href="#banner_form4"]').click(function() {
		$('#banner_form4').show();
		$('#banner_main').hide();
	});
	$('a[href="#banner_form5"]').click(function() {
		$('#banner_form5').show();
		$('#banner_main').hide();
	});	
	$('a[href="#banner_form6"]').click(function() {
		$('#banner_form6').show();
		$('#banner_main').hide();
	}); 
	$('a[href="#banner_form7"]').click(function() {
		$('#banner_form7').show();
		$('#banner_main').hide();
	});
	$('#cancel1').click(function(e) {
		$(window).scrollTop(0);
		$('#banner_main').show();
		$('#id1').hide();
	});
	$('#cancel2').click(function() {
		$(window).scrollTop(0);
		$('#banner_main').show();
		$('#banner_form2').hide();
	}); 
	$('#cancel3').click(function() {
		$(window).scrollTop(0);
		$('#banner_main').show();
		$('#banner_form3').hide();
	}); 
	$('#cancel4').click(function() {
		$(window).scrollTop(0);
		$('#banner_main').show();
		$('#banner_form4').hide();
	}); 
    $('#cancel5').click(function() {
		$(window).scrollTop(0);
		$('#banner_main').show();
		$('#banner_form5').hide();
	}); 	
	$('#cancel6').click(function() {
		$(window).scrollTop(0);
		$('#banner_main').show();
		$('#banner_form6').hide();
	}); 
	$('#cancel7').click(function() {
		$(window).scrollTop(0);
		$('#banner_main').show();
		$('#banner_form7').hide();
	}); 
	
	$('#music_form_submit').click(function() { 
	$("#music_form").validate({
	rules: {
        city7:{
	    required: true,
        },		
		learner7:{
		required: true,
		},
		name7:  {
		required: true,
		}, 
		email7:  {
		required: true,
		email: true,
		}, 
		phone7:  {
		required: true,
		phoneno:true,
		},
        gender7:  {
		required: true,
		},
        qualification7:  {
		required: true,
		}	
                       	  			 

 },
 messages: {
		   city7:{
               required: "Please select city",
           },
		   learner7:{
               required: "Please select learner",
           },
		    name7:{
               required: "Enter your name",
           },
		   email7:{
               required: "Enter your email",
           },
		   phone7:{
               required: "Enter your mobile number",
           },
		   
		   gender7:{
               required: "Please select gender",
           },
		   qualification7:{
               required: "Please select qualification",
           },
 },
 submitHandler: function (form) {
							
				if ($("#music_Recaptcha").val() == '') {
					$('.recaptcha-error7').show();
					return false;
				}				  
				else {
				  $('.recaptcha-error7').hide();
				  document.getElementById("music_form").submit()
				}
			  }
 });
 });  $('input[type="text"], textarea').val('');

 $('#child_form_submit').click(function() { 
 $("#child_form").validate({
 rules: {
        city6:{
	    required: true,
        },		
		learner6:{
		required: true,
		},
		name6:  {
		required: true,
		}, 
		email6:  {
		required: true,
		email: true,
		}, 
		phone6:  {
		required: true,
		phoneno:true,
		},
        gender6:  {
		required: true,
		},
        age6:  {
		required: true,
		},
        course6:  {
		required: true,
		},		
		
		                    	  			 
 },
 messages: {
		   city6:{
               required: "Please select city",
           },
		   learner6:{
               required: "Please select learner",
           },
		    name6:{
               required: "Enter your name",
           },
		   email6:{
               required: "Enter your email",
           },
		   phone6:{
               required: "Enter your mobile number",
           },
		   gender6:{
               required: "Please select gender",
           },
		   age6:{
               required: "Please select age",
           },
		   course6:{
               required: "Please select course",
           },
 },
 submitHandler: function (form) {
							
				if ($("#child_Recaptcha").val() == '') {
					$('.recaptcha-error6').show();
					return false;
				}				  
				else {
				  $('.recaptcha-error6').hide();
				 document.getElementById("child_form").submit();
				}
			  }
 });
 });
 
 $('#lang_form_submit').click(function() { 
 $("#language_form").validate({
 rules: {
        city5:{
	    required: true,
        },		
		learner5:{
		required: true,
		},
		name5:  {
		required: true,
		}, 
		email5:  {
		required: true,
		email: true,
		}, 
		phone5:  {
		required: true,
		phoneno:true,
		},
        gender5:  {
		required: true,
		},
        qualification5:  {
		required: true,
		},
        course5:  {
		required: true,
		}                      	  			 
 },
 messages: {
		   city5:{
               required: "Please select city",
           },
		   learner5:{
               required: "Please select learner",
           },
		    name5:{
               required: "Enter your name",
           },
		   email5:{
               required: "Enter your email",
           },
		   phone5:{
               required: "Enter your mobile number",
           },
		   gender5:{
               required: "Please select gender",
           },
		   qualification5:{
               required: "Please select qualification",
           },
		   course5:{
               required: "Please select course",
           }
 },
 submitHandler: function (form) {
							
				if ($("#language_Recaptcha").val() == '') {
					$('.recaptcha-error5').show();
					return false;
				}				  
				else {
				  $('.recaptcha-error5').hide();
				  document.getElementById("language_form").submit()
				}
			  }
 });
 });
 
 $('#international_form_submit').click(function() { 
 $("#international_form").validate({
 rules: {
        city4:{
	    required: true,
        },		
		learner4:{
		required: true,
		},
		name4:  {
		required: true,
		}, 
		email4:  {
		required: true,
		email: true,
		}, 
		phone4:  {
		required: true,
		phoneno:true,
		},
        gender4:  {
		required: true,
		},
        qualification4:  {
		required: true,
		},
        course4:  {
		required: true,
		}                      	  			 
 },
 messages: {
		   city4:{
               required: "Please select city",
           },
		   learner4:{
               required: "Please select learner",
           },
		    name4:{
               required: "Enter your name",
           },
		   email4:{
               required: "Enter your email",
           },
		   phone4:{
               required: "Enter your mobile number",
           },
		   gender4:{
               required: "Please select gender",
           },
		   qualification4:{
               required: "Please select qualification",
           },
		   course4:{
               required: "Please select course",
           }
 },
 submitHandler: function (form) {
							
				if ($("#international_Recaptcha").val() == '') {
					$('.recaptcha-error4').show();
					return false;
				}				  
				else {
				  document.getElementById("international_form").submit()
				}
			  }
 });
 });
 
 $('#entrance_form_submit').click(function() { 
 $("#entrance_form").validate({
 rules: {
        city3:{
	    required: true,
        },		
		learner3:{
		required: true,
		},
		name3:  {
		required: true,
		}, 
		email3:  {
		required: true,
		email: true,
		}, 
		phone3:  {
		required: true,
		phoneno:true,
		},
        gender3:  {
		required: true,
		},
        qualification3:  {
		required: true,
		},
        course3:  {
		required: true,
		}		                       	  			 
 },
 messages: {
		   city3:{
               required: "Please select city",
           },
		   learner3:{
               required: "Please select learner",
           },
		    name3:{
               required: "Enter your name",
           },
		   email3:{
               required: "Enter your email",
           },
		   phone3:{
               required: "Enter your mobile number",
           },
		   gender3:{
               required: "Please select gender",
           },
		   qualification3:{
               required: "Please select qualification",
           },
		   course3:{
               required: "Please select course",
           }
 },
 submitHandler: function (form) {
							
				if ($("#entrance_Recaptcha").val() == '') {
					$('.recaptcha-error3').show();
					return false;
				}				  
				else {
				  document.getElementById("entrance_form").submit()
				}
			  }
 });
 });
 
 $('#college_form_submit').click(function() { 
 $("#college_form").validate({
 rules: {
        city2:{
	    required: true,
        },		
		learner2:{
		required: true,
		},
		name2:  {
		required: true,
		}, 
		email2:  {
		required: true,
		email: true,
		}, 
		phone2:  {
		required: true,
		phoneno:true,
		},
        gender2:  {
		required: true,
		},
        qualification2:  {
		required: true,
		},
        department2:  {
		required: true,
		}                       	  			 
 },
 messages: {
		   city2:{
               required: "Please select city",
           },
		   learner2:{
               required: "Please select learner",
           },
		    name2:{
               required: "Enter your name",
           },
		   email2:{
               required: "Enter your email",
           },
		   phone2:{
               required: "Enter your mobile number",
           },
		   gender2:{
               required: "Please select gender",
           },
		   qualification2:{
               required: "Please select degree",
           },
		   department2:{
               required: "Please select specification",
           }
 },
 submitHandler: function (form) {
							
				if ($("#college_Recaptcha").val() == '') {
					$('.recaptcha-error2').show();
					return false;
				}				  
				else {
				  $('.recaptcha-error2').hide();
				  document.getElementById("college_form").submit()
				}
			  }
 });
 });
 
 var v = jQuery("#form_1").validate({
		
      rules: {
			city1: {
			  required: true,
			},
			learners1: {
			  required: true,
			},
			parent_name1: {
			  required: true,
			 
			},
			parent_email1: {
			  required: true,
			   email:true,
			},
			parent_mob1: {
			  required: true,
			},
			stud_name1: {
			  required: true,
			},
			gender1: {
			  required: true,
			},
			class1: {
			  required: true,
			},
			subject1: {
			  required: true,
			},
			school_name1: {
			  required: true,
			},
			syllabus1: {
			  required: true,
			},
			marks1: {
			  required: true,
			},
			about_stud1: {
			  required: true,
			},
			focus1: {
			  required: true,
			},
			duration1: {
			  required: true,
			},
			days1: {
			  required: true,
			},
			time1: {
			  required: true,
			},
			tutor1: {
			  required: true,
			},
		
        },
       messages:{
        city1:{required:"<font color='red'>Please choose the city</font>"},
		learners1:{required:"<font color='red'>Please choose the learner</font>"},
		parent_name1:{required:"<font color='red'>Please enter parent name</font>"},
		parent_email1:{required:"<font color='red'>Please enter parent email</font>"},
		parent_mob1:{required:"<font color='red'>Please enter parent mobile</font>"},
		stud_name1:{required:"<font color='red'>Please enter student name</font>"},
		gender1:{required:"<font color='red'>Please choose the gender</font>"},
		class1:{required:"<font color='red'>Please choose the class</font>"},
		subject1:{required:"<font color='red'>Please choose the subject</font>"},
		school_name1:{required:"<font color='red'>Please enter school name</font>"},
		syllabus1:{required:"<font color='red'>Please choose the syllabus</font>"},
		about_stud1:{required:"<font color='red'>Please choose the about student</font>"},
		focus1:{required:"<font color='red'>Please choose the focus of student</font>"},
		duration1:{required:"<font color='red'>Please choose the duration</font>"},
		days1:{required:"<font color='red'>Please choose the days</font>"},
		time1:{required:"<font color='red'>Please choose the time</font>"},
		tutor1:{required:"<font color='red'>Please choose the tutor</font>"},
		
      },
	  submitHandler: function (form) {
							
				if ($("#school_Recaptcha").val() == '') {
					$('.recaptcha-error1').show();
					return false;
				}				  
				else {
				  document.getElementById("form_1").submit()
				}
			  }
     });

	 $(".open1").click(function(e) {
		 if (v.form()) {
      
	  $("#id1").css('display', 'none');
        e.preventDefault();
	    $("#id2").css('display', 'block');
		 }
	 });
	  $(".open2").click(function(e) {
      $("#id2").css('display', 'none');
	  
        e.preventDefault();
	   
		$("#id1").css('display', 'block');
	 });
	  $('#class1').on('change', function(){
        var classname1 = $(this).val();
		  $.ajax({
               type:'POST',
                url:'ajax.php',
               data: {classname1:classname1, page_type: "classname"},
			   success:function(html){
                    $('#subject1').html(html);                  
                }
            }); 
     });
 
 });
 $.validator.addMethod("phoneno", function(phone_number, element) {
            phone_number = phone_number.replace(/\s+/g, "");
            return this.optional(element) || phone_number.length > 9 && 
            phone_number.match(/^((\+[1-9]{1,4}[ \-]*)|(\([0-9]{2,3}\)[ \-]*)|([0-9]{2,4})[ \-]*)*?[0-9]{3,4}?[ \-]*[0-9]{3,4}?$/);
        }, "Please specify a valid phone number");
</script>-->