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

<?php 
		
		$id1 = $_GET['id'];
$sql1 = mysql_query("SELECT * FROM arac WHERE id = '$id1'");
$satir12 = mysql_fetch_array($sql1);
$firmaid1 = $satir12['firma'];
$sql26 = mysql_query("SELECT * FROM firma WHERE id = '$firmaid1'");
$satir21 = mysql_fetch_array($sql26);
$gsmtel = $satir21['gsm'];
$il16 = $satir21['il']; 

		?>
	<!-- Responsive Metatag -->
	
		<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
	   	<meta name="description" content="<?php echo $il16; ?>'nın her bölgesine araç kiralama otomobil ve araba kiralama hizmeti veren bir web sitesidir." />
		<meta name="keywords" content="<?php echo $il16; ?> araç kiralama, <?php echo $il16; ?> oto kiralama, <?php echo $il16; ?> araba kiralama, <?php echo $il16; ?> kiralik araç />
		<meta name="robots" content="index,follow" />
		<meta charset="utf-8">
<meta name="content-language" content="tr">
<link rel="canonical" href="http://81araba.com/<?php echo $id1; ?>-<?php echo strtolower($il16); ?>-arac-kiralama.html"/>
		
		<title> <?php echo $il16; ?> Araç Kiralama </title>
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

<center><h1><?php echo $il16; ?> Araç Kiralama</h1></center>
	<?php
$id = $_GET['id'];
$query_urundetay = mysql_query("UPDATE arac SET hit=hit+1 WHERE id = '$id' ");  
$sql = mysql_query("SELECT * FROM arac WHERE id = '$id'");

