<?php

require '.' . DIRECTORY_SEPARATOR . 'system' . DIRECTORY_SEPARATOR . 'boot.php';
require_once MODEL_PATH . 'guide.php';
class GPage extends SecureGamePage
{

	function GPage ()
	{
        parent::securegamepage();
        
        $this->plusTable      = $this->gameMetadata['plusTable'];
        $this->layoutViewFile = NULL;
	}

	function load ()
	{
		parent::load( );

		if ( $this->dataGame['blocked_time'] > time() )
        {
            exit;
        }
        
		if (isset($_GET['a']))
        {
            if(($this->player->isAgent == 1 AND substr($this->player->actions, 3, 1) == 0))
            {
                $this->redirect ('p25lus');
                return null;
            }
        }
        if ( isset( $_GET['a'], $_GET['k'] ) && $_GET['k'] == $this->data['update_key'] && $this->plusTable[floatval($_GET['a']) ]['cost'] <= $this->data['gold_num'] && !$this->isGameTransientStopped() && !$this->isGameOver() )
        {
        	switch ( floatval($_GET['a'])  )
            {
            	case 0 :
                case 1 :
                case 2 :
                case 3 :
                case 4 :
                case 8 :
                case 9 :
                case 10 :
                case 11 :
                case 13 :
                case 14;

                $taskType = constant ("QS_PLUS". (floatval($_GET['a']) + 1));
				$newTask = new QueueTask ($taskType, $this->player->playerId, $this->appConfig['Game']['plus2'] * 86400);
				
				if (0 < floatval($_GET['a']))
				{
				}
				if ($_GET['a'] == 0)
				{ $newTask->villageId = "";
				}
				else
				{
					$newTask->villageId = $this->data['selected_village_id'];
				}
                
                $newTask->tag = $this->plusTable[floatval($_GET['a'])]['cost'];
				$this->queueModel->addTask ($newTask);
            }
        }

        if(isset($_GET['all']) && floatval($_GET['all']) >= 1 && floatval($_GET['all']) <= 4)
		{
			$this->redirect( 'p25lus?all='. ($_GET['all']+1) .'&a='. $_GET['all'] .'&k='.$this->data['update_key'].'&resources' );
		}

		echo '<html dir="rtl">
		<style>
		body
		{
			font-family: Tahoma,Geneva,Kalimati,sans-serif; 
			font-size: 11px;
		}
		a{
			text-decoration: none;
		}
		.btnPlus
{
  background: #e0d619;
  background-image: -webkit-linear-gradient(top, #e0d619, #d1c522);
  background-image: -moz-linear-gradient(top, #e0d619, #d1c522);
  background-image: -ms-linear-gradient(top, #e0d619, #d1c522);
  background-image: -o-linear-gradient(top, #e0d619, #d1c522);
  background-image: linear-gradient(to bottom, #e0d619, #d1c522);
  -webkit-border-radius: 6;
  -moz-border-radius: 6;
  border-radius: 6px;
  font-family: Arial;
  color: #000000;
  font-size: 13px;
  padding: 4px 12px 4px 12px;
  border: solid #8b8f24 1px;
  text-decoration: none;
}

.btnPlus:hover {
  background: #e6d815;
  background-image: -webkit-linear-gradient(top, #e6d815, #dbce1c);
  background-image: -moz-linear-gradient(top, #e6d815, #dbce1c);
  background-image: -ms-linear-gradient(top, #e6d815, #dbce1c);
  background-image: -o-linear-gradient(top, #e6d815, #dbce1c);
  background-image: linear-gradient(to bottom, #e6d815, #dbce1c);
  text-decoration: none;
}
		</style>
		<body>';

		if(isset($_GET['troops']))
		{
			echo '<b>رجاء اختر أي الاوامر تريد تطبيقها:</b> <span style="float: left">'. $this->data['gold_num'] .' <img src="assets/gold.gif"></span><br><br>';
		
			echo '<table cellpadding="1" cellspacing="1"><tbody>
				<tr>
					<td background="assets/myback.png" width="10%"><center><img src="assets/plus_account.png"></center></td>
					<td background="assets/myback.png" width="30%">
						<span style="font-size: 13px;">+20% قوة الهجوم </span><br>
						<span style="font-size: 10px; right:10px">'. $this->getRemainingPlusTime(8) .'</span>
					</td>
					<td background="assets/myback.png" width="15%">	
						<center>'. $this->getPlusAction( 8 ) .'</center>
					</td>
				</tr>	
			</tbody></table>';

			echo '<table cellpadding="1" cellspacing="1"><tbody>
				<tr>
					<td background="assets/myback.png" width="10%"><center><img src="assets/plus_account.png"></center></td>
					<td background="assets/myback.png" width="30%">
						<span style="font-size: 13px;">+20% قوة الدفاع </span><br>
						<span style="font-size: 10px; right:10px">'. $this->getRemainingPlusTime(9) .'</span>
					</td>
					<td background="assets/myback.png" width="15%">	
						<center>'. $this->getPlusAction( 9 ) .'</center>
					</td>
				</tr>	
			</tbody></table>';

			echo '<table cellpadding="1" cellspacing="1"><tbody>
				<tr>
					<td background="assets/myback.png" width="10%"><center><img src="assets/plus_account.png"></center></td>
					<td background="assets/myback.png" width="30%">
						<span style="font-size: 13px;">+20% قوة المباني ضد المقاليع </span><br>
						<span style="font-size: 10px; right:10px">'. $this->getRemainingPlusTime(10) .'</span>
					</td>
					<td background="assets/myback.png" width="15%">	
						<center>'. $this->getPlusAction( 10 ) .'</center>
					</td>
				</tr>	
			</tbody></table>';

			echo '<table cellpadding="1" cellspacing="1"><tbody>
				<tr>
					<td background="assets/myback.png" width="10%"><center><img src="assets/plus_account.png"></center></td>
					<td background="assets/myback.png" width="30%">
						<span style="font-size: 13px;">+30% سرعة القوات </span><br>
						<span style="font-size: 10px; right:10px">'. $this->getRemainingPlusTime(11) .'</span>
					</td>
					<td background="assets/myback.png" width="15%">	
						<center>'. $this->getPlusAction( 11 ) .'</center>
					</td>
				</tr>	
			</tbody></table>';

			echo '<table cellpadding="1" cellspacing="1"><tbody>
				<tr>
					<td background="assets/myback.png" width="10%"><center><img src="assets/plus_account.png"></center></td>
					<td background="assets/myback.png" width="30%">
						<span style="font-size: 13px;">+20% زيادة حمولة القوات </span><br>
						<span style="font-size: 10px; right:10px">'. $this->getRemainingPlusTime(13) .'</span>
					</td>
					<td background="assets/myback.png" width="15%">	
						<center>'. $this->getPlusAction( 13 ) .'</center>
					</td>
				</tr>	
			</tbody></table>';

			echo '<table cellpadding="1" cellspacing="1"><tbody>
				<tr>
					<td background="assets/myback.png" width="10%"><center><img src="assets/plus_account.png"></center></td>
					<td background="assets/myback.png" width="30%">
						<span style="font-size: 13px;">30% قوة التجسس </span><br>
						<span style="font-size: 10px; right:10px">'. $this->getRemainingPlusTime(14) .'</span>
					</td>
					<td background="assets/myback.png" width="15%">	
						<center>'. $this->getPlusAction( 14 ) .'</center>
					</td>
				</tr>	
			</tbody></table>';

		}
		else if(isset($_GET['plus_account']))
		{
			echo '<h1>حساب بلاس</h1>';
			echo '<span style="float: left">'. $this->data['gold_num'] .' <img src="assets/gold.gif"></span><br><br>';

			echo '<table cellpadding="1" cellspacing="1">
				<tbody>
					<tr>
						<td background="assets/myback.png" width="10%"><center><img src="assets/plus_account.png"></center></td>
						<td background="assets/myback.png" width="30%">
							<span style="font-size: 13px;">حساب بلاس </span>
							<br>
							<span style="font-size: 10px; right:10px">'. $this->getRemainingPlusTime(0) .'</span>
						</td>
						<td background="assets/myback.png" width="15%">
							
							<center>'. $this->getPlusAction(0) .'</center>
						</td>
					</tr>	
				</tbody>
			</table><br>';
		}
		else if(isset($_GET['resources']))
		{

			echo '<h1>زيادة الانتاج</h1>';
			echo '<span style="float: right"><b>رجاء اختر أي الموارد تريد زيادة انتاجها:</b></span>';
			echo '<span style="float: left">'. $this->data['gold_num'] .' <img src="assets/gold.gif"></span><br><br>';
			?>

			<table cellpadding="1" cellspacing="1">
				<tbody>
					<tr>
						<td background="assets/myback.png" width="10%"><center><img src="assets/r1_p25lus.png"></center></td>
						<td background="assets/myback.png" width="30%">
							<span style="font-size: 13px;">+‭25‬%‬‏ إنتاج الخشب</span>
							<br>
							<span style="font-size: 10px; right:10px"><?php echo $this->getRemainingPlusTime(1); ?></span>
						</td>
						<td background="assets/myback.png" width="15%">
							
							<center><?php echo $this->getPlusAction(1); ?></center>
						</td>
					</tr>	
				</tbody>
			</table>
			<table cellpadding="1" cellspacing="1">
				<tbody>
					<tr>
						<td background="assets/myback.png" width="10%"><center><img src="assets/r2_p25lus.png"></center></td>
						<td background="assets/myback.png" width="30%">
							<span style="font-size: 13px;">+‭25‬%‬‏ إنتاج الطين</span>
							<br>
							<span style="font-size: 10px; right:10px"><?php echo $this->getRemainingPlusTime(2); ?></span>
						</td>
						<td background="assets/myback.png" width="15%">
							
							<center><?php echo $this->getPlusAction(2); ?></center>
						</td>
					</tr>	
				</tbody>
			</table>
			<table cellpadding="1" cellspacing="1">
				<tbody>
					<tr>
						<td background="assets/myback.png" width="10%"><center><img src="assets/r3_p25lus.png"></center></td>
						<td background="assets/myback.png" width="30%">
							<span style="font-size: 13px;">+‭25‬%‬‏ إنتاج الحديد</span>
							<br>
							<span style="font-size: 10px; right:10px"><?php echo $this->getRemainingPlusTime(3); ?></span>
						</td>
						<td background="assets/myback.png" width="15%">
							
							<center><?php echo $this->getPlusAction(3); ?></center>
						</td>
					</tr>	
				</tbody>
			</table>
			<table cellpadding="1" cellspacing="1">
				<tbody>
					<tr>
						<td background="assets/myback.png" width="10%"><center><img src="assets/r4_p25lus.png"></center></td>
						<td background="assets/myback.png" width="30%">
							<span style="font-size: 13px;">+‭25‬%‬‏ إنتاج القمح</span>
							<br>
							<span style="font-size: 10px; right:10px"><?php echo $this->getRemainingPlusTime(4); ?></span>
						</td>
						<td background="assets/myback.png" width="15%">
							
							<center><?php echo $this->getPlusAction(4); ?></center>
						</td>
					</tr>	
				</tbody>
			</table>
			
			<?php
			echo '<br><br><a href="p25lus?all=1">تفعيل زيادة الانتاج لجميع الحقول</a>';
		}

		echo '</body></html>';
	}

	public function getRemainingPlusTime( $action )
    {
        $time = 0;
        $tasks = $this->queueModel->tasksInQueue;
        if ( isset( $tasks[constant( "QS_PLUS".( $action + 1 ) )] ) )
        {
            $time = $tasks[constant( "QS_PLUS".( $action + 1 ) )][0]['remainingSeconds'];
        }
        return 0 < $time ? PLUS_REMAIN." <span id=\"timer1\">".WebHelper::secondstostring( $time )."</span> ".HOUR : "";
    }

    public function getPlusAction( $action, $s )
    {
    	$URL  = '&';
    	$URL .= $action == 0 ? 'plus_account' : ( ($action >= 8) ? 'troops' : 'resources' );

        if ( $this->data['gold_num'] < $this->plusTable[$action]['cost'] )
        {
            return "<span class=\"none\">".PLUS_LOW_GOLD."</span>";
        }
        if ( $action == 5 || $action == 7 ||$action == 27 || $action == 28  )
        {
            return '<a href="p25lus?a='.$action.'&k='.$this->data['update_key']. $URL . '"><span class="btnPlus">تفعيل <img src="assets/gold.gif"> '. $this->plusTable[$action]['cost'] .' </span></a>';
        }

        $tasks = $this->queueModel->tasksInQueue;
        return isset( $tasks[constant( "QS_PLUS".( $action + 1 ) )] ) ? '<a href="p25lus?a='.$action.'&k='.$this->data['update_key']. $URL . '"><span class="btnPlus">تمديد <img src="assets/gold.gif"> '. $this->plusTable[$action]['cost'] .' </span></a>' : '<a href="p25lus?a='.$action.'&k='.$this->data['update_key']. $URL . '"><span class="btnPlus">تفعيل <img src="assets/gold.gif"> '. $this->plusTable[$action]['cost'] .'</a>';
    }

}

$p = new GPage ();

$p->run ();

?>
