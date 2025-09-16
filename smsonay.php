				<?php
				 session_start();
				 include "config.php"; 
				 require_once('recaptchalib.php');
  $publickey = "6Lf6Gu8SAAAAAG6s8dbRD8w_3CMsIttswIaGLlCH";
  $privatekey = "6Lf6Gu8SAAAAAPrqgLk3OPS34RnfuVfXWLp6AzBd";
				 
				 ?>
				
	
<!DOCTYPE html>
<html>
<head>
	<!-- Define Charset -->
	<meta charset="utf-8">
	
	<!-- Page Title -->


	<!-- Responsive Metatag -->
		<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
		<title>SMS Onay - <?php echo $title; ?></title>
	   	<meta name="description" content="<?php echo $desc; ?>" />
		<meta name="keywords" content="<?php echo $keywords; ?>" />
		<meta name="robots" content="index,follow" />
		<meta charset="utf-8">
	<!-- CSS -->
	<link rel="stylesheet" href="css/bootstrap.css"/>
	
	<!-- Slider Revolution -->
	<link rel="stylesheet" href="plugins/revolution/css/settings.css">
					  
    <!-- Font icons -->
    <link rel="stylesheet" href="css/fontello.css" >
    <!--[if IE 7]>
    <link rel="stylesheet" href="css/fontello-ie7.css" ><![endif]-->
	<link rel="stylesheet" href="css/styles.css" />
	<link rel="stylesheet" href="css/media-queries.css" />

	<!-- HTML5 shim, for IE6-8 support of HTML5 elements -->
	<!--[if lt IE 9]>
		<script src="http://html5shim.googlecode.com/svn/trunk/html5.js"></script>        
	<![endif]-->

	<!-- Media queries -->
	<!--[if lt IE 9]>
		<script src="http://css3-mediaqueries-js.googlecode.com/svn/trunk/css3-mediaqueries.js"></script>
	<![endif]-->
</head>

<body>

	<header>
		<!-- begin Top Bar -->
		<div class="topbar" >
		<div class="container">
			<div class="row">
				<div class="col-md-8">
					<ul id="topmenu">
						
						<?php $firma = $_SESSION['firma']; if(empty($firma)){ ?>
						<li><a href="login.php">Firma Giriş</a></li>
						<li><a href="firmakayit.php">Firma Kayıt</a></li>
						<?php }else{?>
							<li><a href="firma">Firma  Paneli</a></li>
							<li><a href="cikis.php">Çıkış</a></li>
						<?php	}?>
						
						
						
						</ul>
					<div class="clearfix"></div>
				</div>
				
			</div>

		</div>
		</div>
		<!-- end Top Bar -->


		<!-- begin NavBar -->
		<nav class="navbar" role="navigation">
		<div class="container">
			<!-- Brand and toggle get grouped for better mobile display -->
			<div class="navbar-header">
				<button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-ex1-collapse">
					<span class="sr-only">Toggle navigation</span>
					<span class="icon-bar"></span>
					<span class="icon-bar"></span>
					<span class="icon-bar"></span>
				</button>
				<a class="navbar-brand" href="index.php"><img src="img/logo.png" alt="otoarac-kiralama.net"></a>
			</div>

			<!-- Collect the nav links, forms, and other content for toggling -->
			<div class="collapse navbar-collapse navbar-ex1-collapse">
				<ul class="nav navbar-nav">
					<li class="active"><a href="index.php">Ana Sayfa</a></li>
					
					<li ><a href="kurumsal.html">Hakkımızda</a></li>
					
                    <li ><a href="iletisim.html">İletişim</a></li>					
					
				</ul>
				
			</div><!-- /.navbar-collapse -->
		</div>
		</nav>
		<!-- end NavBar -->

		<!-- begin Sub Bar -->
		
		<!-- end Sub Bar -->
			
	

	</header>
	<!-- End header -->



	<section id="contact">

		<!-- Map -->
		</br></br>
		<!-- end map -->
	<div class="container">	
		
		<?php
		if(!empty($_POST['sms'])){
			  $resp = recaptcha_check_answer ($privatekey,
                                $_SERVER["REMOTE_ADDR"],
                                $_POST["recaptcha_challenge_field"],
                                $_POST["recaptcha_response_field"]);

  if (!$resp->is_valid) { 
	  
	  echo "Doğrulama kodu hatalı. Lüftfen tekrar girin.";
	  
  }else{
			$ka = $_POST['sms'];
				$firmasql = mysql_query("SELECT * FROM firma WHERE kullanici_adi = '$ka' AND smsonay = '0'");
				$cek = mysql_fetch_array($firmasql);
				
				$smskod = $cek['kod'];
				$gsm = $cek['gsm'];
				
function sendRequest($site_name,$send_xml,$header_type) {

            //die('SITENAME:'.$site_name.'SEND XML:'.$send_xml.'HEADER TYPE '.var_export($header_type,true));

            $ch = curl_init();

            curl_setopt($ch, CURLOPT_URL,$site_name);

            curl_setopt($ch, CURLOPT_POST, 1);

            curl_setopt($ch, CURLOPT_POSTFIELDS,$send_xml);

            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST,1);

            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER,0);

            curl_setopt($ch, CURLOPT_RETURNTRANSFER,1);

            curl_setopt($ch, CURLOPT_HTTPHEADER,$header_type);

            curl_setopt($ch, CURLOPT_HEADER, 0);

            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);

            curl_setopt($ch, CURLOPT_TIMEOUT, 120);

            $result = curl_exec($ch);

            return $result;

}
 