while($satir = mysql_fetch_array($sql)) {
	?>
	
	
	<?php
	$firmaid = $satir['firma'];
	$aracadi11 = $satir['aracadi'];
	$sql2 = mysql_query("SELECT * FROM firma WHERE id = '$firmaid'");
	$satir2 = mysql_fetch_array($sql2);
	$firma69 = $satir2['kullanici_adi'];
	$smsbilgi = $satir2['sms'];
	$firmadi = $satir2['firma_adi'];
	$adresi = $satir2['adresi'];
	$tel = $satir2['tel'];	
	$tel1 = $satir2['tel'];
	$il = $satir2['il'];
	
	$sql3 = mysql_query("SELECT * FROM il WHERE id = '$il'");
	$satir3 = mysql_fetch_array($sql3);
	
	$il1 = $satir3['adi'];
	
	
	
	if(!empty($_POST['name'])){
	$ad = $_POST['name'];
	$soyad = $_POST['surname'];
	$mail = $_POST['email'];
	$tel = $_POST['phone'];
		  $resp = recaptcha_check_answer ($privatekey,
                                $_SERVER["REMOTE_ADDR"],
                                $_POST["recaptcha_challenge_field"],
                                $_POST["recaptcha_response_field"]);

  if (!$resp->is_valid) { 
	  
	  echo "Doğrulama kodu hatalı. Lüftfen tekrar girin.";
	  
  }else{
	  
	  if($smsbilgi == "1" OR $smsbilgi == "2"){
	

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
                                    81araba.com'dan rezervasyon var.
                                    Ad: {$ad} {$soyad}
                                    Telefon: {$tel}
                                   
                                    
                                    </text>

                                    <receipents>

                                        <number>{$gsmtel}</number>

                                    </receipents>

                                </message>

                            </order>

                    </request>

EOS;

 

 

$result = sendRequest('http://api.seycell.com/v1/send-sms',$xml,array('Content-Type: text/xml'));


//Donen xml degerini sisteminizde parse etmek icin

//http://www.lalit.org/lab/convert-xml-to-array-in-php-xml2array/

//adresindeki kutuphaneyi oneririz
}
	  
	  
	  
	  
	$ekle = mysql_query("insert into mesajlar values('', '$ad', '$soyad',  '0', '$tel', '$firma69', '$aracadi11')");
}
					
					if($ekle){
					?> <script> alert("Mesajınız gönderildi."); </script> <?php
						//mail gönderimi yapısı: aktif.php?kod=$kod&ka=$ka
						}else{ echo "Hata! "; }
						}
						
					
						
						?>


<section id="car">
	<div class="container">	
		<article>

			<div class="row pagetitle">
				<div class="col-xs-12">
					<h2><?php echo $satir['aracadi']; ?> Kiralama</h2>
				</div>
			</div>	

		<div class="row">
			<div class="col-md-6">
				<ul class="nav nav-tabs" id="tab-car">
					<li class="active"><a href="#images">Resimler</a></li>
					<li class=""><a href="#arac">Araç Özellikleri</a></li>
					<li class=""><a href="#firma">Firma Hakkında</a></li>
					
				</ul>

					<div class="tab-content">
					<div class="tab-pane active" id="images">
						<div id="carousel-car" class="carousel slide">

							<a class="carousel-control" href="#carousel-car" data-slide="prev">
							    <i class="icon-left-open"></i>
							</a>

							<a class="carousel-control next" href="#carousel-car" data-slide="next">
							    <i class="icon-right-open"></i>
							</a>
							
							<div class="carousel-inner">
							<?php
							
							$sql4 = mysql_query("SELECT * FROM resim WHERE arac = '$id' ORDER BY id DESC LIMIT 0,1");
							$cek1 = mysql_fetch_array($sql4); 
							$resimid = $cek1['id'];
							?>
							<div class="item active" style="">
									<a class="fancybox" rel="gallery1" href="arac.php?id=<?php echo $id ?>" title="<?php echo $satir['aracadi']; ?>">
										<?php
					$originalImage = "image.php?h=400&p=resim/". $cek1['resim']."";
$missingImage = "resim/".$cek1['resim'];

$s = file_get_contents($originalImage);
if( $s == "" )
  echo "<img src='$missingImage' />";
else
 echo "<img src='$originalImage' />";
										?>
									</a>
									</div>
							 
									
							<?php $sql3 = mysql_query("SELECT * FROM resim WHERE arac = '$id' AND id != $resimid");
							while($cekresim = mysql_fetch_array($sql3)){
							
							?>
								<div class="item" style="">
									<a class="fancybox" rel="gallery1" href="arac.php?id=<?php echo $id ?>" title="<?php echo $satir['aracadi']; ?>">
									
										<?php
					$originalImage = "image.php?h=400&p=resim/". $cek1['resim']."";
$missingImage = "resim/".$cek1['resim'];

$s = file_get_contents($originalImage);
if( $s == "" )
  echo "<img src='$missingImage' />";
else
 echo "<img src='$originalImage' />";
										?>
										
									</a>
									</div>
									<?php }?>
								</div>
							</div>
					</div>
					<div class="tab-pane " id="arac">
						<center>
							
								<h3>Araç özellikleri</h3>
								<p>
								<h4>Araç: <?php echo $satir['aracadi']; ?> <br />
								Yıl: <?php echo $satir['yil']; ?><br />
								
								Vites: <?php echo $satir['vites']; ?><br />
								
								Yakıt Tipi: <?php echo $satir['yakit']; ?><br /></h4>
							
								
								</p>
							
						</center>
					</div>
					<div class="tab-pane " id="firma">
						<center>
							
								<h3>Firma Bilgileri</h3>
								<p>
								<h4>Firma adı: <?php echo $firmadi; ?></br>
								Adresi: <?php echo $adresi; ?></br>
								Telefon: <?php echo $tel1; ?></br>
								İli: <?php echo $il16; ?><br /></h4>
							
								
								</p>
							
						</center>
					</div>
					
				</div><br>
<div class="alert alert-danger"><i class="icon-cancel-circled"></i> Şikayetleriniz / Dönüş yapmayan firmalar İçin Müşteri Temsilcisi: 543 252 00 89</div>
			</div>
			<div class="col-md-6">
				<div class="tags price"><span></span> Günlük Fiyat <?php echo $satir['fiyat']; ?> TL</div>
				<h4>Rezarvasyon Yap</h4>
				

				<form role="form" method="post" action="arac.php?id=<?php echo $satir['id']; ?>">
				<div class="row">
					<div class="col-md-6">
						<div class="form-group">
							<label for="name">Adı:</label>
							<input class="form-control" name="name" id="name">
						</div>

						<div class="form-group">
							<label for="surname">Soyadı:</label>
							<input class="form-control" name="surname" id="surname">
						</div>
						<div class="form-group">
							<label for="phone">ReCAPTCHA:</label>
							<?php echo	recaptcha_get_html($publickey); ?>
						</div>	
					</div>
					<div class="col-md-6">
						
						<div class="form-group">
							<label for="phone">Telefon:</label>
							<input class="form-control" name="phone" id="phone">
						</div>	
						
					</div>
				</div>
				<div class="row">
					<div class="col-md-12">
						<button type="submit" class="btn">Rezarvasyonumu Yap </button>
					</div><br><div class="alert alert-success"><i class="icon-check"></i>Kısa Süreliğine hızlı rezarvasyonları tercih ediniz.</div><div class="alert alert-warning"><i class="icon-info-circled"></i>Hızlı Rezarvasyon İçin Arayın <strong><?php echo $tel1; ?></strong></div>
				</div>
				</form>
			</div>
		</div>
			
		
</section><?php }  include "footer.php"; ?>
