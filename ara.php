<?php session_start(); include "config.php";

function seo($s) {
 $tr = array('ş','Ş','ı','I','İ','ğ','Ğ','ü','Ü','ö','Ö','Ç','ç','(',')','/',':',',');
 $eng = array('s','s','i','i','i','g','g','u','u','o','o','c','c','','','-','-','');
 $s = str_replace($tr,$eng,$s);
 $s = strtolower($s);
 $s = preg_replace('/&amp;amp;amp;amp;amp;amp;amp;amp;amp;.+?;/', '', $s);
 $s = preg_replace('/\s+/', '-', $s);
 $s = preg_replace('|-+|', '-', $s);
 $s = preg_replace('/#/', '', $s);
 $s = str_replace('.', '', $s);
 $s = trim($s, '-');
 return $s;
}

 ?>
<head>
<title>Araba Kiralama - <?php echo $title; ?></title>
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
			
		

	</header>
	<!-- End header -->
<?php
 $il = $_GET['il'];
 $kat = $_GET['kat'];
 $filtre = $_GET['filtre'];
 

 ?>


	<section>
		<div class="container">	

			<div class="row pagetitle">
				<div class="col-xs-12">
					<h2>Reklam Ver</h2>
				</div>
			</div>

			<div class="row">
				<div class="col-sm-9">
					<div class="new-sale row">
						<blockquote class="action">
						<a class="btn red">Firma Ekle</a>
						<h4>Sizde araçlarınızı ekleyebilir. Tüm Türkiye'ye satış yapabilirsiniz! Tek yapmanız gereken üst menüden firma ekle butonuna basmanız!</h4>
					</blockquote>
					</div>

					<center><h1>Sizin için bulduğumuz araçlar;</h1></center>
					<div class="grid">
<?php

	
$teslim = $_GET['teslim'];
if($filtre == "fazlaz"){
	if($teslim == "adrese"){
		
  $query = "SELECT * FROM arac WHERE il = '$il' AND teslim = 'adrese' AND kat = '$kat' ORDER BY fiyat DESC";
  } elseif($teslim == "kendi"){
	  $query = "SELECT * FROM arac WHERE il = '$il' AND teslim = 'kendi' AND kat = '$kat' ORDER BY fiyat DESC";
	  
	  
	  } else { 
		  $query = "SELECT * FROM arac WHERE il = '$il' AND kat = '$kat' ORDER BY fiyat DESC";
		
		  
		   }
  }
 
 else{ 
	 
  if($teslim == "adrese"){ 
	  $query = "SELECT * FROM arac WHERE il = '$il' AND teslim = 'adrese' AND kat = '$kat' ORDER BY fiyat ASC";
	  } 
  elseif($teslim == "kendi"){ 
	  $query = "SELECT * FROM arac WHERE il = '$il' AND teslim = 'kendi' AND kat = '$kat' ORDER BY fiyat ASC";
	  
	  
	  
	  }
  else {
	  $query = "SELECT * FROM arac WHERE il = '$il' AND kat = '$kat' ORDER BY fiyat ASC";
	
	  
	  
	  
	  } 
	   }
	   
	   if(empty($kat) AND empty($filtre))
	   {
		   
		   $query = "SELECT * FROM arac WHERE il = '$il' ORDER BY fiyat ASC";
		   }
 
 
$limit = 9;

$sayfa = $_GET["sayfa"];

if(($sayfa=="") or !is_numeric($sayfa)){
 $sayfa=1; 
}
$satirsayisi = mysql_num_rows(mysql_query($query));

$toplamsayfa = ceil($satirsayisi / $limit);

$baslangic   = ($sayfa-1) * $limit;

$sorgu = mysql_query($query. " LIMIT $baslangic,$limit");

 
while($satir = mysql_fetch_array($sorgu)) {
	$id = $satir['id'];
	$araba2 = mysql_query("SELECT * FROM resim WHERE arac = '$id' ORDER BY id DESC LIMIT 0,1 ");
						$cek2 = mysql_fetch_array($araba2);
 ?>			<div class="item-grid " style="height:235px; ">
							<a  href="<?php echo $satir['id']; ?>-<?php echo strtolower($satir['il']); ?>-arac-kiralama.html"><i class=""></i>
						<img src="resim/<?php echo $cek2['resim'];  ?>" width="230" height="194" alt=""></a>
						<p><a href="<?php echo $satir['id']; ?>-<?php echo $satir['il']; ?>-arac-kiralama.html"><?php echo $satir['aracadi']; ?><span><?php echo $satir['fiyat'];  ?> Tl</span></a></p>
						</div>

						<?php } ?>
					
				</div>
</br>
		<ul class="pagination">
						<li><a href="#">&laquo;</a></li>
							<?php	
