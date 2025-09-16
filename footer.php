<footer>
		<!-- begin top Footer -->
		<?php 
		function seo($s) {
 $tr = array('ş','Ş','ı','I','İ','ğ','Ğ','ü','Ü','ö','Ö','Ç','ç','(',')','/',':',',');
 $eng = array('s','s','i','i','i','g','g','u','u','o','o','c','c','','','-','-','');
 $s = str_replace($tr,$eng,$s);
 $s = strtolower($s);
 $s = preg_replace('/&amp;amp;amp;amp;amp;amp;amp;amp;amp;.+?;/', '', $s);
 $s = preg_replace('/\s+/', '-', $s);
 $s = preg_replace('|-+|', '-', $s);
 $s = preg_replace('/#/', '', $s);
 $s = str_replace('.', '', $s);
 $s = trim($s, '-');
 return $s;
}
		$id1 = $_GET['id'];
$sql1 = mysql_query("SELECT * FROM arac WHERE id = '$id1'");
$satir12 = mysql_fetch_array($sql1);
$firmaid1 = $satir12['firma'];
$sql26 = mysql_query("SELECT * FROM firma WHERE id = '$firmaid1'");
$satir21 = mysql_fetch_array($sql26);
$il16 = $satir21['il']; 

		?>

		<!-- end top Footer -->

		<!-- begin middle Footer -->
		<div class="middlefoot">
			<div class="container">
				
				<div class="row">
					<div class="col-xs-12 col-sm-6 col-md-2 about">
						<strong>Hakkımızda</strong>
						<p>Tel: 06216 15156<br />
						Haftaiçi 9.00 dan 21.00 a kadar</p>
						

						<p>
							81araba.com 5651 sayılı yasada tanımlanan yer sağlayıcı ve erişim sağlayıcı olarak hizmet vermektedir. Sitede yer alan bilgiler kullanıcı/firmaya aittir.
							
						</p>
					</div>

					<div class="col-xs-12 col-sm-6 col-md-3">
						<strong>Blog</strong>

						<div class="recent-news">
							<div>
								<div class="post-icon"><i class="icon-pencil"></i></div>
								<img src="img/footer-thumbnail-news/recent1.jpg" alt="araç kiralama fiyatları " />
							</div>
							<a href="index.php">Ehliyet ve yaş sınırı</a><span>Tüm araç kiralama firmalarının farklı ehliyet ve yaş sınırları vardır.</span>
							
						</div>
						<div class="recent-news">
							<div>
								<div class="post-icon"><i class="icon-pencil"></i></div>
								<img src="img/footer-thumbnail-news/recent2.jpg" alt="avis" />
							</div>
							<a href="kurumsal.html">Kısaca</a><span>Türkiyenin Her yerine araç kiralama hizmeti sağlıyoruz.</span>
							
						</div>
						
					</div>

					<div class="col-xs-12 col-sm-6 col-md-2">
						<strong>Kategoriler</strong>
						<ul>
							<li><i class="icon-plus"></i><a href="index.php"><?php echo $il16; ?> Kiralik Araçlar</a></li>
							<li><i class="icon-plus"></i><a href="index.php"><?php echo $il16; ?> Kiralik Arabalar</a></li>
							<li><i class="icon-plus"></i><a href="index.php"><?php echo $il16; ?> Otomobil Kiralama</a></li>
						</ul>
					</div>



					<div class="col-xs-12 col-sm-6 col-md-2">
						<strong>Kiralık Arabalar</strong>
						<ul>
				
							<?php $sqlcek = mysql_query("SELECT * FROM arac ORDER BY id DESC LIMIT 0,5");
							while($cek = mysql_fetch_array($sqlcek)){
								?>
								<li><i class="icon-plus"></i><a href="<?php echo $cek['id'];  ?>-araba-<?php echo seo($cek['aracadi']); ?>-kiralama.html"><?php echo $cek['aracadi']; ?></a></li>
								
			<?php					
								}
							 ?>
						
						</ul>
					</div>

	<div class="col-xs-12 col-sm-6 col-md-2">
						<strong>Kiralık Arabalar</strong>
						<ul>
				
							<?php $sqlcek = mysql_query("SELECT * FROM arac ORDER BY rand() LIMIT 0,5");
							while($cek = mysql_fetch_array($sqlcek)){
								?>
								<li><i class="icon-plus"></i><a href="<?php echo $cek['id'];  ?>-araba-<?php echo seo($cek['aracadi']); ?>-kiralama.html"><?php echo $cek['il']; ?> Araç Kiralama</a></li>
								
			<?php					
								}
							 ?>
						
						</ul>
					</div>
				
				</div>

			</div>
		</div>
		<!-- end middle Footer -->

		<!-- begin bottom Footer -->
		<div class="bottomfoot">
			<div class="container">
				<div class="row">
					<div class="col-xs-12 col-md-6">
						<p>Desing by <a href="http://81araba.com" title="Burak Karatepe" >Bk</a> - 2014 Tüm Hakları Saklidir</p>
					</div>
					
				</div>
			</div>
		</div>
		<!-- begin bottom Footer -->
	</footer>
	
	<!-- Javascript Files -->
	<!-- jQuery -->
<script src="http://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>
		<script>window.jQuery || document.write("<script src=\"js/jquery-1.9.1.min.js\"")</script>
	
	<!-- Respond.js media queries for IE8 -->
	<script src="js/respond.min.js"></script>
	
	<!-- Bootstrap-->
	<script src="js/bootstrap.min.js" ></script>
 
	<!-- Retina.js -->
	<script src="js/retina.js" ></script>

	<!-- Placeholder.js http://widgetulous.com/placeholderjs/ -->
	<script src="js/placeholder.js" ></script>
	
	<!-- Go to top -->
	<script src="js/jquery.scrollTo-1.4.3.1-min.js" ></script>

	
	<!-- Gmaps -->
	<script src="http://maps.google.com/maps/api/js?sensor=true" ></script>
	<script src="js/gmaps.js" ></script>
	 		
	<!-- fancybox -->
	<script src="js/fancybox/jquery.fancybox.js"></script>
	 

	 
		<!-- Slider Revolution -->
		<script src="plugins/revolution/js/jquery.themepunch.plugins.min.js"></script>
		<script src="plugins/revolution/js/jquery.themepunch.revolution.min.js"></script>
	<!-- Custom -->
	<script src="js/script.js"  ></script>

	<!-- End Javascript Files -->
</body>
</html>
