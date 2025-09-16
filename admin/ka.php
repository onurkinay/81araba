<div class="full_w">
				<div class="h_title">Admin giriş bilgileri</div>
				<form action="index.php?sayfa=ka" method="post">
			
					
					<div class="element">
						<label for="name">Admin Kullanıcı Adı</label>
						<input id="name" name="admin" class="text" value="" />
					</div>

					
					<div class="element">
						<label for="name">Şifre</label>
						<input id="name" name="sifre" class="text" value="" />
					</div>
					
	
					<div class="entry">
						<button type="submit" class="add">Düzenle</button>
					</div>
				</form>
			</div>
			
	<?php
			if(empty($_POST['admin'])){}
			else{
				$admin = $_POST['admin'];
				$sifre = md5($_POST['sifre']);

					$ekle = mysql_query("UPDATE admin SET admin = '$admin', sifre='$sifre'  WHERE id = '1'");
					
					if($ekle){
						?> <div class="n_ok"><p>Giriş bilgileri düzenlendi</p></div> <?php
						
						header ("Refresh: 2; url=index.php");
						}else{?><div class="n_error"><p>Hata!</p></div>		<?php echo "hata!"; }
				
				
			
			}
				
	
