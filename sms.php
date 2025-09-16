					<?php
		
	if(empty($_POST['sms'])){
				$firma = $_SESSION['firma'];
				$sql2 = mysql_query("SELECT * FROM firma WHERE kullanici_adi = '$firma'");
$satir2 = mysql_fetch_array($sql2);
				$smsa = $satir2['sms'];
				?>
			<div class="full_w">
				<div class="h_title">SMS Bilgilendirme</div>
				<form action="index.php?sayfa=smsbilgilendirme" method="post">
					<div class="element">
						<label for="name">SMS Bilgilendirme:</label>
						<?php if($smsa == "1"){ ?>
						<input type="radio" name="sms" value="evet" checked> Evet<br>
						<input type="radio" name="sms" value="hayir"> Hayır<br>
						</br></br>
						<label>SMS Bilgilendirme açıktır.</label>
						<?php } else{
							?>
									<input type="radio" name="sms" value="evet"> Evet<br>
						<input type="radio" name="sms" value="hayir" checked> Hayır<br>
						</br></br>
						<label>SMS Bilgilendirme kapalıdır</label>
							
							<?php
							}?>
					</div>
					
					
					
				
					
					<div class="entry">
						<button type="submit" class="add">Düzenle</button>
					</div>
				</form>
			</div>
			
			<?php }
			
			else{
				$smspost = $_POST['sms'];
				
				if($smspost == "hayir"){
					
					$hayirla = mysql_query("UPDATE firma SET sms = '0' WHERE kulanici_adi = '$firma'");
					
					if($hayirla){
						?>
						<div class="n_ok"><p>SMS Bilgilendirme devredışı yapıldı</p></div>
						<?php
						
						
						}else{ ?><div class="n_error"><p>Hata çıktı.</p></div><?php }
						
					}else{
	
						//Paypal ödeme oldu ise
						$paypal = false;
						if(!$paypal)// Paypal ödemede sorun çıktı ise
						{
							echo "<script>alert('Ödemede sorun var!');</script>";
							
							}else//Ödeme gerçekleştiğinde
							{
					$ekle = mysql_query("UPDATE firma SET sms = '1' WHERE kullanici_adi = '$firma'");
					
					if($ekle){
						?> <div class="n_ok"><p>SMS Bilgilendirme aktif edilmiştir.</p></div> <?php
						
						}else{
							?><div class="n_error"><p>Hata!</p></div>	
								<?php echo "hata!"; }
								
								
								
								}}} ?>
				
		
	
				
		