for($x=1; $x <= $toplamsayfa; $x++)
{
  if($x == "1")
  {
    ?> <li><a href="ara.php?teslim=<?php echo $_GET['teslim']; ?>&kat=<?php echo $_GET['kat']; ?>&il=<?php echo $_GET['il']; ?>&sayfa=1" data-mce-href="ara.php?teslim=<?php echo $_GET['teslim']; ?>&kat=<?php echo $_GET['kat']; ?>&il=<?php echo $_GET['il']; ?>&sayfa=1">1</a></li> <?php
  }else{
   ?> <li><a href="ara.php?teslim=<?php echo $_GET['teslim']; ?>&kat=<?php echo $_GET['kat']; ?>&il=<?php echo $_GET['il']; ?>&sayfa=<?php echo $x; ?>" data-mce-href="ara.php?teslim=<?php echo $_GET['teslim']; ?>&kat=<?php echo $_GET['kat']; ?>&il=<?php echo $_GET['il']; ?>&sayfa="><?php echo $x; ?></a></li> <?php
  }
}
?>
						<li><a href="#">&raquo;</a></li>
					</ul>

			</div>
			<aside class="col-sm-3" style="">
					<form role="form" method="get" action="ara.php" class="row form-search form-inline">

					<div class="col-xs-12 group-options">
						<div class="form-group select">
							<label for="marker">Teslimat:</label>
							<select class="form-control" name="teslim" id="marker">
								<?php if($_GET['teslim'] == "adrese"){ ?>
										<option value="adrese" selected>Adresime Teslim Edilsin</option>
					<option value= "kendi">Hayır Kendim Gelip Alacağım</option>
					<option value = "faketmez">Farketmez</option>
					<?php }elseif($_GET['kendi'] == "kendi"){ ?>
						<option value="adrese" >Adresime Teslim Edilsin</option>
					<option value= "kendi" selected>Hayır Kendim Gelip Alacağım</option>
					<option value = "faketmez">Farketmez</option>
						
<?php				}		else{
						?>
						
						<option value="adrese" >Adresime Teslim Edilsin</option>
					<option value= "kendi" >Hayır Kendim Gelip Alacağım</option>
					<option value = "faketmez" selected>Farketmez</option>
						
						<?php
						}?>
							</select>
						</div>
						<div class="form-group select">
							<label for="model">Filtre:</label>
							<select class="form-control" name="filtre" id="model">
								<?php if($_GET['filtre'] == "azfazla"){ ?>
									<option value="azfazla" selected>Ucuzdan Pahalıdan</option>
					<option value="fazlaz">Pahalıdan Ucuza</option>
								<?php }else{?>
									
									<option value="azfazla">Ucuzdan Pahalıdan</option>
					<option value="fazlaz" selected>Pahalıdan Ucuza</option>
									
									<?php  }?>
							</select>
							
								<div class="form-group select">
							<label for="model">Araç Kategorisi:</label>
							<select class="form-control" name="kat" id="model">
								<?php
						$sql = mysql_query("SELECT * FROM kategoriler ORDER BY `id`");
while($satir = mysql_fetch_array($sql)) { ?>
	
	 <option value="<?php echo $satir['id']; ?>"><?php echo $satir['ad']; ?></option><?php
}  ?>
							</select>
							
							
							<input type="hidden" name="il" value="<?php echo $_GET['il']; ?>">
					
						</div>
									
					</div>

					

					

					

					<div class="col-md-12 group-options" style="margin-top:50px;">
						<button type="submit" class="btn">Ara <i class="icon-search"></i></button>
					</div>
					</form>
					</aside>
				
						<div class="col-md-3">
				
				<div class="list-group alt">
					<h3>En Çok Kİralanan Otolar</h3>
					<?php 
					$araba = mysql_query("SELECT * FROM arac ORDER BY hit DESC LIMIT 0, 4");
					 while($cek3 = mysql_fetch_array($araba)){
							$id = $cek3['id'];
						$araba3 = mysql_query("SELECT * FROM resim WHERE arac = '$id' ORDER BY id DESC LIMIT 0,1 ");
						$cek2 = mysql_fetch_array($araba3);
						?>
					<a href="<?php echo $cek3['id']; ?>-<?php echo strtolower($cek3['il']); ?>-arac-kiralama.html" class="list-group-item">
						<div class="popular-item">
							<img src="resim/<?php echo $cek2['resim']; ?>" width="120" height="150" alt="adana oto kiralama"></br>
						<label><strong><?php echo $cek3['aracadi']; ?></strong></label>
						<label>	Model: <?php echo $cek3['model']; ?></br> </label>
						<label>	Günlük: <?php echo $cek3['fiyat']; ?> TL </label>
						</div>
					</a>
					
					<?php } ?>
					
					<div class="clearfix"></div>
					
				</div>
					
					
					
				</div>
			
					
	
		</div>
		
								
	</section>
	

<footer>
		<!-- begin top Footer -->
	<?php
		$id1 = $_GET['id'];
