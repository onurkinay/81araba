<?php 
session_start();
$firma = $_SESSION['firma'];
$firmass = mysql_fetch_array(mysql_query("SELECT * FROM firma WHERE kullanici_adi = '$firma'"));
$firma123 = $firmass['id'];
if(empty($firma)){ header("Location: ../login.php"); }else{
include "../config.php";
$sayfa = $_GET['sayfa'];
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="pl" xml:lang="pl">
<head>
<meta http-equiv="content-type" content="text/html; charset=utf-8" />
<meta name="author" content="Paweł 'kilab' Balicki - kilab.pl" />
<title>Firma Panel</title>
<link rel="stylesheet" type="text/css" href="css/style.css" media="screen" />
<link rel="stylesheet" type="text/css" href="css/navi.css" media="screen" />
<script type="text/javascript" src="js/jquery-1.7.2.min.js"></script>
<script type="text/javascript">
$(function(){
	$(".box .h_title").not(this).next("ul").hide("normal");
	$(".box .h_title").not(this).next("#home").show("normal");
	$(".box").children(".h_title").click( function() { $(this).next("ul").slideToggle(); });
});
</script>
</head>
<body>
<div class="wrap">
	<div id="header">
		<div id="top">
			<div class="left">
				<p>Hoşgeldin, <strong><?php echo $_SESSION['firma']; ?></strong> [ <a href="cikis.php">çıkış</a> ]</p>
			</div>
			<div class="right">
				
			</div>
		</div>
		<div id="nav">
			<ul>
				<li class="upp"><a href="index.php">Anasayfa</a>
					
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
				<ul>
					<li class="b1"><a class="icon page" href="index.php?sayfa=mesajlar">Mesajlar</a></li>
					<li class="b1"><a class="icon page" href="index.php?sayfa=profilim">Profil</a></li>
					
					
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
		
			
			
			 } ?>
			</div>

	<div id="footer">
		<div class="left">
			<p>Design: <a href="http://kilab.pl">Paweł Balicki</a> | Admin Panel: <a href="">81Araba.com</a></a></p>
		</div>
		<div class="right">
			
		</div>
	</div>
</div>

</body>
</html><?php } ?>
