<?php session_start(); include "config.php"; ?><!DOCTYPE html>
<html>
<head>
	<!-- Define Charset -->
	<meta charset="utf-8">
	
	<!-- Page Title -->


	<!-- Responsive Metatag -->
		<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
		<title>Giriş</title>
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
			
			
			 if(!empty($_POST['ka'])){
				 $sifre = md5(mysql_real_escape_string(htmlspecialchars($_POST['sifre'])));
				 $ka = mysql_real_escape_string(htmlspecialchars($_POST['ka']));
				 $sql = mysql_query("SELECT * FROM firma WHERE kullanici_adi = '$ka' AND sifre = '$sifre' AND onay = '1' AND smsonay = '1'");
                  $satir = mysql_fetch_array($sql);
                    $tarih = $satir['tarih'];

$timestamp = strtotime(date("d-m-Y")); // Şİmdiki tarihi
$timestamp1 = strtotime($tarih); // Bitiş Tarih
 
$fark =  $timestamp1 - $timestamp;
$bol = explode(".",($fark/60/60/24));

$kalangun = $bol[0]." gün"; 

				 if(mysql_num_rows($sql) == 1 AND $kalangun != 0)
				 {
					 $_SESSION['firma'] = $satir['kullanici_adi'];
					 echo "Giriş Başarılı. ";
					 
					 ?> <meta http-equiv="refresh" content="1;URL=http://81araba.com/firma/index.php?sayfa=anasayfa">
 <?php
					 }
				 else
				 {
					 $sifre = md5(mysql_real_escape_string(htmlspecialchars($_POST['sifre'])));
				 $ka = mysql_real_escape_string(htmlspecialchars($_POST['ka']));
				 $sqlka = mysql_query("SELECT * FROM firma WHERE kullanici_adi != '$ka' AND sifre = '$sifre'");
				  $ka1 = mysql_num_rows($sqlka);
				 $sqlsifre = mysql_query("SELECT * FROM firma WHERE kullanici_adi = '$ka' AND sifre != '$sifre' AND mailonay = '1'");
				   $sifre1 = mysql_num_rows($sqlsifre);
				    $sqlsms = mysql_query("SELECT * FROM firma WHERE kullanici_adi = '$ka' AND sifre = '$sifre' AND smsonay = '0'");
				    $sms = mysql_num_rows($sqlsms);
				 $sqlonay = mysql_query("SELECT * FROM firma WHERE kullanici_adi = '$ka' AND sifre = '$sifre' AND onay != '1' AND smsonay = '1'");
				    $onay1 = mysql_num_rows($sqlonay);
                 
                  if($ka1 == 1){
					  
					  echo "Kullanıcı adı hatalı!";
					  
					  }elseif($sifre1 == 1){
						  
						  echo "Şifreniz Hatalı!";
						  }elseif($sms == 1){
							  
							  echo "Lütfen SMS'i onaylatın. Onay sayfasına gidiyorsunuz";
							  echo "<meta http-equiv='refresh' content='2;URL=http://81araba.com/smsonay.php'>
";
							  
							  }               
						    elseif($onay1 == 1){
							  
							  echo "Firmanız daha onaylanmadı!";
							  
							  }else{
								  
								  echo "Böyle bir kullanıcı adı yoktur";
								  }
					 }
				 
				 }else{ ?>
		<form role="form" action="" method="post">
				<div class="row">
					<div class="col-md-6">
						<div class="form-group">
							<label for="name">Kullanıcı Adı:</label>
							<input class="form-control" id="name" name="ka">
						</div>

					</div>
					<div class="col-md-6">
						<div class="form-group">
							<label for="email">Şifre:</label>
							<input class="form-control" type="password" id="email" name="sifre">
						</div>
						
					</div>
					
				
						
				</div>
				<div class="row">
					<div class="col-md-12">
						<button type="submit" class="btn">Giriş Yap</button>
					</div>
				</div>
				</form>
<?php } ?>

			</div>
		</div>
		
	</section>

	
	<?php include "footer.php"; ?>
