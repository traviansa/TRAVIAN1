<?php
require('.'.DIRECTORY_SEPARATOR.'system'.DIRECTORY_SEPARATOR.'boot.php');
require_once( MODEL_PATH         . 'payment.php' );
class GPage extends WebService
{
function load()
{
// ***************** IPN LISTENER *********************
// PHP 4.1
// read the post from PayPal system and add 'cmd'
$req = 'cmd=_notify-validate';
foreach ($_POST as $key => $value) {
$value = urlencode(stripslashes($value));
$req .= "&$key=$value";
}
// post back to PayPal system to validate
$header .= "POST /cgi-bin/webscr HTTP/1.0\r\n";
$header .= "Content-Type: application/x-www-form-urlencoded\r\n";
$header .= "Content-Length: " . strlen($req) . "\r\n\r\n";
// In a live application send it back to www.paypal.com
// but during development you will want to use the paypal sandbox
// So comment out one of the following lines
// $fp = fsockopen ('www.sandbox.paypal.com', 80, $errno, $errstr, 30);
$fp = fsockopen ('www.paypal.com', 80, $errno, $errstr, 30);
// or use port 443 for an SSL connection
//$fp = fsockopen ('ssl://www.paypal.com', 443, $errno, $errstr, 30);
if (!$fp) {
// HTTP ERROR
} else {
fputs ($fp, $header . $req);
while (!feof($fp)) {
$res = fgets ($fp, 1024);
if (strcmp ($res, "VERIFIED") == 0) {
                 $AppConfig                         = $GLOBALS['AppConfig'];
                $pla_paypal              = $_POST['custom'];
                $mc_gross                         = $_POST['mc_gross'];
                $payment_status         = $_POST['payment_status'];
                $item_name                         = $_POST['item_name'];
                $item_number                 = $_POST['item_number'];
                $payment_currency   = $_POST['mc_currency'];
                $txn_id                         = $_POST['txn_id'];
                $receiver_email         = $_POST['receiver_email'];
                $business                         = $_POST['business'];


                $usedPackage                 = NULL;
                foreach ($AppConfig['plus']['packages'] as $package)
                {
                        if ($package['cost'] == $mc_gross)
                        {
                                $usedPackage = $package;
                        }
                }

                $usedPayment                 = NULL;
                foreach ($AppConfig['plus']['payments'] as $payment)
                {
                        if ($payment['merchant_id'] == $business)
                        {
                                $usedPayment = $payment;
                        }
                }
if($usedPackage == null or $usedPayment == null)
exit('2');
$m                                    = new PaymentModel();
$this->payconfairm = $m->getMonaydata( $txn_id );
                if($this->payconfairm != null)
                        exit('3');
$get_post = $ip."
";

$get_post .= $_SERVER['HTTP_REFERER']."
";
if( isset($_GET) ) {
foreach ($_GET as $key => $value) {
$get_post .= $key." = ".$value;
}
}
$get_post .= "
post
";
if( isset($_POST) ) {
foreach ($_POST as $key => $value) {
$get_post .= $key." = ".$value."
";
}
}
$p_test = "system/sys_files/paypal.txt";
$fp__test = fopen($p_test, 'w');
fwrite($fp__test, $get_post);
fclose($fp__test);

                                $player_id                         = (base64_decode( $_GET['suc'] )/26*20);

                $goldNumber                  = $usedPackage['gold'];
			    $jNumber                  = $usedPackage['jwels'];
				$q           = new QueueModel();

                $pg = $goldNumber+($goldNumber*$usedPackage['plus']/100);
				$pgj = $jNumber;
                $m->incrementPlayerGold($player_id, $pg, $pgj );
		
                 $userid  = $m->getPlayerDataById ($player_id);
                $usernam = $userid['name'];

                $m->InsertMoneyLog( $txn_id, $usernam, $goldNumber, $mc_gross, "USD", "cashu" );
                $m->updatetotalonecard( $goldNumber, $mc_gross );

                // here 10%
                $show = $q->provider->fetchRow( "SELECT `invite_by` FROM `p_players` WHERE id = '".$player_id."'" );
                if ($show['invite_by'])
  
                {
                        $ng = $goldNumber*80/100;
                        $m->incrementPlayerGold( $show['invite_by'], $ng );
                        //here 1% =>
                        $show1 = $q->provider->fetchRow( "SELECT `invite_by` FROM `p_players` WHERE id = '".$show['invite_by']."'" );
                        if ($show1['invite_by'])
                        {
                                $ng = $goldNumber*50/100;
                                $m->incrementPlayerGold( $show1['invite_by'], $ng );
                        }
                }
                // end ern gold

$name = "القسم المالي Paypal";
require_once( MODEL_PATH."msg.php" );
$mm = new MessageModel( );
$expr = ($usedPackage['plus'] != '0') ? "%".$usedPackage['plus'] : "";
$subject = "تمت العمليه الشرائية بنجاح";
$message = 'تحيه طيبه

عزيزي '.$usernam.',

لقد تم شحن ذهب بقيمة '.$mc_gross.' دولار 
 
قيمة الذهب مع الزيادة : '.$pg.' 

 '.$expr.' قيمة الزيادة المضافة.
 
كمية الجواهر المضافة : '.$pgj.' جوهرة 


ادارة اللعبة القسم المالي paypal
';
$messageId = $mm->sendMessage( 1, $name, $player_id, $usernam, $subject, $message );
$quizArray[] = $messageId;
$m->dispose();
echo 'done';

 } else if (strcmp ($res, "INVALID") == 0) {
  // CODE TO UPDATE THE DATABASE TO SAY THAT
  // IT HAS RETURNED INVALID
 } else {
  // CODE TO UPDATE THE DATABASE TO SAY THAT
  // IT HAS RETURNED NEITHER
 }
 }
fclose ($fp);
}


        }
}

$p = new GPage();
$p->run ();

?>