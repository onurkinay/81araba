<?php 
session_start();
include "../config.php";
$firma = $_SESSION['firma'];
$firmass = mysql_fetch_array(mysql_query("SELECT * FROM firma WHERE kullanici_adi = '$firma'"));
$firma123 = $firmass['id'];
$tarih55 = $firmass['tarih'];
$timestamp = strtotime(date("d-m-Y")); // ÅÄ°mdiki tarihi
$timestamp1 = strtotime($firmass['tarih']); // BitiÅ Tarih
 
$fark =  $timestamp1 - $timestamp;
$bol = explode(".",($fark/60/60/24));

$kalangun = $bol[0]." gün"; // Yorumsuz o.O

if(empty($firma)){ header("Location: ../login.php"); }else{

$sayfa = $_GET['sayfa'];

 

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="pl" xml:lang="pl">
<head>
<meta http-equiv="content-type" content="text/html; charset=utf-8" />
<meta name="author" content="PaweÅ 'kilab' Balicki - kilab.pl" />
<title>Firma Panel</title>
<link rel="stylesheet" type="text/css" href="css/style.css" media="screen" />
<link rel="stylesheet" type="text/css" href="css/navi.css" media="screen" />

</head>
<body>
<div class="wrap">
	<div id="header">
		<div id="top">
			<div class="left">
				<p>Hoşgeldin, <strong><?php echo $_SESSION['firma']; ?></strong> - Geriye kalan gün: <?php echo $kalangun; ?> - Bitiş Tarihi: <?php echo $tarih55; ?> [ <a href="cikis.php">Çıkış</a> ]</p>
			</div>
			<div class="right">
				
			</div>
		</div>
		<div id="nav">
			<ul>
				<li class="upp"><a href="index.php?sayfa=anasayfa">Anasayfa</a>
					
		</div>
	</div>
	
	<div id="content">
		<div id="sidebar">
			<div class="box">
				<div class="h_title">Araçlar</div>
				<ul id="home">
					<li class="b1"><a class="icon view_page" href="index.php?sayfa=araclar">Araçlarım</a></li>
					<li class="b2"><a class="icon report" href="index.php?sayfa=aracekleme">Araç Ekle</a></li>
					
				</ul>
			</div>
			
			<div class="box">
				<div class="h_title">Mesajlar ve Profil</div>
				<ul id="home">
<li class="b1"><a class="icon page" href="index.php?sayfa=profilim">Profil</a></li>
					<li class="b1"><a class="icon page" href="index.php?sayfa=mesajlar">Rezarvasyonlar</a></li>
					<li class="b1"><a class="icon page" href="index.php?sayfa=smsbilgilendirme">SMS Bilgilendirme</a>       <img src="https://cdn1.iconfinder.com/data/icons/fatcow/16x16_0600/new.png" > </li>          
					
						<li class="b1"><a class="icon page" href="index.php?sayfa=uzat">Üyeliğinizi Uzatın</a></li>
					
					
				</ul>
			</div>
			
		</div>
		<div id="main">
			
			<?php switch($sayfa){
				default:  break;
			
			case "aracduzenle": include "aracduzenle.php"; break;
			case "araclar": include "araclar.php"; break;
			case "aracekleme": include "aracekleme.php"; break;
			case "profilim": include "pro.php"; break;
			case "mesajlar": include "mesajlar.php"; break;
			case "smsbilgilendirme": include "sms.php"; break;
		    case "anasayfa": include "1.html"; break;
			 case "uzat": include "uzat.php"; break;
			
			
			 } ?>
			</div>

	<div id="footer">
		<div class="left">
			<p>Tüm Hakları Saklıdır | Admin Panel: <a href="">81Araba.com</a></a></p>
		</div>
		<div class="right">
			
		</div>
	</div>
</div>

</body>
</html><?php } ?>
