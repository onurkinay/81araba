<?php 
session_start();
$admin = $_SESSION['admin'];
if(empty($admin)){ header("Location: login.html"); }else{
include "../config.php";
$sayfa = $_GET['sayfa'];
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="pl" xml:lang="pl">
<head>
<meta http-equiv="content-type" content="text/html; charset=utf-8" />
<meta name="author" content="Paweł 'kilab' Balicki - kilab.pl" />
<title>Admin Panel</title>
<link rel="stylesheet" type="text/css" href="css/style.css" media="screen" />
<link rel="stylesheet" type="text/css" href="css/navi.css" media="screen" />
<script type="text/javascript" src="js/jquery-1.7.2.min.js"></script>

</head>
<body>
<div class="wrap">
	<div id="header">
		<div id="top">
			<div class="left">
				<p>Hoşgeldin, <strong>Admin</strong> [ <a href="../cikis.php">çıkış</a> ]</p>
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
				<div class="h_title">Firmalar & Araclar</div>
				<ul id="home">
					<li class="b1"><a class="icon view_page" href="index.php?sayfa=firmalar">Firmalar</a></li>
					<li class="b2"><a class="icon report" href="index.php?sayfa=araclar">Araçlar</a></li>
					
				</ul>
			</div>
			
			<div class="box">
				<div class="h_title">Mesajlar</div>
				<ul>
					<li class="b1"><a class="icon page" href="index.php?sayfa=mesajlar">Mesajlar</a></li>
					<li class="b1"><a class="icon config" href="index.php?sayfa=ayar">Site Ayarlar</a></li>
					
				</ul>
			</div>
			<div class="box">
				<div class="h_title">Kategori</div>
				<ul>
					<li class="b1"><a class="icon users" href="index.php?sayfa=kategori&islem=ekle">Kategori Ekle</a></li>
					<li class="b2"><a class="icon add_user" href="index.php?sayfa=kategori">Kategori Sil</a></li>
					<li class="b1"><a class="icon block_users" href="">Lock users</a></li>
				</ul>
			</div>
			<div class="box">
				<div class="h_title">&#8250; Ayarlar</div>
				<ul>
					<li class="b1"><a class="icon config" href="index.php?sayfa=ka">Giriş Bilgileri</a></li>
					
				</ul>
			</div>
		</div>
		<div id="main">
			
			<?php switch($sayfa){
				default:
				
			
						
	
	$islem = $_GET['islem'];
	$id = $_GET['id'];
	if($islem == "onay"){
		
		$onay = mysql_query("update firma set onay = '1' WHERE id = '$id'");
		if($onay){
			
			header("Location: index.php");
			
			}else{
				
				
				}
		
		}
		elseif($islem == "sms"){
		
			$onay = mysql_query("update firma set smsonay = '1' WHERE id = '$id'");
			if($onay){
			
			header("Location: index.php");
			
			}else{
				
				
				}
			
		}
		elseif($islem == "uzat"){
			$tarih = date('d-m-Y', strtotime('+1 year'));
			$onay = mysql_query("update firma set tarih = '$tarih' WHERE id = '$id'");
		if($onay){
			
			header("Location: index.php");
			
			}else{
				
				
				}
			
			}
		
		else{
				
				 
			?>
			<div class="full_w">
				<div class="h_title">Onaysız Firmalar</div>
				<h2>Onaysız Firmalar</h2>
				<div class="entry">
					<div class="sep"></div>
				</div>
				<table>
					<thead>
						<tr>
							<th scope="col">ID</th>
							<th scope="col">Kullanıcı Adı</th>
							<th scope="col">Firma</th>
							<th scope="col">Telefon</th>
							<th scope="col">GSM</th>
							<th scope="col" style="width: 65px;">Modify</th>
						</tr>
					</thead>
						
					<tbody>
					<?php		$sql = mysql_query("SELECT * FROM firma WHERE onay = '0'");
while($satir = mysql_fetch_array($sql)) {	$sms = $satir['smsonay']; ?>
						<tr>
							<td class="align-center"><?php echo $satir['id']; ?></td>
							<td><?php echo $satir['kullanici_adi']; ?></td>
							<td><?php echo $satir['firma_adi']; ?></td>
							<td><?php echo $satir['tel']; ?></td>
							<td><?php echo $satir['gsm']; ?></td>
							<td>
								<a href="index.php?sayfa=firmalar&islem=duzenle&id=<?php echo $satir['id']; ?>" class="table-icon edit" title="Düzenle"></a>
								<a href="index.php?islem=onay&id=<?php echo $satir['id']; ?>" class="table-icon archive" title="Onayla"></a>
								<?php if($sms == "0"){ ?>
								<a href="index.php?islem=sms&id=<?php echo $satir['id']; ?>" class="table-icon sms" title="SMS Onayla"></a>
								<?php }else{}?>
								
							</td>
						</tr>
						<?php }?>
						
					</tbody>
				</table>
				
				</br>
				
				<div class="h_title">Süresi bitmek üzere firmalar</div>
				<h2>Süresi bitmek üzere firmalar Firmalar</h2>
				<div class="entry">
					<div class="sep"></div>
				</div>
				<table>
					<thead>
						<tr>
							<th scope="col">ID</th>
							<th scope="col">Kullanıcı Adı</th>
							<th scope="col">Firma</th>
							<th scope="col">Telefon</th>
							<th scope="col">GSM</th>
						<th scope="col">Kalan Gün</th>
						<th scope="col">Uzat</th>
						</tr>
					</thead>
						
					<tbody>
					<?php		$sql = mysql_query("SELECT * FROM firma");
					

					
while($satir = mysql_fetch_array($sql)) {	
	
	  $tarih = $satir['tarih'];

$timestamp = strtotime(date("d-m-Y")); // Şİmdiki tarihi
$timestamp1 = strtotime("$tarih"); // Bitiş Tarih
 
$fark =  $timestamp1 - $timestamp;
$bol = explode(".",($fark/60/60/24));

$kalangun = $bol[0]." gün"; 
if($kalangun < 10){
	?>
		<tr>
							<td class="align-center"><?php echo $satir['id']; ?></td>
							<td><?php echo $satir['kullanici_adi']; ?></td>
							<td><?php echo $satir['firma_adi']; ?></td>
							<td><?php echo $satir['tel']; ?></td>
							<td><?php echo $satir['gsm']; ?></td>
							<td><?php echo $kalangun; ?></td>
							<td><a href="index.php?islem=uzat&id=<?php echo $satir['id']; ?>" class="table-icon archive" title="Uzat"></a></td>
							
						</tr><?php
	
	}
	  }?>
						
					</tbody>
				</table>
			</div>
			<?php } break;
			
			case "firmalar": include "firmalar.php"; break;
			case "araclar": include "araclar.php"; break;
			case "ayar": include "ayar.php"; break;
			case "kategori": include "kategori.php"; break;
			case "mesajlar": include "mesajlar.php"; break;
			case "ka": include "ka.php"; break;
			
			 } ?>
			</div>

	<div id="footer">
		<div class="left">
			<p>Design: <a href="http://kilab.pl">Paweł Balicki</a> | Admin Panel: <a href="">Ürün Sayfası</a></a></p>
		</div>
		<div class="right">
			
		</div>
	</div>
</div>

</body>
</html><?php } ?>
