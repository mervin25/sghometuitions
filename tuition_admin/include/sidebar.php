<?php
$currentFile = $_SERVER["SCRIPT_NAME"];
$parts = Explode('/', $currentFile);
$currentFile = $parts[count($parts) - 1];
if($currentFile=="index.php"){ $index="class='active'"; } else {  $index=""; }
if(($currentFile == "socialmedia.php") || ($currentFile == "site_setting.php")|| ($currentFile == "address.php")|| ($currentFile == "work_manage_teacher.php") || ($currentFile == "work_management.php")|| ($currentFile == "potential.php") || ($currentFile == "gate_management.php") || ($currentFile == "manage_page.php") || ($currentFile == "about.php") ){ $home="active";} else { $home="";}
if(($currentFile == "location.php") ||($currentFile == "mail_manage.php") || ($currentFile == "contact_form.php") || ($currentFile == "enquiry_form.php") || ($currentFile == "tutor_form.php") ||($currentFile == "school_coaching.php")||($currentFile == "career_coaching.php") ||($currentFile == "college_coaching.php")||($currentFile == "entrance_coaching.php")||($currentFile == "international_coaching.php")||($currentFile == "language_coaching.php")|| ($currentFile == "child_enrichment_coaching.php")|| ($currentFile == "music_coaching.php")){ $form="active";} else { $form="";}
if($currentFile=="work_manage_teacher.php"){ $workmanage1="class='active'"; } else {  $workmanage1=""; }
if($currentFile=="potential.php"){ $potential="class='active'"; } else {  $potential=""; }
if($currentFile=="enquiry_form.php"){ $enquiry="class='active'"; } else {  $enquiry=""; }
if($currentFile=="career_coaching.php"){ $carform="class='active'"; } else {  $carform=""; }
if($currentFile=="manage_page.php"){ $managepage="class='active'"; } else {  $managepage=""; }
if($currentFile=="faq_management.php"){ $faqmanage="class='active'"; } else {  $faqmanage=""; }
if($currentFile=="media.php"){ $media="class='active'"; } else {  $media=""; }
if($currentFile=="contact_form.php"){ $contact="class='active'"; } else {  $contact=""; }
if($currentFile=="online_form.php"){ $online_form="class='active'"; } else {  $online_form=""; }
if($currentFile=="tutor_form.php"){ $tutor="class='active'"; } else {  $tutor=""; }
if($currentFile=="school_coaching.php"){ $sclform ="class='active'"; } else {  $sclform =""; }
if($currentFile=="college_coaching.php"){ $colform ="class='active'"; } else {  $colform =""; }
if($currentFile=="entrance_coaching.php"){ $entform ="class='active'"; } else {  $entform =""; }
if($currentFile=="international_coaching.php"){ $intform ="class='active'"; } else {  $intform =""; }
if($currentFile=="location.php"){ $location ="class='active'"; } else {  $location =""; }
if($currentFile=="address.php"){ $address ="class='active'"; } else {  $address =""; }
if($currentFile=="language_coaching.php"){ $lang ="class='active'"; } else {  $lang =""; }
if($currentFile=="child_enrichment_coaching.php"){ $child="class='active'"; } else {  $child=""; }
if($currentFile=="music_coaching.php"){ $music="class='active'"; } else {  $music=""; }
if($currentFile=="socialmedia.php"){ $socialmedia="class='active'"; } else {  $socialmedia=""; } 
if($currentFile=="site_setting.php"){ $sitesettings="class='active'"; } else {$sitesettings=""; }
if($currentFile=="work_management.php"){ $workmanage="class='active'"; } else {  $workmanage="";}
if($currentFile=="gate_management.php"){ $gatemanage="class='active'"; } else {  $gatemanage="";}
if(($currentFile == "banner.php") || ($currentFile == "slider_text.php")  ){ $banner="active";} else { $banner="";}
if($currentFile=="quote_management.php"){ $quote="class='active'"; } else {  $quote=""; }
if($currentFile=="slider_text.php"){ $banner_text="class='active'"; } else {  $banner_text=""; }
if($currentFile=="banner.php"){ $banner_image="class='active'"; } else {  $banner_image=""; }
if($currentFile=="blog.php"){ $blog="class='active'"; } else {  $blog=""; }
if($currentFile=="testimonials.php"){ $testimonials="class='active'"; } else {  $testimonials=""; }
if(($currentFile == "home_tuition.php") || ($currentFile == "services.php")){ $services="active";} else { $services="";}
if($currentFile=="home_tuition.php"){ $home_tuition="class='active'"; } else {  $home_tuition=""; }
if($currentFile=="services.php"){ $school_services="class='active'"; } else {  $school_services=""; }
if($currentFile=="career.php"){ $career="class='active'"; } else {  $career=""; }
if($currentFile=="study_materials.php"){ $study="class='active'"; } else {  $study=""; }
if($currentFile=="mail_manage.php"){ $mailmanage="class='active'"; } else {  $mailmanage=""; }
if($currentFile=="career_page_manage.php"){ $careerpage="class='active'"; } else {  $careerpage="";}
if($currentFile=="career.php"){ $careerapply="class='active'"; } else {  $careerapply="";}
if(($currentFile == "career.php") || ($currentFile == "career_page_manage.php")){ $career="active";} else { $career="";}
if($currentFile=="study_page_manage.php"){ $studypage="class='active'"; } else {  $studypage="";}
if($currentFile=="study_materials.php"){ $study_resources="class='active'"; } 
if($currentFile=="manage_syllabus.php"){ $study_resources="class='active'"; } 
if($currentFile=="study_resources.php"){ $study_resources="class='active'"; } 
if($currentFile=="location_cover.php"){ $location_cover="class='active'"; } 
if(($currentFile == "study_resources.php") || ($currentFile == "study_page_manage.php")){ $study="active";} else { $study="";}
?>
<aside class="main-sidebar" style="top: 50px;">
    <section class="sidebar">
        <ul class="sidebar-menu" data-widget="tree">
   
            <li <?php echo $index;?>>
                <a href="index.php">
                    <i class="fa fa-dashboard"></i>
                    <span>Dashboard</span>
                </a>
            </li>
			
			  <li class="treeview <?php echo $banner;?>" <?php if( $banner_text || $banner_image ) { echo "style='display:block'"; }else{ echo ""; } ?> >
                <a href="#">
                <i class="fa fa-picture-o"></i>
                    <span>Banner Management</span>
                    <span class="pull-right-container">
                        <i class="fa fa-angle-right pull-right"></i>
                    </span>
                </a>
                <ul class="treeview-menu">
                    <li <?php echo $banner_image;?>><a href="banner.php"><i class="fa fa-file-image-o" aria-hidden="true"></i>Banner Image</a></li> 
                    <li <?php echo $banner_text;?>><a href="slider_text.php"><i class="fa fa-adn" aria-hidden="true"></i>Slider Content</a></li> 
					 
                </ul>
            </li>
			
			
          <li class="treeview <?php echo $home;?>" <?php if( $banner || $socialmedia ||  $settings  || $about) { echo "style='display:block'"; }else{ echo ""; } ?> >
                <a href="#">
                <i class="fa fa-th"></i>
                    <span>Content Management</span>
                    <span class="pull-right-container">
                        <i class="fa fa-angle-right pull-right"></i>
                    </span>
                </a>
                <ul class="treeview-menu">
				
					<li <?php echo $workmanage;?>><a href="work_management.php"><i class="fa fa-file" aria-hidden="true"></i>How It Works?(Student)</a></li> 
					<li <?php echo $workmanage1;?>><a href="work_manage_teacher.php"><i class="fa fa-file" aria-hidden="true"></i>How It Works?(Teacher)</a></li> 
					<li <?php echo $potential;?>><a href="potential.php"><i class="fa fa-money" aria-hidden="true"></i>Earning Potential</a></li>
					<li <?php echo $gatemanage;?>><a href="gate_management.php"><i class="fa fa-bars" aria-hidden="true"></i>Why Students Gate?</a></li>
					<li <?php echo $managepage;?>><a href="manage_page.php"><i class="fa  fa-server" aria-hidden="true"></i>Manage Pages</a></li>
					<li <?php echo $socialmedia;?>><a href="socialmedia.php"><i class="fa fa-facebook-square" aria-hidden="true"></i>Social Media</a></li> 
					<li <?php echo $address;?>><a href="address.php"><i class="fa fa-map-marker" aria-hidden="true"></i>Address Management</a></li> 
					 <li <?php echo $sitesetting;?>><a href="site_setting.php"><i class="fa fa-gear" aria-hidden="true"></i>Site Settings</a></li> 
                </ul>
            </li>
			
            <li <?php echo $blog;?>>
                <a href="blog.php">
                    <i class="fa fa-rss"></i>
                    <span>Blog Management</span>
                </a>
            </li>
			 <li <?php echo $testimonials;?>>
                <a href="testimonials.php">
                    <i class="fa fa-users"></i>
                    <span>Testimonials Management</span>
                </a>
            </li> 
			 <li <?php echo $faqmanage;?>>
                <a href="faq_management.php">
                    <i class="fa fa-question-circle"></i>
                    <span>FAQ Management</span>
                </a>
            </li>
			<li <?php echo $quote;?>>
                <a href="quote_management.php">
                    <i class="fa fa-adn"></i>
                    <span>Quotes Management</span>
                </a>
            </li>
			 <li <?php echo $location_cover;?>>
                <a href="location_cover.php">
                    <i class="fa fa-map-marker"></i>
                    <span>Location Covered</span>
                </a>
            </li>
			<li <?php echo $media;?>>
                <a href="media.php">
                    <i class="fa fa-television"></i>
                    <span>Media Management</span>
                </a>
            </li>
			<li class="treeview <?php echo $career;?>" <?php if( $careerpage || $careerapply) { echo "style='display:block'"; }else{ echo ""; } ?> >
                <a href="#">
                <i class="fa fa-graduation-cap"></i>
                    <span>Career Management</span>
                    <span class="pull-right-container">
                        <i class="fa fa-angle-right pull-right"></i>
                    </span>
                </a>
				<ul class="treeview-menu">
				
					<li <?php echo $careerpage;?>><a href="career_page_manage.php"><i class="fa fa-file" aria-hidden="true"></i>Career Page Management</a></li> 
					<li <?php echo $careerapply;?>><a href="career.php"><i class="fa fa-bars" aria-hidden="true"></i>Career </a></li>
				</ul>
            </li>
			
			
				
					
					<li <?php echo $study_resources;?>><a href="study_resources.php"><i class="fa fa-book" aria-hidden="true"></i>Study Resources </a></li>
				
           
			 <li class="treeview <?php echo $form;?>" <?php if( $mailmanage || $contact ||  $enquiry ) { echo "style='display:block'"; }else{ echo ""; } ?> >
                <a href="#">
                <i class="fa fa-book"></i>
                    <span>Form Management</span>
                    <span class="pull-right-container">
                        <i class="fa fa-angle-right pull-right"></i>
                    </span>
                </a>
                <ul class="treeview-menu">
					<li <?php echo $location;?>><a href="location.php"><i class="fa fa-map-marker" aria-hidden="true"></i>Location Management</a></li> 
					
					<li <?php echo $mailmanage;?>><a href="mail_manage.php"><i class="fa fa-envelope" aria-hidden="true"></i>Mail Management</a></li> 
					<li <?php echo $contact;?>><a href="contact_form.php">
                    <i class="fa fa-address-book"></i><span>Contact Form</span></a></li> 
                    <li <?php echo $online_form;?>><a href="online_form.php">
                    <i class="fa fa-address-book"></i><span>Online Form</span></a></li> 
					 <li <?php echo $enquiry;?>><a href="enquiry_form.php"><i class="fa fa-send-o" aria-hidden="true"></i>Career Form</a></li> 
					 <li <?php echo $tutor;?>><a href="tutor_form.php"><i class="fa fa-handshake-o" aria-hidden="true"></i>Tutor Form</a></li> 
					 <li <?php echo $sclform;?>><a href="school_coaching.php"><i class="fa fa-send-o" aria-hidden="true"></i>School Form</a></li>
					 <li <?php echo $colform;?>><a href="college_coaching.php"><i class="fa fa-send-o" aria-hidden="true"></i>College Form</a></li>
					 <li <?php echo $entform;?>><a href="entrance_coaching.php"><i class="fa fa-send-o" aria-hidden="true"></i>Entrance Exams Form</a></li>
					 <li <?php echo $intform;?>><a href="international_coaching.php"><i class="fa fa-send-o" aria-hidden="true"></i>International Exams Form</a></li>
					 <li <?php echo $lang;?>><a href="language_coaching.php"><i class="fa fa-send-o" aria-hidden="true"></i>Language Form</a></li>
					 <li <?php echo $child;?>><a href="child_enrichment_coaching.php"><i class="fa fa-send-o" aria-hidden="true"></i>Child Enrichment Form</a></li>
					 <li <?php echo $music;?>><a href="music_coaching.php"><i class="fa fa-music" aria-hidden="true"></i>Music Form</a></li> 
					  <li <?php echo $carform;?>><a href="career_coaching.php"><i class="fa fa-send-o" aria-hidden="true"></i>Career Coaching Form</a></li>

                </ul>
            </li>
			 <li <?php echo $services;?>>
                <a href="services.php">
                    <i class="fa fa-question-circle"></i>
                    <span>Services Management</span>
                </a>
            </li>
			
        </ul>
    </section>
</aside>