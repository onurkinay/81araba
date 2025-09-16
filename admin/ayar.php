					<?php
					
					if(!empty($_POST['title']))
					{
						$id = 1;
						$title = mysql_real_escape_string($_POST['title']);
						$desc = mysql_real_escape_string($_POST['desc']);
						$key = mysql_real_escape_string($_POST['key']);
						$yazi = mysql_real_escape_string($_POST['yazi']);
						$ekle = mysql_query("UPDATE ayar SET title = '$title', desc = '$desc', keywords = '$key', anasayfa_yazi = '$yazi'  WHERE id = '$id'");
						if($ekle){
							echo "Başarılı";
							header("Location: ayar.php");
							}else{
								
								echo "Başarısız";
								}
						
						}
					
					else{
	
	
			$sql2 = mysql_query("SELECT * FROM ayar WHERE id = '1'");
$satir2 = mysql_fetch_array($sql2);
				
				?>
			<div class="full_w">
				<div class="h_title">Site Düzenle</div>
				<form action="index.php?sayfa=ayar" method="post">
					<div class="element">
						<label for="name">Site Adı</label>
						<input id="name" name="title" class="text" value="<?php echo $satir2['title']; ?>" />
					</div>
					
							<div class="element">
						<label for="name">Site Açıklama</label>
						<input id="name" name="desc" class="text" value="<?php echo $satir2['desc']; ?>" />
					</div>
					
						<div class="element">
						<label for="name">Anahtar Kelimeler</label>
						<input id="name" name="key" class="text" value="<?php echo $satir2['keywords']; ?>" />
					</div>
					
						<div class="element">
						<label for="name">Yazı</label>
				
						<textarea name="yazi" class="textarea" rows="10"><?php echo $satir2['anasayfa_yazi']; ?></textarea>
					</div>
					
					
					
				
					<div class="entry">
						<button type="submit" class="add">Düzenle</button>
					</div>
				</form>
			</div>
<?php }?>
