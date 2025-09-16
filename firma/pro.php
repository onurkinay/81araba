					<?php
		
	if(empty($_POST['firad'])){
				
				$sql2 = mysql_query("SELECT * FROM firma WHERE kullanici_adi = '$firma'");
$satir2 = mysql_fetch_array($sql2);
				$firmaid23 = $satir2['firma'];
				?>
			<div class="full_w">
				<div class="h_title">Profil</div>
				<form action="index.php?sayfa=profilim" method="post">
					<div class="element">
						<label for="name">Kullanıcı Adı:</label>
						<label><?php echo $satir2['kullanici_adi']; ?> </label>
					</div>
					
					<div class="element">
						<label for="name">Ad Soyad:</label>
					<input id="name" name="adsoyad" class="text" value="<?php echo $satir2['adsoyad']; ?>" />
					</div>
					
					
						<div class="element">
						<label for="name">Firma Adı</label>
						<input id="name" name="firad" class="text" value="<?php echo $satir2['firma_adi']; ?>" />
					</div>
					
							<div class="element">
						<label for="name">Adresi</label></label>
						<input id="name" name="adresi" class="text" value="<?php echo $satir2['adresi']; ?>" />
					</div>
					
					
					
					<div class="element">
						<label for="name">Telefon</label>
						<input id="name" name="tel" class="text" value="<?php echo $satir2['tel']; ?>" />
					</div>
					
					<div class="element">
						<label for="name">GSM No: Başında 0 Olmadan Girin.</label>
						<input id="name" name="gsm" class="text" maxlength="10" value="<?php echo $satir2['gsm']; ?>" />
					</div>
					
					<div class="element">
						<label for="name">İl</label>
				<?php		$il = $satir2['il'];
						
?>
							<label><?php echo $il; ?></label>
						</div>	
				
					
					<div class="entry">
						<button type="submit" class="add">Düzenle</button>
					</div>
				</form>
			</div>
			
			<?php }
			
			else{
				
				$firma = $_SESSION['firma'];
						
						$adsoyad = mysql_real_escape_string($_POST['adsoyad']);
						$firmadi = mysql_real_escape_string($_POST['firad']);
						$adres = mysql_real_escape_string($_POST['adresi']);
						$tel = mysql_real_escape_string($_POST['tel']);
						$gsm = mysql_real_escape_string($_POST['gsm']);
						
						
					$ekle = mysql_query("UPDATE firma SET adsoyad='$adsoyad', firma_adi='$firmadi', gsm='$gsm' ,adresi='$adres', tel='$tel' WHERE kullanici_adi = '$firma'");
					
					if($ekle){
						?> <div class="n_ok"><p>Firmanız düzenlendi</p></div> <?php
						
						}else{?><div class="n_error"><p>Hata!</p></div>		<?php echo "hata!"; }
				
				
			
			} ?>
				
		
	
				
		