$username   = '5432520089';

$password   = 'qwerty123456';

$orgin_name = 'SEKSENBIR';

 

$xml = <<<EOS

                    <request>

                            <authentication>

                                   <username>{$username}</username>

                                    <password>{$password}</password>

                            </authentication>

 

                            <order>

                                <sender>{$orgin_name}</sender>

                                

                                <message>

                                 <text>
                                    81araba.com üyeliğinizi onaylatın
                                  Kod: {$smskod}
                                    
                                    </text>

                                    <receipents>

                                        <number>{$gsm}</number>

                                    </receipents>

                                </message>

                            </order>

                    </request>

EOS;

 

 

$result = sendRequest('http://api.seycell.com/v1/send-sms',$xml,array('Content-Type: text/xml'));
			
		?><div style="display:none;"><?php	echo '<pre>'.var_export($result,1).'</pre>';?></div><?php
			}}
		
		?>
		
		
		<h1 style="text-align:left; ">SMS Onay</h1>
		<?php if(empty($_POST['onay'])){?> <h1 style="text-align:right; margin-top: -50px;"> Kodu Tekrar Gönder</h1><?php }?>
			<?php if(empty($_POST['onay'])){ ?>
		<form name="form1" role="form" action="" method="post" >
				<div class="row">
					
				
					<div class="col-md-6">
						<div class="form-group">
							<label for="email">SMS Kodu:</label>
							<input class="form-control" id="email" onBlur="" name="onay">
						</div>
						
						
						
					<button type="submit" class="btn">Firmanı Onayla</button>
					
					</div>
					</form>
						<form name="form1" role="form" action="" method="post" >
					<div class="col-md-6">
						<div class="form-group">
							<label for="email">Kullanıcı Adı:</label>
							<input class="form-control" id="email" onBlur="" name="sms">
						</div>
						<div class="form-group">
							<label for="email">Güvenlik:</label>
							<?php echo	recaptcha_get_html($publickey); ?>
						</div>
					<button type="submit" class="btn">Kodu tekrar gönder</button>

					</div>
					</form>
					</div>
				
				
				
			
					
					
				
					
					<?php }else{
						$onay = mysql_real_escape_string($_POST['onay']);
						$onaysql = mysql_query("SELECT * FROM firma WHERE kod = '$onay' AND smsonay = '0'");
						$onay6 = mysql_num_rows($onaysql);
						if($onay6 == 1){
							
							 $onayla = mysql_query("UPDATE firma SET smsonay = '1'");
							 if($onayla){
								 
								 function sendRequest($site_name,$send_xml,$header_type) {

            //die('SITENAME:'.$site_name.'SEND XML:'.$send_xml.'HEADER TYPE '.var_export($header_type,true));

            $ch = curl_init();

            curl_setopt($ch, CURLOPT_URL,$site_name);

            curl_setopt($ch, CURLOPT_POST, 1);

            curl_setopt($ch, CURLOPT_POSTFIELDS,$send_xml);

            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST,1);

            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER,0);

            curl_setopt($ch, CURLOPT_RETURNTRANSFER,1);

            curl_setopt($ch, CURLOPT_HTTPHEADER,$header_type);

            curl_setopt($ch, CURLOPT_HEADER, 0);

            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);

            curl_setopt($ch, CURLOPT_TIMEOUT, 120);

            $result = curl_exec($ch);

            return $result;

}
 

$username   = '5432520089';

$password   = 'qwerty123456';

$orgin_name = 'SEKSENBIR';

 

$xml = <<<EOS

                    <request>

                            <authentication>

                                   <username>{$username}</username>

                                    <password>{$password}</password>

                            </authentication>

 

                            <order>

                                <sender>{$orgin_name}</sender>

                                

                                <message>

                                 <text>
                                    81araba.com'a bir firma kayıt oldu.
                                    </text>

                                    <receipents>

                                        <number>5432520089</number>

                                    </receipents>

                                </message>

                            </order>

                    </request>

EOS;
								 
								 
								 
								 echo "Firmanız SMS kısmı onaylandı. 24 saat içinde yöneticiler tarafından onaylanacaktır";
								 }else{
									 
									 echo "Hata var!";
									 
									 }
							
							}else{
								
								echo "Onay kodu hatalı! Lütfen tekrar giriniz.";
								}
						
					}
	?></div></section><?php
	 include "footer.php"; ?>
