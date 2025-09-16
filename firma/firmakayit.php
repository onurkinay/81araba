
				<?php
				 session_start();
				 include "config.php"; ?>
				
			<head>
<title>Firma Kayıt - <?php echo $title; ?></title>
</head>
<!DOCTYPE html>
<html>
<head>
	<!-- Define Charset -->
	<meta charset="utf-8">
	
	<!-- Page Title -->


	<!-- Responsive Metatag -->
		<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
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
							<li><a href="firmapaneli.php">Firma  Paneli</a></li>
							<li><a href="cikis.php">Çıkış</a></li>
						<?php	}?>
						
						<li><a href="#">Sitemap</a></li>
						
						</ul>
					<div class="clearfix"></div>
				</div>
				<div class="col-sm-6 col-offset-sm-4 col-md-3">
					<ul id="topsocial">
						<li><a href="#"><i class="icon-facebook"></i></a></li>
						<li><a href="#"><i class="icon-gplus"></i></a></li>
						<li><a href="#"><i class="icon-linkedin"></i></a></li>
						<li><a href="#"><i class="icon-twitter"></i></a></li>
					</ul>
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
					<li class="buy" >
						<a href="kiralik-otomobil.html">Kiralik Otomobil Bul</a>
						
					</li>
					<li ><a href="kurumsal.html">Hakkımızda</a></li>
					<li ><a href="kiralama-detayi.html">Kiralama Detayı</a></li>
					<li ><a href="arac-ekleme.html">Firma Ekle</a></li>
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
		
<script>

    function kontrol(){
if(document.form1.ka.value=="" || document.form1.email.value=="" || document.form1.sifre.value=="" || document.form1.sifre.value=="" ||
   document.form1.tel.value=="" || document.form1.firad.value=="" || document.form1.adres.value=="" || document.form1.tc.value=="" ||)
{
	alert("Lütfen formu boş bırakmayın.");
	document.form1.isim.focus();
	return false;
	}
}
</script>
		<div class="container">	
			<div class="row pagetitle">
				<div class="col-xs-12">
					<h2>Firma Kaydı</h2>
				</div>
			</div>	

			<?php
			$uyekayit = $_POST['ka'];
			if(!empty($_POST['sifre']) AND $_POST['sifre'] != $_POST['sifretek']){
				
				echo "Şifreler Uyuşmuyor</br>";
				 unset($uyekayit);
				 unset($_POST['ka']);
				
				}else{}
			if(empty($uyekayit)){
			?><script>
			
	
			</script>
			
		<form name="form1" role="form" action="" method="post"  onsubmit="return kontrol()">
				<div class="row">
					<div class="col-md-6">
						<div class="form-group">
							<label for="name">Kullanıcı Adı:</label>
							<input class="form-control" id="name" onBlur="" name="ka">
						</div>

						<div class="form-group">
							<label for="surname">E-Mail:</label>
							<input class="form-control" id="surname" onBlur="" name="email">
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group">
							<label for="email">Şifre:</label>
							<input class="form-control" type="password" id="email" onBlur="" name="sifre" />
						</div>
						<div class="form-group">
							<label for="phone">Şifre Tekrari:</label>
							<input class="form-control" type="password" id="phone" onBlur="" name="sifretek" />
						</div>	
					</div>
					
					
					<div class="col-md-6">
						
						<div class="form-group">
							<label for="phone">Firma Telefonu:</label>
							<input class="form-control" id="phone" onBlur="" name="tel" />
						</div>	
						<div class="form-group">
							<label for="phone">İl:</label>
							<select class="form-control" name="il">
<?php
						$sql = mysql_query("SELECT * FROM il ORDER BY `id`");
while($satir = mysql_fetch_array($sql)) { ?>
	
	 <option value="<?php echo $satir['id']; ?>"><?php echo $satir['adi']; ?></option><?php
}  
						?>
</select> 
						</div>	
					</div>
					<div class="col-md-6">
						<div class="form-group">
							<label for="email">Firma Adı:</label>
							<input class="form-control" id="email" onBlur="" name="firad">
						</div>
						<div class="form-group">
							<label for="email">Firma Adresi:</label>
							<input class="form-control" id="phone" onBlur="" name="adres">
						</div>
					</div>
					
						<div class="col-md-6">
						<div class="form-group">
							<label for="email">TC Kimlik No:</label>
							<input class="form-control" id="email" onBlur="" name="tc">
						</div>
					
					</div>
					
					
					<?php }else{
						
						
						$ka = mysql_real_escape_string($_POST['ka']);
						$mail2 = mysql_real_escape_string($_POST['email']);
						$sifre = md5(mysql_real_escape_string($_POST['sifre']));
						$firmadi = mysql_real_escape_string($_POST['firad']);
						$adres = mysql_real_escape_string($_POST['adres']);
						$tel = mysql_real_escape_string($_POST['tel']);
						$il = mysql_real_escape_string($_POST['il']);
						$kimlik = mysql_real_escape_string($_POST['tc']);
						$kod = md5(rand(0,99999999));
						if(!is_numeric($kimlik))
						{
							
							echo "T.C. Kimlik numarasını sayısal olarak tekrar giriniz.";
							exit();
							
							}
							if(!is_numeric($tel)){
								
								echo "Telefon numarasını sayısal olarak giriniz";
								exit();
								
								}
						if(empty($ka) OR empty($mail2) OR empty($sifre) OR empty($firmadi) OR empty($adres) OR empty($tel) OR empty($il) OR empty($kimlik)){
							
							
							echo "</br>Lüften formu tamamını doldurun.";
							
							}
						
						
						else{
						$benzeruye = mysql_num_rows(mysql_query("SELECT * FROM firma WHERE kullanici_adi = '$ka' OR mail = '$mail2' "));
						if($benzeruye == 0)
						{

	$ekle = mysql_query("insert into firma values('', '$ka', '$sifre',  '$mail2', '$firmadi', '$adres', '$kimlik' , '$tel', '$il', '0', '$kod', '0')");

}if($ekle){
	
	echo "Firmanız kayıt altına alındı. 24 saat içersinde yöneticiler tarafından onay verilecektir";
	
	}
else
{
	echo "İPTAL!";
}

						

							
						echo "Başka bir firma bu adı kullanıyor.";
						}
							} ?>
				</div>
				<?php if(empty($_POST['ka'])) {?><div class="row">
					<div class="col-md-12">
						<button type="submit" class="btn">Firmanı Kaydettir</button>
					</div>
				</div><?php } ?>
				</form>


			</div>
		</div>
		
	</section>

	
	<?php include "footer.php"; ?>
