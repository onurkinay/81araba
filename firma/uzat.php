					<?php
		
				$firma = $_SESSION['firma'];
				$sql2 = mysql_query("SELECT * FROM firma WHERE kullanici_adi = '$firma'");
			
$satir2 = mysql_fetch_array($sql2);

$timestamp = strtotime(date("d-m-Y")); 
$timestamp1 = strtotime($satir2['smstarih']);
 
$fark =  $timestamp1 - $timestamp;
$bol = explode(".",($fark/60/60/24));

$kalangun = $bol[0]." gün"; // Yorumsuz o.O

if(empty($firma)){ header("Location: ../login.php"); }else{

$sayfa = $_GET['sayfa'];

 


				$smsa = $satir2['sms'];
				?>
			<div class="full_w">
				<div class="h_title">Üyelik Uzatma</div>
				<form action="" method="post">
					<div class="element">
						<center><label for="name">Üyeliğinizi 1 Yıl Uzatın</label>
						
					
<label>Üyeliğinizi 1 Yıl uzatmak sadece 50 TL!</label></form>
							<FORM ACTION="https://www.paypal.com/cgi-bin/webscr" METHOD="POST"> 
<INPUT TYPE="hidden" NAME="cmd" VALUE="_xclick"> 
<INPUT TYPE="hidden" NAME="business" VALUE="info@trteamspeak.com"> 
<INPUT TYPE="hidden" NAME="undefined_quantity" VALUE="1"> 
<INPUT TYPE="hidden" NAME="item_name" VALUE="Rezervasyon SMS"> 
<INPUT TYPE="hidden" NAME="amount" VALUE="50"> 
<INPUT TYPE="hidden" NAME="item_name" VALUE="<?php echo $satir2['id']; ?>">
<INPUT TYPE="hidden" NAME="currency_code" VALUE="TRY"> 
<INPUT TYPE="image" NAME="submit" BORDER="0" SRC="http://www.paypal.com/tr_TR/i/btn/btn_buynow_LG.gif" ALT="PayPal - The safer, easier way to pay online"> 
<img alt="" border="" width="1" height="1" src="https://www.paypal.com/tr_TR/i/scr/pixel.gif"> 
</FORM> </center>
						
							
					</div>
					</div>
				
			
			<?php }
			 ?>
				
		
	
				
		
