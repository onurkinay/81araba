<?php session_start(); include "config.php"; ?><!DOCTYPE html>
<html>
<head>
	<!-- Define Charset -->
	<meta charset="utf-8">
	
	<!-- Page Title -->


	<!-- Responsive Metatag -->
		<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
		<title>İletişim - <?php echo $desc; ?></title>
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
							<li><a href="firma/index.php?sayfa=anasayfa">Firma  Paneli</a></li>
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
			
			
			<!-- Slider -->                             
		<div class="bannercontainer" style="height:350px;">
			<div class="banner ">
				<ul>                        
					<li data-transition="curtain-3" data-slotamount="1">
						<img src="img/slider/slider01.jpg" alt="Araç Kiralasana" />
						<div 
							class="caption lft " 
							data-x="center"
							data-y="bottom"
							data-speed="10000"
							data-start="500"
							data-easing="easeOutBack"
						>		
							<p>
								<span>En Büyük  <span>&nbsp;</span></span>
								Araç Kiralama Hizmeti
							</p>
						</div>                                 
					</li>

					<li data-transition="curtain-3" data-slotamount="1">
						<img src="img/slider/slider02.jpg" alt="Otonu kirala türkiyeden" />
						<div 
							class="caption lft " 
							data-x="center"
							data-y="bottom"
							data-speed="10000"
							data-start="500"
							data-easing="easeOutBack"
						>
							<p>
								<span>81 İlde  <span>&nbsp;</span></span>
								Oto Kiralama
							</p>
						</div>  
					</li> 

					<li data-transition="curtain-3" data-slotamount="1">
						<img src="img/slider/slider03.jpg" alt="kiralik oto" />
						<div 
							class="caption lft " 
							data-x="center"
							data-y="bottom"
							data-speed="10000"
							data-start="500"
							data-easing="easeOutBack"
						>
							<p>
								<span>Binlerce Firma Ve Araç <span>&nbsp;</span></span>
								Bir Arada
							</p>
						</div>                                    
					</li> 
				</ul>
			</div>
		</div>
		<!-- End Slider -->

	</header>
	<!-- End header -->




	<section id="contact">

		<!-- Map -->
		</br></br>
		<!-- end map -->
		

		<div class="container">	
			
<div class="row pagetitle">
				<div class="col-xs-12">
					<h2>Firma Girişi</h2>
				</div>
			</div>	
			<?php
			
			
			 if(!empty($_POST['ad'])){
				
				$ad = strip_tags($_POST['ad']);
					$soyad = strip_tags($_POST['soyad']);
					$tel = strip_tags($_POST['tel']);
					$konu = strip_tags($_POST['konu']);
					$mesaj = strip_tags($_POST['mesaj']);
					
					
				
# PHP Mailer Classı import et
require_once("class.phpmailer.php");

$mail = new PHPMailer();
$mail->IsSMTP();
$mail->CharSet = 'UTF-8';
$mail->Host = "mail.81araba.com";
$mail->SMTPDebug = 0;
$mail->SMTPAuth = true;
$mail->Port = 587;
$mail->Username = "mesaj@81araba.com";
$mail->Password = "1q2w3e4r"; //Şifre

// gönderen hesap
$mail->SetFrom("mesaj@81araba.com", "81Araba.com Mesaj Servisi");

// Mail konusu
$mail->Subject = $konu;

// Mail içeriği
$body = "Gönderen kişinin adı soyad: ". $ad ." ". $soyad. "</br> Telefon:" . $tel . "</br> Mesajı: " . $mesaj;
$mail->MsgHTML($body);

// hedef adresi ekle
$to = "mustafaburakkaratepe@gmail.com";
$mail->AddAddress($to, $konu);
// Maili gönder
if(!$mail->Send())
{
echo "Mailer Hata: " . $mail->ErrorInfo;
}
else
{
echo "Mesaj başarıyla gönderildi!";
}

				 
				 }else{ ?>
		<form role="form" action="" method="post">
				<div class="row">
					<div class="col-md-6">
						<div class="form-group">
							<label for="name">Adı:</label>
							<input class="form-control" id="name" name="ad">
						</div>
						
							<div class="form-group">
							<label for="name">Soyadı:</label>
							<input class="form-control" id="name" name="soyad">
						</div>


					</div>
					<div class="col-md-6">
						<div class="form-group">
							<label for="name">Konu:</label>
							<input class="form-control" id="name" name="konu">
						</div>
						
							<div class="form-group">
							<label for="name">Telefon Numarası:</label>
							<input class="form-control" id="name" name="tel">
						</div>


					</div>
					
					<div class="col-md-6">
						<div class="form-group">
							<label for="name">Mesaj</label>
						<textarea id="message" class="form-control" name="mesaj" value="" rows="6"></textarea>
						</div>
						

					</div>
						
					</div>
					
				<div class="row">
					<div class="col-md-12">
						<button type="submit" class="btn">MESAJI GÖNDER</button>
					</div>
				</div>
						
				</div>
				
				</form>
<?php } ?>

			</div>
		</div>
		
	</section>

	
