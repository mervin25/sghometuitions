<? $res_home_tuition1=$db_cms->select_query("select * from $table_home_tuition");?>
   <style>
   .phone-widget{
	font-size: 15px;
    font-weight: 600;
	letter-spacing: 1px;
	text-align: center;
    margin: 2% 2% 2% 9%;
    padding: 10px 17px;
    background-color: #1893be;
    position: relative;   
   }
   .res-phone-widget{
	   display:none;
   }
   .hindi p{
	   font-weight: 600;
	   text-align: center;
	   color: #ff8604;
	   margin:0 0 0 77%;
	   font-size: 15px;
   }
    .phone-widget i{
    border: 3px solid #ececec;
    width: 40%;
    right: 90%;
    top: -16%;
    height: 132% !important;
    position: absolute;
    padding: 13px 16px;
    /* list-style-position: outside; */
    border-radius: 100px;
    background-color: #1893be!important;
    color: white;
    vertical-align: middle;
	}
    .menu-right{
    width: 71%;
    float: right;
}

#cssmenu {
	  z-index:1;
}
.home-btn {
    float: left;
    width: 40px;
    height: 40px;
    margin: 3% 2% !important;
    font-size: 25px;
    background-color: #fff;
    border-radius: 50%;
    border: 1px solid #0071bd;
    text-align: center;
    transition: all 0.3s ease;
    -webkit-transition: 1s ease-in-out;
    -moz-transition: 1s ease-in-out;
    -o-transition: 1s ease-in-out;
    transition: 1s ease-in-out;
}
.join-btn {
    background: #ff8604;
    padding: 10px 18px;
   width: 144px;
  /* margin: 20px 8% 0 0; */
  margin: 20px 0 0 9%;
    border-radius: 5px;
	float: left;
}

@media (max-width:768px) {
	#cssmenu{
		background-color:#0071bd;
	}
	#cssmenu > ul >li > a{
		color:white;
		
	}
	#cssmenu > ul >li > a:hover{
		color:white;
		
	}
	#cssmenu ul ul li:hover 	{
		background-color:#da760b;
	}
	#cssmenu > ul > li:hover > a {
  color:white;
}
.home-btn,.join-btn,#cssmenu{
	float: none; margin:15px auto !important; margin-right: 25% !important;
}
#cssmenu > ul > li > a {
    margin:auto;
}
 .menu-right {
	 width:100%;
 }
}
/* @media only screen and (min-width:820px) and (max-width:1180px){
	.home-btn,.join-btn,#cssmenu{
	float: right; margin:10px 0 0 10% !important;
}
} */
@media only screen and (min-width:769px) and (max-width:1024px){
	
		#cssmenu{
		background-color:#0071bd;
	}
	#cssmenu > ul >li > a{
		color:white;
		
	}
	#cssmenu > ul >li > a:hover{
		color:white;
		
	}
	#cssmenu ul ul li:hover 	{
		background-color:#da760b;
	}
	#cssmenu > ul > li:hover > a {
	  color:white;
	}
.active{
    background:gray!important;
}
}
    </style>
		<div class="res-phone-widget">
		<header style="min-height:0px;">
			<div class="headers " id="myHeader" style="border-top: 6px solid #1893be;
    position: fixed!important;
    top: 0%;
    z-index: 99999;
    width: 100%;">
				<div class="wrapper">
					<div class=" join-btn phone-widget" >
						<i class="fa fa-phone fa-spin" aria-hidden="true"></i>
						<a href="tel:<?=get_symbol($res_setting[0]['web_phone'])?>">
 <?=get_symbol($res_setting[0]['web_phone'])?></a>
					</div>
					<div class="hindi">
                    <div class=" join-btn phone-widget" >
						<i class="fa fa-phone fa-spin" aria-hidden="true"></i>
						<a href="tel:<?=get_symbol($res_setting[0]['web_phone_hindi'])?>">
 <?=get_symbol($res_setting[0]['web_phone_hindi'])?></a>
					</div>
					<div class="hindi"><p>(Hindi)</p></div>
</div>
				</div>
				
			</div>
			
		</header>
	</div>
   <header style="min-height:100px;" class="firsthead">
        <div class="headers sticky" id="myHeader" >
            <div class="wrapper">
                <div class="logo">
                    <a href="https://sghometuitions.com"><img src="images/logo.png" alt="Students Gate" /></a>
                </div>
				<div class="menu-right">
					<div class="mid-home">
				  <div class="home-btn"><a href="https://sghometuitions.com"><i class="fa fa-home" aria-hidden="true"></i></a></div></div>
				 <div id='cssmenu'>  
				   <ul>		
				   <li><a href="#">Services</a>
					  <ul>
						  <?php foreach($res_home_tuition1 as $res_home_tuition1){
							  $arr = get_symbol($res_home_tuition1['web_title']);
$title_service= str_replace(" ","-",$arr);?>
								<li ><a href="services.php?services=<?=$title_service;?>"><?=get_symbol($res_home_tuition1['web_title'])
								?></a></li>
							<? }  ?>
					  </ul>
				   </li>
				</div>  
		
                <div class="join-btn"><a href="joinus_tutor">Join as a TUTOR</a></div>
			<div class=" join-btn phone-widget desk-phone-widget " ><i class="fa fa-phone fa-spin" aria-hidden="true"></i> <a href="tel:<?=get_symbol($res_setting[0]['web_phone'])?>">
 <?=get_symbol($res_setting[0]['web_phone'])?></a></div>

 <div class=" join-btn phone-widget desk-phone-widget " ><i class="fa fa-phone fa-spin" aria-hidden="true"></i> <a href="tel:<?=get_symbol($res_setting[0]['web_phone_hindi'])?>">
 <?=get_symbol($res_setting[0]['web_phone_hindi'])?></a></div>
 <div class="mid-hindi">
 <div class="hindi"><p>(Hindi)</p></div>
						  </div>
              	 
                <div class="clear"></div>
	
            </div>
        </div>
    </header>

	