$sql1 = mysql_query("SELECT * FROM arac WHERE id = '$id1'");
$satir12 = mysql_fetch_array($sql1);
$firmaid1 = $satir12['firma'];
$sql26 = mysql_query("SELECT * FROM firma WHERE id = '$firmaid1'");
$satir21 = mysql_fetch_array($sql26);
$il16 = $satir21['il']; 

		?>

		<!-- end top Footer -->

		<!-- begin middle Footer -->
		<div class="middlefoot">
			<div class="container">
				
				<div class="row">
					<div class="col-xs-12 col-sm-6 col-md-2 about">
						<strong>Hakkımızda</strong>
						<p>Tel: 06216 15156<br />
						Haftaiçi 9.00 dan 21.00 a kadar</p>
						

						<p>
							81araba.com 5651 sayılı yasada tanımlanan yer sağlayıcı ve erişim sağlayıcı olarak hizmet vermektedir. Sitede yer alan bilgiler kullanıcı/firmaya aittir.
							
						</p>
					</div>

					<div class="col-xs-12 col-sm-6 col-md-3">
						<strong>Blog</strong>

						<div class="recent-news">
							<div>
								<div class="post-icon"><i class="icon-pencil"></i></div>
								<img src="img/footer-thumbnail-news/recent1.jpg" alt="araç kiralama fiyatları " />
							</div>
							<a href="index.php">Ehliyet ve yaş sınırı</a><span>Tüm araç kiralama firmalarının farklı ehliyet ve yaş sınırları vardır.</span>
							
						</div>
						<div class="recent-news">
							<div>
								<div class="post-icon"><i class="icon-pencil"></i></div>
								<img src="img/footer-thumbnail-news/recent2.jpg" alt="avis" />
							</div>
							<a href="kurumsal.html">Kısaca</a><span>Türkiyenin Her yerine araç kiralama hizmeti sağlıyoruz.</span>
							
						</div>
						
					</div>

					<div class="col-xs-12 col-sm-6 col-md-2">
						<strong>Kategoriler</strong>
						<ul>
							<li><i class="icon-plus"></i><a href="index.php"><?php echo $il16; ?> Kiralik Araçlar</a></li>
							<li><i class="icon-plus"></i><a href="index.php"><?php echo $il16; ?> Kiralik Arabalar</a></li>
							<li><i class="icon-plus"></i><a href="index.php"><?php echo $il16; ?> Otomobil Kiralama</a></li>
						</ul>
					</div>



					<div class="col-xs-12 col-sm-6 col-md-2">
						<strong>Kiralık Arabalar</strong>
						<ul>
				
							<?php $sqlcek = mysql_query("SELECT * FROM arac ORDER BY id DESC LIMIT 0,5");
							while($cek = mysql_fetch_array($sqlcek)){
								?>
								<li><i class="icon-plus"></i><a href="<?php echo $cek['id'];  ?>-<?php echo seo($cek['il']);  ?>-araba-<?php echo seo($cek['aracadi']); ?>-kiralama.html"><?php echo $cek['aracadi']; ?></a></li>
								
			<?php					
								}
							 ?>
						
						</ul>
					</div>

	<div class="col-xs-12 col-sm-6 col-md-2">
						<strong>Kiralık Arabalar</strong>
						<ul>
				
							<?php $sqlcek = mysql_query("SELECT * FROM arac ORDER BY rand() LIMIT 0,5");
							while($cek = mysql_fetch_array($sqlcek)){
								?>
								<li><i class="icon-plus"></i><a href="<?php echo $cek['id'];  ?>-<?php echo seo($cek['il']); ?>-araba-<?php echo seo($cek['aracadi']); ?>-kiralama.html"><?php echo $cek['il']; ?> Araç Kiralama</a></li>
								
			<?php					
								}
							 ?>
						
						</ul>
					</div>
				
				</div>

			</div>
		</div>
		<!-- end middle Footer -->

		<!-- begin bottom Footer -->
		<div class="bottomfoot">
			<div class="container">
				<div class="row">
					<div class="col-xs-12 col-md-6">
						<p>Desing by <a href="http://81araba.com" title="Burak Karatepe" >Bk</a> - 2014 Tüm Hakları Saklidir</p>
					</div>
					
				</div>
			</div>
		</div>
		<!-- begin bottom Footer -->
	</footer>
	
	<!-- Javascript Files -->
	<!-- jQuery -->
<script src="http://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>
		<script>window.jQuery || document.write("<script src=\"js/jquery-1.9.1.min.js\"")</script>
	
	<!-- Respond.js media queries for IE8 -->
	<script src="js/respond.min.js"></script>
	
	<!-- Bootstrap-->
	<script src="js/bootstrap.min.js" ></script>
 
	<!-- Retina.js -->
	<script src="js/retina.js" ></script>

	<!-- Placeholder.js http://widgetulous.com/placeholderjs/ -->
	<script src="js/placeholder.js" ></script>
	
	<!-- Go to top -->
	<script src="js/jquery.scrollTo-1.4.3.1-min.js" ></script>

	
	<!-- Gmaps -->
	<script src="http://maps.google.com/maps/api/js?sensor=true" ></script>
	<script src="js/gmaps.js" ></script>
	 		
	<!-- fancybox -->
	<script src="js/fancybox/jquery.fancybox.js"></script>
	 

	 
		<!-- Slider Revolution -->
		<script src="plugins/revolution/js/jquery.themepunch.plugins.min.js"></script>
		<script src="plugins/revolution/js/jquery.themepunch.revolution.min.js"></script>
	<!-- Custom -->
	<script src="js/script.js"  ></script>

	<!-- End Javascript Files -->
</body>
</html>

