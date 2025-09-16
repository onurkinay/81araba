					<?php
	
	$islem = $_GET['islem'];
	$id = $_GET['id'];
	if($islem == "sil"){
		
		$sil = mysql_query("delete from firma where id=$id");
		$aracsil = mysql_query("DELETE FROM arac WHERE firma = '$id'");
		if($sil AND $aracsil){
			
			
			
			header ("Location: index.php?sayfa=firmalar");
			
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
					<form action="index.php?sayfa=firmalar&islem=ara" method="post">
					<label>Ara:</label>
					<input name="ara" />
						<button type="submit">Ara</button>
					</form>
				</div>
				<table>
					<thead>
						<tr>
							<th scope="col">ID</th>
							<th scope="col">Kullanıcı Adı</th>
							<th scope="col">Firma</th>
							<th scope="col">Ad Soyad</th>
							<th scope="col">Telefon</th>
							<th scope="col">Şehir</th>
							<th scope="col">Onay</th>
							<th scope="col" style="width: 65px;">Modify</th>
						</tr>
					</thead>
						
					<tbody>
					<?php	$ara = $_POST['ara'];	$sql = mysql_query("SELECT * FROM firma WHERE kullanici_adi LIKE '%$ara%' or firma_adi LIKE '%$ara%'");
while($satir = mysql_fetch_array($sql)) {	 ?>
						<tr>
							<td class="align-center"><?php echo $satir['id']; ?></td>
							<td><?php echo $satir['kullanici_adi']; ?></td>
							<td><?php echo $satir['firma_adi']; ?></td>
							<td><?php echo $satir['adsoyad']; ?></td>
							<td><?php echo $satir['tel']; ?></td>
							<td><?php echo $satir['il']; ?></td>
							<td><?php echo $satir['onay']; ?></td>
							<td>
								<a href="index.php?sayfa=firmalar&islem=duzenle&id=<?php echo $satir['id']; ?>" class="table-icon edit" title="Düzenle"></a>
								
								<a href="index.php?sayfa=firmalar&islem=sil&id=<?php echo $satir['id']; ?>" class="table-icon delete" title="Sil"></a>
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
			$post = $_POST['ka'];
			if(!empty($id)){ 
				if(empty($post)){
				
				$sql2 = mysql_query("SELECT * FROM firma WHERE id = '$id'");
$satir2 = mysql_fetch_array($sql2);
				
				?>
			<div class="full_w">
				<div class="h_title">Firma Düzenle</div>
				<form action="index.php?sayfa=firmalar&islem=duzenle&id=<?php echo $satir2['id']; ?>" method="post">
					<div class="element">
						<label for="name">Kullanıcı Adı</label>
						<input id="name" name="ka" class="text" value="<?php echo $satir2['kullanici_adi']; ?>" />
					</div>
					
					<div class="element">
						<label for="name">Ad Soyad</label>
						<input id="name" name="ad" class="text" value="<?php echo $satir2['adsoyad']; ?>" />
					</div>
					
					
					
						<div class="element">
						<label for="name">Firma Adı</label>
						<input id="name" name="firad" class="text" value="<?php echo $satir2['firma_adi']; ?>" />
					</div>
					
						<div class="element">
						<label for="name">SMS Onay(1: Onaylı, 0:Red)</label>
						<input id="name" name="smsonay" class="text" value="<?php echo $satir2['smsonay']; ?>" />
					</div>
					
						
					
					
						<div class="element">
						<label for="name">Adresi</label>
				
						<textarea name="adres" class="textarea" rows="10"><?php echo $satir2['adresi']; ?></textarea>
					</div>
					
					
					
						<div class="element">
						<label for="name">Telefon</label>
						<input id="name" name="tel" class="text" value="<?php echo $satir2['tel']; ?>" />
					</div>
					
					<div class="element">
						<label for="name">GSM No:</label>
						<input id="name" name="gsm" class="text" maxlength="10" value="<?php echo $satir2['gsm']; ?>" />
					</div>
					
					
					<div class="element">
						<label for="category">İl <?php
						$ilid = $satir2['il'];
						$sql3 = mysql_query("SELECT * FROM il WHERE adi = '$ilid'");
$satir3 = mysql_fetch_array($sql3);
				
						?>
						</label>
						<select name="il">
						
							<?php
						$sql = mysql_query("SELECT * FROM il ORDER BY `id`");
while($satir = mysql_fetch_array($sql)) {
	
	if($satir2['il'] == $satir['adi']){
	?> <option value="<?php echo $satir['adi']; ?>" selected><?php echo $satir['adi']; ?></option>

 <?php }else{?> <option value="<?php echo $satir['adi']; ?>" ><?php echo $satir['adi']; ?></option><?php 
	 }
	
} ?>
						</select>
					</div>
	
					<div class="entry">
						<button type="submit" class="add">Düzenle</button>
					</div>
				</form>
			</div>
			
			<?php }
			
			else{
				
				$id = $_GET['id'];
					
						$ka = mysql_real_escape_string($_POST['ka']);
						$firmadi = mysql_real_escape_string($_POST['firad']);
						$adres = mysql_real_escape_string($_POST['adres']);
						$tel = mysql_real_escape_string($_POST['tel']);
						$il = mysql_real_escape_string($_POST['il']);
						$adsoyad = mysql_real_escape_string($_POST['ad']);
					
						$smsonay = mysql_real_escape_string($_POST['smsonay']);
						$gsm = mysql_real_escape_string($_POST['gsm']);
						
					$ekle = mysql_query("UPDATE firma SET kullanici_adi = '$ka',smsonay='$smsonay',gsm = '$gsm', adsoyad='$adsoyad' , il = '$il' , firma_adi='$firmadi', adresi='$adres', tel='$tel'  WHERE id = '$id'");
					
					if($ekle){
						?> <div class="n_ok"><p>Firma düzenlendi</p></div> 
						
						<?php
								$aracil = mysql_query("UPDATE arac SET il = '$il' WHERE firma = '$id'");				
						header ("Refresh: 2; url=index.php?sayfa=firmalar");
						
						}else{?><div class="n_error"><p>Hata!</p></div>		<?php echo "hata!"; }
				
			
			}
				
				}
			
			
			else{
				
			}
		}
		
		else{
				
				 
			?>
		<div class="full_w">
				<div class="h_title">Firmalar</div>
				<h2>Firmalar</h2>
				<div class="entry">
					<div class="sep"></div>
					<form action="index.php?sayfa=firmalar&islem=ara" method="post">
					<label>Ara:</label>
					<input name="ara" />
						<button type="submit">Ara</button>
					</form>
				</div>
				<table>
					<thead>
						<tr>
							<th scope="col">ID</th>
							<th scope="col">Kullanıcı Adı</th>
							<th scope="col">Firma</th>
							<th scope="col">Ad SOyad</th>
							<th scope="col">Telefon</th>
							<th scope="col">Şehir</th>
							<th scope="col">Onay</th>
							<th scope="col" style="width: 65px;">Modify</th>
						</tr>
					</thead>
						
					<tbody>
					<?php	
					$limit = 10;

$sayfa = $_GET["no"];

if(($sayfa=="") or !is_numeric($sayfa)){
 $sayfa=1; 
}
$satirsayisi = mysql_num_rows(mysql_query("SELECT * FROM firma"));

$toplamsayfa = ceil($satirsayisi / $limit);

$baslangic   = ($sayfa-1) * $limit;

$sql = mysql_query("SELECT * FROM firma LIMIT $baslangic,$limit");

					
while($satir = mysql_fetch_array($sql)) {	 ?>
						<tr>
							<td class="align-center"><?php echo $satir['id']; ?></td>
							<td><?php echo $satir['kullanici_adi']; ?></td>
							<td><?php echo $satir['firma_adi']; ?></td>
							<td><?php echo $satir['adsoyad']; ?></td>
							<td><?php echo $satir['tel']; ?></td>
							<td><?php echo $satir['il']; ?></td>
							<td><?php echo $satir['onay']; ?></td>
							<td>
								<a href="index.php?sayfa=firmalar&islem=duzenle&id=<?php echo $satir['id']; ?>" class="table-icon edit" title="Düzenle"></a>
								
								<a href="index.php?sayfa=firmalar&islem=sil&id=<?php echo $satir['id']; ?>" class="table-icon delete" title="Sil"></a>
							</td>
						</tr>
						<?php }}?>
						
					</tbody>
				</table><div class="entry">
					<div class="pagination">
					<?php		for($x=1; $x <= $toplamsayfa; $x++)
{
  if($x == "1") 
  {
  
    
    
      if($sayfa == 1){
	   echo "<span class='active'>1</span>";
	   }else{
    ?> <a href="index.php?sayfa=firmalar&no=1">1</a>
     <?php
  } 
    
  }else{ 
   if($x == $sayfa){
	   echo "<span class='active'>".$x."</span>";
	   }else{
    ?> <a href="index.php?sayfa=firmalar&no=<?php echo $x ?>"><?php echo $x ?></a>
     <?php
  } }
}
	
					
					?>
					</div>
					</div>
			</div>
