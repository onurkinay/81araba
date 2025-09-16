					<?php
	
	$islem = $_GET['islem'];
	$id = $_GET['id'];
	if($islem == "sil"){
		
		$sil = mysql_query("delete from firma where id=$id");
		if($sil){
			
			header("Location: index.php");
			
			}else{
				
				
				}
		
		}
		
		elseif($islem == "duzenle"){ 
			$id = $_GET['id'];
			if(!empty($id)){ 
				
				$sql2 = mysql_query("SELECT * FROM firma WHERE id = '$id'");
$satir2 = mysql_fetch_array($sql2);
				
				?>
			<div class="full_w">
				<div class="h_title">Firmayı Düzenle</div>
				<form action="index.php?sayfa=firmalar&islem=duzenle" method="post">
					<div class="element">
						<label for="name">Kullanıcı Adı</label>
						<input id="name" name="ka" class="text" value="<?php echo $satir2['kullanici_adi']; ?>" />
					</div>
					
							<div class="element">
						<label for="name">Mail</label>
						<input id="name" name="mail" class="text" value="<?php echo $satir2['mail']; ?>" />
					</div>
					
						<div class="element">
						<label for="name">Firma Adı</label>
						<input id="name" name="firad" class="text" value="<?php echo $satir2['firma_adi']; ?>" />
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
						<label for="category">İl <?php
						$ilid = $satir2['il'];
						$sql3 = mysql_query("SELECT * FROM il WHERE id = '$ilid'");
$satir3 = mysql_fetch_array($sql3);
				
						?>
						</label>
						<select name="il">
						
							<?php
						$sql = mysql_query("SELECT * FROM il ORDER BY `id`");
while($satir = mysql_fetch_array($sql)) {
	
	if($satir2['il'] == $satir['id']){
	?> <option value="<?php echo $satir['id']; ?>" selected><?php echo $satir['adi']; ?></option>

 <?php }else{?> <option value="<?php echo $satir['id']; ?>" ><?php echo $satir['adi']; ?></option><?php 
	 }
	
} ?>
						</select>
					</div>
	
					<div class="entry">
						<button type="submit" class="add">Düzenle</button>
					</div>
				</form>
			</div>
			
			<?php }else{
				
				$id = $_GET['id'];
						$mail = mysql_real_escape_string($_POST['email']);
						$ka = mysql_real_escape_string($_POST['ka']);
						$firmadi = mysql_real_escape_string($_POST['firad']);
						$adres = mysql_real_escape_string($_POST['adres']);
						$tel = mysql_real_escape_string($_POST['tel']);
						$il = mysql_real_escape_string($_POST['il']);
						
					$ekle = mysql_query("UPDATE firma SET kullanici_adi = '$ka', mail='$mail', firma_adi='$firmadi', adresi='$adres', tel='$tel'  WHERE id = '$id'");
					
					if($ekle){
						echo "Firma başarılı bir şekilde düzenlend.";
						}else{ echo "hata!"; }
				
				}
		}
		
		else{
				
				 
			?>
			<div class="full_w">
				<div class="h_title">Firmalar</div>
				<h2>Firmalar</h2>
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
							<th scope="col">Onay</th>
							<th scope="col" style="width: 65px;">Modify</th>
						</tr>
					</thead>
						
					<tbody>
					<?php		$sql = mysql_query("SELECT * FROM firma");
while($satir = mysql_fetch_array($sql)) {	 ?>
						<tr>
							<td class="align-center"><?php echo $satir['id']; ?></td>
							<td><?php echo $satir['kullanici_adi']; ?></td>
							<td><?php echo $satir['firma_adi']; ?></td>
							<td><?php echo $satir['tel']; ?></td>
							<td><?php echo $satir['onay']; ?></td>
							<td>
								<a href="index.php?sayfa=firmalar&islem=duzenle&id=<?php echo $satir['id']; ?>" class="table-icon edit" title="Düzenle"></a>
								<a href="index.php?islem=onay&id=<?php echo $satir['id']; ?>" class="table-icon archive" title="Onayla"></a>
								<a href="index.php?sayfa=firmalar&islem=sil&id=<?php echo $satir['id']; ?>" class="table-icon delete" title="Sil"></a>
							</td>
						</tr>
						<?php }}?>
						
					</tbody>
				</table>
			</div>
