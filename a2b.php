<?php

require( ".".DIRECTORY_SEPARATOR."system".DIRECTORY_SEPARATOR."boot.php" );
require_once LIB_PATH . "bot.php";
class GPage extends ProcessVillagePage
{
	public function GPage( )
	{
		parent::processvillagepage( );
		$this->viewFile 	   = "a2b.phtml";
		$this->contentCssClass = "a2b";
	}

	public function load( )
	{
		parent::load( );



		if($this->data['tribe_id'] == 1)
		    $this->troops = array(1, 3, 5, 6, 7, 8);
		else if($this->data['tribe_id'] == 2)
		    $this->troops = array(11, 13, 15, 16, 17, 18);
		else if($this->data['tribe_id'] == 3)
		    $this->troops = array(21, 22, 24, 25, 27, 28);
               else if($this->data['tribe_id'] == 7)
		    $this->troops = array(101, 102, 104, 105, 106, 107);


		if($this->isPost())
		{
			
			$x 					   = floatval($_POST['x']);
			$y 					   = floatval($_POST['y']);
			$sum_of_attacks        = floatval($_POST['sum_of_attacks']) > 20 || floatval($_POST['sum_of_attacks']) < 10 ? -1 : floatval($_POST['sum_of_attacks']);
			$sum_of_first_attacks  = floatval($_POST['sum_of_first_attacks']) > 10 || floatval($_POST['sum_of_first_attacks']) < 0 ? -1 : floatval($_POST['sum_of_first_attacks']);
			$troops_fir_attacks    = $_POST['troops_fir_attacks'];
			$troops_sec_attacks    = $_POST['troops_sec_attacks'];
			$troops_fin_attacks    = $_POST['troops_fin_attacks'];

			$sum_troops_frs_attacks = 0;
			$first_attacke          = array();
			foreach ($troops_fir_attacks as $tid => $tnum)
			{
				if($tid == $this->troops[4] || $tid == $this->troops[5])
				{
					$first_attacke['t['.$tid.']']     = $tnum;
					$sum_troops_frs_attacks += $tnum;
				}
			}

			$sum_troops_sec_attacks = 0;
			$second_attacke          = array();
			foreach ($troops_sec_attacks as $tid => $tnum)
			{
				if(in_array($tid, $this->troops))
				{
					$second_attacke['t['.$tid.']']    = $tnum;
					$sum_troops_sec_attacks += $tnum;
				}
			}

			$sum_troops_fin_attacks = 0;
			$final_attacke          = array();
			foreach ($troops_fin_attacks as $tid => $tnum)
			{
				if(in_array($tid, $this->troops))
				{
					$final_attacke['t['.$tid.']']    = $tnum;
					$sum_troops_fin_attacks += $tnum;
				}
			}
			/*
			if($this->data['a2b'] > time())
			{
				$this->error_message = 'يرجى المحاولة بعد <span id="timer1">'. WebHelper::secondstostring($this->data['a2b'] - time()) .'</span>';
				return;
			}*/
			if($this->appConfig['Game']['a2b_silver'] > $this->data['silver_num'])
			{
				$this->error_message = 'لا تملك فضة كافية لتنفيذ العملية';
				return;
			}
			if($x == 0 && $y == 0)
			{
				$this->error_message = 'يرجى كتابة الاحداثيات بشكل صحيح';
				return;
			}
			if($sum_of_attacks == -1)
			{
				$this->error_message = 'يرجى اختيار عدد الهجمات الكلي بشكل صحيح';
				return;
			}
			if($sum_of_first_attacks == -1)
			{
				$this->error_message = 'يرجى اختيار عدد الهجمات الوهمية بشكل صحيح';
				return;
			}
			if($sum_troops_frs_attacks == 0 && $sum_of_first_attacks != 0)
			{
				$this->error_message = 'يرجى ادخال عدد جنود بشكل صحيح في الهجمات الوهمية';
				return;
			}
			if($sum_troops_sec_attacks == 0 && $sum_of_attacks != $sum_of_first_attacks)
			{
				$this->error_message = 'يرجى ادخال عدد جنود بشكل صحيح في هجمة المسح';
				return;
			}
			if($sum_troops_fin_attacks == 0 && $sum_of_attacks != $sum_of_first_attacks)
			{
				$this->error_message = 'يرجى ادخال عدد جنود بشكل صحيح في الهجمات التدميرية';
				return;
			}

			$get_vilage = $this->queueModel->provider->fetchRow('SELECT * FROM p_villages WHERE rel_x="'.$x.'" && rel_y="'.$y.'" && player_id!=0 && is_oasis=0');

			if($get_vilage == null || $get_vilage['player_id'] == $this->player->playerId)
			{
				$this->error_message = 'الاحداثيات غير صحيحة';
				return;
			}

			'1 2222,2 0,3 0,4 0,5 0,6 0,7 0,8 0,9 0,10 0|0|0|||||0';
			'1 0,2 0,3 0,4 0,5 0,6 99999,7 0,8 9999999,9 0,10 0|0|0|1:0||||0';
			'1 214,2 0,3 0,4 23,5 99,6 0,7 999,8 99,9 0,10 0,1 -1|1|0|1:0||||0';
			'1 3558760,2 0,3 0,4 0,5 0,6 99999,7 9999999,8 9999999,9 0,10 0,1 -1|1|0|1:0||||0';
			'1 3558760,2 0,3 0,4 0,5 0,6 0,7 0,8 0,9 0,10 0,1 -1|1|0|||||0';
			'1 3558760,2 0,3 0,4 0,5 0,6 0,7 0,8 9999999,9 0,10 0|0|0|1:0||||0';
			'13';
			'1';
			$this->queueModel->provider->executeQuery2 ('UPDATE p_players SET silver_num=silver_num-'. $this->appConfig['Game']['a2b_silver'] .', a2b="'. (time()+($this->appConfig['Game']['a2b_time']*60*60)) .'" WHERE id="'. $this->player->playerId .'"');

			$first_attacke['id']  = $get_vilage['id'];
			$first_attacke['c']   = 3;
			$second_attacke['id'] = $get_vilage['id'];
			$second_attacke['c']  = 3;

			if($_POST['send_hero'] == 1)
				$second_attacke['_t']  = 1;

			$final_attacke['id']  = $get_vilage['id'];
			$final_attacke['c']   = 3;

			$COOKIE = COOKIES_PATH . $this->player->playerId .'.cookie';
			$link   = 'http://' . WebHelper::getdomain();
			//$bot    = new bot($link, $COOKIE);
			//$bot->login_to_server('login?login_as_boot&is_phantom', array('email' => $this->data['name'], 'password' => $this->data['pwd1'], 'captcha' => 'login_as_boot'));
			
			?>
				<script>
				
				var myvar = "";
				//var attacknumber = 0;

					function add(queue) {
						//attacknumber++;
						myvar += queue+"-|||---|||---|||-";
						//document.getElementById("run").innerHTML = "يجري الان إرسال الهجمات ( "+attacknumber+" )";
						//document.getElementById("run").style.display = "inline-block";
					}
					function removea() {
						if ( myvar != "" )
						{
							var res = myvar.split("-|||---|||---|||-");
							var length = res.length;
							var mlength = (length-2);
							var newvar = "";
							
							for ( i = 0; i < mlength ; i++ )
							{
								newvar += res[i]+"-|||---|||---|||-";
							}
							
							myvar = newvar;
							
							loadDoc(res[length-2]);
							//document.getElementById("xxx").innerHTML = myvar;
							//document.getElementById("run").innerHTML = "يجري الان إرسال الهجمات ( "+( length-1 )+" )";
							//var color = (((length-1)*100)/attacknumber);
							//document.getElementById("run").style.background = "linear-gradient(90deg, #FFFFFF "+(100-color)+"%, #5CD88E "+color+"%)";
						}
					}
					setInterval(removea, 2500);
				
				function loadDoc(postmethodvalue) {
					//for( var i = 1 ; i <= num ; i++ )
					//{
							  var xhttp = new XMLHttpRequest();
							  xhttp.onreadystatechange = function() {
								if (xhttp.readyState == 4 && xhttp.status == 200) {
								  //document.getElementById("header").innerHTML = xhttp.responseText;
								}
							  };
							  xhttp.open("POST", "v2v.php?boot", true);
							  xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
							  xhttp.send(postmethodvalue);
					//}
							}
				</script>
				<?php
			
			if($sum_of_first_attacks != 0)
			{
				
				//for($i=1; $i <= $sum_of_first_attacks; $i++)
				//{
					$mypost = "";
					
					foreach( $first_attacke as $xcaname => $xcavalue )
					{
						$mypost .= $xcaname."=".$xcavalue."&";
					}
					
					$mypost = substr($mypost, 0, -1);
					//echo $mypost;
					
					?>
					
						<script>
						for (var i = 0; i < <?php echo json_encode($sum_of_first_attacks) ?>; i++) {
							
							add(<?php echo json_encode($mypost) ?>);
						
							
						}
							</script>
					
					<?php
					
					//$bot->post_page('v2v?boot', $first_attacke);
					
					/*$postvars = http_build_query($first_attacke);

					// open connection
					$ch = curl_init();

					// set the url, number of POST vars, POST data
					curl_setopt($ch, CURLOPT_URL, $link."v2v?boot");
					curl_setopt($ch, CURLOPT_POST, count($first_attacke));
					curl_setopt($ch, CURLOPT_POSTFIELDS, $postvars);

					// execute post
					$result = curl_exec($ch);

					// close connection
					curl_close($ch);
					*/
					//echo "<Br><Br><Br>1 : ";
					//print_r($first_attacke);
				//}
			}

			if($sum_of_attacks != $sum_of_first_attacks)
			{
				
				$mypost2 = "";
					
					foreach( $second_attacke as $xcaname => $xcavalue )
					{
						$mypost2 .= $xcaname."=".$xcavalue."&";
					}
					
					$mypost2 = substr($mypost2, 0, -1);
					//echo $mypost2;
					
					?>
					
						<script>
						//for (var i = 0; i < <?php echo json_encode($sum_of_first_attacks) ?>; i++) {
						//	setTimeout(function() {
								add(<?php echo json_encode($mypost2) ?>);
						
						//	}, 1000 * i);
						//}
							</script>
					
					<?php
				
				//$bot->post_page('v2v?boot', $second_attacke);
				//echo "<Br><Br><Br>2 : ";
				//print_r($second_attacke);
			}
			

			//for($i=1; $i <= ($sum_of_attacks-$sum_of_first_attacks)-1; $i++)
			//{
				
					$mypost3 = "";
					
					foreach( $final_attacke as $xcaname => $xcavalue )
					{
						$mypost3 .= $xcaname."=".$xcavalue."&";
					}
					
					$mypost3 = substr($mypost3, 0, -1);
					//echo $mypost3;
					
					?>
					
						<script>
						for (var i = 0; i < <?php echo json_encode(($sum_of_attacks-$sum_of_first_attacks)-1) ?>; i++) {
							
								add(<?php echo json_encode($mypost3) ?>);
						
							
						}
						
							</script>
					
					<?php
				
				//$bot->post_page('v2v?boot', $final_attacke);
				//echo "<Br><Br><Br>3 : ";
				//print_r($final_attacke);
			//}

			//$bot->close();

			$this->error_message = 'تم ارسال القطار السريع بنجاح.';
		}

	}

}
$p = new GPage( );
$p->run( );
?>