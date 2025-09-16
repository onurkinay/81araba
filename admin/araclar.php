					<?php
	
	$islem = $_GET['islem'];
	$id = $_GET['id'];
	if($islem == "sil"){
		
		 $araba366 = mysql_query("SELECT * FROM resim WHERE arac = '$id' ");
					while($cek267 = mysql_fetch_array($araba366)){
						$resim11 = $cek267['resim'];
						unlink("../resim/$resim11");
						}
							$sil1 = mysql_query("delete from resim where arac = '$id'");
		$sil = mysql_query("delete from arac where id=$id");
		if($sil){
			
			header ("Refresh: 2; url=index.php?sayfa=araclar");
			
			}else{
				
				
				}
		
		}
		elseif($islem == "ara"){
			?>
			
			<div class="full_w">
				<div class="h_title">Araçlar</div>
				<h2>Araçlar</h2>
				<div class="entry">
					<div class="sep"></div>
					<form action="index.php?sayfa=araclar&islem=ara" method="post">
					<label>Ara:</label>
					<input name="ara" />
						<button type="submit">Ara</button>
					</form>
				</div>
				<table>
					<thead>
						<tr>
							<th scope="col">ID</th>
							<th scope="col">Araç Adı</th>
							<th scope="col">Fiyat</th></th>
							<th scope="col">Yıl</th>
							<th scope="col">Vites</th>
							<th scope="col">Firma</th>
							<th scope="col" style="width: 65px;">Modify</th>
						</tr>
					</thead>
						
					<tbody>
					<?php	$ara = $_POST['ara'];	
					$sql = mysql_query("SELECT * FROM arac WHERE aracadi LIKE '%$ara%' ");
					
while($satir = mysql_fetch_array($sql)) {	 ?>
						<tr>
							<td class="align-center"><?php echo $satir['id']; ?></td>
							<td><?php echo $satir['aracadi']; ?></td>
							<td><?php echo $satir['fiyat']; ?></td>
							<td><?php echo $satir['yil']; ?></td>
							<td><?php echo $satir['vites']; ?></td>
							<td><?php 
							$arac1 = $satir['firma'];
							$firma = mysql_query("SELECT * FROM firma WHERE id = $arac1");
							$cek1 = mysql_fetch_array($firma);
							echo $cek1['firma_adi'];
							 ?></td>
							<td>
								<a href="index.php?sayfa=araclar&islem=duzenle&id=<?php echo $satir['id']; ?>" class="table-icon edit" title="Düzenle"></a>
								
								<a href="index.php?sayfa=araclar&islem=sil&id=<?php echo $satir['id']; ?>" class="table-icon delete" title="Sil"></a>
							</td>
						</tr>
						<?php }?>
						
					</tbody>
				</table>
			</div>
			
			
			<?php
			
		}
		
		elseif($islem == "duzenle"){ 
			$id = $_GET['id'];
			$post = $_POST['arac'];
			if(!empty($id)){ 
				if(empty($post)){
				
				$sql2 = mysql_query("SELECT * FROM arac WHERE id = '$id'");
$satir2 = mysql_fetch_array($sql2);
				$firmaid23 = $satir2['firma'];
				$kat = $satir2['kat'];
				?>
			<div class="full_w">
				<div class="h_title">Araçı Düzenle</div>
				<form action="index.php?sayfa=araclar&islem=duzenle&id=<?php echo $satir2['id']; ?>" method="post">
					<div class="element">
						<label for="name">Araç Adı</label>
						<input id="name" name="arac" class="text" value="<?php echo $satir2['aracadi']; ?>" />
					</div>
					
							<div class="element">
						<label for="name">Fiyat</label>
						<input id="name" name="fiyat" class="text" value="<?php echo $satir2['fiyat']; ?>" />
					</div>
					
				
				
					
						<div class="element">
						<label for="name">Yıl</label>
						<input id="name" name="yil" class="text" value="<?php echo $satir2['yil']; ?>" />
					</div>
					
					
					
					<div class="element">
						<label for="name">Vites</label>
						<input id="name" name="vites" class="text" value="<?php echo $satir2['vites']; ?>" />
					</div>
				
					
					<div class="element">
						<label for="name">Yakıt</label>
						<select name="teslim"> <?php $teslim = $satir2['teslim'];
						if($teslim == "adrese"){
							?>
							  <option value="adrese" selected>Adrese Teslim</option>
  <option value="kendi">Kendisi Teslim</option>
							<?php
							}else{
								?>
								  <option value="adrese">Adrese Teslim</option>
  <option value="kendi" selected>Kendisi Teslim</option>
  <?php
								}
						 ?>
						


</select> 
					</div>
					<div class="element">
						<label for="name">Kategori</label>
					
  <select name="kategori">
<?php
						$sql = mysql_query("SELECT * FROM kategoriler ORDER BY `id`");
while($satir = mysql_fetch_array($sql)) {
	if($satir['id'] == $kat){
		?>
		<option value="<?php echo $satir['id']; ?>" selected><?php echo $satir['ad']; ?></option>
		<?php
		
		
		}else{
	
	 ?>
	
	 <option value="<?php echo $satir['id']; ?>"><?php echo $satir['ad']; ?></option><?php
}  }
						?>
</select> 
</div>
					<div class="element">
						<label for="name">Yakıt</label>
						<input id="name" name="yakit" class="text" value="<?php echo $satir2['yakit']; ?>" />
					</div>
						<?php 
						$sql3 = mysql_query("SELECT * FROM firma WHERE id = '$firmaid23'");
$satir3 = mysql_fetch_array($sql3);  ?>
					<div class="element">
						<label for="name">Firma</label>
						<input id="name" name="firma" class="text" value="<?php echo $satir3['kullanici_adi'];?>" />
					</div>
					
	
					<div class="entry">
						<button type="submit" class="add">Düzenle</button>
					</div>
				</form>
			</div>
			
			<?php }
			
			else{
				
					$id = $_GET['id'];
						$aracadi = mysql_real_escape_string($_POST['arac']);
						$fiyat = mysql_real_escape_string($_POST['fiyat']);
			
						$yil = mysql_real_escape_string($_POST['yil']);
						$kat = $_POST['kategori'];
						$vites = mysql_real_escape_string($_POST['vites']);
					
						$yakit = mysql_real_escape_string($_POST['yakit']);
						$teslim = mysql_real_escape_string($_POST['teslim']);
						$firmadi = $_POST['firma'];
						$sql3 = mysql_query("SELECT * FROM firma WHERE kullanici_adi = '$firmadi'");
$satir3 = mysql_fetch_array($sql3); 
						$firmadi = $satir3['id'];
					$ekle = mysql_query("UPDATE arac SET aracadi = '$aracadi', kat='$kat' , teslim='$teslim',fiyat = '$fiyat', yil='$yil', vites='$vites', yakit='$yakit', firma='$firmadi'  WHERE id = '$id'");
					
					if($ekle){
						?> <div class="n_ok"><p>Aracınız düzenlendi</p></div> <?php
						
						header ("Refresh: 2; url=index.php?sayfa=araclar");
						}else{?><div class="n_error"><p>Hata!</p></div>		<?php echo "hata!"; }
				
				
			
			}
				
				}
			
			
			else{
				
			}
		}
		
		else{
				
				 
			?>
			<div class="full_w">
				<div class="h_title">Araçlar</div>
				<h2>Araçlar</h2>
				<div class="entry">
					<div class="sep"></div>
					<form action="index.php?sayfa=araclar&islem=ara" method="post">
					<label>Ara:</label>
					<input name="ara" value="" />
						<button type="submit">Ara</button>
					</form>
				</div>
				<table>
					<thead>
						<tr>
							<th scope="col">ID</th>
							<th scope="col">Araç Adı</th>
							<th scope="col">Fiyat</th></th>
							<th scope="col">Yıl</th>
							<th scope="col">Vites</th>
							<th scope="col">Firma</th>
							<th scope="col" style="width: 65px;">Modify</th>
						</tr>
					</thead>
						
					<tbody>
					<?php		$limit = 10;

$sayfa = $_GET["no"];

if(($sayfa=="") or !is_numeric($sayfa)){
 $sayfa=1; 
}
$satirsayisi = mysql_num_rows(mysql_query("SELECT * FROM arac"));

$toplamsayfa = ceil($satirsayisi / $limit);

$baslangic   = ($sayfa-1) * $limit;

$sql = mysql_query("SELECT * FROM arac LIMIT $baslangic,$limit");
while($satir = mysql_fetch_array($sql)) {	 ?>
						<tr>
							<td class="align-center"><?php echo $satir['id']; ?></td>
							<td><?php echo $satir['aracadi']; ?></td>
							<td><?php echo $satir['fiyat']; ?></td>
							<td><?php echo $satir['yil']; ?></td>
							<td><?php echo $satir['vites']; ?></td>
							<td><?php 
							$arac1 = $satir['firma'];
							$firma = mysql_query("SELECT * FROM firma WHERE id = $arac1");
							$cek1 = mysql_fetch_array($firma);
							echo $cek1['firma_adi'];
							 ?></td>
							<td>
								<a href="index.php?sayfa=araclar&islem=duzenle&id=<?php echo $satir['id']; ?>" class="table-icon edit" title="Düzenle"></a>
								
								<a href="index.php?sayfa=araclar&islem=sil&id=<?php echo $satir['id']; ?>" class="table-icon delete" title="Sil"></a>
							</td>
						</tr>
						<?php }}?>
						
					</tbody>
				</table>
				<div class="entry">
					<div class="pagination">
						<?php		for($x=1; $x <= $toplamsayfa; $x++)
{
  if($x == "1") 
  {
  
    
    
      if($sayfa == 1){
	   echo "<span class='active'>1</span>";
	   }else{
    ?> <a href="index.php?sayfa=araclar&no=1">1</a>
     <?php
  } 
    
  }else{ 
   if($x == $sayfa){
	   echo "<span class='active'>".$x."</span>";
	   }else{
    ?> <a href="index.php?sayfa=araclar&no=<?php echo $x ?>"><?php echo $x ?></a>
     <?php
  } }
}
	
					
					?>
					</div>
					</div>
			</div>
